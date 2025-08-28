<?php
// Починаємо сеанс PHP
session_start();

// Перевірка, чи користувач вже авторизований. Якщо так, перенаправляємо його на головну сторінку.
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: welcome.php");
    exit;
}

// Підключення до бази даних
require_once "database.php";

// Оголошуємо змінні та ініціалізуємо їх значення
$username = $password = "";
$username_err = $password_err = "";

// Обробка даних форми після її відправки
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Перевірка, чи введено ім'я користувача
    if (empty(trim($_POST["username"]))) {
        $username_err = "Введіть ім'я користувача.";
    } else {
        $username = trim($_POST["username"]);
    }

    // Перевірка, чи введено пароль
    if (empty(trim($_POST["password"]))) {
        $password_err = "Введіть пароль.";
    } else {
        $password = trim($_POST["password"]);
    }

    // Перевірка логіну користувача
    if (empty($username_err) && empty($password_err)) {
        // Підготовка SQL-запиту
        $sql = "SELECT user_id, username, password, role FROM users WHERE username = ?";

        if ($stmt = $mysqli->prepare($sql)) {
            // Підставляємо значення параметру у запит
            $stmt->bind_param("s", $param_username);
            $param_username = $username;

            // Виконуємо запит
            if ($stmt->execute()) {
                // Зберігаємо результат запиту
                $stmt->store_result();

                // Перевірка, чи існує користувач з таким ім'ям
                if ($stmt->num_rows == 1) {
                    // Прив'язуємо результати запиту до змінних
                    $stmt->bind_result($id, $username, $hashed_password, $role);
                    if ($stmt->fetch()) {
                        // Перевірка пароля
                        if (password_verify($password, $hashed_password)) {
                            // Пароль правильний, тому починаємо новий сеанс і зберігаємо змінні у сесії
                            session_start();

                            // Зберігаємо дані у сесії
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username;
                            $_SESSION["role"] = $role; // Додаємо роль користувача у сесію

                            // Перенаправляємо користувача на головну сторінку
                            header("location: welcome.php");
                        } else {
                            // Виводимо повідомлення про помилку, якщо пароль неправильний
                            $password_err = "Введено неправильний пароль.";
                        }
                    }
                } else {
                    // Виводимо повідомлення про помилку, якщо ім'я користувача не знайдено
                    $username_err = "Користувача з таким ім'ям не існує.";
                }
            } else {
                echo "Щось пішло не так. Спробуйте пізніше.";
            }

            // Закриваємо запит
            $stmt->close();
        }
    }

    // Закриваємо підключення до бази даних
    $mysqli->close();
}
?><!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Увійти</title>
    <style>
        /* Reset CSS */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body styles */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
        }

        /* Wrapper styles */
        .wrapper {
            width: 350px;
            padding: 20px;
            margin: auto;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-image: url('https://www.publicdomainpictures.net/pictures/10000/velka/colorful-background-1497454619O0f.jpg'); /* Цветной фон */
            background-size: cover;
            background-position: center;
        }

        /* Form styles */
        .wrapper h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 32px;
            color: #FF6347;  /* Яркий оранжевый цвет */
        }

        .wrapper p {
            margin-bottom: 20px;
            text-align: center;
            font-size: 16px;
            color: #444;
        }

        /* Input styles */
        .form-group {
            margin-top: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 16px;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 16px;
        }

        /* Error message styles */
        .error-message {
            color: #ff0000;
            margin-top: 5px;
        }

        /* Button styles */
        .form-group input[type="submit"] {
            background-color: #FF6347;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 20px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            font-size: 18px;
        }

        .form-group input[type="submit"]:hover {
            background-color: #FF4500;
        }

        /* Registration link styles */
        .register-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .register-link a {
            color: #FF6347;
            text-decoration: none;
            font-weight: bold;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        /* Header styles */
        header {
            background-color: #ff6347; /* Яркий фон */
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        header img {
            height: 100px;
            margin-bottom: 15px;
        }

    </style>
</head>
<body>
    <header>
        <img src="https://png.pngtree.com/png-vector/20240907/ourmid/pngtree-happy-kids-walking-to-school-clip-art-illustration-png-image_13777074.png" alt="Logo"> <!-- Яркая картинка для логотипа -->
        <h1>Ласкаво просимо</h1>
    </header>

    <div class="wrapper">
        <h2>Увійти</h2>
        <p>Будь ласка, заповніть цю форму для входу.</p>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group <?php echo (!empty($username_err)) ? 'has-error' : ''; ?>">
                <label>Ім'я користувача</label>
                <input type="text" name="username" value="<?php echo $username; ?>">
                <span class="error-message"><?php echo $username_err; ?></span>
            </div>
            <div class="form-group <?php echo (!empty($password_err)) ? 'has-error' : ''; ?>">
                <label>Пароль</label>
                <input type="password" name="password">
                <span class="error-message"><?php echo $password_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" value="Увійти">
            </div>
            <div class="register-link">
                <p>Ще не зареєстровані? <a href="register.php">Зареєструватися</a>.</p>
            </div>
        </form>
    </div>
</body>
</html>
