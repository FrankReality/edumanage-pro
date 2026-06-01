<?php
// ============================================================
// app/controllers/AuthController.php
// Handles login, logout, registration, password change
// ============================================================

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
    }

    // ── GET /auth/login ───────────────────────────────────────
    public function loginForm(): void
    {
        // Already logged in? redirect to their dashboard
        if (Auth::check()) {
            $this->redirect(Auth::dashboardUrl());
        }
        $this->view('auth/login', [], 'auth_layout');
    }

    // ── POST /auth/login ──────────────────────────────────────
    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect(Auth::dashboardUrl());
        }

        // CSRF check
        Helpers::verifyCsrf();

        $credential = $this->post('credential');
        $password   = $_POST['password'] ?? '';   // raw for password_verify

        // Basic required validation
        if (empty($credential) || empty($password)) {
            Session::flash('error', 'Please enter your username/email and password.');
            Session::flashOld(['credential' => $credential]);
            $this->redirect('/auth/login');
        }

        // Fetch user
        $user = $this->userModel->findByCredential($credential);

        if (!$user) {
            Session::flash('error', 'Invalid credentials. Please try again.');
            Session::flashOld(['credential' => $credential]);
            $this->redirect('/auth/login');
        }

        // Verify password
        if (!Auth::verifyPassword($password, $user->password_hash)) {
            Session::flash('error', 'Invalid credentials. Please try again.');
            Session::flashOld(['credential' => $credential]);
            $this->redirect('/auth/login');
        }

        // Check account status
        if ($user->status !== 'active') {
            Session::flash('error', 'Your account has been ' . $user->status . '. Please contact the administrator.');
            $this->redirect('/auth/login');
        }

        // Rehash if needed (upgrade from lower cost)
        if (Auth::needsRehash($user->password_hash)) {
            $newHash = Auth::hashPassword($password);
            $this->userModel->updatePassword($user->id, $newHash);
        }

        // Log in
        Auth::login($user);
        Session::flash('success', 'Welcome back, ' . $user->full_name . '!');
        $this->redirect(Auth::dashboardUrl());
    }

    // ── GET /auth/logout ──────────────────────────────────────
    public function logout(): void
    {
        Auth::logout();
        Session::flash('success', 'You have been logged out successfully.');
        $this->redirect('/auth/login');
    }

    // ── GET /auth/register ────────────────────────────────────
    // Registration is admin-controlled in production.
    // This form is available for initial setup or self-registration (admin only).
    public function registerForm(): void
    {
        // Only admin or unauthenticated (first-time setup) can access
        if (Auth::check() && !Auth::hasRole('admin')) {
            $this->redirect(Auth::dashboardUrl());
        }

        $classes = $this->db->select(
            "SELECT c.*, ay.year_label FROM classes c
             JOIN academic_years ay ON c.academic_year_id = ay.id
             WHERE ay.is_current = 1 ORDER BY c.class_name ASC"
        );

        $this->view('auth/register', ['classes' => $classes], 'auth_layout');
    }

    // ── POST /auth/register ───────────────────────────────────
    public function register(): void
    {
        if (Auth::check() && !Auth::hasRole('admin')) {
            $this->redirect(Auth::dashboardUrl());
        }

        Helpers::verifyCsrf();

        $data = [
            'full_name' => $this->post('full_name'),
            'username'  => $this->post('username'),
            'email'     => $this->post('email'),
            'phone'     => $this->post('phone'),
            'role'      => $this->post('role'),
            'password'  => $_POST['password']         ?? '',
            'confirm'   => $_POST['password_confirm'] ?? '',
        ];

        // Validation
        $errors = $this->validate($data, [
            'full_name' => 'required|min:2|max:100',
            'username'  => 'required|min:3|max:50',
            'email'     => 'required|email',
            'role'      => 'required',
        ]);

        if (strlen($data['password']) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }
        if ($data['password'] !== $data['confirm']) {
            $errors['confirm'] = 'Passwords do not match.';
        }
        if (!in_array($data['role'], ['admin','teacher','student','parent'])) {
            $errors['role'] = 'Please select a valid role.';
        }

        // Uniqueness checks
        if (empty($errors['username']) && $this->userModel->exists('username', $data['username'])) {
            $errors['username'] = 'This username is already taken.';
        }
        if (empty($errors['email']) && $this->userModel->exists('email', $data['email'])) {
            $errors['email'] = 'This email is already registered.';
        }

        if (!empty($errors)) {
            Session::flash('error', 'Please fix the errors below.');
            Session::set('form_errors', $errors);
            Session::flashOld($data);
            $this->redirect('/auth/register');
        }

        // Create user account
        $this->db->beginTransaction();
        try {
            $userId = $this->userModel->create([
                'username'      => $data['username'],
                'email'         => $data['email'],
                'password_hash' => Auth::hashPassword($data['password']),
                'role'          => $data['role'],
                'full_name'     => $data['full_name'],
                'phone'         => $data['phone'],
                'status'        => 'active',
            ]);

            // Create role-specific profile record
            $this->createRoleProfile($userId, $data);

            $this->db->commit();

            if (Auth::hasRole('admin')) {
                Session::flash('success', "Account created successfully for {$data['full_name']}.");
                $this->redirect('/dashboard/admin');
            } else {
                Session::flash('success', 'Account created! Please log in.');
                $this->redirect('/auth/login');
            }

        } catch (\Exception $e) {
            $this->db->rollback();
            Session::flash('error', 'Registration failed. Please try again.');
            $this->redirect('/auth/register');
        }
    }

    // ── GET /auth/change-password ─────────────────────────────
    public function changePasswordForm(): void
    {
        Auth::requireLogin();
        $this->view('auth/change_password');
    }

    // ── POST /auth/change-password ────────────────────────────
    public function changePassword(): void
    {
        Auth::requireLogin();
        Helpers::verifyCsrf();

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword     = $_POST['new_password']     ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Fetch current user
        $user = $this->userModel->find(Auth::id());

        if (!$user) {
            Session::flash('error', 'User not found.');
            $this->redirect('/auth/change-password');
        }

        // Verify current password
        if (!Auth::verifyPassword($currentPassword, $user->password_hash)) {
            Session::flash('error', 'Current password is incorrect.');
            $this->redirect('/auth/change-password');
        }

        if (strlen($newPassword) < 8) {
            Session::flash('error', 'New password must be at least 8 characters.');
            $this->redirect('/auth/change-password');
        }

        if ($newPassword !== $confirmPassword) {
            Session::flash('error', 'New passwords do not match.');
            $this->redirect('/auth/change-password');
        }

        if ($currentPassword === $newPassword) {
            Session::flash('error', 'New password must be different from your current password.');
            $this->redirect('/auth/change-password');
        }

        // Update
        $this->userModel->updatePassword(Auth::id(), Auth::hashPassword($newPassword));
        Session::flash('success', 'Password changed successfully.');
        $this->redirect(Auth::dashboardUrl());
    }

    // ── Create role-specific profile after user creation ──────
    private function createRoleProfile(int $userId, array $data): void
    {
        $sid = Auth::schoolId();

        switch ($data['role']) {
            case 'teacher':
                $this->db->insert(
                    "INSERT INTO `teachers` (`school_id`, `user_id`, `employee_id`, `join_date`) VALUES (?, ?, ?, ?)",
                    [$sid, $userId, Helpers::generateTeacherId(), date('Y-m-d')]
                );
                break;

            case 'student':
                $classId = (int)($_POST['class_id'] ?? 0);
                if ($classId < 1) break;
                $this->db->insert(
                    "INSERT INTO `students` (`school_id`, `user_id`, `student_id`, `class_id`, `admission_date`) VALUES (?, ?, ?, ?, ?)",
                    [$sid, $userId, Helpers::generateStudentId(), $classId, date('Y-m-d')]
                );
                break;

            case 'parent':
                $this->db->insert(
                    "INSERT INTO `parents` (`school_id`, `user_id`) VALUES (?, ?)",
                    [$sid, $userId]
                );
                break;
        }
    }
}
