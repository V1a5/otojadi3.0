<?php
require_once "../../../process/dbcontroller.php";
$db = new dbcontroller;

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql_barang = "DELETE FROM product WHERE id = $id";
    $db->runSQL($sql_barang);

    header("Location: select.php");
}
?>