<?php
require __DIR__.'/includes/bootstrap.php';
$hash=password_hash('PortalDemo!2026',PASSWORD_DEFAULT);
$pdo->prepare("UPDATE users SET password_hash=? WHERE email IN ('admin@northfieldstate.edu','professor@northfieldstate.edu','student@northfieldstate.edu','stats@northfieldstate.edu')")->execute([$hash]);
echo 'Demo passwords configured. Sign in with admin@northfieldstate.edu, professor@northfieldstate.edu, student@northfieldstate.edu, or stats@northfieldstate.edu. Password: PortalDemo!2026. DELETE setup.php now.';
