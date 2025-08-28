<?php
session_start();
$password_err = "";
$confirm_password_err = "";

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

require_once "database.php";

$user_id = $_SESSION["id"];
$sql_role = "SELECT role FROM users WHERE user_id = ?";
if ($stmt = $mysqli->prepare($sql_role)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($role);
    $stmt->fetch();
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["new_password"])) || empty(trim($_POST["confirm_password"]))) {
        $password_err = "Будь ласка, введіть новий пароль та підтвердіть його.";
    } elseif (strlen(trim($_POST["new_password"])) < 6) {
        $password_err = "Пароль повинен містити щонайменше 6 символів.";
    } elseif (trim($_POST["new_password"]) != trim($_POST["confirm_password"])) {
        $password_err = "Паролі не співпадають.";
    } else {
        $sql_update = "UPDATE users SET password = ? WHERE user_id = ?";
        if ($stmt = $mysqli->prepare($sql_update)) {
            $stmt->bind_param("si", $param_password, $user_id);
            $param_password = password_hash(trim($_POST["new_password"]), PASSWORD_DEFAULT);
            if ($stmt->execute()) {
                session_destroy();
                header("location: login.php");
                exit;
            } else {
                echo "Щось пішло не так. Будь ласка, спробуйте пізніше.";
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Зміна паролю</title>
    <style>
        body {
            font-family: 'Comic Sans MS', sans-serif;
            background-color: #ffecb3;
            color: #333;
            text-align: center;
        }

        .wrapper {
            width: 80%;
            max-width: 400px;
            padding: 30px;
            margin: 100px auto;
            background-color: #ffeb3b;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            font-size: 28px;
            color: #ff6347;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            font-size: 18px;
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border-radius: 8px;
            border: 2px solid #ddd;
            margin-bottom: 10px;
        }

        .form-group input:focus {
            outline: none;
            border-color: #ff6347;
        }

        .error {
            color: red;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            color: white;
            background-color: #ff6347;
            border-radius: 8px;
            font-size: 18px;
            text-decoration: none;
            margin: 10px 0;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #ff4500;
        }

        .btn-warning {
            background-color: #f39c12;
        }

        .btn-warning:hover {
            background-color: #e67e22;
        }

        .register-link {
            margin-top: 20px;
        }

        .register-link a {
            color: #ff6347;
            text-decoration: none;
            font-weight: bold;
        }

        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="wrapper">
        <h2>Змінити пароль</h2>
        <p>Будь ласка, заповніть цю форму, щоб змінити свій пароль.</p>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group <?php echo (!empty($password_err)) ? 'has-error' : ''; ?>">
                <label>Новий пароль</label>
                <input type="password" name="new_password" value="<?php echo $new_password; ?>" placeholder="Введіть новий пароль">
                <span class="error"><?php echo $password_err; ?></span>
            </div>

            <div class="form-group <?php echo (!empty($confirm_password_err)) ? 'has-error' : ''; ?>">
                <label>Підтвердіть пароль</label>
                <input type="password" name="confirm_password" value="<?php echo $confirm_password; ?>" placeholder="Підтвердіть пароль">
                <span class="error"><?php echo $confirm_password_err; ?></span>
            </div>

            <div class="form-group">
                <input type="submit" class="btn" value="Зберегти зміни">
                <a href="welcome.php" class="btn btn-warning">Скасувати</a>
            </div>
        </form>
    </div>

</body>
</html>

<?php
// Закриття з'єднання з базою даних
$mysqli->close();
?>
