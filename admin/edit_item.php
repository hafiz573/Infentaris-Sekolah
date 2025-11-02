<!-- Halaman Edit Item -->
<?php
include '../db/config.php';
include '../process/_auth.php';

if (!$_SESSION['is_admin']) {
    header("location: ../index.php");
    exit;
}

$item = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $item_id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM items WHERE id = :id");
    $stmt->bindParam(':id', $item_id);
    $stmt->execute();
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$item) {
    echo "Barang tidak ditemukan.";
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $stock = trim($_POST['stock']);

    if (!empty($name) && !empty($stock) && is_numeric($stock)) {
        $sql = "UPDATE items SET name = :name, description = :description, stock = :stock WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':stock', $stock);
        $stmt->bindParam(':id', $item_id);
        
        if ($stmt->execute()) {
            header("location: index.php");
            exit;
        } else {
            $error_msg = "Gagal memperbarui barang.";
        }
    } else {
        $error_msg = "Nama dan stok harus diisi dengan benar.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Admin Panel</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <h1>Edit Barang</h1>
        <a href="index.php" class="btn btn-secondary mb-3">Kembali</a>

        <?php if (isset($error_msg)): ?>
            <div class="alert alert-danger"><?php echo $error_msg; ?></div>
        <?php endif; ?>

        <form action="edit_item.php?id=<?php echo $item['id']; ?>" method="post">
            <div class="mb-3">
                <label for="name" class="form-label">Nama Barang</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($item['name']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="description" name="description"><?php echo htmlspecialchars($item['description']); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="stock" class="form-label">Stok</label>
                <input type="number" class="form-control" id="stock" name="stock" value="<?php echo $item['stock']; ?>" required min="0">
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</body>
</html>