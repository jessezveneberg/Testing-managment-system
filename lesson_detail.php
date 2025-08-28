<?php
// Початок сесії
session_start();

// Перевірка, чи користувач авторизований
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// Підключення до бази даних
require_once "database.php";

// Отримання lesson_id з GET параметрів
$lesson_id = isset($_GET['lesson_id']) ? (int)$_GET['lesson_id'] : 0;

// Перевірка чи передано lesson_id
if ($lesson_id <= 0) {
    echo "Помилка: Невірний ідентифікатор уроку.";
    exit;
}

// Отримання інформації про урок
$sql_lesson = "SELECT * FROM lessons WHERE lesson_id = ?";
$stmt_lesson = $mysqli->prepare($sql_lesson);
$stmt_lesson->bind_param("i", $lesson_id);
$stmt_lesson->execute();
$result_lesson = $stmt_lesson->get_result();

if ($result_lesson->num_rows == 0) {
    echo "Урок не знайдено.";
    exit;
}

$lesson = $result_lesson->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Урок: <?php echo htmlspecialchars($lesson['lesson_name']); ?></title>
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

        p {
            font-size: 18px;
            text-align: center;
            color: #444;
        }

        .btn {
            display: inline-block;
            background-color: #ff6347;
            color: white;
            font-size: 18px;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            margin: 10px 0;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #ff4500;
        }

        .lesson-image {
            width: 100%;
            height: auto;
            max-width: 600px;
            margin: 20px auto;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .image-container {
            display: flex;
            justify-content: center; /* Выравнивание по горизонтали */
            align-items: center;     /* Выравнивание по вертикали */
            height: 100vh;           /* Высота контейнера 100% от высоты экрана */
        }
    </style>
</head>
<body>

    <header>
        <h1>Деталі уроку: <?php echo htmlspecialchars($lesson['lesson_name']); ?></h1>
    </header>

    <div class="wrapper">
        <h2><?php echo htmlspecialchars($lesson['lesson_name']); ?></h2>
        <div class="image-container">

        <img src="https://cdn-icons-png.flaticon.com/512/4185/4185714.png" alt="Lesson Image" class="lesson-image">
        </div>

        <p><strong>Опис:</strong> <?php echo htmlspecialchars($lesson['lesson_description']); ?></p>
        <p><strong>Тривалість:</strong> <?php echo htmlspecialchars($lesson['lesson_duration']); ?></p>
        <p><strong>Складність:</strong> <?php echo htmlspecialchars($lesson['lesson_difficulty']); ?></p>

        <div style="text-align: center;">
            <a href="lessons.php" class="btn">Назад до уроків</a>
        </div>
    </div>

</body>
</html>

<?php
// Закриття з'єднання з базою даних
$mysqli->close();
?>
