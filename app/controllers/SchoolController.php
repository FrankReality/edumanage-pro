<?php
// School registration / onboarding for new tenants
class SchoolController extends Controller
{
    private School       $schoolModel;
    private Subscription $subModel;

    public function __construct()
    {
        parent::__construct();
        $this->schoolModel = new School();
        $this->subModel    = new Subscription();
    }

    public function register(): void
    {
        $plans = (new Plan())->allActive();
        $this->view('school/register', ['pageTitle' => 'Register Your School', 'plans' => $plans], 'none');
    }

    public function store(): void
    {
        Helpers::verifyCsrf();

        $d = [
            'school_name' => $this->post('school_name'),
            'school_email'=> $this->post('school_email'),
            'school_phone'=> $this->post('school_phone'),
            'school_addr' => $this->post('school_address'),
            'admin_name'  => $this->post('admin_name'),
            'admin_user'  => $this->post('admin_username'),
            'admin_email' => $this->post('admin_email'),
            'admin_pass'  => $_POST['admin_password'] ?? '',
        ];

        $errors = [];
        if (strlen($d['school_name']) < 3) $errors['school_name'] = 'School name is required (min 3 chars).';
        if (!Helpers::isValidEmail($d['school_email'])) $errors['school_email'] = 'Valid school email required.';
        if (!Helpers::isValidEmail($d['admin_email']))  $errors['admin_email']  = 'Valid admin email required.';
        if (strlen($d['admin_user']) < 3) $errors['admin_user'] = 'Username min 3 characters.';
        if (strlen($d['admin_pass']) < 6) $errors['admin_pass'] = 'Password min 6 characters.';

        if (!empty($errors)) {
            Session::set('form_errors', $errors);
            Session::flashOld($d);
            $this->redirect('/school/register');
            return;
        }

        $slug = School::generateSlug($d['school_name']);
        $base = $slug; $i = 1;
        while ($this->schoolModel->slugExists($slug)) { $slug = $base . '-' . $i++; }

        $userModel = new User();
        if ($userModel->exists('email', $d['admin_email'])) {
            Session::flash('error', 'An account with that email already exists.');
            Session::flashOld($d);
            $this->redirect('/school/register');
            return;
        }

        $this->db->beginTransaction();
        try {
            $schoolId = $this->schoolModel->create([
                'name' => $d['school_name'], 'slug' => $slug,
                'email' => $d['school_email'], 'phone' => $d['school_phone'],
                'address' => $d['school_addr'], 'status' => 'active',
            ]);

            $this->subModel->createTrial($schoolId, 30);

            $userId = $userModel->create([
                'school_id'     => $schoolId,
                'username'      => $d['admin_user'],
                'email'         => $d['admin_email'],
                'password_hash' => Auth::hashPassword($d['admin_pass']),
                'role'          => 'admin',
                'full_name'     => $d['admin_name'],
                'status'        => 'active',
            ]);

            $this->db->commit();
            Session::flash('success', 'School registered! You have a 30-day free trial. Please log in.');
            $this->redirect('/auth/login');
        } catch (\Exception $e) {
            $this->db->rollback();
            Session::flash('error', 'Registration failed: ' . $e->getMessage());
            $this->redirect('/school/register');
        }
    }
}
