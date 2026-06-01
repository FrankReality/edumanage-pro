<?php
class SuperAdminController extends Controller
{
    private School       $schoolModel;
    private Subscription $subModel;
    private Plan         $planModel;

    public function __construct()
    {
        parent::__construct();
        Auth::requireSuperAdmin();
        $this->schoolModel = new School();
        $this->subModel    = new Subscription();
        $this->planModel   = new Plan();
    }

    public function dashboard(): void
    {
        $schools = $this->schoolModel->allWithStats();
        $plans   = $this->planModel->allActive();

        // Attach school_count per plan
        foreach ($plans as $p) {
            $row = $this->db->selectOne(
                'SELECT COUNT(*) AS n FROM subscriptions WHERE plan_id=? AND status="active"', [$p->id]
            );
            $p->school_count = $row->n ?? 0;
        }

        $totalSchools  = count($schools);
        $activeSchools = count(array_filter($schools, fn($s) => $s->status === 'active'));
        $totalStudents = (int)($this->db->selectOne('SELECT COUNT(*) AS n FROM users WHERE role="student"')->n ?? 0);
        $totalTeachers = (int)($this->db->selectOne('SELECT COUNT(*) AS n FROM users WHERE role="teacher"')->n ?? 0);
        $totalParents  = (int)($this->db->selectOne('SELECT COUNT(*) AS n FROM users WHERE role="parent"')->n ?? 0);
        $activeSubs    = (int)($this->db->selectOne('SELECT COUNT(*) AS n FROM subscriptions WHERE status IN("active","trial")')->n ?? 0);
        $expiringSoon  = (int)($this->db->selectOne('SELECT COUNT(*) AS n FROM subscriptions WHERE status="active" AND end_date <= DATE_ADD(CURDATE(), INTERVAL 14 DAY) AND end_date >= CURDATE()')->n ?? 0);
        $revenueRow    = $this->db->selectOne('SELECT COALESCE(SUM(amount),0) AS total FROM payments');
        $totalRevenue  = (float)($revenueRow->total ?? 0);

        // ── Subscription status breakdown ─────────────────────
        $subActive   = (int)($this->db->selectOne('SELECT COUNT(*) AS n FROM subscriptions WHERE status="active"')->n ?? 0);
        $subTrial    = (int)($this->db->selectOne('SELECT COUNT(*) AS n FROM subscriptions WHERE status="trial"')->n ?? 0);
        $subExpired  = (int)($this->db->selectOne('SELECT COUNT(*) AS n FROM subscriptions WHERE status="expired"')->n ?? 0);
        $subSuspended= $totalSchools - $activeSchools;

        // ── Monthly school signups (last 6 months) ────────────
        $signupLabels  = [];
        $signupCounts  = [];
        for ($i = 5; $i >= 0; $i--) {
            $ts             = strtotime("-{$i} months");
            $signupLabels[] = date('M y', $ts);
            $y = date('Y', $ts); $m = date('m', $ts);
            $row = $this->db->selectOne(
                'SELECT COUNT(*) AS n FROM schools WHERE YEAR(created_at)=? AND MONTH(created_at)=?', [$y, $m]
            );
            $signupCounts[] = (int)($row->n ?? 0);
        }

        // ── Monthly subscription revenue (last 6 months) ──────
        $revLabels  = [];
        $revAmounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $ts          = strtotime("-{$i} months");
            $revLabels[] = date('M y', $ts);
            $y = date('Y', $ts); $m = date('m', $ts);
            $row = $this->db->selectOne(
                "SELECT COALESCE(SUM(amount),0) AS total FROM subscription_payments
                 WHERE status='paid' AND YEAR(paid_at)=? AND MONTH(paid_at)=?", [$y, $m]
            );
            $revAmounts[] = round((float)($row->total ?? 0), 2);
        }

        $this->view('super_admin/dashboard', [
            'pageTitle'     => 'Platform Dashboard',
            'schools'       => $schools,
            'plans'         => $plans,
            'totalSchools'  => $totalSchools,
            'activeSchools' => $activeSchools,
            'totalStudents' => $totalStudents,
            'totalTeachers' => $totalTeachers,
            'totalParents'  => $totalParents,
            'activeSubs'     => $activeSubs,
            'expiringSoon'   => $expiringSoon,
            'totalRevenue'   => $totalRevenue,
            'subActive'      => $subActive,
            'subTrial'       => $subTrial,
            'subExpired'     => $subExpired,
            'subSuspended'   => $subSuspended,
            'signupLabels'   => $signupLabels,
            'signupCounts'   => $signupCounts,
            'revLabels'      => $revLabels,
            'revAmounts'     => $revAmounts,
        ]);
    }

    public function schools(): void
    {
        $this->view('super_admin/schools', [
            'pageTitle' => 'All Schools',
            'schools'   => $this->schoolModel->allWithStats(),
            'plans'     => $this->planModel->allActive(),
        ]);
    }

    public function parents(): void
    {
        $page   = max(1, (int)($_GET['page'] ?? 1));
        $search = trim($_GET['search'] ?? '');
        $perPage = RECORDS_PER_PAGE;
        $offset  = ($page - 1) * $perPage;

        $where  = "u.role = 'parent'";
        $params = [];
        if ($search !== '') {
            $like    = "%{$search}%";
            $where  .= " AND (u.full_name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)";
            array_push($params, $like, $like, $like);
        }

        $countRow = $this->db->selectOne(
            "SELECT COUNT(*) AS n FROM users u WHERE {$where}", $params
        );
        $total = (int)($countRow->n ?? 0);

        $parents = $this->db->select(
            "SELECT u.*, sc.name AS school_name,
                    (SELECT COUNT(*) FROM students s2 JOIN parents p2 ON s2.parent_id=p2.id WHERE p2.user_id=u.id) AS children_count
             FROM users u
             LEFT JOIN schools sc ON u.school_id = sc.id
             WHERE {$where}
             ORDER BY u.created_at DESC
             LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        $this->view('super_admin/parents', [
            'pageTitle'  => 'All Parents',
            'parents'    => $parents,
            'total'      => $total,
            'page'       => $page,
            'totalPages' => (int)ceil($total / max(1, $perPage)),
            'search'     => $search,
        ]);
    }

    public function users(): void
    {
        $page       = max(1, (int)($_GET['page'] ?? 1));
        $search     = trim($_GET['search'] ?? '');
        $roleFilter = trim($_GET['role'] ?? '');
        $perPage    = RECORDS_PER_PAGE;
        $offset     = ($page - 1) * $perPage;

        $where  = "u.role != 'superadmin'";
        $params = [];
        if ($roleFilter !== '') {
            $where   .= " AND u.role = ?";
            $params[] = $roleFilter;
        }
        if ($search !== '') {
            $like    = "%{$search}%";
            $where  .= " AND (u.full_name LIKE ? OR u.email LIKE ?)";
            array_push($params, $like, $like);
        }

        $countRow = $this->db->selectOne("SELECT COUNT(*) AS n FROM users u WHERE {$where}", $params);
        $total    = (int)($countRow->n ?? 0);

        $users = $this->db->select(
            "SELECT u.*, sc.name AS school_name
             FROM users u
             LEFT JOIN schools sc ON u.school_id = sc.id
             WHERE {$where}
             ORDER BY u.created_at DESC
             LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        // Role counts for chips
        $roleCounts = [];
        foreach (['admin','teacher','student','parent'] as $r) {
            $row = $this->db->selectOne("SELECT COUNT(*) AS n FROM users WHERE role=?", [$r]);
            $roleCounts[$r] = (int)($row->n ?? 0);
        }

        $this->view('super_admin/users', [
            'pageTitle'   => 'All Users',
            'users'       => $users,
            'total'       => $total,
            'page'        => $page,
            'totalPages'  => (int)ceil($total / max(1, $perPage)),
            'search'      => $search,
            'roleFilter'  => $roleFilter,
            'roleCounts'  => $roleCounts,
        ]);
    }

    public function teachers(): void
    {
        // Reuse users view filtered by teacher
        $_GET['role'] = 'teacher';
        $this->users();
    }

    public function plans(): void
    {
        $plans = $this->planModel->allActive();
        $this->view('super_admin/plans', [
            'pageTitle' => 'Subscription Plans',
            'plans'     => $plans,
        ]);
    }

    public function payments(): void
    {
        $payments = $this->db->select(
            "SELECT sp.*, sc.name AS school_name, p.name AS plan_name
             FROM subscription_payments sp
             JOIN schools sc ON sp.school_id = sc.id
             JOIN plans p    ON sp.plan_id   = p.id
             ORDER BY sp.created_at DESC
             LIMIT 100"
        );
        $this->view('super_admin/payments', [
            'pageTitle' => 'Subscription Payments',
            'payments'  => $payments,
        ]);
    }

    public function suspendSchool(string $id): void
    {
        Helpers::verifyCsrf();
        $this->schoolModel->update((int)$id, ['status' => 'suspended']);
        Session::flash('success', 'School suspended.');
        $this->redirect('/superadmin/schools');
    }

    public function activateSchool(string $id): void
    {
        Helpers::verifyCsrf();
        $this->schoolModel->update((int)$id, ['status' => 'active']);
        Session::flash('success', 'School activated.');
        $this->redirect('/superadmin/schools');
    }

    public function grantPlan(string $id): void
    {
        Helpers::verifyCsrf();
        $planId = (int)($_POST['plan_id'] ?? 1);
        $months = max(1, (int)($_POST['months'] ?? 12));
        $exists = $this->db->count('subscriptions', 'school_id=?', [(int)$id]);
        if ($exists) {
            $this->db->execute(
                'UPDATE subscriptions SET plan_id=?, status="active", start_date=CURDATE(), end_date=DATE_ADD(CURDATE(), INTERVAL ? MONTH) WHERE school_id=?',
                [$planId, $months, (int)$id]
            );
        } else {
            $this->subModel->create([
                'school_id'  => (int)$id,
                'plan_id'    => $planId,
                'status'     => 'active',
                'start_date' => date('Y-m-d'),
                'end_date'   => date('Y-m-d', strtotime("+{$months} months")),
            ]);
        }
        Session::flash('success', 'Plan updated successfully.');
        $this->redirect('/superadmin/schools');
    }

    public function loginAsSchool(string $id): void
    {
        $adminUser = $this->db->selectOne(
            'SELECT * FROM users WHERE school_id=? AND role="admin" LIMIT 1', [(int)$id]
        );
        if (!$adminUser) {
            Session::flash('error', 'No admin found for this school.');
            $this->redirect('/superadmin/schools');
            return;
        }
        Session::set('impersonating_as', Auth::id());
        Auth::login($adminUser);
        Tenant::initialize();
        Session::flash('info', 'Viewing as school admin. Log out to return to platform admin.');
        $this->redirect('/dashboard/admin');
    }

    // ── Toggle User Account ───────────────────────────────────

    public function toggleUser(string $id): void
    {
        Helpers::verifyCsrf();
        $user = $this->db->selectOne('SELECT id, status, role FROM users WHERE id=?', [(int)$id]);
        if (!$user || $user->role === 'superadmin') {
            Session::flash('error', 'User not found or cannot be modified.');
            $this->redirect('/superadmin/users');
            return;
        }
        $newStatus = $user->status === 'active' ? 'inactive' : 'active';
        $this->db->execute('UPDATE users SET status=? WHERE id=?', [$newStatus, (int)$id]);
        Session::flash('success', 'Account ' . ($newStatus === 'active' ? 'activated' : 'deactivated') . '.');
        $this->redirect($_POST['_from'] ?? '/superadmin/users');
    }

    // ── Revenue ───────────────────────────────────────────────

    public function revenue(): void
    {
        $monthlyRevenue = $this->db->select(
            "SELECT MONTH(paid_at) AS month, YEAR(paid_at) AS year,
                    COUNT(*) AS txn_count, COALESCE(SUM(amount), 0) AS total
             FROM subscription_payments
             WHERE status = 'paid' AND paid_at IS NOT NULL
             GROUP BY YEAR(paid_at), MONTH(paid_at)
             ORDER BY YEAR(paid_at) DESC, MONTH(paid_at) DESC LIMIT 12"
        );

        $schoolBreakdown = $this->db->select(
            "SELECT sc.name AS school_name,
                    COALESCE((SELECT p.name FROM subscriptions s JOIN plans p ON s.plan_id=p.id WHERE s.school_id=sc.id AND s.status IN ('active','trial') LIMIT 1),'—') AS plan_name,
                    COALESCE(SUM(sp.amount), 0) AS total_paid
             FROM schools sc
             LEFT JOIN subscription_payments sp ON sc.id = sp.school_id AND sp.status = 'paid'
             GROUP BY sc.id, sc.name
             ORDER BY total_paid DESC LIMIT 20"
        );

        $recentPayments = $this->db->select(
            "SELECT sp.*, sc.name AS school_name,
                    COALESCE(p.name,'—') AS plan_name
             FROM subscription_payments sp
             JOIN schools sc ON sp.school_id = sc.id
             LEFT JOIN plans p ON sp.plan_id = p.id
             ORDER BY sp.created_at DESC LIMIT 20"
        );

        $feeRevenueRow = $this->db->selectOne("SELECT COALESCE(SUM(amount), 0) AS total FROM payments WHERE gateway_status='success'");
        $subRevenueRow = $this->db->selectOne("SELECT COALESCE(SUM(amount), 0) AS total FROM subscription_payments WHERE status='paid'");

        $subscriptionRevenue = (float) ($subRevenueRow->total ?? 0);
        $feeRevenue          = (float) ($feeRevenueRow->total ?? 0);
        $totalRevenue        = $subscriptionRevenue + $feeRevenue;

        $this->view('super_admin/revenue', [
            'pageTitle'           => 'Revenue',
            'monthlyRevenue'      => $monthlyRevenue,
            'schoolBreakdown'     => $schoolBreakdown,
            'recentPayments'      => $recentPayments,
            'totalRevenue'        => $totalRevenue,
            'subscriptionRevenue' => $subscriptionRevenue,
            'feeRevenue'          => $feeRevenue,
        ]);
    }

    // ── Usage Monitor ─────────────────────────────────────────

    public function usage(): void
    {
        $search = Helpers::sanitize($_GET['search'] ?? '');
        $where  = $search ? "WHERE sc.name LIKE ?" : '';
        $params = $search ? ["%{$search}%"] : [];

        $schools = $this->db->select(
            "SELECT sc.*,
                    (SELECT COUNT(*) FROM users u WHERE u.school_id=sc.id AND u.role='student') AS student_count,
                    (SELECT COUNT(*) FROM users u WHERE u.school_id=sc.id AND u.role='teacher') AS teacher_count,
                    (SELECT COUNT(*) FROM users u WHERE u.school_id=sc.id AND u.role='parent')  AS parent_count,
                    (SELECT COUNT(*) FROM classes c WHERE c.school_id=sc.id)                    AS class_count,
                    (SELECT MAX(u.updated_at) FROM users u WHERE u.school_id=sc.id)             AS last_activity,
                    (SELECT p.name FROM subscriptions s JOIN plans p ON s.plan_id=p.id WHERE s.school_id=sc.id AND s.status IN ('active','trial') LIMIT 1) AS plan_name,
                    (SELECT s.end_date FROM subscriptions s WHERE s.school_id=sc.id AND s.status IN ('active','trial') LIMIT 1) AS end_date,
                    (SELECT s.status FROM subscriptions s WHERE s.school_id=sc.id AND s.status IN ('active','trial') LIMIT 1) AS sub_status,
                    (SELECT p.max_students FROM subscriptions s JOIN plans p ON s.plan_id=p.id WHERE s.school_id=sc.id AND s.status IN ('active','trial') LIMIT 1) AS max_students,
                    (SELECT p.max_teachers FROM subscriptions s JOIN plans p ON s.plan_id=p.id WHERE s.school_id=sc.id AND s.status IN ('active','trial') LIMIT 1) AS max_teachers,
                    (SELECT p.max_classes  FROM subscriptions s JOIN plans p ON s.plan_id=p.id WHERE s.school_id=sc.id AND s.status IN ('active','trial') LIMIT 1) AS max_classes
             FROM schools sc {$where}
             ORDER BY student_count DESC",
            $params
        );

        $this->view('super_admin/usage', [
            'pageTitle' => 'Usage Monitor',
            'schools'   => $schools,
            'search'    => $search,
        ]);
    }

    // ── Platform Settings ─────────────────────────────────────

    public function settings(): void
    {
        $totalUsers   = (int)($this->db->selectOne('SELECT COUNT(*) AS n FROM users WHERE role != "superadmin"')->n ?? 0);
        $totalSchools = (int)($this->db->selectOne('SELECT COUNT(*) AS n FROM schools')->n ?? 0);
        $totalStorage = 0;
        $uploadPath   = defined('PUBLIC_PATH') ? PUBLIC_PATH . '/uploads' : '';
        if ($uploadPath && is_dir($uploadPath)) {
            $totalStorage = $this->folderSize($uploadPath);
        }

        $allPlans = $this->db->select('SELECT * FROM plans ORDER BY id ASC');

        $this->view('super_admin/settings', [
            'pageTitle'    => 'Platform Settings',
            'allPlans'     => $allPlans,
            'totalUsers'   => $totalUsers,
            'totalSchools' => $totalSchools,
            'totalStorage' => $totalStorage,
        ]);
    }

    private function folderSize(string $dir): int
    {
        $size = 0;
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)) as $f) {
            $size += $f->getSize();
        }
        return $size;
    }

    // ── Plan CRUD ─────────────────────────────────────────────

    public function createPlan(): void
    {
        $this->view('super_admin/plan_form', ['pageTitle' => 'Create Plan', 'plan' => null]);
    }

    public function storePlan(): void
    {
        Helpers::verifyCsrf();
        $name         = trim($_POST['name'] ?? '');
        $slug         = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));
        $priceMonthly = (float)($_POST['price_monthly'] ?? 0);
        $priceYearly  = (float)($_POST['price_yearly']  ?? 0);
        $maxStudents  = (int)($_POST['max_students'] ?? 50);
        $maxTeachers  = (int)($_POST['max_teachers'] ?? 10);
        $maxClasses   = (int)($_POST['max_classes']  ?? 5);
        $isActive     = isset($_POST['is_active']) ? 1 : 0;

        if (!$name) {
            Session::flash('error', 'Plan name is required.');
            $this->redirect('/superadmin/plans/create');
            return;
        }
        $this->db->insert(
            'INSERT INTO plans (name, slug, price_monthly, price_yearly, max_students, max_teachers, max_classes, is_active)
             VALUES (?,?,?,?,?,?,?,?)',
            [$name, $slug, $priceMonthly, $priceYearly, $maxStudents, $maxTeachers, $maxClasses, $isActive]
        );
        Session::flash('success', "Plan \"{$name}\" created.");
        $this->redirect('/superadmin/settings?tab=plans');
    }

    public function editPlan(string $id): void
    {
        $plan = $this->db->selectOne('SELECT * FROM plans WHERE id=?', [(int)$id]);
        if (!$plan) { Session::flash('error', 'Plan not found.'); $this->redirect('/superadmin/settings?tab=plans'); }
        $this->view('super_admin/plan_form', ['pageTitle' => 'Edit Plan', 'plan' => $plan]);
    }

    public function updatePlan(string $id): void
    {
        Helpers::verifyCsrf();
        $this->db->execute(
            'UPDATE plans SET name=?, price_monthly=?, price_yearly=?, max_students=?, max_teachers=?, max_classes=?, is_active=? WHERE id=?',
            [
                trim($_POST['name'] ?? ''),
                (float)($_POST['price_monthly'] ?? 0),
                (float)($_POST['price_yearly']  ?? 0),
                (int)($_POST['max_students'] ?? 50),
                (int)($_POST['max_teachers'] ?? 10),
                (int)($_POST['max_classes']  ?? 5),
                isset($_POST['is_active']) ? 1 : 0,
                (int)$id,
            ]
        );
        Session::flash('success', 'Plan updated.');
        $this->redirect('/superadmin/settings?tab=plans');
    }

    public function deletePlan(string $id): void
    {
        Helpers::verifyCsrf();
        $inUse = $this->db->count('subscriptions', 'plan_id=? AND status IN ("active","trial")', [(int)$id]);
        if ($inUse > 0) {
            Session::flash('error', "Cannot delete — {$inUse} school(s) are on this plan.");
            $this->redirect('/superadmin/settings?tab=plans');
            return;
        }
        $this->db->execute('DELETE FROM plans WHERE id=?', [(int)$id]);
        Session::flash('success', 'Plan deleted.');
        $this->redirect('/superadmin/settings?tab=plans');
    }

    public function togglePlan(string $id): void
    {
        Helpers::verifyCsrf();
        $plan = $this->db->selectOne('SELECT is_active FROM plans WHERE id=?', [(int)$id]);
        if ($plan) {
            $this->db->execute('UPDATE plans SET is_active=? WHERE id=?', [$plan->is_active ? 0 : 1, (int)$id]);
        }
        Session::flash('success', 'Plan status toggled.');
        $this->redirect('/superadmin/settings?tab=plans');
    }

    // ── School Edit ───────────────────────────────────────────

    public function editSchool(string $id): void
    {
        $school = $this->db->selectOne('SELECT * FROM schools WHERE id=?', [(int)$id]);
        if (!$school) { Session::flash('error', 'School not found.'); $this->redirect('/superadmin/schools'); }
        $plans = $this->db->select('SELECT * FROM plans WHERE is_active=1 ORDER BY id ASC');
        $sub   = $this->db->selectOne('SELECT * FROM subscriptions WHERE school_id=?', [(int)$id]);
        $this->view('super_admin/school_edit', [
            'pageTitle' => 'Edit School — ' . $school->name,
            'school'    => $school,
            'plans'     => $plans,
            'sub'       => $sub,
        ]);
    }

    public function updateSchool(string $id): void
    {
        Helpers::verifyCsrf();
        $school = $this->db->selectOne('SELECT * FROM schools WHERE id=?', [(int)$id]);
        if (!$school) { Session::flash('error', 'School not found.'); $this->redirect('/superadmin/schools'); }

        $name    = trim($_POST['name'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $phone   = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $status  = in_array($_POST['status'] ?? '', ['active','suspended','inactive']) ? $_POST['status'] : 'active';

        if (!$name || !$email) {
            Session::flash('error', 'Name and email are required.');
            $this->redirect("/superadmin/schools/edit/{$id}");
            return;
        }

        // Handle logo upload
        $logo = $school->logo ?? null;
        if (!empty($_FILES['logo']['name'])) {
            $newLogo = Helpers::uploadImage($_FILES['logo'], 'logos');
            if ($newLogo) {
                if ($logo) @unlink(PUBLIC_PATH . '/' . $logo);
                $logo = $newLogo;
            }
        }

        $this->db->execute(
            'UPDATE schools SET name=?, email=?, phone=?, address=?, status=?, logo=? WHERE id=?',
            [$name, $email, $phone ?: null, $address ?: null, $status, $logo, (int)$id]
        );
        Session::flash('success', 'School updated successfully.');
        $this->redirect('/superadmin/schools');
    }

    // ── Superadmin Account ────────────────────────────────────

    public function changePassword(): void
    {
        Helpers::verifyCsrf();
        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $user = $this->db->selectOne('SELECT * FROM users WHERE id=?', [Auth::id()]);
        if (!$user || !Auth::verifyPassword($current, $user->password_hash)) {
            Session::flash('error', 'Current password is incorrect.');
            $this->redirect('/superadmin/settings?tab=security');
            return;
        }
        if (strlen($new) < 8 || $new !== $confirm) {
            Session::flash('error', 'New password must be at least 8 characters and match confirmation.');
            $this->redirect('/superadmin/settings?tab=security');
            return;
        }
        $this->db->execute('UPDATE users SET password_hash=? WHERE id=?', [Auth::hashPassword($new), Auth::id()]);
        Session::flash('success', 'Password updated.');
        $this->redirect('/superadmin/settings?tab=security');
    }
}
