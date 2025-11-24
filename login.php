<?php
require_once __DIR__.'/includes/db.php';
$err='';

if($_SERVER['REQUEST_METHOD']==='POST'){
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  $stmt = $conn->prepare("SELECT id,username,password_hash,name FROM admins WHERE username=?");
  $stmt->bind_param('s',$username); 
  $stmt->execute(); 
  $res = $stmt->get_result();

  if($res && $res->num_rows === 1){
    $row = $res->fetch_assoc();

    if(password_verify($password,$row['password_hash'])){
      $_SESSION['admin']=[
        'id'=>$row['id'],
        'username'=>$row['username'],
        'name'=>$row['name']
      ];

      $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
      $prefix = ($base === '' || $base === '/') ? '' : $base;
      header('Location: '.($prefix ? $prefix.'/' : '').'index.php');
      exit;
    }
  }

  $err='Invalid username or password';
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Login | VTU IA</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body style="background:linear-gradient(180deg,#eef6ff,#f7f9fc)">

<div class="container-main" style="min-height:72vh;display:flex;align-items:center;justify-content:center">
  <div style="max-width:980px;width:100%;display:grid;grid-template-columns:420px 1fr;gap:20px;align-items:center">

    <!-- LEFT CARD -->
    <div class="card-modern" style="padding:28px;">
      <h3>Welcome</h3>
      <p class="text-muted small">Login to manage students, subjects and IA marks</p>

      <?php if($err): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div>
      <?php endif; ?>

      <form method="post" style="margin-top:8px" novalidate>
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input name="username" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input name="password" type="password" class="form-control" required>
        </div>

        <div style="display:flex;gap:8px">
          <button class="btn btn-primary btn-pill" style="flex:1">Login</button>

          <button type="button" 
                  class="btn btn-outline-secondary btn-pill" 
                  data-bs-toggle="modal" 
                  data-bs-target="#needAccountModal">Need an account?</button>
        </div>

        <div style="margin-top:8px">
          <a href="students/login.php" class="small">Student login</a>
        </div>
      </form>
    </div>

    <!-- RIGHT CARD -->
    <div class="card-modern" style="padding:24px;display:flex;flex-direction:column;gap:12px;align-items:flex-start;">
      <h4 class="small text-muted">Quick actions</h4>

      <div class="grid" style="grid-template-columns:1fr 1fr">
        <div class="card-modern small p-3"><strong>Students</strong><div class="text-muted small">Add and view students</div></div>
        <div class="card-modern small p-3"><strong>Subjects</strong><div class="text-muted small">Add and view subjects</div></div>
        <div class="card-modern small p-3"><strong>Marks</strong><div class="text-muted small">Enter IA marks</div></div>
        <div class="card-modern small p-3"><strong>Reports</strong><div class="text-muted small">Export and print</div></div>
      </div>

      <div class="text-muted small">Tip: Toggle dark mode after login from top-right.</div>
    </div>

  </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="needAccountModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Request admin account</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p>Copy the message below and send it to your admin.</p>

        <textarea id="reqMsg" class="form-control" rows="6">Hi — please create an admin account for me on the VTU IA app.

Name:
Username (desired):
Email (optional):
Reason:

Thanks,
[Your name]</textarea>
      </div>

      <div class="modal-footer" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">

        <button class="btn btn-secondary" id="copyReqBtn" type="button">Copy</button>

        <a id="openDesktopEmailBtn"
           class="btn btn-outline-primary"
           href="mailto:admin@example.com?subject=Request%20for%20admin%20account"
           target="_blank">Open desktop email</a>

        <a id="openGmailBtn"
           class="btn btn-primary"
           href="https://mail.google.com/mail/?view=cm&fs=1&to=admin@example.com&su=Request%20for%20admin%20account"
           target="_blank" rel="noopener">Open in Gmail</a>

        <div id="emailHint" style="margin-left:auto;color:#666;font-size:.9rem;display:none">
          If nothing opened, copy the message and paste manually.
        </div>

      </div>

    </div>
  </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function(){

  // COPY BUTTON
  const copyBtn = document.getElementById('copyReqBtn');
  if(copyBtn){
    copyBtn.addEventListener('click', function(){
      const t = document.getElementById('reqMsg');
      t.select();
      document.execCommand('copy');
      this.textContent = 'Copied!';
      setTimeout(()=> this.textContent = 'Copy', 1500);
    });
  }

  // EMAIL HINT
  const hint = document.getElementById('emailHint');
  function showHint(){
    hint.style.display='block';
    setTimeout(()=> hint.style.display='none',4000);
  }

  document.getElementById('openDesktopEmailBtn')
    ?.addEventListener('click', ()=> setTimeout(showHint,800));

  document.getElementById('openGmailBtn')
    ?.addEventListener('click', ()=> setTimeout(showHint,1200));

});
</script>

</body>
</html>
