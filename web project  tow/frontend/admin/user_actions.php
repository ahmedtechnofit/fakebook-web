<?php
session_start();
require_once('../../classes.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = unserialize($_SESSION["user"]);
    $action = $_POST["action"] ?? '';
    $user_id = $_POST["user_id"] ?? '';

    if ($action === "ban") {
        $user->ban_user($user_id); // قم بإنشاء هذه الدالة داخل الكلاس
        header("Location: dashboard.php?msg=User Banned");
        exit;
    } elseif ($action === "delete") {
        $user->delete_user($user_id); // قم بإنشاء هذه الدالة أيضًا داخل الكلاس
        header("Location: dashboard.php?msg=User Deleted");
        exit;
    }
}
?>
