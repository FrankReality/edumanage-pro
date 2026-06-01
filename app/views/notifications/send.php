<?php $pageTitle = 'Send Notification'; ?>

<div class="mb-4">
    <h4 class="mb-1 fw-bold" style="color:#1e293b;">Send Notification</h4>
    <p class="text-muted mb-0" style="font-size:.87rem;">Create an in-app notification and optionally send via WhatsApp</p>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Compose Message</div>
            <div class="card-body p-4">
                <form method="post" action="<?= Helpers::url('notifications/send') ?>">
                    <?= Helpers::csrfField() ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.83rem;">Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. School Closing Tomorrow" required maxlength="150">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.83rem;">Message</label>
                        <textarea name="message" class="form-control" rows="5" placeholder="Enter the full message..." required></textarea>
                        <div class="form-text">This message is sent in WhatsApp exactly as written (max ~1600 chars).</div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold" style="font-size:.83rem;">Send To</label>
                            <select name="role_target" class="form-select">
                                <option value="all">Everyone</option>
                                <option value="parent">Parents Only</option>
                                <option value="teacher">Teachers Only</option>
                                <option value="student">Students Only</option>
                                <option value="admin">Admins Only</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold" style="font-size:.83rem;">Notification Type</label>
                            <select name="type" class="form-select">
                                <option value="info">Info</option>
                                <option value="success">Success</option>
                                <option value="warning">Warning</option>
                                <option value="danger">Urgent / Danger</option>
                            </select>
                        </div>
                    </div>

                    <div class="p-3 rounded-3 mb-4" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="send_whatsapp" id="sendWa" value="1">
                            <label class="form-check-label fw-semibold" for="sendWa" style="font-size:.875rem;color:#15803d;">
                                <i class="bi bi-whatsapp me-1"></i>Also send via WhatsApp
                            </label>
                        </div>
                        <div class="text-muted mt-1" style="font-size:.78rem;padding-left:24px;">
                            Sends a WhatsApp message to all active users in the selected role who have a phone number on file.
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-send me-2"></i>Send Notification
                        </button>
                        <a href="<?= Helpers::url('notifications') ?>" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <!-- Fee Reminder Card -->
        <div class="card mb-3">
            <div class="card-header">
                <i class="bi bi-cash-coin me-2 text-warning"></i>Send Fee Reminders
            </div>
            <div class="card-body p-4">
                <p style="font-size:.87rem;color:#475569;">
                    Automatically sends a WhatsApp fee reminder to parents of all students with <strong>overdue balances</strong>.
                </p>
                <form method="post" action="<?= Helpers::url('fees/reminders') ?>">
                    <?= Helpers::csrfField() ?>
                    <button type="submit" class="btn btn-warning w-100">
                        <i class="bi bi-whatsapp me-2"></i>Send Fee Reminders via WhatsApp
                    </button>
                </form>
            </div>
        </div>

        <!-- Results notification tip -->
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle me-2 text-primary"></i>Result Notifications
            </div>
            <div class="card-body p-4" style="font-size:.85rem;color:#475569;">
                <p>When you publish exam results, parents receive an automatic WhatsApp notification. This happens from the <a href="<?= Helpers::url('results') ?>">Results module</a> when results are saved.</p>
                <p class="mb-0">Attendance absence alerts are also sent automatically when you mark attendance.</p>
            </div>
        </div>
    </div>
</div>
