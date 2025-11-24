<?php require_once __DIR__.'/includes/db.php'; require_login(); ?>
<!doctype html><html><head>
<meta charset="utf-8"><title>Dashboard | VTU IA</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head><body>
<?php include __DIR__.'/includes/navbar.php'; ?>
<main class="container-main">
  <!-- Admin banner -->
  <div class="admin-banner" role="banner"></div>
  <div class="grid" style="grid-template-columns:1fr 300px;gap:18px">
    <div>
      <div class="grid" style="grid-template-columns:repeat(4,1fr)">
  <a class="card-modern text-decoration-none" href="students/view_students.php"><div><small class="text-muted">Students</small><div class="kpi">Manage</div></div></a>
  <a class="card-modern text-decoration-none" href="subjects/view_subjects.php"><div><small class="text-muted">Subjects</small><div class="kpi">Manage</div></div></a>
  <a class="card-modern text-decoration-none" href="marks/add_marks.php"><div><small class="text-muted">Enter Marks</small><div class="kpi">Add</div></div></a>
  <a class="card-modern text-decoration-none" href="marks/view_marks.php"><div><small class="text-muted">View Marks</small><div class="kpi">Reports</div></div></a>
      </div>

      <div style="margin-top:16px" class="card-modern p-3">
        <h4 style="margin:0 0 8px 0">Recent activity</h4>
        <div class="text-muted small">No recent activity available — add marks to populate this feed.</div>
      </div>
    </div>

    <aside>
      <div class="card-modern p-3">
        <h5 class="small text-muted">Your profile</h5>
        <div style="display:flex;align-items:center;gap:12px;margin-top:8px">
          <div style="width:56px;height:56px;border-radius:10px;background:linear-gradient(90deg,var(--accent1),var(--accent2));display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700">VT</div>
          <div>
            <div style="font-weight:700"><?php echo e($_SESSION['admin']['name'] ?? $_SESSION['admin']['username']); ?></div>
            <div class="small text-muted">Admin</div>
          </div>
        </div>
        <div style="margin-top:12px;display:flex;gap:8px">
          <a class="btn-outline btn-pill small" href="create_admin.php" onclick="return confirm('This should be removed in production')">Create Admin</a>
          <a class="btn-primary btn-pill small" href="logout.php">Logout</a>
        </div>
      </div>
    </aside>
  </div>

  <div class="footer">VTU IA Management • Built for classrooms</div>
</main>

<script src="assets/js/main.js"></script>
</body></html>
