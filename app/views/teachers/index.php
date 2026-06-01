<?php
$title = 'Teachers';
require VIEW_PATH . '/layouts/header.php';
?>
<div class="container-fluid py-4">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="mb-1 fw-bold"><i class="bi bi-person-workspace me-2 text-primary"></i>Teachers</h4>
      <small class="text-muted">Manage teaching staff</small>
    </div>
    <a href="<?= Helpers::url('teachers/create') ?>" class="btn btn-primary">
      <i class="bi bi-plus-lg me-1"></i>Add Teacher
    </a>
  </div>

  <?= Helpers::flashAlert() ?>

  <!-- Search -->
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
      <form method="GET" action="<?= Helpers::url('teachers') ?>" class="row g-2 align-items-center">
        <div class="col-md-6">
          <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
            <input type="text" name="search" class="form-control border-start-0"
                   placeholder="Search by name, ID or email..."
                   value="<?= Helpers::e($search ?? '') ?>">
          </div>
        </div>
        <div class="col-auto">
          <button type="submit" class="btn btn-outline-primary">Search</button>
          <?php if (!empty($search)): ?>
            <a href="<?= Helpers::url('teachers') ?>" class="btn btn-outline-secondary ms-1">Clear</a>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>

  <!-- Table -->
  <div class="card border-0 shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Name</th>
            <th>Employee ID</th>
            <th>Email</th>
            <th>Qualification</th>
            <th>Specialization</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($teachers)): ?>
            <tr>
              <td colspan="7" class="text-center py-5 text-muted">
                <i class="bi bi-person-x fs-3 d-block mb-2"></i>
                No teachers found.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($teachers as $t): ?>
              <tr>
                <td>
                  <div class="fw-semibold"><?= Helpers::e($t->full_name) ?></div>
                </td>
                <td><code><?= Helpers::e($t->employee_id) ?></code></td>
                <td><?= Helpers::e($t->email) ?></td>
                <td><?= Helpers::e($t->qualification ?? '—') ?></td>
                <td><?= Helpers::e($t->specialization ?? '—') ?></td>
                <td>
                  <span class="badge <?= $t->status === 'active' ? 'bg-success' : 'bg-secondary' ?>">
                    <?= ucfirst($t->status) ?>
                  </span>
                </td>
                <td>
                  <div class="d-flex gap-1">
                    <a href="<?= Helpers::url('teachers/show/' . $t->id) ?>"
                       class="btn btn-sm btn-outline-primary" title="View">
                      <i class="bi bi-eye"></i>
                    </a>
                    <a href="<?= Helpers::url('teachers/edit/' . $t->id) ?>"
                       class="btn btn-sm btn-outline-secondary" title="Edit">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form method="POST" action="<?= Helpers::url('teachers/delete/' . $t->id) ?>"
                          onsubmit="return confirm('Delete teacher <?= Helpers::e(addslashes($t->full_name)) ?>?')">
                      <?= Helpers::csrfField() ?>
                      <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <?php if (($pagination['total_pages'] ?? 1) > 1): ?>
      <div class="card-footer bg-white d-flex justify-content-between align-items-center py-3">
        <small class="text-muted">
          Showing page <?= $pagination['current_page'] ?> of <?= $pagination['total_pages'] ?>
          (<?= $pagination['total'] ?> teachers)
        </small>
        <nav>
          <ul class="pagination pagination-sm mb-0">
            <?php for ($p = 1; $p <= $pagination['total_pages']; $p++): ?>
              <li class="page-item <?= $p === $pagination['current_page'] ? 'active' : '' ?>">
                <a class="page-link" href="<?= Helpers::url('teachers') ?>?page=<?= $p ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?>"><?= $p ?></a>
              </li>
            <?php endfor; ?>
          </ul>
        </nav>
      </div>
    <?php endif; ?>
  </div>

</div>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>
