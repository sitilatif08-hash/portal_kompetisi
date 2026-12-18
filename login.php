
<?php
require_once "config.php";

$db = new Database();
$pdo = $db->getConnection();

if (isset($_SESSION['login'])) {
    header("Location: " . $_SESSION['role'] . "/index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['user'] ?? '');
    $pass = $_POST['pass'] ?? '';
    $role = $_POST['role'] ?? '';

    if (!in_array($role, ['admin', 'guru', 'siswa'], true)) {
        $error = "Pilih hak akses yang benar.";
    } else {
        $stmt = $pdo->prepare(
            "SELECT * FROM users WHERE user = ? AND role = ? LIMIT 1"
        );

        $stmt->execute([$user, $role]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        $valid = false;

        if ($data) {
            if (password_verify($pass, $data['pass'])) {
                $valid = true;
            } elseif (md5($pass) === $data['pass']) {
                $valid = true;

                $hash = password_hash($pass, PASSWORD_DEFAULT);

                $update = $pdo->prepare(
                    "UPDATE users SET pass = ? WHERE id = ?"
                );

                $update->execute([$hash, $data['id']]);
            }
        }

        if ($valid) {
            session_regenerate_id(true);

            $_SESSION['login'] = true;
            $_SESSION['id'] = $data['id'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['user'] = $data['user'];
            $_SESSION['role'] = $data['role'];

            header("Location: " . $data['role'] . "/index.php");
            exit;
        } else {
            $error = "Username, password, atau hak akses salah.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - KOMPETIQ</title>

    <link rel="stylesheet" href="assets/css/adminlte.css">
</head>

<body class="login-page bg-body-secondary">

<div class="login-box">
    <div class="card card-outline card-primary">

        <div class="card-header text-center">
            <h3><b>KOMPETIQ</b></h3>
            <p>Silakan masuk ke akun Anda</p>
        </div>

        <div class="card-body">

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="input-group mb-3">
                    <input type="text"
                           name="user"
                           class="form-control"
                           placeholder="Username"
                           required>
                </div>

                <div class="input-group mb-3">
                    <input type="password"
                           name="pass"
                           class="form-control"
                           placeholder="Password"
                           required>
                </div>

                <div class="mb-3">
                    <select name="role" class="form-select" required>
                        <option value="">Pilih Hak Akses</option>
                        <option value="admin">Admin</option>
                        <option value="guru">Guru</option>
                        <option value="siswa">Siswa</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Login
                </button>

            </form>

            <p class="text-center mt-3 mb-0">
                <a href="index.php" class="text-decoration-none">&larr; Kembali ke beranda</a>
            </p>

        </div>
    </div>
</div>

<script src="assets/js/adminlte.js"></script>

</body>
</html>
