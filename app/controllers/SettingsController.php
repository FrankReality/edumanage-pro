<?php
class SettingsController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        Auth::requireLogin();
    }

    public function index(): void
    {
        $schoolId = Auth::schoolId() ?? Tenant::id();
        $school   = $schoolId ? $this->db->selectOne('SELECT * FROM schools WHERE id=?', [$schoolId]) : null;
        $years    = $schoolId ? $this->db->select('SELECT * FROM academic_years WHERE school_id=? ORDER BY year_label DESC', [$schoolId]) : [];
        $currentYear = $schoolId ? $this->db->selectOne(
            'SELECT * FROM academic_years WHERE school_id=? AND is_current=1 LIMIT 1', [$schoolId]
        ) : null;

        $this->view('settings/index', [
            'pageTitle'   => 'Settings',
            'school'      => $school,
            'years'       => $years,
            'currentYear' => $currentYear,
            'activeTab'   => $_GET['tab'] ?? 'profile',
        ]);
    }

    public function updateProfile(): void
    {
        Auth::requireAdmin();
        Helpers::verifyCsrf();

        $schoolId = Auth::schoolId() ?? Tenant::id();
        if (!$schoolId) {
            Session::flash('error', 'No school context.');
            $this->redirect('/settings');
            return;
        }

        $name    = trim($this->post('name'));
        $email   = trim($this->post('email'));
        $phone   = trim($this->post('phone'));
        $address = trim($this->post('address'));

        if (!$name || !$email) {
            Session::flash('error', 'Name and email are required.');
            $this->redirect('/settings?tab=profile');
            return;
        }

        $this->db->execute(
            'UPDATE schools SET name=?, email=?, phone=?, address=? WHERE id=?',
            [$name, $email, $phone ?: null, $address ?: null, $schoolId]
        );

        // Keep session school name in sync
        Session::set('school_name', $name);

        Session::flash('success', 'School profile updated successfully.');
        $this->redirect('/settings?tab=profile');
    }

    public function setAcademicYear(): void
    {
        Auth::requireAdmin();
        Helpers::verifyCsrf();

        $schoolId = Auth::schoolId() ?? Tenant::id();
        $yearId   = (int)($_POST['year_id'] ?? 0);

        if ($yearId && $schoolId) {
            $this->db->execute('UPDATE academic_years SET is_current=0 WHERE school_id=?', [$schoolId]);
            $this->db->execute('UPDATE academic_years SET is_current=1 WHERE id=? AND school_id=?', [$yearId, $schoolId]);
        }

        Session::flash('success', 'Active academic year updated.');
        $this->redirect('/settings?tab=academic');
    }

    public function createYear(): void
    {
        Auth::requireAdmin();
        Helpers::verifyCsrf();

        $schoolId = Auth::schoolId() ?? Tenant::id();
        if (!$schoolId) { $this->redirect('/settings'); return; }

        $label     = trim($this->post('year_label'));
        $startDate = $this->post('start_date');
        $endDate   = $this->post('end_date');

        if (!$label || !$startDate || !$endDate) {
            Session::flash('error', 'All fields are required.');
            $this->redirect('/settings?tab=academic');
            return;
        }

        $this->db->insert(
            'INSERT INTO academic_years (school_id, year_label, start_date, end_date, is_current) VALUES (?,?,?,?,0)',
            [$schoolId, $label, $startDate, $endDate]
        );

        Session::flash('success', "Academic year '{$label}' created.");
        $this->redirect('/settings?tab=academic');
    }

    public function uploadLogo(): void
    {
        Auth::requireAdmin();
        Helpers::verifyCsrf();

        $schoolId = Auth::schoolId() ?? Tenant::id();
        if (!$schoolId) {
            Session::flash('error', 'No school context.');
            $this->redirect('/settings?tab=profile');
            return;
        }

        if (empty($_FILES['logo']['name'])) {
            Session::flash('error', 'No file selected.');
            $this->redirect('/settings?tab=profile');
            return;
        }

        $logo = Helpers::uploadImage($_FILES['logo'], 'logos');
        if (!$logo) {
            Session::flash('error', 'Logo upload failed. Use JPG or PNG under 2 MB.');
            $this->redirect('/settings?tab=profile');
            return;
        }

        // Delete old logo
        $old = $this->db->selectOne('SELECT logo FROM schools WHERE id=?', [$schoolId]);
        if ($old && $old->logo) {
            @unlink(PUBLIC_PATH . '/' . $old->logo);
        }

        $this->db->execute('UPDATE schools SET logo=? WHERE id=?', [$logo, $schoolId]);
        Session::set('school_logo', $logo);
        Session::flash('success', 'School logo updated.');
        $this->redirect('/settings?tab=profile');
    }

    public function changePassword(): void
    {
        Helpers::verifyCsrf();

        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $user = $this->db->selectOne('SELECT * FROM users WHERE id=?', [Auth::id()]);
        if (!$user || !Auth::verifyPassword($current, $user->password_hash)) {
            Session::flash('error', 'Current password is incorrect.');
            $this->redirect('/settings?tab=security');
            return;
        }
        if (strlen($new) < 8) {
            Session::flash('error', 'New password must be at least 8 characters.');
            $this->redirect('/settings?tab=security');
            return;
        }
        if ($new !== $confirm) {
            Session::flash('error', 'Passwords do not match.');
            $this->redirect('/settings?tab=security');
            return;
        }

        $hash = Auth::hashPassword($new);
        $this->db->execute('UPDATE users SET password_hash=? WHERE id=?', [$hash, Auth::id()]);
        Session::flash('success', 'Password updated successfully.');
        $this->redirect('/settings?tab=security');
    }
}
