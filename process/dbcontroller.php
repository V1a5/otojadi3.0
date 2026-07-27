<?php
class dbcontroller
{
    private $host;
    private $user;
    private $password;
    private $database;
    private $port;
    private $koneksi;

    public function __construct()
    {
        $this->host = getenv('DB_HOST');
        $this->user = getenv('DB_USER');
        $this->password = getenv('DB_PASSWORD');
        $this->database = getenv('DB_NAME');
        // Kalau DB_PORT tidak di-set, fallback ke port default MySQL (3306)
        $this->port = getenv('DB_PORT') ?: 3306;

        try {
            $this->koneksi = $this->koneksiDB();

            if (!$this->koneksi || mysqli_connect_errno()) {
                $this->tampilkanHalamanMaintenance();
            }
        } catch (\Throwable $e) {
            // Tangkap semua error koneksi (termasuk mysqli_sql_exception
            // dan DNS resolve failure) supaya tidak muncul fatal error mentah
            $this->tampilkanHalamanMaintenance();
        }
    }

    private function tampilkanHalamanMaintenance()
    {
        http_response_code(503);
        echo "<!DOCTYPE html>
        <html lang='id'>
        <head>
            <meta charset='UTF-8'>
            <title>Sedang Pemeliharaan - Otojadi</title>
            <style>
                body { font-family: Arial, sans-serif; background:#0f2f2c; color:#e0f5f2; display:flex; align-items:center; justify-content:center; height:100vh; margin:0; text-align:center; }
                .box { max-width: 480px; padding: 32px; }
                h1 { font-size: 22px; margin-bottom: 12px; }
                p { font-size: 15px; opacity: 0.85; line-height: 1.5; }
            </style>
        </head>
        <body>
            <div class='box'>
                <h1>🔧 Sedang Pemeliharaan</h1>
                <p>Server database kami sedang tidak dapat diakses sementara.<br>
                Silakan coba lagi dalam beberapa menit.</p>
            </div>
        </body>
        </html>";
        exit;
    }

    public function getLastInsertId()
    {
        return mysqli_insert_id($this->koneksi);
    }

    public function getAffectedRows()
    {
        return mysqli_affected_rows($this->koneksi);
    }

    public function koneksiDB()
    {
        // Aiven mewajibkan koneksi SSL. mysqli_connect() biasa akan
        // "hang" lalu timeout kalau dipakai tanpa SSL ke server yang
        // mewajibkan SSL, sehingga perlu inisialisasi manual di sini.
        $koneksi = mysqli_init();

        // Supaya tidak perlu upload file CA certificate terpisah ke server,
        // matikan verifikasi strict certificate (tetap terenkripsi via SSL,
        // hanya saja tidak verifikasi identitas certificate secara ketat).
        mysqli_options($koneksi, MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, false);

        // Aktifkan SSL tanpa file cert/key spesifik (biarkan null semua)
        mysqli_ssl_set($koneksi, null, null, null, null, null);

        // Connect dengan flag MYSQLI_CLIENT_SSL supaya SSL benar-benar dipakai
        $connected = mysqli_real_connect(
            $koneksi,
            $this->host,
            $this->user,
            $this->password,
            $this->database,
            (int) $this->port,
            null,
            MYSQLI_CLIENT_SSL
        );

        if (!$connected) {
            return false;
        }

        return $koneksi;
    }

    public function getALL($sql)
    {
        $result = mysqli_query($this->koneksi, $sql);
        $data = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function getITEM($sql)
    {
        $result = mysqli_query($this->koneksi, $sql);
        if ($result) {
            return mysqli_fetch_assoc($result);
        }
        return null;
    }

    public function rowCOUNT($sql)
    {
        $result = mysqli_query($this->koneksi, $sql);
        return $result ? mysqli_num_rows($result) : 0;
    }

    public function runSQL($sql)
    {
        return mysqli_query($this->koneksi, $sql);
    }

    // Fungsi Existing (menggunakan prepared statement prosedural)
    public function addToFavorite($userId, $productId)
    {
        $sql = "INSERT INTO favorite (id_user, id_barang) VALUES (?, ?)";
        $stmt = mysqli_prepare($this->koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $userId, $productId);
        return mysqli_stmt_execute($stmt);
    }

    // Fungsi Existing (menggunakan prepared statement prosedural)
    public function removeFromFavorite($userId, $productId)
    {
        $sql = "DELETE FROM favorite WHERE id_user = ? AND id_barang = ?";
        $stmt = mysqli_prepare($this->koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $userId, $productId);
        return mysqli_stmt_execute($stmt);
    }

    // Fungsi Existing (menggunakan prepared statement prosedural)
    public function isInFavorite($userId, $productId)
    {
        $sql = "SELECT COUNT(*) AS count FROM favorite WHERE id_user = ? AND id_barang = ?";
        $stmt = mysqli_prepare($this->koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $userId, $productId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        return $row['count'] > 0;
    }

    // Fungsi Existing
    public function runQuery($query){
        $result = mysqli_query($this->koneksi, $query);

        if ($result === TRUE) {
            return true;
        } elseif (is_object($result) && mysqli_num_rows($result) > 0) {
            $data = [];
            while($row = mysqli_fetch_assoc($result)){
                $data[] = $row;
            }
            return $data;
        } else {
            return false;
        }
    }

    // 🔄 REVISI: AKTIFKAN SUBSCRIPTION USER (Dibuat konsisten menggunakan gaya prosedural)
    public function activateSubscription($user_id, $plan)
    {
        switch ($plan) {
            case '1 Month':
                $months = 1;
                break;

            case '3 Months':
                $months = 3;
                break;

            case '6 Months':
                $months = 6;
                break;

            case '12 Months':
                $months = 12;
                break;

            default:
                return false;
        }

        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d', strtotime("+$months months"));

        $query = "
            UPDATE user
            SET
                is_subscribed = 1,
                subscription_start = ?,
                subscription_end = ?,
                updated_at = NOW()
            WHERE id = ?
        ";

        $stmt = mysqli_prepare($this->koneksi, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "ssi",
            $start_date,
            $end_date,
            $user_id
        );

        return mysqli_stmt_execute($stmt);
    }

    // 🔄 REVISI: AMBIL PLAN DARI ORDER (Dibuat konsisten menggunakan gaya prosedural)
    public function getPlanByOrderId($order_id) {
        $sql = "SELECT plan FROM orders WHERE order_id = ?";
        $stmt = mysqli_prepare($this->koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "s", $order_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        $row = mysqli_fetch_assoc($result);
        return $row['plan'] ?? null;
    }

    // 🔄 REVISI: AMBIL USER_ID DARI ORDER_ID (Dibuat konsisten menggunakan gaya prosedural)
    public function getUserIdByOrderId($order_id) {
        $sql = "SELECT user_id FROM orders WHERE order_id = ?";
        $stmt = mysqli_prepare($this->koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "s", $order_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        $row = mysqli_fetch_assoc($result);
        return $row['user_id'] ?? null;
    }

    // ➕ BARU: UPDATE STATUS ORDER (Penting untuk notifikasi Midtrans)
    public function updateOrderStatus($order_id, $status, $fraud_status = null){
    $query = "
            UPDATE orders
            SET
                status = ?,
                fraud_status = ?,
                updated_at = NOW()
            WHERE order_id = ?
        ";

        $stmt = mysqli_prepare($this->koneksi, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $status,
            $fraud_status,
            $order_id
        );

        return mysqli_stmt_execute($stmt);
    }
    
    // Fungsi Existing (sudah benar menggunakan prepared statement prosedural)
    public function saveOrder($user_id, $order_id, $plan, $price)
    {
        $query = "INSERT INTO orders (user_id, order_id, plan, amount, status, created_at) 
                  VALUES (?, ?, ?, ?, 'pending', NOW())";
        
        $stmt = mysqli_prepare($this->koneksi, $query);
        // 'i' = integer (user_id), 's' = string (order_id, plan), 'd' = double/decimal (price)
        mysqli_stmt_bind_param($stmt, "issd", $user_id, $order_id, $plan, $price);
        
        return mysqli_stmt_execute($stmt);
    }

    public function getOrder($order_id) {
        $query = "SELECT * FROM orders WHERE order_id = ?";

        $stmt = mysqli_prepare($this->koneksi, $query);

        mysqli_stmt_bind_param($stmt, "s", $order_id);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        return mysqli_fetch_assoc($result);
    }

    public function isOrderPaid($order_id) {
        $query = "
            SELECT status
            FROM orders
            WHERE order_id = ?
        ";

        $stmt = mysqli_prepare($this->koneksi, $query);

        mysqli_stmt_bind_param($stmt, "s", $order_id);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        $row = mysqli_fetch_assoc($result);

        return $row && $row['status'] == 'settlement';
    }
}