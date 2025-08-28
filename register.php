<?php
// Починаємо сеанс PHP
session_start();

// Підключення до бази даних
require_once "database.php";

// Оголошуємо змінні та ініціалізуємо їх значення
$username = $password = $confirm_password = $role = "";
$username_err = $password_err = $confirm_password_err = $role_err = "";

// Обробка даних форми після її відправки
if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    // Перевірка, чи введено ім'я користувача
    if(empty(trim($_POST["username"]))){
        $username_err = "Введіть ім'я користувача.";
    } else{
        // Підготовка SQL-запиту для перевірки існуючого користувача
        $sql = "SELECT user_id FROM users WHERE username = ?";
        
        if($stmt = $mysqli->prepare($sql)){
            $stmt->bind_param("s", $param_username);
            $param_username = trim($_POST["username"]);
            
            if($stmt->execute()){
                $stmt->store_result();
                
                if($stmt->num_rows == 1){
                    $username_err = "Це ім'я користувача вже зайняте.";
                } else{
                    $username = trim($_POST["username"]);
                }
            } else{
                echo "Щось пішло не так. Спробуйте пізніше.";
            }

            $stmt->close();
        }
    }
    
    // Перевірка пароля
    if(empty(trim($_POST["password"]))){
        $password_err = "Введіть пароль.";     
    } elseif(strlen(trim($_POST["password"])) < 6){
        $password_err = "Пароль повинен містити принаймні 6 символів.";
    } else{
        $password = trim($_POST["password"]);
    }
    
    // Перевірка підтвердження пароля
    if(empty(trim($_POST["confirm_password"]))){
        $confirm_password_err = "Підтвердіть пароль.";
    } else{
        $confirm_password = trim($_POST["confirm_password"]);
        if(empty($password_err) && ($password != $confirm_password)){
            $confirm_password_err = "Паролі не співпадають.";
        }
    }

    // Перевірка ролі
    if(empty(trim($_POST["role"]))){
        $role_err = "Виберіть роль.";
    } else{
        $role = trim($_POST["role"]);
    }
    
    // Перевірка введених даних перед реєстрацією
    if(empty($username_err) && empty($password_err) && empty($confirm_password_err) && empty($role_err)){
        
        // Підготовка SQL-запиту для вставки даних
        $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
         
        if($stmt = $mysqli->prepare($sql)){
            $stmt->bind_param("sss", $param_username, $param_password, $param_role);
            $param_username = $username;
            $param_password = password_hash($password, PASSWORD_DEFAULT); // Хешування пароля
            $param_role = $role;
            
            if($stmt->execute()){
                // Перенаправлення на сторінку логіну після успішної реєстрації
                header("location: login.php");
            } else{
                echo "Щось пішло не так. Спробуйте пізніше.";
            }

            $stmt->close();
        }
    }
    
    // Закриваємо підключення до бази даних
    $mysqli->close();
}
?>
 <!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Реєстрація</title>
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
            background-color: #f3f3f3;  /* Светлый фон */
        }

        /* Wrapper styles */
        .wrapper {
            width: 350px;
            padding: 20px;
            margin: auto;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-image: url('https://www.publicdomainpictures.net/pictures/10000/velka/child-park-1630248688z8Y.jpg'); /* Яркий фон */
            background-size: cover;
            background-position: center;
        }

        /* Title styles */
        h2 {
            text-align: center;
            color: #ff6347;
            font-size: 32px;
            margin-bottom: 10px;
        }

        p {
            text-align: center;
            font-size: 16px;
            color: #444;
            margin-bottom: 20px;
        }

        /* Input and button styles */
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .btn-primary {
            background-color: #ff6347;  /* Яркий цвет кнопки */
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #f5656c;
        }

        /* Error message styles */
        .error-message {
            color: #ff0000;
            font-size: 14px;
            margin-top: 5px;
        }

        /* Link styles */
        .register-link {
            text-align: center;
            margin-top: 20px;
            font-size: 16px;
        }

        .register-link a {
            color: #ff6347;
            text-decoration: none;
            font-weight: bold;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        /* Background image */
        .wrapper img {
            width: 100px;
            display: block;
            margin: 0 auto;
            border-radius: 50%;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <img src="https://png.pngtree.com/png-vector/20240907/ourmid/pngtree-happy-kids-walking-to-school-clip-art-illustration-png-image_13777074.png" alt="Logo"> <!-- Яркая картинка для логотипа -->
        <h2>Реєстрація</h2>
        <p>Будь ласка, заповніть цю форму для створення облікового запису.</p>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group <?php echo (!empty($username_err)) ? 'has-error' : ''; ?>">
                <label>Ім'я користувача</label>
                <input type="text" name="username" class="form-control" value="<?php echo $username; ?>">
                <span class="error-message"><?php echo $username_err; ?></span>
            </div>
            <div class="form-group <?php echo (!empty($password_err)) ? 'has-error' : ''; ?>">
                <label>Пароль</label>
                <input type="password" name="password" class="form-control" value="<?php echo $password; ?>">
                <span class="error-message"><?php echo $password_err; ?></span>
            </div>
            <div class="form-group <?php echo (!empty($confirm_password_err)) ? 'has-error' : ''; ?>">
                <label>Підтвердіть пароль</label>
                <input type="password" name="confirm_password" class="form-control" value="<?php echo $confirm_password; ?>">
                <span class="error-message"><?php echo $confirm_password_err; ?></span>
            </div>
            <div class="form-group <?php echo (!empty($role_err)) ? 'has-error' : ''; ?>">
                <label>Роль</label>
                <select name="role" class="form-control">
                    <option value="">Виберіть роль</option>
                    <option value="student" <?php echo $role == 'student' ? 'selected' : ''; ?>>Студент</option>
                    <option value="admin" <?php echo $role == 'admin' ? 'selected' : ''; ?>>Адміністратор</option>
                </select>
                <span class="error-message"><?php echo $role_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" class="btn-primary" value="Реєстрація">
            </div>
            <div class="register-link">
                <p>Вже маєте обліковий запис? <a href="login.php">Увійти тут</a>.</p>
            </div>
        </form>
    </div>
</body>
</html>
