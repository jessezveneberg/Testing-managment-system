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

// Отримання ID тесту
$test_id = $_GET['test_id'];

// Отримання результатів користувача
$user_id = $_SESSION["id"];
$sql_results = "SELECT ua.question_id, ua.option_id, q.correct_answer
                FROM user_answers ua
                INNER JOIN questions q ON ua.question_id = q.question_id
                WHERE ua.user_id = $user_id AND q.test_id = $test_id";
$result_results = $mysqli->query($sql_results);

// Підрахунок правильних відповідей
$correctAnswersCount = 0;
$totalQuestions = $result_results->num_rows;

while ($row = $result_results->fetch_assoc()) {
    if ($row['option_id'] == $row['correct_answer']) {
        $correctAnswersCount++;
    }
}

// Отримання назви тесту
$sql_test = "SELECT test_name FROM tests WHERE test_id = $test_id";
$result_test = $mysqli->query($sql_test);
$test = $result_test->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результати тесту</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
            text-align: center;
        }
        h1 {
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
        }
        p {
            font-size: 18px;
            color: #555;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            color: #fff;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Результати тесту: <?php echo htmlspecialchars($test['test_name']); ?></h1>
    <p>Ви відповіли правильно на <?php echo $correctAnswersCount; ?> з <?php echo $totalQuestions; ?> питань.</p>
    <a href="welcome.php" class="btn">Повернутися до головної сторінки</a>
</div>
</body>
</html>

<?php
// Закриття з'єднання з базою даних
$mysqli->close();
?>
