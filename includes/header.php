<?php
include __DIR__ . "/../config/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ระบบจัดการนักเรียน</title>
</head>
<body>
  <h1>ระบบจัดการนักเรียน</h1>
  <nav>
    <a href="/studentmenagement/index.php">หน้าแรก</a>
    <a href="/studentmenagement/students/index.php">นักเรียน</a>
    <a href="/studentmenagement/subjects/index.php">วิชา</a>
    <a href="/studentmenagement/enrollment/index.php">การลงทะเบียน</a>
    <?php if (!empty($_SESSION['user_id'])): ?>
      <a href="<?= htmlspecialchars($BASE) ?>/logout.php">ออกจากระบบ</a>
    <?php endif; ?>
  </nav>
</body>
</html>
