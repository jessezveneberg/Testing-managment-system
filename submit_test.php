<?php
session_start();

// Проверяем, была ли отправлена форма методом POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Проверяем наличие данных в массиве $_POST
    if (isset($_POST['answers']) && isset($_POST['test_id'])) {
        // Получаем идентификатор пользователя из сессии
        $user_id = $_SESSION['user_id']; // Предполагаем, что user_id сохранен в сессии
        
        // Получаем идентификатор теста из формы
        $test_id = $_POST['test_id'];

        // Подключаемся к базе данных
        require_once "database.php";
        
        // Проверяем наличие подключения к базе данных
        if ($mysqli) {
            // Подготавливаем SQL-запрос для сохранения результатов теста
            $sql = "INSERT INTO user_answers (user_id, question_id, answer_id, is_correct) VALUES (?, ?, ?, ?)";

            // Подготавливаем и выполняем запрос для каждого ответа
            if ($stmt = $mysqli->prepare($sql)) {
                foreach ($_POST['answers'] as $question_id => $answer_id) {
                    // Получаем правильный ответ для данного вопроса из базы данных
                    $sql_correct_answer = "SELECT is_correct FROM answers WHERE question_id = ? AND answer_id = ?";
                    if ($stmt_correct = $mysqli->prepare($sql_correct_answer)) {
                        $stmt_correct->bind_param("ii", $question_id, $answer_id);
                        $stmt_correct->execute();
                        $stmt_correct->bind_result($is_correct);
                        $stmt_correct->fetch();
                        $stmt_correct->close();
                    }

                    // Сохраняем результат теста в таблицу user_answers
                    $stmt->bind_param("iiii", $user_id, $question_id, $answer_id, $is_correct);
                    $stmt->execute();
                }
                $stmt->close();

                // Перенаправляем пользователя на страницу с результатами
                header("location: results.php");
                exit;
            } else {
                echo "Помилка підготовки SQL-запиту";
            }
        } else {
            echo "Помилка підключення до бази даних";
        }
    } else {
        echo "Помилка: Недостатньо даних для обробки запиту";
    }
} else {
    // Если форма не была отправлена методом POST, перенаправляем пользователя на другую страницу
    header("location: index.php");
    exit;
}
?>
