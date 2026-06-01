<?php
class NotificationController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $userId   = Auth::id();
        $role     = Auth::role();
        $schoolId = Auth::schoolId() ?? Tenant::id() ?? 0;

        $notifications = $this->db->select(
            "SELECT n.*, u.full_name AS sender_name
             FROM notifications n
             JOIN users u ON n.sender_id = u.id
             WHERE n.school_id = ?
               AND (n.recipient_id = ? OR n.role_target = ? OR n.role_target = 'all')
             ORDER BY n.created_at DESC
             LIMIT 60",
            [$schoolId, $userId, $role]
        );

        $unread = count(array_filter((array)$notifications, fn($n) => !$n->is_read));

        $this->view('notifications/index', [
            'pageTitle'     => 'Notifications',
            'notifications' => $notifications,
            'unread'        => $unread,
        ]);
    }

    public function sendForm(): void
    {
        Auth::requireLogin();
        $this->view('notifications/send', ['pageTitle' => 'Send Notification']);
    }

    public function send(): void
    {
        Auth::requireLogin();
        Helpers::verifyCsrf();

        $schoolId = Auth::schoolId() ?? Tenant::id();
        if (!$schoolId) {
            Session::flash('error', 'No school context. Cannot send notification.');
            $this->redirect('/notifications/send');
            return;
        }

        $title       = trim($this->post('title') ?? '');
        $message     = trim($this->post('message') ?? '');
        $type        = $this->post('type')        ?: 'info';
        $roleTarget  = $this->post('role_target') ?: 'all';
        $sendWa      = !empty($_POST['send_whatsapp']);

        if (!$title || !$message) {
            Session::flash('error', 'Title and message are required.');
            $this->redirect('/notifications/send');
            return;
        }

        $this->db->insert(
            "INSERT INTO notifications (school_id, sender_id, role_target, title, message, type)
             VALUES (?, ?, ?, ?, ?, ?)",
            [$schoolId, Auth::id(), $roleTarget, $title, $message, $type]
        );

        $waCount = 0;
        if ($sendWa) {
            $waCount = $this->broadcastWhatsApp($message, $roleTarget);
        }

        $msg = 'Notification created.';
        if ($waCount > 0) $msg .= " WhatsApp delivered to {$waCount} recipient(s).";
        Session::flash('success', $msg);
        $this->redirect('/notifications');
    }

    public function markRead(string $id): void
    {
        Auth::requireLogin();
        $schoolId = Auth::schoolId() ?? Tenant::id() ?? 0;
        $this->db->execute(
            "UPDATE notifications SET is_read = 1 WHERE id = ? AND school_id = ?",
            [(int)$id, $schoolId]
        );
        $this->redirect('/notifications');
    }

    public function markAllRead(): void
    {
        Auth::requireLogin();
        $schoolId = Auth::schoolId() ?? Tenant::id() ?? 0;
        $role = Auth::role();
        $this->db->execute(
            "UPDATE notifications SET is_read = 1
             WHERE school_id = ? AND (recipient_id = ? OR role_target = ? OR role_target = 'all')",
            [$schoolId, Auth::id(), $role]
        );
        $this->redirect('/notifications');
    }

    // ── WhatsApp broadcast ────────────────────────────────────────

    private function broadcastWhatsApp(string $message, string $roleTarget): int
    {
        $schoolId   = Auth::schoolId() ?? Tenant::id() ?? 0;
        $school     = $this->db->selectOne("SELECT name FROM schools WHERE id = ?", [$schoolId]);
        $schoolName = $school->name ?? APP_NAME;
        $text       = WhatsAppService::announcement($message, $schoolName);

        $where  = "school_id = ? AND status = 'active' AND phone IS NOT NULL AND phone != ''";
        $params = [$schoolId];

        if ($roleTarget !== 'all') {
            $where  .= " AND role = ?";
            $params[] = $roleTarget;
        }

        $rows   = $this->db->select("SELECT phone FROM users WHERE {$where}", $params);
        $phones = array_column((array)$rows, 'phone');

        $wa = new WhatsAppService();
        return $wa->sendBulk($phones, $text);
    }
}
