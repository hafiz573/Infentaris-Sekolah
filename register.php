<?php include 'db/config.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Inventaris Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-center">
                        <h3>Registrasi Akun Baru</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                            $username = trim($_POST['username']);
                            $password = trim($_POST['password']);
                            $full_name = trim($_POST['full_name']);
                            $confirm_password = trim($_POST['confirm_password']);

                            if (empty($username) || empty($password) || empty($full_name) || empty($confirm_password)) {
                                echo "<div class='alert alert-danger'>Semua field harus diisi!</div>";
                            } elseif ($password !== $confirm_password) {
                                echo "<div class='alert alert-danger'>Password tidak cocok!</div>";
                            } else {
                                try {
                                    $sql = "INSERT INTO users (username, password, full_name) VALUES (:username, :password, :full_name)";
                                    $stmt = $pdo->prepare($sql);
                                    
                                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                                    
                                    $stmt->bindParam(':username', $username);
                                    $stmt->bindParam(':password', $hashed_password);
                                    $stmt->bindParam(':full_name', $full_name);
                                    
                                    if ($stmt->execute()) {
                                        echo "<div class='alert alert-success'>Registrasi berhasil! Silakan <a href='login.php'>login</a>.</div>";
                                    } else {
                                        echo "<div class='alert alert-danger'>Terjadi kesalahan. Coba lagi.</div>";
                                    }
                                } catch (PDOException $e) {
                                    // Cek apakah error karena username sudah ada
                                    if ($e->getCode() == 23000) {
                                        echo "<div class='alert alert-danger'>Username sudah digunakan!</div>";
                                    } else {
                                        echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
                                    }
                                }
                            }
                        }
                        ?>
                        <form action="register.php" method="post">
                            <div class="mb-3">
                                <label for="full_name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="full_name" name="full_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Konfirmasi Password</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Daftar</button>
                        </form>
                        <div class="text-center mt-3">
                            <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>