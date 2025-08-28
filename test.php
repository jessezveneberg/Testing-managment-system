<?php
session_start();

// Перевірка авторизації
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// Підключення до бази даних
require_once "database.php";

// Отримання test_id з GET параметрів
$test_id = isset($_GET['test_id']) ? (int)$_GET['test_id'] : 0;

// Перевірка чи передано test_id
if ($test_id <= 0) {
    echo "Помилка: Невірний ідентифікатор тесту.";
    exit;
}

// Отримання інформації про тест
$sql_test = "SELECT test_name FROM tests WHERE test_id = ?";
$stmt_test = $mysqli->prepare($sql_test);
$stmt_test->bind_param("i", $test_id);
$stmt_test->execute();
$result_test = $stmt_test->get_result();

if ($result_test->num_rows == 0) {
    echo "Тест не знайдено.";
    exit;
}

$test = $result_test->fetch_assoc();

// Отримання питань для тесту
$sql_questions = "SELECT question_id, question_text FROM questions WHERE test_id = ?";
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
    <title>Опитування: <?php echo htmlspecialchars($test['test_name']); ?></title>
    <style>
        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
            text-align: center;
        }

        h1 {
            font-size: 28px;
            margin-bottom: 20px;
            color: #FF6347; /* Яркий оранжевый */
        }

        .question {
            display: none;
        }

        .question.active {
            display: block;
        }

        .question div {
            font-size: 20px;
            margin-bottom: 8px;
            color: #555;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-size: 16px;
            color: #333;
            background-color: #FFDE03; /* Светло-желтый */
            padding: 8px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        label:hover {
            background-color: #FF7F50; /* Красный при наведении */
        }

        .navigation {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
        }

        button {
            display: inline-block;
            padding: 12px 20px;
            font-size: 16px;
            color: #fff;
            background-color: #28a745;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #218838;
        }

        button[type="button"] {
            background-color: #007bff;
        }

        button[type="button"]:hover {
            background-color: #0056b3;
        }

        .img-container {
            margin-bottom: 20px;
        }

        .img-container img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Опитування: <?php echo htmlspecialchars($test['test_name']); ?></h1>

        <!-- Додано яскраве зображення -->
        <div class="img-container">
            <img src="https://png.pngtree.com/png-vector/20221014/ourmid/pngtree-cartoon-school-children-in-the-classroom-png-image_6283294.png" alt="Kid Image">
        </div>

        <form id="questionForm" action="submit_answers.php" method="post">
            <input type="hidden" name="test_id" value="<?php echo $test_id; ?>">

            <?php while ($row_question = $result_questions->fetch_assoc()): ?>
                <div class="question">
                    <p><?php echo htmlspecialchars($row_question['question_text']); ?></p>
                    <?php
                    // Отримання варіантів відповідей для даного питання
                    $question_id = $row_question['question_id'];
                    $sql_options = "SELECT option_id, option_text FROM options WHERE question_id = ?";
                    $stmt_options = $mysqli->prepare($sql_options);
                    $stmt_options->bind_param("i", $question_id);
                    $stmt_options->execute();
                    $result_options = $stmt_options->get_result();
                    ?>
                    <?php while ($row_option = $result_options->fetch_assoc()): ?>
                        <label><input type="radio" name="answer_<?php echo $row_question['question_id']; ?>" value="<?php echo $row_option['option_id']; ?>"><?php echo htmlspecialchars($row_option['option_text']); ?></label><br>
                    <?php endwhile; ?>
                </div>
            <?php endwhile; ?>

            <div class="navigation">
                <button type="button" id="prevBtn" onclick="showPrevQuestion()">Назад</button>
                <button type="button" id="nextBtn" onclick="showNextQuestion()">Вперед</button>
                <button type="submit" id="submitBtn" style="display:none;">Відправити</button>
                <button type="button" onclick="finishTest()" id="finishBtn" style="display:none;">Завершити тест</button>
            </div>
        </form>
    </div>

    <script>
        let currentQuestionIndex = 0;
        const questions = document.querySelectorAll('.question');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitBtn');
        const finishBtn = document.getElementById('finishBtn');

        document.addEventListener("DOMContentLoaded", function() {
            // Показати перше питання
            showQuestion(currentQuestionIndex);

            // Обробка відправки форми
            document.getElementById("questionForm").addEventListener("submit", function(event) {
                event.preventDefault();
                submitAnswers();
            });
        });

        function showQuestion(index) {
            questions.forEach((question, i) => {
                question.classList.remove('active');
                if (i === index) {
                    question.classList.add('active');
                }
            });
            prevBtn.style.display = index === 0 ? 'none' : 'inline-block';
            nextBtn.style.display = index === questions.length - 1 ? 'none' : 'inline-block';
            submitBtn.style.display = index === questions.length - 1 ? 'inline-block' : 'none';
            finishBtn.style.display = index === questions.length - 1 ? 'inline-block' : 'none';
        }

        function showPrevQuestion() {
            if (currentQuestionIndex > 0) {
                currentQuestionIndex--;
                showQuestion(currentQuestionIndex);
            }
        }

        function showNextQuestion() {
            if (currentQuestionIndex < questions.length - 1) {
                currentQuestionIndex++;
                showQuestion(currentQuestionIndex);
            }
        }

        function submitAnswers() {
            // AJAX запит для відправки відповідей користувача
            var formData = new FormData(document.getElementById("questionForm"));
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "submit_answers.php", true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    // Обробка відповіді від сервера після відправки відповідей
                    alert(xhr.responseText);
                }
            };
            xhr.send(formData);
        }

        function finishTest() {
            // Дії, коли користувач завершує тест
            alert("Тест завершено!");
            window.location.href = "welcome.php";
        }
    </script>

</body>
</html>
