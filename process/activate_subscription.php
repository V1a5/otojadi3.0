<?php
session_start();

require_once __DIR__ . "/dbcontroller.php";

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../../login.php");
    exit;
}

$db = new dbcontroller();

$user_id = $_SESSION['iduser'];

// Ambil data subscription terbaru
$user = $db->getITEM("
    SELECT
        is_subscribed,
        subscription_end
    FROM user
    WHERE id = $user_id
");

if (!$user) {
    header("Location: ../../login.php");
    exit;
}

// Cek apakah subscription masih aktif
if (
    $user['is_subscribed'] == 1 &&
    strtotime($user['subscription_end']) >= strtotime(date("Y-m-d"))
) {

    header("Location: ../client/myworkspace.php?activated=1");
    exit;
}

// Jika sudah expired
$db->runSQL("
    UPDATE user
    SET
        is_subscribed = 0
    WHERE id = $user_id
");

header("Location: ../client/subscribe.php");
exit;