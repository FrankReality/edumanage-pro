<?php
// ============================================================
// app/controllers/BillingController.php
// School admins manage their SaaS subscription and pay via
// Paystack (card + Ghana MoMo).
// ============================================================

class BillingController extends Controller
{
    private PaystackService $paystack;

    public function __construct()
    {
        parent::__construct();
        Auth::requireAdmin();
        $this->paystack = new PaystackService();
    }

    // ── GET /billing/plans ────────────────────────────────────
    public function plans(): void
    {
        $plans      = (new Plan())->allActive();
        $currentSub = Tenant::subscription();
        $history    = $this->db->select(
            'SELECT sp.*, p.name AS plan_name
             FROM subscription_payments sp
             JOIN plans p ON sp.plan_id = p.id
             WHERE sp.school_id = ? AND sp.status = ?
             ORDER BY sp.created_at DESC LIMIT 5',
            [Auth::schoolId(), 'paid']
        );

        $this->view('billing/plans', [
            'pageTitle'  => 'Subscription & Billing',
            'plans'      => $plans,
            'currentSub' => $currentSub,
            'recentPaid' => $history,
        ]);
    }

    // ── POST /billing/checkout ────────────────────────────────
    public function checkout(): void
    {
        Helpers::verifyCsrf();

        $planId = (int) ($_POST['plan_id'] ?? 0);
        $months = max(1, min(12, (int) ($_POST['months'] ?? 1)));

        $plan = (new Plan())->find($planId);
        if (!$plan) {
            Session::flash('error', 'Invalid plan selected.');
            $this->redirect('/billing/plans');
            return;
        }

        // Yearly discount: use price_yearly when months >= 12
        $amount = ($months >= 12)
            ? (float) $plan->price_yearly
            : (float) $plan->price_monthly * $months;

        if ($amount <= 0) {
            Session::flash('error', 'This plan is free — no payment required.');
            $this->redirect('/billing/plans');
            return;
        }

        $ref = PaystackService::generateRef('SUB');

        // Record pending payment
        $this->db->insert(
            'INSERT INTO subscription_payments
                (school_id, plan_id, amount, currency, paystack_ref, status, months)
             VALUES (?,?,?,?,?,?,?)',
            [Auth::schoolId(), $planId, $amount, PAYSTACK_CURRENCY, $ref, 'pending', $months]
        );

        $result = $this->paystack->initialize(
            Auth::email(),
            $amount,
            $ref,
            Helpers::url('billing/callback'),
            [
                'type'      => 'subscription',
                'school_id' => Auth::schoolId(),
                'plan_id'   => $planId,
                'months'    => $months,
            ]
        );

        if (!$result || !$result->status) {
            Session::flash('error', 'Could not reach payment gateway. Please try again.');
            $this->redirect('/billing/plans');
            return;
        }

        Helpers::redirect($result->data->authorization_url);
    }

    // ── GET /billing/callback ─────────────────────────────────
    public function callback(): void
    {
        $ref = Helpers::sanitize($_GET['trxref'] ?? $_GET['reference'] ?? '');
        if (!$ref) {
            $this->redirect('/billing/plans');
            return;
        }

        $txn = $this->paystack->verify($ref);

        if (!$txn || !$txn->status || ($txn->data->status ?? '') !== 'success') {
            Session::flash('error', 'Payment was not completed or could not be verified.');
            $this->redirect('/billing/plans');
            return;
        }

        // Match the pending record to this school
        $pending = $this->db->selectOne(
            'SELECT * FROM subscription_payments WHERE paystack_ref = ?',
            [$ref]
        );

        if (!$pending) {
            Session::flash('error', 'Payment reference not found. Contact support.');
            $this->redirect('/billing/plans');
            return;
        }

        // Guard against double-processing
        if ($pending->status === 'paid') {
            Session::flash('info', 'This payment was already processed.');
            $this->redirect('/billing/plans');
            return;
        }

        $this->db->beginTransaction();
        try {
            // Mark payment paid
            $this->db->execute(
                'UPDATE subscription_payments SET status=?, paid_at=NOW() WHERE paystack_ref=?',
                ['paid', $ref]
            );

            // Extend subscription (stack on top of existing end date if still active)
            $existing = $this->db->selectOne(
                'SELECT * FROM subscriptions WHERE school_id=? ORDER BY id DESC LIMIT 1',
                [$pending->school_id]
            );

            $startDate = ($existing && $existing->end_date >= date('Y-m-d'))
                ? $existing->end_date
                : date('Y-m-d');
            $endDate = date('Y-m-d', strtotime("{$startDate} +{$pending->months} months"));

            if ($existing) {
                $this->db->execute(
                    'UPDATE subscriptions SET plan_id=?, status=?, start_date=?, end_date=? WHERE id=?',
                    [$pending->plan_id, 'active', $startDate, $endDate, $existing->id]
                );
            } else {
                $this->db->insert(
                    'INSERT INTO subscriptions (school_id,plan_id,status,start_date,end_date)
                     VALUES (?,?,?,?,?)',
                    [$pending->school_id, $pending->plan_id, 'active', $startDate, $endDate]
                );
            }

            $this->db->commit();
            Session::flash('success', 'Payment successful! Your subscription has been updated.');
        } catch (\Exception $e) {
            $this->db->rollback();
            Session::flash('error', 'Payment verified but subscription update failed. Contact support with ref: ' . $ref);
        }

        $this->redirect('/billing/plans');
    }

    // ── GET /billing/history ──────────────────────────────────
    public function history(): void
    {
        $payments = $this->db->select(
            'SELECT sp.*, p.name AS plan_name
             FROM subscription_payments sp
             JOIN plans p ON sp.plan_id = p.id
             WHERE sp.school_id = ?
             ORDER BY sp.created_at DESC',
            [Auth::schoolId()]
        );

        $this->view('billing/history', [
            'pageTitle' => 'Billing History',
            'payments'  => $payments,
        ]);
    }
}
