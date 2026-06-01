<?php
class ExamController extends Controller {
    private Exam $model;
    public function __construct() { parent::__construct(); $this->model=new Exam(); }

    public function index(): void {
        Auth::requireLogin();
        $this->view("exams/index",["pageTitle"=>"Exams","exams"=>$this->model->allWithDetails()]);
    }
    public function create(): void {
        Auth::requireAdmin();
        $classes=(new SchoolClass())->currentYearClasses();
        $subjects=(new Subject())->all("subject_name");
        $this->view("exams/create",["pageTitle"=>"Create Exam","classes"=>$classes,"subjects"=>$subjects]);
    }
    public function store(): void {
        Auth::requireAdmin(); Helpers::verifyCsrf();
        $d=["exam_name"=>$this->post("exam_name"),"exam_type"=>$this->post("exam_type"),"class_id"=>(int)$this->post("class_id"),"subject_id"=>(int)$this->post("subject_id"),"exam_date"=>$this->post("exam_date"),"start_time"=>$this->post("start_time"),"duration"=>(int)$this->post("duration"),"total_marks"=>(int)$this->post("total_marks"),"pass_marks"=>(int)$this->post("pass_marks"),"created_by"=>Auth::id()];
        $errors=$this->validate($d,["exam_name"=>"required","class_id"=>"required|numeric","subject_id"=>"required|numeric","exam_date"=>"required|date","total_marks"=>"required|numeric"]);
        if (!empty($errors)) { Session::flash("error","Please fix the errors."); Session::set("form_errors",$errors); $this->redirect("/exams/create"); }
        $this->model->create($d); Session::flash("success","Exam created."); $this->redirect("/exams");
    }
    public function edit(string $id): void {
        Auth::requireAdmin();
        $exam=$this->model->findWithDetails((int)$id);
        if (!$exam) { Session::flash("error","Exam not found."); $this->redirect("/exams"); }
        $classes=(new SchoolClass())->currentYearClasses();
        $subjects=(new Subject())->all("subject_name");
        $this->view("exams/edit",["pageTitle"=>"Edit Exam","exam"=>$exam,"classes"=>$classes,"subjects"=>$subjects]);
    }
    public function update(string $id): void {
        Auth::requireAdmin(); Helpers::verifyCsrf();
        $d=["exam_name"=>$this->post("exam_name"),"exam_type"=>$this->post("exam_type"),"class_id"=>(int)$this->post("class_id"),"subject_id"=>(int)$this->post("subject_id"),"exam_date"=>$this->post("exam_date"),"start_time"=>$this->post("start_time"),"duration"=>(int)$this->post("duration"),"total_marks"=>(int)$this->post("total_marks"),"pass_marks"=>(int)$this->post("pass_marks")];
        $errors=$this->validate($d,["exam_name"=>"required","class_id"=>"required|numeric","subject_id"=>"required|numeric","exam_date"=>"required"]);
        if (!empty($errors)) { Session::flash("error","Please fix the errors."); $this->redirect("/exams/edit/{$id}"); }
        $this->model->update((int)$id,$d); Session::flash("success","Exam updated."); $this->redirect("/exams");
    }
    public function delete(string $id): void {
        Auth::requireAdmin(); Helpers::verifyCsrf();
        $this->db->execute("DELETE FROM results WHERE exam_id=?",[(int)$id]);
        $this->model->delete((int)$id); Session::flash("success","Exam deleted."); $this->redirect("/exams");
    }
}