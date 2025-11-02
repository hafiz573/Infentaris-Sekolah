<?php include 'db/config.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventaris Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-center">
                        <h3>Login</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                            $username = trim($_POST['username']);
                            $password = trim($_POST['password']);

                            if (empty($username) || empty($password)) {
                                echo "<div class='alert alert-danger'>Username dan password harus diisi!</div>";
                            } else {
                                try {
                                    $sql = "SELECT * FROM users WHERE username = :username";
                                    $stmt = $pdo->prepare($sql);
                                    $stmt->bindParam(':username', $username);
                                    $stmt->execute();

                                    if ($stmt->rowCount() == 1) {
                                        $user = $stmt->fetch(PDO::FETCH_ASSOC);
                                        if (password_verify($password, $user['password'])) {
                                            // Password benar, buat session
                                            $_SESSION['user_id'] = $user['id'];
                                            $_SESSION['username'] = $user['username'];
                                            $_SESSION['full_name'] = $user['full_name'];
                                            $_SESSION['is_admin'] = $user['is_admin'];

                                            // Redirect ke index
                                            header("location: index.php");
                                            exit();
                                        } else {
                                            echo "<div class='alert alert-danger'>Password salah!</div>";
                                        }
                                    } else {
                                        echo "<div class='alert alert-danger'>Username tidak ditemukan!</div>";
                                    }
                                } catch (PDOException $e) {
                                    echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
                                }
                            }
                        }
                        ?>
                        <form action="login.php" method="post">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Login</button>
                        </form>
                        <div class="text-center mt-3">
                            <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>