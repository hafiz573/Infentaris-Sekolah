<!-- Hapus items -->
<?php
include '../db/config.php';
include '../process/_auth.php';

if (!$_SESSION['is_admin']) {
    header("location: ../index.php");
    exit;
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $item_id = $_GET['id'];

    // Hapus item dari database
    $sql = "DELETE FROM items WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $item_id);

    if ($stmt->execute()) {
        header("location: index.php");
        exit;
    } else {
        echo "Gagal menghapus barang.";
    }
} else {
    echo "ID barang tidak valid.";
}