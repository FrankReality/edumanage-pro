<?php
class StudentController extends Controller {
    private Student $model;
    private User    $userModel;

    public function __construct() {
        parent::__construct();
        $this->model     = new Student();
        $this->userModel = new User();
    }

    public function index(): void {
        Auth::requireAdmin();
        $page    = (int)($_GET['page'] ?? 1);
        $search  = trim($_GET['search'] ?? '');
        $classId = (int)($_GET['class_id'] ?? 0);
        $classes = (new SchoolClass())->currentYearClasses();
        $data    = $this->model->listPaginated($page, $search, $classId);
        $this->view('students/index', ['pageTitle' => 'Students', 'students' => $data['data'], 'pagination' => $data, 'search' => $search, 'classId' => $classId, 'classes' => $classes]);
    }

    public function create(): void {
        Auth::requireAdmin();
        $classes = (new SchoolClass())->currentYearClasses();
        $this->view('students/create', ['pageTitle' => 'Add Student', 'classes' => $classes]);
    }

    public function store(): void {
        Auth::requireAdmin(); Helpers::verifyCsrf();
        $d = [
            'full_name'     => $this->post('full_name'),
            'username'      => $this->post('username'),
            'email'         => $this->post('email'),
            'phone'         => $this->post('phone'),
            'class_id'      => (int)$this->post('class_id'),
            'date_of_birth' => $this->post('date_of_birth'),
            'gender'        => $this->post('gender'),
            'address'       => $this->post('address'),
            'guardian_name' => $this->post('guardian_name'),
            'guardian_phone'=> $this->post('guardian_phone'),
            'admission_date'=> $this->post('admission_date') ?: date('Y-m-d'),
            'password'      => $_POST['password'] ?? '',
        ];
        $errors = $this->validate($d, ['full_name' => 'required|min:2', 'username' => 'required|min:3', 'email' => 'required|email', 'class_id' => 'required|numeric']);
        if (strlen($d['password']) < 6)                        $errors['password'] = 'Password must be at least 6 characters.';
        if ($this->userModel->exists('username', $d['username'])) $errors['username'] = 'Username already taken.';
        if ($this->userModel->exists('email',    $d['email']))    $errors['email']    = 'Email already registered.';
        if (!empty($errors)) { Session::flash('error', 'Please fix the errors below.'); Session::set('form_errors', $errors); Session::flashOld($d); $this->redirect('/students/create'); }

        // Handle photo upload
        $photo = null;
        if (!empty($_FILES['photo']['name'])) {
            $photo = Helpers::uploadImage($_FILES['photo'], 'students');
            if (!$photo) { Session::flash('error', 'Photo upload failed. Check file type/size.'); Session::flashOld($d); $this->redirect('/students/create'); return; }
        }

        $this->db->beginTransaction();
        try {
            $userId    = $this->userModel->create(['username' => $d['username'], 'email' => $d['email'], 'password_hash' => Auth::hashPassword($d['password']), 'role' => 'student', 'full_name' => $d['full_name'], 'phone' => $d['phone'], 'address' => $d['address'], 'status' => 'active']);
            $studentId = Helpers::generateStudentId();
            $this->model->create(['user_id' => $userId, 'student_id' => $studentId, 'class_id' => $d['class_id'], 'date_of_birth' => $d['date_of_birth'] ?: null, 'gender' => $d['gender'], 'admission_date' => $d['admission_date'], 'photo' => $photo]);
            $this->db->commit();
            Session::flash('success', "Student {$d['full_name']} added. ID: {$studentId}");
            $this->redirect('/students');
        } catch (\Exception $e) {
            $this->db->rollback();
            Session::flash('error', 'Failed to add student: ' . $e->getMessage());
            $this->redirect('/students/create');
        }
    }

    public function show(string $id): void {
        Auth::requireAdmin();
        $student = $this->model->findWithDetails((int)$id);
        if (!$student) { Session::flash('error', 'Student not found.'); $this->redirect('/students'); }
        $attModel   = new Attendance();
        $attSummary = $attModel->getStudentSummary((int)$id);
        $recentAtt  = $attModel->getRecentByStudent((int)$id, 15);
        $results    = (new Result())->getStudentResults((int)$id);
        $fees       = (new Fee())->getStudentFees((int)$id);
        $this->view('students/show', ['pageTitle' => $student->full_name, 'student' => $student, 'attSummary' => $attSummary, 'recentAtt' => $recentAtt, 'results' => $results, 'fees' => $fees]);
    }

    public function edit(string $id): void {
        Auth::requireAdmin();
        $student = $this->model->findWithDetails((int)$id);
        if (!$student) { Session::flash('error', 'Student not found.'); $this->redirect('/students'); }
        $classes = (new SchoolClass())->currentYearClasses();
        $this->view('students/edit', ['pageTitle' => 'Edit Student', 'student' => $student, 'classes' => $classes]);
    }

    public function update(string $id): void {
        Auth::requireAdmin(); Helpers::verifyCsrf();
        $student = $this->model->findWithDetails((int)$id);
        if (!$student) { Session::flash('error', 'Student not found.'); $this->redirect('/students'); }

        $d = ['full_name' => $this->post('full_name'), 'phone' => $this->post('phone'), 'class_id' => (int)$this->post('class_id'), 'date_of_birth' => $this->post('date_of_birth'), 'gender' => $this->post('gender'), 'address' => $this->post('address'), 'guardian_name' => $this->post('guardian_name'), 'guardian_phone' => $this->post('guardian_phone'), 'admission_date' => $this->post('admission_date'), 'status' => $this->post('status')];
        $errors = $this->validate($d, ['full_name' => 'required|min:2', 'class_id' => 'required|numeric']);
        if (!empty($errors)) { Session::flash('error', 'Please fix the errors.'); Session::set('form_errors', $errors); $this->redirect("/students/edit/{$id}"); }

        // Handle photo upload
        $photo = $student->photo ?? null;
        if (!empty($_FILES['photo']['name'])) {
            $newPhoto = Helpers::uploadImage($_FILES['photo'], 'students');
            if ($newPhoto) {
                // Delete old photo
                if ($photo) @unlink(PUBLIC_PATH . '/' . $photo);
                $photo = $newPhoto;
            }
        }

        $this->userModel->update($student->user_id, ['full_name' => $d['full_name'], 'phone' => $d['phone'], 'address' => $d['address'], 'status' => $d['status']]);
        $this->model->update((int)$id, ['class_id' => $d['class_id'], 'date_of_birth' => $d['date_of_birth'] ?: null, 'gender' => $d['gender'], 'admission_date' => $d['admission_date'] ?: null, 'photo' => $photo]);
        Session::flash('success', 'Student updated successfully.');
        $this->redirect("/students/show/{$id}");
    }

    public function delete(string $id): void {
        Auth::requireAdmin(); Helpers::verifyCsrf();
        $student = $this->model->find((int)$id);
        if (!$student) { Session::flash('error', 'Student not found.'); $this->redirect('/students'); }
        if ($student->photo) @unlink(PUBLIC_PATH . '/' . $student->photo);
        $this->userModel->delete($student->user_id);
        Session::flash('success', 'Student deleted.');
        $this->redirect('/students');
    }

    public function search(): void {
        Auth::requireAdmin();
        $this->index();
    }

    // ── ID Card ────────────────────────────────────────────────

    public function idCard(string $id): void {
        Auth::requireLogin();
        $student = $this->model->findWithDetails((int)$id);
        if (!$student) { Session::flash('error', 'Student not found.'); $this->redirect('/students'); }
        $schoolId = Auth::schoolId() ?? Tenant::id();
        $school   = $schoolId ? $this->db->selectOne('SELECT * FROM schools WHERE id=?', [$schoolId]) : null;
        $year     = $this->db->selectOne('SELECT * FROM academic_years WHERE school_id=? AND is_current=1 LIMIT 1', [$schoolId ?? 0]);
        $this->view('students/id_card', ['pageTitle' => 'ID Card — ' . $student->full_name, 'student' => $student, 'school' => $school, 'year' => $year], 'none');
    }

    // ── Bulk Import ────────────────────────────────────────────

    public function importForm(): void {
        Auth::requireAdmin();
        $classes = (new SchoolClass())->currentYearClasses();
        $this->view('students/import', ['pageTitle' => 'Import Students', 'classes' => $classes]);
    }

    public function downloadTemplate(): void {
        Auth::requireAdmin();
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="student_import_template.csv"');
        $fh = fopen('php://output', 'w');
        fputcsv($fh, ['full_name', 'email', 'phone', 'class_name', 'gender', 'date_of_birth', 'parent_name', 'parent_phone', 'parent_email']);
        fputcsv($fh, ['John Doe',  'john.doe@example.com', '0551234567', 'Grade 1 A', 'male', '2012-05-20', 'Mr Doe', '0241234567', 'mr.doe@example.com']);
        fputcsv($fh, ['Jane Smith','jane.smith@example.com','0557654321','Grade 1 B', 'female','2013-09-10','Mrs Smith','0247654321','']);
        fclose($fh);
        exit;
    }

    public function import(): void {
        Auth::requireAdmin(); Helpers::verifyCsrf();

        if (empty($_FILES['import_file']['name'])) {
            Session::flash('error', 'No file selected.');
            $this->redirect('/students/import');
            return;
        }

        $file    = $_FILES['import_file'];
        $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['csv', 'xlsx'];

        if (!in_array($ext, $allowed)) {
            Session::flash('error', 'Only .csv and .xlsx files are allowed.');
            $this->redirect('/students/import');
            return;
        }

        // Move to temp location
        $tmpPath = sys_get_temp_dir() . '/import_' . uniqid() . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $tmpPath)) {
            Session::flash('error', 'Failed to read uploaded file.');
            $this->redirect('/students/import');
            return;
        }

        try {
            $rows = SpreadsheetReader::readFile($tmpPath);
        } catch (\Exception $e) {
            @unlink($tmpPath);
            Session::flash('error', 'Could not parse file: ' . $e->getMessage());
            $this->redirect('/students/import');
            return;
        }
        @unlink($tmpPath);

        if (count($rows) < 2) {
            Session::flash('error', 'File is empty or contains only headers.');
            $this->redirect('/students/import');
            return;
        }

        // Map header names to column indices (case-insensitive)
        $headers = array_map(fn($h) => strtolower(trim($h)), $rows[0]);
        $col = [];
        $required = ['full_name', 'email', 'class_name'];
        foreach (array_merge($required, ['phone', 'gender', 'date_of_birth', 'parent_name', 'parent_phone', 'parent_email']) as $f) {
            $idx = array_search($f, $headers);
            if ($idx !== false) $col[$f] = $idx;
        }

        $missing = array_filter($required, fn($f) => !isset($col[$f]));
        if (!empty($missing)) {
            Session::flash('error', 'Missing required columns: ' . implode(', ', $missing) . '. Download the template to see the correct format.');
            $this->redirect('/students/import');
            return;
        }

        // Pre-load classes for lookup
        $classes   = (new SchoolClass())->currentYearClasses();
        $classMap  = [];
        foreach ($classes as $cls) {
            $key = strtolower(trim($cls->class_name . ' ' . $cls->section));
            $classMap[$key] = $cls->id;
            $classMap[strtolower(trim($cls->class_name))] = $cls->id;
        }

        $defaultPassword = 'EduManage@1';
        $imported = 0;
        $skipped  = [];

        foreach (array_slice($rows, 1) as $rowNum => $row) {
            $line      = $rowNum + 2; // 1-indexed, +1 for header row
            $fullName  = trim($row[$col['full_name']] ?? '');
            $email     = trim($row[$col['email']] ?? '');
            $className = strtolower(trim($row[$col['class_name']] ?? ''));

            if (!$fullName || !$email || !$className) {
                $skipped[] = "Row {$line}: missing required field (name/email/class).";
                continue;
            }
            if (!Helpers::isValidEmail($email)) {
                $skipped[] = "Row {$line}: invalid email '{$email}'.";
                continue;
            }
            if ($this->userModel->existsGlobal('email', $email)) {
                $skipped[] = "Row {$line}: email '{$email}' already registered.";
                continue;
            }

            $classId = $classMap[$className] ?? null;
            if (!$classId) {
                $skipped[] = "Row {$line}: class '{$row[$col['class_name']]}' not found. Check spelling.";
                continue;
            }

            // Generate unique username
            $base     = strtolower(preg_replace('/[^a-z0-9]/i', '.', explode(' ', $fullName)[0]));
            $username = $base;
            $suffix   = 1;
            while ($this->userModel->existsGlobal('username', $username)) {
                $username = $base . $suffix++;
            }

            $phone       = trim($row[$col['phone'] ?? -1] ?? '');
            $gender      = strtolower(trim($row[$col['gender'] ?? -1] ?? ''));
            $dob         = trim($row[$col['date_of_birth'] ?? -1] ?? '');
            $parentName  = trim($row[$col['parent_name'] ?? -1] ?? '');
            $parentPhone = trim($row[$col['parent_phone'] ?? -1] ?? '');
            $parentEmail = trim($row[$col['parent_email'] ?? -1] ?? '');

            $this->db->beginTransaction();
            try {
                $userId    = $this->userModel->create(['username' => $username, 'email' => $email, 'password_hash' => Auth::hashPassword($defaultPassword), 'role' => 'student', 'full_name' => $fullName, 'phone' => $phone ?: null, 'status' => 'active']);
                $studentId = Helpers::generateStudentId();
                $sId       = $this->model->create(['user_id' => $userId, 'student_id' => $studentId, 'class_id' => $classId, 'date_of_birth' => $dob ?: null, 'gender' => in_array($gender, ['male','female']) ? $gender : null, 'admission_date' => date('Y-m-d')]);

                // Create parent if info provided
                if ($parentName && ($parentPhone || $parentEmail)) {
                    $pEmail = $parentEmail ?: 'parent.' . $username . '@school.local';
                    if (!$this->userModel->existsGlobal('email', $pEmail)) {
                        $pBase     = 'parent.' . $username;
                        $pUsername = $pBase;
                        $ps        = 1;
                        while ($this->userModel->existsGlobal('username', $pUsername)) $pUsername = $pBase . $ps++;

                        $pUserId = $this->userModel->create(['username' => $pUsername, 'email' => $pEmail, 'password_hash' => Auth::hashPassword($defaultPassword), 'role' => 'parent', 'full_name' => $parentName, 'phone' => $parentPhone ?: null, 'status' => 'active']);
                        $pId     = $this->db->insert('INSERT INTO parents (school_id, user_id) VALUES (?,?)', [Auth::schoolId(), $pUserId]);
                        $this->model->update($sId, ['parent_id' => $pId]);
                    }
                }

                $this->db->commit();
                $imported++;
            } catch (\Exception $e) {
                $this->db->rollback();
                $skipped[] = "Row {$line}: DB error — " . $e->getMessage();
            }
        }

        $msg = "{$imported} student(s) imported successfully. Default password: <code>{$defaultPassword}</code>";
        if (!empty($skipped)) {
            Session::set('import_skipped', $skipped);
            $msg .= ' — ' . count($skipped) . ' row(s) skipped (see details below).';
        }
        Session::flash('success', $msg);
        $this->redirect('/students/import');
    }
}
