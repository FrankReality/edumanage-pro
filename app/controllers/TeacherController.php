<?php
class TeacherController extends Controller {
    private Teacher $model;
    private User $userModel;
    public function __construct() { parent::__construct(); $this->model=new Teacher(); $this->userModel=new User(); }

    public function index(): void {
        Auth::requireAdmin();
        $page=(int)($_GET["page"]??1); $search=trim($_GET["search"]??"");
        $data=$this->model->listPaginated($page,$search);
        $this->view("teachers/index",["pageTitle"=>"Teachers","teachers"=>$data["data"],"pagination"=>$data,"search"=>$search]);
    }

    public function create(): void {
        Auth::requireAdmin();
        $this->view("teachers/create",["pageTitle"=>"Add Teacher"]);
    }

    public function store(): void {
        Auth::requireAdmin(); Helpers::verifyCsrf();
        $d=["full_name"=>$this->post("full_name"),"username"=>$this->post("username"),"email"=>$this->post("email"),"phone"=>$this->post("phone"),"qualification"=>$this->post("qualification"),"specialization"=>$this->post("specialization"),"join_date"=>$this->post("join_date")?:date("Y-m-d"),"password"=>$_POST["password"]??""
        ];
        $errors=$this->validate($d,["full_name"=>"required|min:2","username"=>"required|min:3","email"=>"required|email"]);
        if (strlen($d["password"])<6) $errors["password"]="Password must be at least 6 characters.";
        if ($this->userModel->exists("username",$d["username"])) $errors["username"]="Username already taken.";
        if ($this->userModel->exists("email",$d["email"])) $errors["email"]="Email already registered.";
        if (!empty($errors)) { Session::flash("error","Please fix the errors below."); Session::set("form_errors",$errors); Session::flashOld($d); $this->redirect("/teachers/create"); }
        $this->db->beginTransaction();
        try {
            $userId=$this->userModel->create(["username"=>$d["username"],"email"=>$d["email"],"password_hash"=>Auth::hashPassword($d["password"]),"role"=>"teacher","full_name"=>$d["full_name"],"phone"=>$d["phone"],"status"=>"active"]);
            $empId=Helpers::generateTeacherId();
            $this->model->create(["user_id"=>$userId,"employee_id"=>$empId,"qualification"=>$d["qualification"],"specialization"=>$d["specialization"],"join_date"=>$d["join_date"]]);
            $this->db->commit();
            Session::flash("success","Teacher {$d["full_name"]} added. ID: {$empId}"); $this->redirect("/teachers");
        } catch (\Exception $e) { $this->db->rollback(); Session::flash("error","Failed: ".$e->getMessage()); $this->redirect("/teachers/create"); }
    }

    public function show(string $id): void {
        Auth::requireAdmin();
        $teacher=$this->model->findWithDetails((int)$id);
        if (!$teacher) { Session::flash("error","Teacher not found."); $this->redirect("/teachers"); }
        $subjects=$this->model->getSubjects((int)$id);
        $this->view("teachers/show",["pageTitle"=>$teacher->full_name,"teacher"=>$teacher,"subjects"=>$subjects]);
    }

    public function edit(string $id): void {
        Auth::requireAdmin();
        $teacher=$this->model->findWithDetails((int)$id);
        if (!$teacher) { Session::flash("error","Teacher not found."); $this->redirect("/teachers"); }
        $this->view("teachers/edit",["pageTitle"=>"Edit Teacher","teacher"=>$teacher]);
    }

    public function update(string $id): void {
        Auth::requireAdmin(); Helpers::verifyCsrf();
        $teacher=$this->model->find((int)$id);
        if (!$teacher) { Session::flash("error","Teacher not found."); $this->redirect("/teachers"); }
        $d=["full_name"=>$this->post("full_name"),"phone"=>$this->post("phone"),"qualification"=>$this->post("qualification"),"specialization"=>$this->post("specialization"),"join_date"=>$this->post("join_date"),"status"=>$this->post("status")];
        $errors=$this->validate($d,["full_name"=>"required|min:2"]);
        if (!empty($errors)) { Session::flash("error","Please fix the errors."); $this->redirect("/teachers/edit/{$id}"); }
        $this->userModel->update($teacher->user_id,["full_name"=>$d["full_name"],"phone"=>$d["phone"],"status"=>$d["status"]]);
        $this->model->update((int)$id,["qualification"=>$d["qualification"],"specialization"=>$d["specialization"],"join_date"=>$d["join_date"]]);
        Session::flash("success","Teacher updated."); $this->redirect("/teachers/show/{$id}");
    }

    public function delete(string $id): void {
        Auth::requireAdmin(); Helpers::verifyCsrf();
        $teacher=$this->model->find((int)$id);
        if (!$teacher) { Session::flash("error","Teacher not found."); $this->redirect("/teachers"); }
        $this->userModel->delete($teacher->user_id);
        Session::flash("success","Teacher deleted."); $this->redirect("/teachers");
    }
}