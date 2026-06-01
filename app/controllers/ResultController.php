<?php
class ResultController extends Controller {
    private Result $model;
    public function __construct() { parent::__construct(); $this->model=new Result(); }

    public function index(): void {
        Auth::requireLogin();
        $exams=(new Exam())->allWithDetails();
        $this->view("results/index",["pageTitle"=>"Results","exams"=>$exams]);
    }
    public function enterMarks(string $examId): void {
        Auth::requireAdmin();
        $exam=(new Exam())->findWithDetails((int)$examId);
        if (!$exam) { Session::flash("error","Exam not found."); $this->redirect("/results"); }
        $students=(new Student())->getByClass($exam->class_id);
        $existing=$this->model->getExamResults((int)$examId);
        $existingMap=[]; foreach ($existing as $e) $existingMap[$e->student_id]=$e;
        $this->view("results/enter",["pageTitle"=>"Enter Marks - ".$exam->exam_name,"exam"=>$exam,"students"=>$students,"existingMap"=>$existingMap]);
    }
    public function saveMarks(string $examId): void {
        Auth::requireAdmin(); Helpers::verifyCsrf();
        $exam=(new Exam())->findWithDetails((int)$examId);
        if (!$exam) { Session::flash("error","Exam not found."); $this->redirect("/results"); }
        $marks=$_POST["marks"]??[]; $remarks=$_POST["remarks"]??[];
        foreach ($marks as $studentId=>$mark) {
            $mark=(float)$mark; if ($mark<0) continue;
            $grade=Helpers::calculateGrade($mark,$exam->total_marks);
            $existing=$this->model->findByExamAndStudent((int)$examId,(int)$studentId);
            if ($existing) { $this->model->update($existing->id,["marks"=>$mark,"grade"=>$grade,"remarks"=>$remarks[$studentId]??""]); }
            else { $this->model->create(["exam_id"=>(int)$examId,"student_id"=>(int)$studentId,"marks"=>$mark,"grade"=>$grade,"remarks"=>$remarks[$studentId]??"","created_by"=>Auth::id()]); }
        }
        // Notify parents via WhatsApp (non-blocking)
        try {
            $studentIds = array_keys(array_filter($marks, fn($m) => (float)$m >= 0));
            if (!empty($studentIds)) {
                $ph = implode(',', array_fill(0, count($studentIds), '?'));
                $students = $this->db->select(
                    "SELECT u.full_name, pu.phone AS parent_phone
                     FROM students s
                     JOIN users u  ON s.user_id = u.id
                     LEFT JOIN parents p  ON s.parent_id = p.id
                     LEFT JOIN users pu   ON p.user_id = pu.id
                     WHERE s.id IN ({$ph}) AND pu.phone IS NOT NULL AND pu.phone != ''",
                    array_map('intval', $studentIds)
                );
                $school = $this->db->selectOne("SELECT name FROM schools WHERE id=?", [Auth::schoolId()]);
                $schoolName = $school->name ?? APP_NAME;
                $wa = new WhatsAppService();
                foreach ($students as $s) {
                    $msg = WhatsAppService::resultReady($s->full_name, $exam->exam_name, $schoolName);
                    $wa->send($s->parent_phone, $msg);
                }
            }
        } catch (Throwable $e) {
            // WhatsApp failure must not affect result save
        }
        Session::flash("success","Marks saved."); $this->redirect("/results/view/{$examId}");
    }
    public function viewResults(string $examId): void {
        Auth::requireLogin();
        $exam=(new Exam())->findWithDetails((int)$examId);
        if (!$exam) { Session::flash("error","Exam not found."); $this->redirect("/results"); }
        $results=$this->model->getExamResults((int)$examId);
        $stats=$this->model->getStats((int)$examId);
        $this->view("results/view",["pageTitle"=>"Results - ".$exam->exam_name,"exam"=>$exam,"results"=>$results,"stats"=>$stats]);
    }
    public function studentResults(string $id): void {
        Auth::requireLogin();
        $student=(new Student())->findWithDetails((int)$id);
        if (!$student) { Session::flash("error","Student not found."); $this->redirect("/results"); }
        $results=$this->model->getStudentResults((int)$id);
        $this->view("results/student",["pageTitle"=>$student->full_name." - Results","student"=>$student,"results"=>$results]);
    }
    public function reportCard(string $id): void {
        Auth::requireLogin();
        $student=(new Student())->findWithDetails((int)$id);
        if (!$student) { Session::flash("error","Student not found."); $this->redirect("/results"); }
        $results=$this->model->getStudentResults((int)$id);
        $attSummary=(new Attendance())->getStudentSummary((int)$id);
        $this->view("results/report_card",["pageTitle"=>"Report Card - ".$student->full_name,"student"=>$student,"results"=>$results,"attSummary"=>$attSummary]);
    }
}