<?php
include '../db/config.php';
include '../process/_auth.php';

// Cek apakah user adalah admin
if (!$_SESSION['is_admin']) {
    header("location: ../index.php");
    exit;
}

// Ambil semua transaksi
 $stmt = $pdo->query("
    SELECT t.id, u.full_name, i.name, t.borrow_date, t.return_date, t.status
    FROM transactions t
    JOIN users u ON t.user_id = u.id
    JOIN items i ON t.item_id = i.id
    ORDER BY t.borrow_date DESC
");
 $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Inventaris Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">Inventaris Sekolah</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="navbar-text me-3">Admin: <strong><?php echo htmlspecialchars($_SESSION['full_name']); ?></strong></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Admin Panel</h1>
        <div class="mb-3">
            <a href="add_item.php" class="btn btn-primary">+ Tambah Barang Baru</a>
            <a href="../index.php" class="btn btn-secondary">Kembali ke Dashboard User</a>
        </div>

        <h3>List Barang</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID Barang</th>
                    <th>Nama Barang</th>
                    <th>Deskripsi</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt_items = $pdo->query("SELECT * FROM items");
                $items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);
                foreach ($items as $item): ?>
                    <tr>
                        <td><?php echo $item['id']; ?></td>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><?php echo htmlspecialchars($item['description']); ?></td>
                        <td><?php echo $item['stock']; ?></td>
                        <td>
                            <a href="edit_item.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="delete_item.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus barang ini?');">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <br><br><br><br>
        <h3>Semua Transaksi Peminjaman</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Peminjam</th>
                    <th>Barang</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transactions as $trans): ?>
                    <tr>
                        <td><?php echo $trans['id']; ?></td>
                        <td><?php echo htmlspecialchars($trans['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($trans['name']); ?></td>
                        <td><?php echo date('d M Y H:i', strtotime($trans['borrow_date'])); ?></td>
                        <td><?php echo $trans['return_date'] ? date('d M Y H:i', strtotime($trans['return_date'])) : '-'; ?></td>
                        <td>
                            <span class="badge bg-<?php echo $trans['status'] == 'dipinjam' ? 'warning' : 'success'; ?>">
                                <?php echo ucfirst($trans['status']); ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>