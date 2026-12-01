<?php
require __DIR__.'/includes/bootstrap.php';
if (current_user()) redirect('/student_portal/dashboard.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $email=strtolower(trim($_POST['email'] ?? '')); $role=$_POST['role'] ?? '';
    $allowed=['student','faculty','admin','stat_department'];
    if (!in_array($role,$allowed,true)) $error='Choose a valid account type.';
    else {
        $q=$pdo->prepare('SELECT * FROM users WHERE email=? AND role=? LIMIT 1'); $q->execute([$email,$role]); $u=$q->fetch();
        if (!$u) $error='Invalid email, password, or account type.';
        elseif ($u['locked_until'] && strtotime($u['locked_until']) > time()) $error='Your account is locked until '.$u['locked_until'].'.';
        elseif (password_verify($_POST['password'] ?? '',$u['password_hash'])) {
            $pdo->prepare('UPDATE users SET failed_attempts=0,locked_until=NULL,last_login=NOW() WHERE id=?')->execute([$u['id']]);
            session_regenerate_id(true);
            $_SESSION['user']=['id'=>$u['id'],'email'=>$u['email'],'full_name'=>$u['full_name'],'role'=>$u['role']];
            log_activity($pdo,'login','Successful login'); redirect('/student_portal/dashboard.php');
        } else {
            $attempts=(int)$u['failed_attempts']+1; $locked=$attempts>=3 ? date('Y-m-d H:i:s',time()+1800) : null;
            $pdo->prepare('UPDATE users SET failed_attempts=?,locked_until=? WHERE id=?')->execute([$locked?0:$attempts,$locked,$u['id']]);
            log_activity($pdo,'login_failed','Failed login attempt');
            $error=$locked ? 'Three failed attempts. Account locked for 30 minutes.' : 'Invalid email or password. Attempt '.($attempts).' of 3.';
        }
    }
}
page_start('Sign in');
?>
<div class="auth-wrap"><section class="auth-card"><div class="eyebrow">NORTHFIELD STATE UNIVERSITY</div><h1>Student Portal</h1><p class="muted">Sign in to Northfield State University using your assigned university account.</p>
<?php if($error): ?><div class="notice error"><?=e($error)?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<label>Account type<select name="role" required><option value="">Select a role</option><option value="student">Student</option><option value="faculty">Faculty / Professor</option><option value="admin">Administrator</option><option value="stat_department">Statistical Department</option></select></label>
<label>Northfield State University email<input type="email" name="email" required autocomplete="username"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label>
<button class="primary full">Sign in</button></form>
<p class="small muted">Forgot your password? Contact your administrator to request a reset. Email-code reset requires an institution SMTP configuration.</p></section></div>
<?php page_end(); ?>
