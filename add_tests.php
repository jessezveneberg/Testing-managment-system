<?php
// Початок сесії
session_start();

// Перевірка, чи користувач авторизований і є адміністратором
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'admin') {
    header("location: login.php");
    exit;
}

// Підключення до бази даних
require_once "database.php";

// Отримання списку категорій тестів
$sql_topics = "SELECT topic_id, topic_name FROM topics";
$result_topics = $mysqli->query($sql_topics);

// Обробка форми
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_test'])) {
    $topic_id = $_POST['topic_id'];
    $test_name = $_POST['test_name'];

    // Перевірка на порожність полів
    if (!empty($topic_id) && !empty($test_name)) {
        // Підготовка SQL запиту для вставки нового тесту
        $sql = "INSERT INTO tests (topic_id, test_name) VALUES (?, ?)";
        
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("is", $topic_id, $test_name);

            // Виконання запиту
            if ($stmt->execute()) {
                $test_id = $stmt->insert_id; // Отримання ID створеного тесту
                header("location: add_tests.php?test_id=$test_id");
                exit;
            } else {
                echo "Помилка: Не вдалося додати тест.";
            }
            $stmt->close();
        }
    } else {
        echo "Будь ласка, заповніть всі поля.";
    }

    // Закриття з'єднання з базою даних
    $mysqli->close();
}

// Додавання питань до тесту
// Додавання питань до тесту
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_question'])) {
    $test_id = $_POST['test_id'];
    $question_text = $_POST['question_text'];
    $correct_answer = $_POST['correct_answer'];

    // Перевірка на порожність полів
    if (!empty($test_id) && !empty($question_text) && !empty($correct_answer)) {
        // Підготовка SQL запиту для вставки нового питання
        $sql = "INSERT INTO questions (test_id, question_text, correct_answer) VALUES (?, ?, ?)";
        
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("iss", $test_id, $question_text, $correct_answer);

            // Виконання запиту
            if ($stmt->execute()) {
                // Получаем question_id только что добавленного вопроса
                $question_id = $stmt->insert_id;

                // Добавляем варианты ответов
                foreach ($_POST['option_text'] as $option_text) {
                    $sql = "INSERT INTO options (question_id, option_text) VALUES (?, ?)";
                    if ($stmt = $mysqli->prepare($sql)) {
                        $stmt->bind_param("is", $question_id, $option_text);
                        $stmt->execute();
                    }
                }

                echo "Нове питання успішно додано.";
            } else {
                echo "Помилка: Не вдалося додати питання.";
            }
            $stmt->close();
        }
    } else {
        echo "Будь ласка, заповніть всі поля.";
    }

    // Закриття з'єднання з базою даних
    $mysqli->close();
}

?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Додати новий тест</title>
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
        }
        h1, h2 {
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-size: 16px;
            color: #333;
        }
        input[type="text"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }
        button {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            color: #fff;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Додати новий тест</h1>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label for="topic_id">Категорія тесту:</label>
        <select name="topic_id" id="topic_id" required>
            <option value="">Виберіть категорію</option>
            <?php while ($row = $result_topics->fetch_assoc()): ?>
                <option value="<?php echo $row['topic_id']; ?>"><?php echo htmlspecialchars($row['topic_name']); ?></option>
            <?php endwhile; ?>
        </select>

        <label for="test_name">Назва тесту:</label>
        <input type="text" name="test_name" id="test_name" required>

        <button type="submit" name="add_test">Додати тест</button>
    </form>

    <?php if (isset($_GET['test_id'])): ?>
        <h2>Додати питання до тесту</h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <input type="hidden" name="test_id" value="<?php echo $_GET['test_id']; ?>">

    <label for="question_text">Текст питання:</label>
    <textarea name="question_text" id="question_text" required></textarea>

    <label for="correct_answer">Правильна відповідь:</label>
    <textarea name="correct_answer" id="correct_answer" required></textarea>

    <label for="option_text1">Варіант відповіді 1:</label>
    <textarea name="option_text[]" id="option_text1" required></textarea>

    <label for="option_text2">Варіант відповіді 2:</label>
    <textarea name="option_text[]" id="option_text2" required></textarea>

    <label for="option_text3">Варіант відповіді 3:</label>
    <textarea name="option_text[]" id="option_text3" required></textarea>

    <label for="option_text4">Варіант відповіді 4:</label>
    <textarea name="option_text[]" id="option_text4" required></textarea>

    <button type="submit" name="add_question">Додати питання</button>
</form>

        </form>
    <?php endif; ?>
</div>
</body>
</html>

