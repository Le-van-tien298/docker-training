<?php
require_once __DIR__ . '/helpers/Csrf.php';
session_start();
require_once 'models/UserModel.php';
$userModel = new UserModel();

// Helper chống XSS
function safe($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

$user = NULL;
$_id = NULL;

if (!empty($_GET['id'])) {
    $_id = $_GET['id'];
    $user = $userModel->findUserById($_id);
}

$nameInput = '';
if (!empty($_POST['submit'])) {
    if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
        $_SESSION['message'] = "Invalid CSRF token, please try again.";
        header("Location: form_user.php");
        exit;
    }

    // ✅ Lọc dữ liệu đầu vào
    $nameInput = trim(strip_tags($_POST['name'] ?? ''));
    $passwordInput = $_POST['password'] ?? '';
    if (!preg_match('/^[a-zA-Z0-9_ ]+$/', $nameInput)) {
        $_SESSION['message'] = "Tên không được chứa ký tự đặc biệt.";
        header("Location: form_user.php");
        exit;
    }

    $data = [
        'name' => $nameInput,
        'password' => $passwordInput,
        'id' => $_id
    ];

    if (!empty($_id)) {
        $userModel->updateUser($data);
    } else {
        $userModel->insertUser($data);
    }

    header('Location: list_users.php');
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>User form</title>
    <?php include 'views/meta.php' ?>
</head>

<body>
    <?php include 'views/header.php' ?>
    <div class="container">

        <?php if ($user || !isset($_id)) { ?>
            <div class="alert alert-warning" role="alert">User form</div>
            <form method="POST">
                <?= Csrf::inputField(); ?>
                <?php if (!empty($_SESSION['message'])): ?>
                    <div class="alert alert-danger">
                        <?= safe($_SESSION['message']) ?>
                        <?php unset($_SESSION['message']); ?>
                    </div>
                <?php endif; ?>

                <input type="hidden" name="id" value="<?= safe($_id) ?>">

                <div class="form-group">
                    <label for="name">Name</label>
                    <input class="form-control" name="name" placeholder="Name"
                        value="<?= safe($user[0]['name'] ?? $nameInput) ?>">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Password">
                </div>

                <button type="submit" name="submit" value="submit" class="btn btn-primary">Submit</button>
            </form>
        <?php } else { ?>
            <div class="alert alert-success" role="alert">User not found!</div>
        <?php } ?>
    </div>
</body>

</html>