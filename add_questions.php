<?php
// Подключение к базе данных
require_once "database.php";

/// Проверка метода запроса
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Проверка наличия переданного test_id
    if (isset($_POST['test_id'])) {
        // Получение test_id из POST-параметров
        $test_id = isset($_POST['test_id']) ? intval($_POST['test_id']) : 0;

        // Проверка наличия текста нового вопроса
        if (isset($_POST['new_question']) && !empty(trim($_POST['new_question']))) {
            // Остальная часть кода без изменений

            $new_question = trim($_POST['new_question']);
            $correct_answer = ''; // Пустое значение для correct_answer

            // Добавление нового вопроса в базу данных
            $sql_add_question = "INSERT INTO Questions (test_id, question_text, correct_answer) VALUES (?, ?, ?)";
            $stmt_add_question = $mysqli->prepare($sql_add_question);
            $stmt_add_question->bind_param("iss", $test_id, $new_question, $correct_answer);
            $stmt_add_question->execute();
            $stmt_add_question->close();

            // Получение ID только что добавленного вопроса
            $question_id = $mysqli->insert_id;

            // Проверка и добавление вариантов ответов
            for ($i = 1; $i <= 4; $i++) {
                $option_key = 'option_' . $i;
                if (isset($_POST[$option_key]) && !empty(trim($_POST[$option_key]))) {
                    $option_text = trim($_POST[$option_key]);

                    // Добавление варианта ответа в базу данных
                    $sql_add_option = "INSERT INTO options (question_id, option_text) VALUES (?, ?)";
                    $stmt_add_option = $mysqli->prepare($sql_add_option);
                    $stmt_add_option->bind_param("is", $question_id, $option_text);
                    $stmt_add_option->execute();
                    $stmt_add_option->close();
                }
            }

            // Перенаправление на страницу редактирования с сообщением об успешном добавлении
            header("location: welcome.php");
            exit;
        } else {
            // Если текст вопроса отсутствует, перенаправляем с сообщением об ошибке
            header("location: edit_test.php?test_id=$test_id&error=question_required");
            exit;
        }
    }
}


?>

 
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Додавання нового питання</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
        }

        textarea, input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            resize: vertical;
        }

        button[type="submit"] {
            background-color: #007bff;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Додавання нового питання</h1>
        <form action="add_questions.php" method="post">
            <input type="hidden" name="test_id" value="<?php echo isset($_GET['test_id']) ? intval($_GET['test_id']) : 0; ?>">
            <label for="new_question">Текст нового питання:</label><br>
            <textarea name="new_question" id="new_question" rows="4" cols="50"></textarea><br>

            <h2>Варіанти відповідей:</h2>
            <?php for ($i = 1; $i <= 4; $i++): ?>
                <label for="option_<?php echo $i; ?>">Варіант відповіді <?php echo $i; ?>:</label><br>
                <textarea name="option_<?php echo $i; ?>" id="option_<?php echo $i; ?>" rows="2" cols="50"></textarea><br>
            <?php endfor; ?>

            <label for="correct_answer">Правильна відповідь:</label><br>
            <input type="text" name="correct_answer" id="correct_answer"><br> <!-- Поле для правильного ответа -->

            <button type="submit">Додати питання</button>
        </form>
    </div>
</body>
</html>

