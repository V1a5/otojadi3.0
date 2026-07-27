<?php

require_once __DIR__ . '/midtrans_config.php';
require_once __DIR__ . '/dbcontroller.php';

header("Content-Type: application/json");

$db = new dbcontroller();

try {

    // Ambil body JSON dari Midtrans
    $json = file_get_contents("php://input");

    if (!$json) {
        throw new Exception("Empty request.");
    }

    $notif = json_decode($json, true);

    if (!$notif) {
        throw new Exception("Invalid JSON.");
    }

    // Ambil data
    $order_id = $notif['order_id'] ?? null;
    $status_code = $notif['status_code'] ?? null;
    $gross_amount = $notif['gross_amount'] ?? null;
    $signature_key = $notif['signature_key'] ?? null;
    $transaction_status = $notif['transaction_status'] ?? null;
    $fraud_status = $notif['fraud_status'] ?? null;

    if (!$order_id) {
        throw new Exception("Order ID kosong.");
    }

    /*
    ============================================
    VERIFIKASI SIGNATURE MIDTRANS
    ============================================
    */

    $localSignature = hash(
        "sha512",
        $order_id .
        $status_code .
        $gross_amount .
        \Midtrans\Config::$serverKey
    );

    if ($signature_key !== $localSignature) {
        http_response_code(403);

        echo json_encode([
            "status" => "error",
            "message" => "Invalid Signature"
        ]);

        exit;
    }

    /*
    ============================================
    CEK ORDER
    ============================================
    */

    $user_id = $db->getUserIdByOrderId($order_id);
    $plan = $db->getPlanByOrderId($order_id);

    if (!$user_id || !$plan) {

        http_response_code(404);

        echo json_encode([
            "status"=>"error",
            "message"=>"Order tidak ditemukan"
        ]);

        exit;
    }

    /*
    ============================================
    UPDATE STATUS ORDER
    ============================================
    */

    $db->updateOrderStatus($order_id, $transaction_status);

    /*
    ============================================
    HANDLE STATUS PEMBAYARAN
    ============================================
    */

    switch ($transaction_status) {

        case "capture":

            if ($fraud_status == "accept") {
                $db->activateSubscription($user_id, $plan);
            }

            break;

        case "settlement":

            $db->activateSubscription($user_id, $plan);

            break;

        case "pending":

            // hanya update status
            break;

        case "expire":

            // hanya update status
            break;

        case "cancel":

            // hanya update status
            break;

        case "deny":

            // hanya update status
            break;
    }

    http_response_code(200);

    echo json_encode([
        "status"=>"success"
    ]);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "status"=>"error",
        "message"=>$e->getMessage()
    ]);
}