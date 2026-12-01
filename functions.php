<?php
function e(?string $v): string { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function redirect(string $to): never { header("Location: $to"); exit; }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
        !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Invalid form token. Please go back and try again.');
    }
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void { if (!current_user()) redirect('/student_portal/login.php'); }
function require_role(array $roles): void {
    require_login();
    if (!in_array(current_user()['role'], $roles, true)) { http_response_code(403); exit('You do not have permission to access this page.'); }
}
function log_activity(PDO $pdo, string $action, string $detail = ''): void {
    $u = current_user();
    $stmt = $pdo->prepare('INSERT INTO activity_logs(user_id, action, details, ip_address) VALUES(?,?,?,?)');
    $stmt->execute([$u['id'] ?? null, $action, $detail, $_SERVER['REMOTE_ADDR'] ?? null]);
}
function page_start(string $title): void {
    $u = current_user();
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' | Student Portal</title><link rel="stylesheet" href="/student_portal/assets/css/style.css"></head><body>';
    if ($u) {
        echo '<header class="topbar"><a class="brand" href="/student_portal/dashboard.php">Northfield State University</a><div>'.e($u['full_name']).' · '.e(ucwords(str_replace('_',' ',$u['role']))).' <a class="logout" href="/student_portal/logout.php">Sign out</a></div></header><div class="layout"><aside class="sidebar"><a href="/student_portal/dashboard.php">Dashboard</a>';
        $menus = [
            'student'=>['/student_portal/student/registration.php'=>'Course registration','/student_portal/student/schedule.php'=>'My schedule','/student_portal/student/records.php'=>'Academic records','/student_portal/student/appointments.php'=>'Appointments','/student_portal/student/profile.php'=>'My profile'],
            'faculty'=>['/student_portal/faculty/classes.php'=>'My classes','/student_portal/faculty/attendance.php'=>'Attendance','/student_portal/faculty/grades.php'=>'Grades','/student_portal/faculty/availability.php'=>'Appointment availability'],
            'admin'=>['/student_portal/admin/students.php'=>'Students','/student_portal/admin/courses.php'=>'Courses & sections','/student_portal/admin/semesters.php'=>'Semesters & deadlines','/student_portal/admin/accounts.php'=>'Accounts & activity'],
            'stat_department'=>['/student_portal/stat_department/reports.php'=>'University statistics','/student_portal/stat_department/graduation.php'=>'Graduation statistics','/student_portal/stat_department/students.php'=>'Demographic records']
        ];
        foreach ($menus[$u['role']] ?? [] as $url=>$label) echo '<a href="'.e($url).'">'.e($label).'</a>';
        echo '</aside><main class="content">';
    }
}
function page_end(): void {
    if (current_user()) echo '</main></div>';
    echo '<script src="/student_portal/assets/js/app.js"></script></body></html>';
}
function flash(string $message, string $type='success'): void { $_SESSION['flash']=['message'=>$message,'type'=>$type]; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) { $f=$_SESSION['flash']; echo '<div class="notice '.e($f['type']).'">'.e($f['message']).'</div>'; unset($_SESSION['flash']); }
}
