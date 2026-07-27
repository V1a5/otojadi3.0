<?php
// Matikan display error agar tidak merusak format JSON
// ini_set('display_errors', 0);
// ini_set('log_errors', 1); // Error akan dicatat di server log, bukan di layar
// error_reporting(E_ALL);

session_start();

// Pastikan tidak ada spasi atau baris kosong sebelum <?php di file yang di-include
require_once __DIR__ . "/dbcontroller.php";
require_once __DIR__ . "/../vendor/autoload.php"; 
require_once __DIR__ . "/midtrans_config.php";

// Set header JSON di awal
header('Content-Type: application/json');

try {
    // 1. Cek User Login
    // Jika user belum login (session iduser tidak ada), tolak request
    if (!isset($_SESSION['iduser'])) {
        throw new Exception("Anda harus login terlebih dahulu.");
    }

    $db = new dbcontroller();
    
    // Ambil raw input
    $inputRaw = file_get_contents("php://input");
    $data = json_decode($inputRaw, true);

    // 2. Validasi Parameter
    if (!is_array($data)) {
        throw new Exception("Format data tidak valid.");
    }

    $plan = $data['plan'] ?? null;

    if (!$plan) {
        throw new Exception("Plan tidak valid.");
    }

    // 3. Tentukan harga dari server, bukan dari client
    $planPrices = [
        '1 Month'  => 9000,
        '3 Months' => 25000,
        '6 Months' => 48000,
        '12 Months' => 98000,
    ];

    if (!isset($planPrices[$plan])) {
        throw new Exception("Plan tidak dikenali.");
    }

    $price = $planPrices[$plan];

    $order_id = "ORDER-" . uniqid() . "-" . time(); // Tambah time agar unik

    // 3. Siapkan Transaksi Midtrans
    $transaction = [
        'transaction_details' => [
            'order_id' => $order_id,
            'gross_amount' => $price
        ],
        'item_details' => [[
            'id' => $plan,
            'price' => $price,
            'quantity' => 1,
            'name' => "Langganan " . $plan
        ]],
        'customer_details' => [
            'first_name' => $_SESSION['name'] ?? "Customer",
            'email' => $_SESSION['email'] ?? "customer@example.com"
        ]
    ];

    // 4. Generate Snap Token
    // Pastikan class Midtrans\Snap sudah terload via autoload atau require
    $snapToken = \Midtrans\Snap::getSnapToken($transaction);

    // 5. Simpan Order ke Database
    // Pastikan function saveOrder return true/sukses, atau handle errornya
    $db->saveOrder($_SESSION['iduser'], $order_id, $plan, $price);

    // Kirim response sukses
    echo json_encode([
        'status' => 'success',
        'snapToken' => $snapToken,
        'order_id' => $order_id
    ]);

} catch (\Exception $e) {
    // Tangkap error logic (seperti user belum login)
    http_response_code(400); // Bad Request
    echo json_encode(['error' => $e->getMessage()]);
} catch (\Throwable $t) {
    // Tangkap error fatal PHP lainnya
    http_response_code(500); // Server Error
    echo json_encode(['error' => $t->getMessage()]);
}
exit;