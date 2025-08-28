<?php
// Початок сесії
session_start();

// Перевірка, чи користувач авторизований та є адміністратором
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'admin') {
    header("location: login.php");
    exit;
}

// Підключення до бази даних
require_once "database.php";

// Оголошення змінних
$topic_name = "";
$topic_name_err = "";

// Обробка даних форми при її відправці
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Перевірка назви теми
    if (empty(trim($_POST["topic_name"]))) {
        $topic_name_err = "Будь ласка, введіть назву категорії.";
    } else {
        $topic_name = trim($_POST["topic_name"]);
    }

    // Вставка нової теми в базу даних
    if (empty($topic_name_err)) {
        $sql = "INSERT INTO topics (topic_name) VALUES (?)";

        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("s", $param_topic_name);
            $param_topic_name = $topic_name;

            if ($stmt->execute()) {
                // Перенаправлення на головну сторінку
                header("location: welcome.php");
                exit;
            } else {
                echo "Щось пішло не так. Спробуйте ще раз пізніше.";
            }

            $stmt->close();
        }
    }

    $mysqli->close();
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Додати категорію</title>
    <style>
        body {
            font: 14px sans-serif;
            text-align: center;
        }

        .wrapper {
            width: 350px;
            padding: 20px;
            margin: auto;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            color: #fff;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <h2>Додати нову категорію</h2>
    <p>Будь ласка, заповніть цю форму для додавання нової категорії.</p>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div>
            <label>Назва категорії</label>
            <input type="text" name="topic_name" class="form-control <?php echo (!empty($topic_name_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $topic_name; ?>">
            <span class="invalid-feedback"><?php echo $topic_name_err; ?></span>
        </div>
        <div>
            <input type="submit" class="btn btn-primary" value="Додати">
        </div>
        <div>
            <a href="index.php" class="btn btn-secondary">Назад</a>
        </div>
    </form>
</div>
</body>
</html>
