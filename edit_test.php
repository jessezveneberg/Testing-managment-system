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

// Отримання test_id з GET-параметрів
$test_id = isset($_GET['test_id']) ? intval($_GET['test_id']) : 0;

// Отримання інформації про тест з бази даних
$sql_test_info = "SELECT test_name FROM tests WHERE test_id = ?";
$stmt_test_info = $mysqli->prepare($sql_test_info);
$stmt_test_info->bind_param("i", $test_id);
$stmt_test_info->execute();
$stmt_test_info->bind_result($test_name);
$stmt_test_info->fetch();
$stmt_test_info->close();

// Отримання списку питань з бази даних
$sql_questions = "SELECT question_id, question_text, correct_answer FROM Questions WHERE test_id = ?";
$stmt_questions = $mysqli->prepare($sql_questions);
$stmt_questions->bind_param("i", $test_id);
$stmt_questions->execute();
$result_questions = $stmt_questions->get_result();
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редагування тесту "<?php echo htmlspecialchars($test_name); ?>"</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        h1, h2, h3 {
            color: #004085;
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            box-sizing: border-box;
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
<h1>Редагування тесту "<?php echo htmlspecialchars($test_name); ?>"</h1>
    <h2>Питання:</h2>
    <?php while ($row_question = $result_questions->fetch_assoc()): ?>
        <h3><?php echo htmlspecialchars($row_question['question_text']); ?></h3>
        <ul>
        <?php
        // Отримання списку варіантів відповідей для поточного питання
        $question_id = $row_question['question_id'];
        $sql_options = "SELECT option_text FROM options WHERE question_id = ?";
        $stmt_options = $mysqli->prepare($sql_options);
        $stmt_options->bind_param("i", $question_id);
        $stmt_options->execute();
        $result_options = $stmt_options->get_result();
        while ($row_option = $result_options->fetch_assoc()): ?>
            <li><?php echo htmlspecialchars($row_option['option_text']); ?></li>
        <?php endwhile; ?>
        </ul>
    <?php endwhile; ?>

    <h2>Редагувати питання та варіанти відповідей:</h2>
<form action="update_question.php" method="post">
    <input type="hidden" name="test_id" value="<?php echo $test_id; ?>">
    <?php mysqli_data_seek($result_questions, 0); // Скидання вказівника результату запиту для повторного використання ?>
    <?php while ($row_question = $result_questions->fetch_assoc()): ?>
        <label for="question_<?php echo $row_question['question_id']; ?>">Питання <?php echo $row_question['question_id']; ?>:</label>
            <input type="text" name="question_<?php echo $row_question['question_id']; ?>" id="question_<?php echo $row_question['question_id']; ?>" value="<?php echo htmlspecialchars($row_question['question_text']); ?>"><br>
            <label for="options_<?php echo $row_question['question_id']; ?>">Варіанти відповідей:</label><br>
            <?php
            // Отримання варіантів відповідей для поточного питання
            $stmt_options = $mysqli->prepare($sql_options);
            $stmt_options->bind_param("i", $row_question['question_id']);
            $stmt_options->execute();
            $result_options = $stmt_options->get_result();
            $option_index = 1;
            while ($row_option = $result_options->fetch_assoc()): ?>
                <textarea name="options_<?php echo $row_question['question_id']; ?>[]" id="options_<?php echo $row_question['question_id']; ?>_<?php echo $option_index; ?>"><?php echo htmlspecialchars($row_option['option_text']); ?></textarea><br>
                <?php $option_index++; ?>
            <?php endwhile; ?>
            <!-- Додавання порожніх полів для нових варіантів -->
            <?php for (; $option_index <= 4; $option_index++): ?>
                <textarea name="options_<?php echo $row_question['question_id']; ?>[]" id="options_<?php echo $row_question['question_id']; ?>_<?php echo $option_index; ?>"></textarea><br>
            <?php endfor; ?>
            <label for="correct_answer_<?php echo $row_question['question_id']; ?>">Правильна відповідь:</label>
            <input type="text" name="correct_answer_<?php echo $row_question['question_id']; ?>" id="correct_answer_<?php echo $row_question['question_id']; ?>" value="<?php echo htmlspecialchars($row_question['correct_answer']); ?>"><br>
        <?php endwhile; ?>
        <button type="submit">Зберегти зміни</button>
</form>
</body>
</html>
