<?php
require __DIR__.'/includes/bootstrap.php'; require_login();
$role=current_user()['role']; $name=current_user()['full_name'];
page_start('Dashboard'); show_flash();
?>
<div class="page-heading"><div><div class="eyebrow"><?=e(strtoupper(str_replace('_',' ',$role)))?></div><h1>Welcome, <?=e($name)?></h1><p class="muted">Your university portal at a glance.</p></div></div>
<?php if($role==='student'):
$q=$pdo->prepare('SELECT COUNT(*) n FROM registrations WHERE student_id=? AND status="enrolled"');$q->execute([current_user()['id']]);$courses=$q->fetch()['n'];
?>
<div class="stats"><div class="stat"><span>Registered courses</span><strong><?=$courses?></strong></div><div class="stat"><span>Academic level</span><strong>Student</strong></div><div class="stat"><span>Semester</span><strong>Current</strong></div></div>
<div class="cards"><a class="card" href="/student_portal/student/registration.php"><h3>Course registration</h3><p>Search course sections and add or drop courses within registration windows.</p></a><a class="card" href="/student_portal/student/schedule.php"><h3>My schedule</h3><p>View class days, times, rooms, and instructors.</p></a><a class="card" href="/student_portal/student/records.php"><h3>Academic records</h3><p>Review grades, holds, credits, and degree progress.</p></a></div>
<?php elseif($role==='faculty'): ?>
<div class="cards"><a class="card" href="/student_portal/faculty/classes.php"><h3>My classes</h3><p>View assigned sections and student rosters.</p></a><a class="card" href="/student_portal/faculty/attendance.php"><h3>Attendance</h3><p>Record attendance during the scheduled class time window.</p></a><a class="card" href="/student_portal/faculty/grades.php"><h3>Grade recording</h3><p>Enter grades during the configured grading window.</p></a></div>
<?php elseif($role==='admin'): ?>
<div class="cards"><a class="card" href="/student_portal/admin/students.php"><h3>Student management</h3><p>Search and maintain student records.</p></a><a class="card" href="/student_portal/admin/courses.php"><h3>Courses & sections</h3><p>Create course sections, assign faculty, and manage capacity.</p></a><a class="card" href="/student_portal/admin/semesters.php"><h3>Semesters & deadlines</h3><p>Configure registration and academic date windows.</p></a></div>
<?php else: ?>
<div class="cards"><a class="card" href="/student_portal/stat_department/reports.php"><h3>University overview</h3><p>Enrollment, faculty, department, and demographic statistics.</p></a><a class="card" href="/student_portal/stat_department/graduation.php"><h3>Graduation statistics</h3><p>Expected, eligible, pending, and completed graduates.</p></a><a class="card" href="/student_portal/stat_department/students.php"><h3>Student demographic records</h3><p>Search university-wide student records.</p></a></div>
<?php endif; ?>
<?php page_end(); ?>
