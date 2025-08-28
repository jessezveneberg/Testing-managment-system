<?php
// Початок сесії
session_start();

// Перевірка, чи користувач авторизований. Якщо ні, перенаправлення на сторінку входу
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// Підключення до бази даних
require_once "database.php";

// Отримання ролі користувача
$user_id = $_SESSION["id"];
$sql_role = "SELECT role FROM users WHERE user_id = ?";
if ($stmt = $mysqli->prepare($sql_role)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($role);
    $stmt->fetch();
    $stmt->close();
}

// Отримання всіх уроків
$sql_lessons = "SELECT lesson_id, lesson_name FROM lessons";
$result_lessons = $mysqli->query($sql_lessons);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Уроки - Вивчення англійської мови</title>
    <style>
        body {
            font-family: 'Comic Sans MS', sans-serif;
            background-color: #fef9d7;
            color: #444;
        }

        header {
            background-color: #ff8c42;
            color: white;
            padding: 30px 0;
            text-align: center;
        }

        header h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .wrapper {
            width: 80%;
            margin: 30px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            color: #ff6347;
            font-size: 32px;
            margin-bottom: 15px;
        }

        .lesson-list ul {
            list-style-type: none;
            padding: 0;
            margin-top: 20px;
        }

        .lesson-list li {
            margin: 10px 0;
            background-color: #ffeb3b;
            padding: 15px;
            border-radius: 8px;
            font-size: 18px;
            text-align: center;
        }

        .btn {
            display: inline-block;
            background-color: #ff6347;
            color: white;
            font-size: 18px;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 10px;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #ff4500;
        }

        .register-link {
            text-align: center;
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

    <header>
        <h1>Ласкаво просимо, <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b>!</h1>
    </header>

    <div class="wrapper">
        <h2>Доступні уроки</h2>

        <div class="lesson-list">
            <?php if ($result_lessons->num_rows > 0): ?>
                <ul>
                    <?php while ($row_lesson = $result_lessons->fetch_assoc()): ?>
                        <li>
                            <h3><?php echo htmlspecialchars($row_lesson['lesson_name']); ?></h3>
                            <a href="lesson_detail.php?lesson_id=<?php echo $row_lesson['lesson_id']; ?>" class="btn">Переглянути урок</a>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p>Немає доступних уроків.</p>
            <?php endif; ?>
        </div>

        <div class="register-link">
            <a href="logout.php" class="btn">Вийти з аккаунту</a>
        </div>
    </div>

</body>
</html>

<?php
// Закриття з'єднання з базою даних
$mysqli->close();
?>
