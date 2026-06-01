<?php
class FeeController extends Controller {
    private Fee $model;
    public function __construct() { parent::__construct(); $this->model=new Fee(); }

    public function index(): void {
        Auth::requireRole(['admin','bursar']);
        $page=(int)($_GET["page"]??1); $search=trim($_GET["search"]??"");
        $data=$this->model->listFeesPaginated($page,$search);
        $stats=$this->model->getStats();
        $this->view("fees/index",["pageTitle"=>"Fees & Payments","fees"=>$data["data"],"pagination"=>$data,"stats"=>$stats,"search"=>$search]);
    }

    public function structures(): void {
        Auth::requireRole(['admin','bursar']);
        $this->view("fees/structures",["pageTitle"=>"Fee Structures","structures"=>$this->model->allStructures()]);
    }

    public function createStructure(): void {
        Auth::requireRole(['admin','bursar']);
        $years=$this->db->select("SELECT * FROM academic_years ORDER BY year_label DESC");
        $classes=(new SchoolClass())->currentYearClasses();
        $this->view("fees/create_structure",["pageTitle"=>"Create Fee Structure","years"=>$years,"classes"=>$classes]);
    }

    public function storeStructure(): void {
        Auth::requireRole(['admin','bursar']); Helpers::verifyCsrf();
        $d=["fee_type"=>$this->post("fee_type"),"amount"=>(float)$this->post("amount"),"academic_year_id"=>(int)$this->post("academic_year_id"),"class_id"=>$this->post("class_id")?:(null),"due_date"=>$this->post("due_date"),"description"=>$this->post("description")];
        $errors=$this->validate($d,["fee_type"=>"required","academic_year_id"=>"required|numeric","due_date"=>"required"]);
        if ($d["amount"]<=0) $errors["amount"]="Amount must be greater than 0.";
        if (!empty($errors)) { Session::flash("error","Please fix the errors."); Session::set("form_errors",$errors); $this->redirect("/fees/structures/create"); }
        $fsId=$this->model->create($d);
        $assigned=$this->model->assignToStudents($fsId,$d["amount"]);
        Session::flash("success","Fee structure created and assigned to {$assigned} students.");
        $this->redirect("/fees/structures");
    }

    public function studentFees(string $id): void {
        Auth::requireLogin();
        $student=(new Student())->findWithDetails((int)$id);
        if (!$student) { Session::flash("error","Student not found."); $this->redirect("/fees"); }
        $fees=$this->model->getStudentFees((int)$id);
        $this->view("fees/student",["pageTitle"=>$student->full_name." - Fees","student"=>$student,"fees"=>$fees]);
    }

    public function invoice(string $id): void {
        Auth::requireLogin();
        $fee=$this->model->findStudentFee((int)$id);
        if (!$fee) { Session::flash("error","Fee record not found."); $this->redirect("/fees"); }
        $payments=$this->model->getPayments((int)$id);
        $this->view("fees/invoice",["pageTitle"=>"Fee Invoice","fee"=>$fee,"payments"=>$payments]);
    }

    public function payForm(string $id): void {
        Auth::requireRole(['admin','bursar']);
        $fee=$this->model->findStudentFee((int)$id);
        if (!$fee) { Session::flash("error","Fee record not found."); $this->redirect("/fees"); }
        if ($fee->status==="paid") { Session::flash("info","This fee is already fully paid."); $this->redirect("/fees/invoice/{$id}"); }
        $this->view("fees/pay",["pageTitle"=>"Record Payment","fee"=>$fee]);
    }

    public function processPayment(string $id): void {
        Auth::requireRole(['admin','bursar']); Helpers::verifyCsrf();
        $fee=$this->model->findStudentFee((int)$id);
        if (!$fee) { Session::flash("error","Fee not found."); $this->redirect("/fees"); }
        $amount=(float)$this->post("amount"); $method=$this->post("payment_method"); $date=$this->post("payment_date")?:date("Y-m-d");
        if ($amount<=0||$amount>$fee->balance) { Session::flash("error","Invalid amount."); $this->redirect("/fees/pay/{$id}"); }
        $this->db->insert("INSERT INTO payments (student_fee_id,amount,payment_method,payment_date,received_by,reference_no) VALUES(?,?,?,?,?,?)",[(int)$id,$amount,$method,$date,Auth::id(),$this->post("reference_no")]);
        $newPaid=$fee->amount_paid+$amount;
        $newStatus=$newPaid>=$fee->amount_due?"paid":"partial";
        $this->db->execute("UPDATE student_fees SET amount_paid=?,status=? WHERE id=?",[$newPaid,$newStatus,(int)$id]);
        Session::flash("success","Payment of ".Helpers::money($amount)." recorded."); $this->redirect("/fees/invoice/{$id}");
    }

    public function sendReminders(): void {
        Auth::requireRole(['admin','bursar']); Helpers::verifyCsrf();
        $overdue = $this->db->select(
            "SELECT sf.amount_due, sf.amount_paid, (sf.amount_due - sf.amount_paid) AS balance,
                    sf.due_date, fs.fee_type,
                    u.full_name AS student_name,
                    pu.phone AS parent_phone
             FROM student_fees sf
             JOIN fee_structures fs ON sf.fee_structure_id = fs.id
             JOIN students s        ON sf.student_id = s.id
             JOIN users u           ON s.user_id = u.id
             LEFT JOIN parents p    ON s.parent_id = p.id
             LEFT JOIN users pu     ON p.user_id = pu.id
             WHERE sf.status != 'paid'
               AND sf.due_date < CURDATE()
               AND sf.school_id = ?
               AND pu.phone IS NOT NULL AND pu.phone != ''",
            [Auth::schoolId()]
        );
        if (empty($overdue)) {
            Session::flash("info", "No overdue fees found with parent phone numbers.");
            $this->redirect("/fees");
        }
        $school = $this->db->selectOne("SELECT name FROM schools WHERE id=?", [Auth::schoolId()]);
        $schoolName = $school->name ?? APP_NAME;
        $wa = new WhatsAppService();
        $sent = 0;
        foreach ($overdue as $fee) {
            $msg = WhatsAppService::feeReminder(
                $fee->student_name,
                Helpers::money((float)$fee->balance),
                Helpers::formatDate($fee->due_date),
                $schoolName
            );
            if ($wa->send($fee->parent_phone, $msg)) $sent++;
        }
        Session::flash("success", "Fee reminders sent to {$sent} parent(s) via WhatsApp.");
        $this->redirect("/fees");
    }

    public function receipt(string $id): void {
        Auth::requireLogin();
        $payment=$this->db->selectOne("SELECT p.*,u.full_name AS student_name,s.student_id AS student_code,c.class_name,fs.fee_type FROM payments p JOIN student_fees sf ON p.student_fee_id=sf.id JOIN students s ON sf.student_id=s.id JOIN users u ON s.user_id=u.id JOIN classes c ON s.class_id=c.id JOIN fee_structures fs ON sf.fee_structure_id=fs.id WHERE p.id=?",(int)$id);
        if (!$payment) { Session::flash("error","Receipt not found."); $this->redirect("/fees"); }
        $this->view("fees/receipt",["pageTitle"=>"Payment Receipt","payment"=>$payment]);
    }
}