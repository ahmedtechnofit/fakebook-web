<?php
session_start();
session_destroy(); // تدمير الجلسة
header("Location: sign_in.php"); // إعادة توجيه إلى صفحة تسجيل الدخول
exit();
?>
