<?php
// app/core/WhatsAppService.php — Twilio WhatsApp wrapper

class WhatsAppService
{
    private string $sid;
    private string $token;
    private string $from;

    public function __construct()
    {
        $this->sid   = TWILIO_ACCOUNT_SID;
        $this->token = TWILIO_AUTH_TOKEN;
        $this->from  = TWILIO_WHATSAPP_FROM;
    }

    /**
     * Send a WhatsApp message to one recipient.
     * @param string $to   Phone in any format: 0551234567 / +233551234567 / 233551234567
     * @param string $body Message text (max ~1600 chars)
     * @return bool
     */
    public function send(string $to, string $body): bool
    {
        $to = $this->normalizeGhana($to);
        if ($to === null) {
            $this->log("Invalid phone skipped: {$to}");
            return false;
        }

        $url  = "https://api.twilio.com/2010-04-01/Accounts/{$this->sid}/Messages.json";
        $data = http_build_query([
            'From' => $this->from,
            'To'   => 'whatsapp:' . $to,
            'Body' => $body,
        ]);

        $ctx = stream_context_create([
            'http' => [
                'method'  => 'POST',
                'header'  => [
                    'Content-Type: application/x-www-form-urlencoded',
                    'Authorization: Basic ' . base64_encode("{$this->sid}:{$this->token}"),
                ],
                'content' => $data,
                'ignore_errors' => true,
                'timeout' => 10,
            ],
        ]);

        $response = @file_get_contents($url, false, $ctx);
        if ($response === false) {
            $this->log("Twilio request failed for {$to}");
            return false;
        }

        $obj = json_decode($response);
        if (isset($obj->error_code)) {
            $this->log("Twilio error {$obj->error_code}: {$obj->message} — to: {$to}");
            return false;
        }

        return isset($obj->sid);
    }

    /**
     * Send the same message to multiple phone numbers.
     * Returns count of successfully queued messages.
     */
    public function sendBulk(array $phones, string $body): int
    {
        $sent = 0;
        foreach ($phones as $phone) {
            if ($this->send((string)$phone, $body)) {
                $sent++;
            }
        }
        return $sent;
    }

    // ── Message Templates ────────────────────────────────────────

    public static function absenceAlert(string $studentName, string $date, string $schoolName): string
    {
        return "📚 *{$schoolName}*\n\nDear Parent, this is to inform you that *{$studentName}* was marked *absent* on {$date}.\n\nPlease contact the school if you have any concerns.";
    }

    public static function feeReminder(string $studentName, string $amount, string $dueDate, string $schoolName): string
    {
        return "💰 *{$schoolName} — Fee Reminder*\n\nDear Parent, *{$studentName}* has an outstanding fee balance of *{$amount}* due on {$dueDate}.\n\nPlease log in to pay: " . BASE_URL . "/parent/fees";
    }

    public static function resultReady(string $studentName, string $examName, string $schoolName): string
    {
        return "📊 *{$schoolName}*\n\nDear Parent, results for *{$studentName}* — *{$examName}* are now available.\n\nLog in to view: " . BASE_URL . "/parent/results";
    }

    public static function announcement(string $message, string $schoolName): string
    {
        return "📢 *{$schoolName}*\n\n{$message}";
    }

    // ── Helpers ──────────────────────────────────────────────────

    /**
     * Normalize Ghanaian phone numbers to E.164 (+233XXXXXXXXX).
     * Accepts: 0XXXXXXXXX, 233XXXXXXXXX, +233XXXXXXXXX
     * Returns null if the number looks invalid.
     */
    private function normalizeGhana(?string $phone): ?string
    {
        if (empty($phone)) return null;
        $phone = preg_replace('/\D/', '', $phone); // strip non-digits
        if (strlen($phone) === 10 && $phone[0] === '0') {
            return '+233' . substr($phone, 1);
        }
        if (strlen($phone) === 12 && substr($phone, 0, 3) === '233') {
            return '+' . $phone;
        }
        if (strlen($phone) === 13 && $phone[0] === '+') {
            return $phone;
        }
        // Already has + stripped above; try raw 9-digit
        if (strlen($phone) === 9) {
            return '+233' . $phone;
        }
        return null;
    }

    private function log(string $msg): void
    {
        if (defined('LOG_PATH')) {
            @file_put_contents(LOG_PATH . '/whatsapp.log', date('Y-m-d H:i:s') . ' ' . $msg . PHP_EOL, FILE_APPEND);
        }
    }
}
