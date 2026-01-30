<?php
require_once __DIR__ . '/../functions/auth.php';

logout_user();
header('Location: ../pages/login.php?success=' . urlencode('Logged out successfully'));
exit;
?>
