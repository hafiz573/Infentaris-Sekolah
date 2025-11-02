<?php
include 'db/config.php';
include 'process/_auth.php'; // Pastikan sudah login

// Proses peminjaman
if (isset($_GET['borrow_id'])) {
    $item_id = $_GET['borrow_id'];
    try {
        $pdo->beginTransaction();
        
        // Cek stok
        $stmt_item = $pdo->prepare("SELECT stock FROM items WHERE id = ?");
        $stmt_item->execute([$item_id]);
        $item = $stmt_item->fetch(PDO::FETCH_ASSOC);

        if ($item && $item['stock'] > 0) {
            // Tambah transaksi
            $stmt_trans = $pdo->prepare("INSERT INTO transactions (user_id, item_id, status) VALUES (?, ?, 'dipinjam')");
            $stmt_trans->execute([$_SESSION['user_id'], $item_id]);

            // Kurangi stok
            $stmt_update_stock = $pdo->prepare("UPDATE items SET stock = stock - 1 WHERE id = ?");
            $stmt_update_stock->execute([$item_id]);
            
            $pdo->commit();
            $success_msg = "Barang berhasil dipinjam!";
        } else {
            $error_msg = "Stok barang habis!";
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        $error_msg = "Gagal meminjam barang: " . $e->getMessage();
    }
}

// Proses pengembalian
if (isset($_GET['return_id'])) {
    $transaction_id = $_GET['return_id'];
    try {
        $pdo->beginTransaction();

        // Ambil info transaksi
        $stmt_trans = $pdo->prepare("SELECT item_id FROM transactions WHERE id = ? AND user_id = ? AND status = 'dipinjam'");
        $stmt_trans->execute([$transaction_id, $_SESSION['user_id']]);
        $trans = $stmt_trans->fetch(PDO::FETCH_ASSOC);

        if ($trans) {
            // Update transaksi
            $stmt_update_trans = $pdo->prepare("UPDATE transactions SET status = 'dikembalikan', return_date = NOW() WHERE id = ?");
            $stmt_update_trans->execute([$transaction_id]);

            // Tambah stok
            $stmt_update_stock = $pdo->prepare("UPDATE items SET stock = stock + 1 WHERE id = ?");
            $stmt_update_stock->execute([$trans['item_id']]);

            $pdo->commit();
            $success_msg = "Barang berhasil dikembalikan!";
        } else {
            $error_msg = "Data transaksi tidak valid.";
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        $error_msg = "Gagal mengembalikan barang: " . $e->getMessage();
    }
}

// Ambil data barang yang tersedia
 $stmt_items = $pdo->query("SELECT * FROM items WHERE stock > 0");
 $available_items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);

// Ambil data transaksi user yang sedang dipinjam
 $stmt_my_items = $pdo->prepare("
    SELECT t.id, i.name, t.borrow_date 
    FROM transactions t
    JOIN items i ON t.item_id = i.id
    WHERE t.user_id = ? AND t.status = 'dipinjam'
");
 $stmt_my_items->execute([$_SESSION['user_id']]);
 $my_items = $stmt_my_items->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Inventaris Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Inventaris Sekolah</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="navbar-text me-3">Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['full_name']); ?></strong></span>
                    </li>
                    <?php if ($_SESSION['is_admin']): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="admin/">Admin Panel</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if (isset($success_msg)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $success_msg; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($error_msg)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $error_msg; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <h2>Barang Tersedia untuk Dipinjam</h2>
        <div class="row">
            <?php if (empty($available_items)): ?>
                <p>Tidak ada barang yang tersedia saat ini.</p>
            <?php else: ?>
                <?php foreach ($available_items as $item): ?>
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($item['description']); ?></p>
                                <p class="card-text"><small class="text-muted">Stok: <?php echo $item['stock']; ?></small></p>
                                <a href="?borrow_id=<?php echo $item['id']; ?>" class="btn btn-primary btn-sm" onclick="return confirm('Yakin ingin meminjam barang ini?')">Pinjam</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <hr class="my-4">

        <h2>Barang Saya Pinjam</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Tanggal Pinjam</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($my_items)): ?>
                    <tr>
                        <td colspan="3" class="text-center">Anda tidak meminjam barang apapun.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($my_items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo date('d M Y H:i', strtotime($item['borrow_date'])); ?></td>
                            <td>
                                <a href="?return_id=<?php echo $item['id']; ?>" class="btn btn-success btn-sm" onclick="return confirm('Yakin ingin mengembalikan barang ini?')">Kembalikan</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>