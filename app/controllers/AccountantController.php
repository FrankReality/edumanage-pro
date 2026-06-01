<?php
class AccountantController extends Controller
{
    private Salary    $salaryModel;
    private PettyCash $pcModel;

    public function __construct()
    {
        parent::__construct();
        Auth::requireRole(['admin', 'accountant']);
        $this->salaryModel = new Salary();
        $this->pcModel     = new PettyCash();
    }

    private function schoolId(): int
    {
        return Auth::schoolId() ?? Tenant::id() ?? 0;
    }

    // ── Dashboard ──────────────────────────────────────────────

    public function dashboard(): void
    {
        $sid   = $this->schoolId();
        $month = (int)date('n');
        $year  = (int)date('Y');

        $salaryStats = $this->salaryModel->monthStats($month, $year, $sid);
        $pcSummary   = $this->pcModel->summary($sid, date('Y-m'));
        $recentPc    = $this->db->select(
            "SELECT * FROM petty_cash WHERE school_id=? ORDER BY date DESC, id DESC LIMIT 8",
            [$sid]
        );

        $this->view('accountant/dashboard', [
            'pageTitle'    => 'Accountant Dashboard',
            'salaryStats'  => $salaryStats,
            'pcSummary'    => $pcSummary,
            'recentPc'     => $recentPc,
            'currentMonth' => date('F Y'),
        ]);
    }

    // ── Salary ─────────────────────────────────────────────────

    public function salaryIndex(): void
    {
        $page   = (int)($_GET['page'] ?? 1);
        $month  = (int)($_GET['month'] ?? date('n'));
        $year   = (int)($_GET['year']  ?? date('Y'));
        $search = trim($_GET['search'] ?? '');

        $data  = $this->salaryModel->listPaginated($page, $month, $year, $search);
        $stats = $this->salaryModel->monthStats($month, $year, $this->schoolId());

        $this->view('accountant/salary_index', [
            'pageTitle'  => 'Salary Records',
            'salaries'   => $data['data'],
            'pagination' => $data,
            'stats'      => $stats,
            'month'      => $month,
            'year'       => $year,
            'search'     => $search,
        ]);
    }

    public function salaryCreate(): void
    {
        $staff = $this->db->select(
            "SELECT id, full_name, role FROM users
             WHERE school_id=? AND role IN ('teacher','admin','bursar','accountant') AND status='active'
             ORDER BY full_name ASC",
            [$this->schoolId()]
        );
        $this->view('accountant/salary_form', [
            'pageTitle' => 'Add Payroll Record',
            'salary'    => null,
            'staff'     => $staff,
        ]);
    }

    public function salaryStore(): void
    {
        Helpers::verifyCsrf();
        $d = [
            'user_id'        => (int)$this->post('user_id'),
            'month'          => (int)$this->post('month'),
            'year'           => (int)$this->post('year'),
            'basic_salary'   => (float)$this->post('basic_salary'),
            'allowances'     => (float)$this->post('allowances'),
            'deductions'     => (float)$this->post('deductions'),
            'status'         => $this->post('status'),
            'payment_date'   => $this->post('payment_date') ?: null,
            'payment_method' => $this->post('payment_method') ?: null,
            'notes'          => $this->post('notes'),
        ];
        $d['net_salary'] = $d['basic_salary'] + $d['allowances'] - $d['deductions'];

        $errors = $this->validate($d, ['user_id' => 'required|numeric', 'month' => 'required|numeric', 'year' => 'required|numeric', 'basic_salary' => 'required']);
        if (!empty($errors)) {
            Session::flash('error', 'Please fix the errors.');
            Session::set('form_errors', $errors);
            $this->redirect('/accountant/salary/create');
            return;
        }

        $d['school_id']   = $this->schoolId();
        $d['created_by']  = Auth::id();

        try {
            $this->salaryModel->create($d);
            Session::flash('success', 'Salary record added.');
        } catch (\Exception $e) {
            Session::flash('error', 'Could not save — a record for this staff/month/year may already exist.');
        }
        $this->redirect('/accountant/salary');
    }

    public function salaryEdit(string $id): void
    {
        $salary = $this->salaryModel->findWithUser((int)$id);
        if (!$salary) { Session::flash('error', 'Record not found.'); $this->redirect('/accountant/salary'); }

        $staff = $this->db->select(
            "SELECT id, full_name, role FROM users
             WHERE school_id=? AND role IN ('teacher','admin','bursar','accountant') AND status='active'
             ORDER BY full_name ASC",
            [$this->schoolId()]
        );
        $this->view('accountant/salary_form', [
            'pageTitle' => 'Edit Payroll Record',
            'salary'    => $salary,
            'staff'     => $staff,
        ]);
    }

    public function salaryUpdate(string $id): void
    {
        Helpers::verifyCsrf();
        $salary = $this->salaryModel->find((int)$id);
        if (!$salary) { Session::flash('error', 'Record not found.'); $this->redirect('/accountant/salary'); }

        $d = [
            'basic_salary'   => (float)$this->post('basic_salary'),
            'allowances'     => (float)$this->post('allowances'),
            'deductions'     => (float)$this->post('deductions'),
            'status'         => $this->post('status'),
            'payment_date'   => $this->post('payment_date') ?: null,
            'payment_method' => $this->post('payment_method') ?: null,
            'notes'          => $this->post('notes'),
        ];
        $d['net_salary'] = $d['basic_salary'] + $d['allowances'] - $d['deductions'];

        $this->salaryModel->update((int)$id, $d);
        Session::flash('success', 'Salary record updated.');
        $this->redirect('/accountant/salary');
    }

    public function salaryDelete(string $id): void
    {
        Helpers::verifyCsrf();
        $this->salaryModel->delete((int)$id);
        Session::flash('success', 'Salary record deleted.');
        $this->redirect('/accountant/salary');
    }

    public function payslip(string $id): void
    {
        $salary = $this->salaryModel->findWithUser((int)$id);
        if (!$salary) { Session::flash('error', 'Record not found.'); $this->redirect('/accountant/salary'); }

        $schoolId = $this->schoolId();
        $school   = $schoolId ? $this->db->selectOne('SELECT * FROM schools WHERE id=?', [$schoolId]) : null;

        $this->view('accountant/payslip', [
            'pageTitle' => 'Payslip',
            'salary'    => $salary,
            'school'    => $school,
        ], 'none');
    }

    // ── Petty Cash ─────────────────────────────────────────────

    public function pettyCashIndex(): void
    {
        $page  = (int)($_GET['page'] ?? 1);
        $month = trim($_GET['month'] ?? date('Y-m'));
        $type  = trim($_GET['type'] ?? '');

        $data    = $this->pcModel->listPaginated($page, $month, $type);
        $summary = $this->pcModel->summary($this->schoolId(), $month);

        $this->view('accountant/petty_cash', [
            'pageTitle'  => 'Petty Cash Book',
            'entries'    => $data['data'],
            'pagination' => $data,
            'summary'    => $summary,
            'month'      => $month,
            'type'       => $type,
        ]);
    }

    public function pettyCashStore(): void
    {
        Helpers::verifyCsrf();
        $d = [
            'school_id'   => $this->schoolId(),
            'date'        => $this->post('date'),
            'description' => $this->post('description'),
            'type'        => $this->post('type'),
            'amount'      => (float)$this->post('amount'),
            'category'    => $this->post('category') ?: null,
            'reference'   => $this->post('reference') ?: null,
            'recorded_by' => Auth::id(),
        ];

        $errors = $this->validate($d, ['date' => 'required', 'description' => 'required|min:3', 'type' => 'required', 'amount' => 'required']);
        if ($d['amount'] <= 0) $errors['amount'] = 'Amount must be greater than zero.';
        if (!in_array($d['type'], ['income', 'expense'])) $errors['type'] = 'Invalid type.';

        if (!empty($errors)) {
            Session::flash('error', 'Please check the form.');
            Session::set('form_errors', $errors);
            $this->redirect('/accountant/petty-cash');
            return;
        }

        $this->pcModel->create($d);
        Session::flash('success', 'Transaction recorded.');
        $this->redirect('/accountant/petty-cash');
    }

    public function pettyCashDelete(string $id): void
    {
        Helpers::verifyCsrf();
        $this->pcModel->delete((int)$id);
        Session::flash('success', 'Entry deleted.');
        $this->redirect('/accountant/petty-cash');
    }
}
