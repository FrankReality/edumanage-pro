<?php
class AttendanceController extends Controller {
    private Attendance $model;
    public function __construct() { parent::__construct(); $this->model=new Attendance(); }

    public function index(): void {
        Auth::requireLogin();
        $classes=(new SchoolClass())->currentYearClasses();
        $today=date("Y-m-d");
        $summary=[];
        foreach ($classes as $cls) {
            $present=$this->db->count("attendance","class_id=? AND date=? AND status=\"present\"",[$cls->id,$today]);
            $absent=$this->db->count("attendance","class_id=? AND date=? AND status=\"absent\"",[$cls->id,$today]);
            $late=$this->db->count("attendance","class_id=? AND date=? AND status=\"late\"",[$cls->id,$today]);
            $summary[$cls->id]=["present"=>$present,"absent"=>$absent,"late"=>$late,"marked"=>($present+$absent+$late)>0];
        }
        $this->view("attendance/index",["pageTitle"=>"Attendance","classes"=>$classes,"summary"=>$summary,"today"=>$today]);
    }

    public function markForm(): void {
        Auth::requireLogin();
        $classId=(int)($_GET["class_id"]??0); $date=$_GET["date"]??date("Y-m-d");
        $classes=(new SchoolClass())->currentYearClasses();
        if ($classId>0) {
            $students=(new Student())->getByClass($classId);
            $existing=$this->model->getByClassAndDate($classId,$date);
            $existingMap=[];
            foreach ($existing as $e) $existingMap[$e->student_id]=$e->status;
            $already=$this->model->existsForDate($classId,$date);
            $this->view("attendance/mark",["pageTitle"=>"Mark Attendance","classes"=>$classes,"students"=>$students,"classId"=>$classId,"date"=>$date,"existingMap"=>$existingMap,"already"=>$already]);
        } else {
            $this->view("attendance/mark",["pageTitle"=>"Mark Attendance","classes"=>$classes,"students"=>[],"classId"=>0,"date"=>$date,"existingMap"=>[],"already"=>false]);
        }
    }

    public function mark(): void {
        Auth::requireLogin(); Helpers::verifyCsrf();
        $classId=(int)($_POST["class_id"]??0); $date=$_POST["date"]??date("Y-m-d");
        $statuses=$_POST["status"]??[];
        if ($classId<1||empty($statuses)) { Session::flash("error","No data to save."); $this->redirect("/attendance/mark?class_id={$classId}&date={$date}"); }
        if ($this->model->existsForDate($classId,$date)) {
            $this->db->execute("DELETE FROM attendance WHERE class_id=? AND date=?",[$classId,$date]);
        }
        foreach ($statuses as $studentId=>$status) {
            if (!in_array($status,["present","absent","late"])) continue;
            $remarks=$_POST["remarks"][$studentId]??"";
            $this->db->insert("INSERT INTO attendance (student_id,class_id,date,status,marked_by,remarks) VALUES(?,?,?,?,?,?)",[(int)$studentId,$classId,$date,$status,Auth::id(),$remarks]);
        }
        Session::flash("success","Attendance saved for ".date("d M Y",strtotime($date)));

        // Send WhatsApp absence alerts to parents (non-blocking)
        $absentIds = array_keys(array_filter($statuses, fn($s) => $s === 'absent'));
        if (!empty($absentIds)) {
            try {
                $ph = implode(',', array_fill(0, count($absentIds), '?'));
                $absentStudents = $this->db->select(
                    "SELECT u.full_name, pu.phone AS parent_phone
                     FROM students s
                     JOIN users u ON s.user_id = u.id
                     LEFT JOIN parents p  ON s.parent_id = p.id
                     LEFT JOIN users pu ON p.user_id = pu.id
                     WHERE s.id IN ({$ph}) AND pu.phone IS NOT NULL AND pu.phone != ''",
                    array_map('intval', $absentIds)
                );
                $school = $this->db->selectOne("SELECT name FROM schools WHERE id=?", [Auth::schoolId()]);
                $schoolName = $school->name ?? APP_NAME;
                $wa = new WhatsAppService();
                foreach ($absentStudents as $s) {
                    $msg = WhatsAppService::absenceAlert($s->full_name, date('d M Y', strtotime($date)), $schoolName);
                    $wa->send($s->parent_phone, $msg);
                }
            } catch (Throwable $e) {
                // WhatsApp failure must not affect attendance save
            }
        }

        $this->redirect("/attendance");
    }

    public function report(): void {
        Auth::requireLogin();
        $classId=(int)($_GET["class_id"]??0); $from=$_GET["from"]??date("Y-m-01"); $to=$_GET["to"]??date("Y-m-d");
        $classes=(new SchoolClass())->currentYearClasses();
        $report=[]; $students=[];
        if ($classId>0) {
            $report=$this->model->getDailyReport($classId,$from,$to);
            $students=(new Student())->getByClass($classId);
        }
        $this->view("attendance/report",["pageTitle"=>"Attendance Report","classes"=>$classes,"classId"=>$classId,"from"=>$from,"to"=>$to,"report"=>$report,"students"=>$students]);
    }

    public function studentReport(string $id): void {
        Auth::requireLogin();
        $student=(new Student())->findWithDetails((int)$id);
        if (!$student) { Session::flash("error","Student not found."); $this->redirect("/attendance"); }
        $summary=$this->model->getStudentSummary((int)$id);
        $records=$this->model->getRecentByStudent((int)$id,60);
        $this->view("attendance/student",["pageTitle"=>$student->full_name." - Attendance","student"=>$student,"summary"=>$summary,"records"=>$records]);
    }
}