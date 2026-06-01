<?php
class ClassController extends Controller {
    private SchoolClass $model;
    public function __construct() { parent::__construct(); $this->model=new SchoolClass(); }

    public function index(): void {
        Auth::requireAdmin();
        $this->view("classes/index",["pageTitle"=>"Classes","classes"=>$this->model->allWithDetails()]);
    }
    public function create(): void {
        Auth::requireAdmin();
        $this->view("classes/create",["pageTitle"=>"Add Class","years"=>$this->model->getAcademicYears()]);
    }
    public function store(): void {
        Auth::requireAdmin(); Helpers::verifyCsrf();
        $d=["class_name"=>$this->post("class_name"),"section"=>$this->post("section"),"academic_year_id"=>(int)$this->post("academic_year_id"),"capacity"=>(int)$this->post("capacity")];
        $errors=$this->validate($d,["class_name"=>"required","academic_year_id"=>"required|numeric"]);
        if (!empty($errors)) { Session::flash("error","Please fix the errors."); Session::set("form_errors",$errors); $this->redirect("/classes/create"); }
        $this->model->create($d); Session::flash("success","Class added."); $this->redirect("/classes");
    }
    public function edit(string $id): void {
        Auth::requireAdmin();
        $class=$this->model->findWithYear((int)$id);
        if (!$class) { Session::flash("error","Class not found."); $this->redirect("/classes"); }
        $this->view("classes/edit",["pageTitle"=>"Edit Class","class"=>$class,"years"=>$this->model->getAcademicYears()]);
    }
    public function update(string $id): void {
        Auth::requireAdmin(); Helpers::verifyCsrf();
        $d=["class_name"=>$this->post("class_name"),"section"=>$this->post("section"),"academic_year_id"=>(int)$this->post("academic_year_id"),"capacity"=>(int)$this->post("capacity")];
        $errors=$this->validate($d,["class_name"=>"required","academic_year_id"=>"required|numeric"]);
        if (!empty($errors)) { Session::flash("error","Please fix the errors."); $this->redirect("/classes/edit/{$id}"); }
        $this->model->update((int)$id,$d); Session::flash("success","Class updated."); $this->redirect("/classes");
    }
    public function delete(string $id): void {
        Auth::requireAdmin(); Helpers::verifyCsrf();
        $count=$this->db->count("students","class_id=?",[(int)$id]);
        if ($count>0) { Session::flash("error","Cannot delete: {$count} students are in this class."); $this->redirect("/classes"); }
        $this->model->delete((int)$id); Session::flash("success","Class deleted."); $this->redirect("/classes");
    }
}