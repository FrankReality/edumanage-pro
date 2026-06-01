<?php
class SubjectController extends Controller {
    private Subject $model;
    public function __construct() { parent::__construct(); $this->model=new Subject(); }

    public function index(): void {
        Auth::requireAdmin();
        $this->view("subjects/index",["pageTitle"=>"Subjects","subjects"=>$this->model->allWithCount()]);
    }
    public function create(): void {
        Auth::requireAdmin();
        $this->view("subjects/create",["pageTitle"=>"Add Subject"]);
    }
    public function store(): void {
        Auth::requireAdmin(); Helpers::verifyCsrf();
        $d=["subject_name"=>$this->post("subject_name"),"subject_code"=>strtoupper($this->post("subject_code")),"description"=>$this->post("description"),"credit_hours"=>(int)$this->post("credit_hours")];
        $errors=$this->validate($d,["subject_name"=>"required","subject_code"=>"required"]);
        if ($this->model->exists("subject_code",$d["subject_code"])) $errors["subject_code"]="Subject code already exists.";
        if (!empty($errors)) { Session::flash("error","Please fix the errors."); Session::set("form_errors",$errors); $this->redirect("/subjects/create"); }
        $this->model->create($d); Session::flash("success","Subject added."); $this->redirect("/subjects");
    }
    public function edit(string $id): void {
        Auth::requireAdmin();
        $subject=$this->model->find((int)$id);
        if (!$subject) { Session::flash("error","Subject not found."); $this->redirect("/subjects"); }
        $this->view("subjects/edit",["pageTitle"=>"Edit Subject","subject"=>$subject]);
    }
    public function update(string $id): void {
        Auth::requireAdmin(); Helpers::verifyCsrf();
        $d=["subject_name"=>$this->post("subject_name"),"subject_code"=>strtoupper($this->post("subject_code")),"description"=>$this->post("description"),"credit_hours"=>(int)$this->post("credit_hours")];
        $errors=$this->validate($d,["subject_name"=>"required","subject_code"=>"required"]);
        if ($this->model->exists("subject_code",$d["subject_code"],(int)$id)) $errors["subject_code"]="Subject code already exists.";
        if (!empty($errors)) { Session::flash("error","Please fix the errors."); $this->redirect("/subjects/edit/{$id}"); }
        $this->model->update((int)$id,$d); Session::flash("success","Subject updated."); $this->redirect("/subjects");
    }
    public function delete(string $id): void {
        Auth::requireAdmin(); Helpers::verifyCsrf();
        $this->model->delete((int)$id); Session::flash("success","Subject deleted."); $this->redirect("/subjects");
    }
}