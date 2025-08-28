<?php
session_start();

// Підключення до бази даних
require_once "database.php";
connectDB();

// Перевірка, чи був надісланий POST-запит
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Логін поточного користувача
    $user_id = $_SESSION["id"];

    // Отримання test_id з форми
    $test_id = $_POST['test_id'];

    // Переконайтеся, що ви відфільтруєте вхідні дані, щоб уникнути SQL-ін'єкцій
    $test_id = $conn->real_escape_string($test_id);

    // Змінна для підрахунку правильних відповідей
    $correctAnswersCount = 0;

    // Перебираємо всі дані з POST-запиту
    foreach ($_POST as $key => $selectedOptionId) {
        // Розділяємо рядок за символом "_"
        $parts = explode("_", $key);
        // Отримуємо числовий ідентифікатор питання
        $questionId = (int)$parts[1]; // Перетворюємо рядок на ціле число

        // Перевіряємо, що $questionId та $selectedOptionId не є порожніми
        if (!empty($questionId) && !empty($selectedOptionId)) {
            // Екрануємо спецсимволи, щоб уникнути SQL-ін'єкцій
            $questionId = $conn->real_escape_string($questionId);
            $selectedOptionId = $conn->real_escape_string($selectedOptionId);

            // Отримуємо текст вибраного варіанту відповіді
            $sql = "SELECT option_text FROM options WHERE option_id = '$selectedOptionId'";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $selectedOptionText = $row["option_text"];

                // Отримуємо правильну відповідь для поточного питання
                $sql = "SELECT correct_answer FROM Questions WHERE question_id = '$questionId'";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $correctAnswer = $row["correct_answer"];

                    // Порівнюємо вибрану відповідь з правильною відповіддю
                    if ($selectedOptionText === $correctAnswer) {
                        $correctAnswersCount++;
                    }
                } else {
                    echo "Помилка: Не вдалося отримати правильну відповідь для питання $questionId";
                }

                // Формуємо та виконуємо SQL-запит для вставки відповіді в таблицю
                $sql = "INSERT INTO user_answers (user_id, question_id, option_id) VALUES ('$user_id', '$questionId', '$selectedOptionId')";
                if ($conn->query($sql) === TRUE) {
                    // Запис успішно доданий до таблиці
                } else {
                    // Виникла помилка при виконанні запиту SQL
                    echo "Помилка: " . $sql . "<br>" . $conn->error;
                }
            } else {
                echo "Помилка: Не вдалося отримати текст варіанту для опції $selectedOptionId";
            }
        }  
    }
    
    
    $sql_insert_result = "INSERT INTO TestResults (user_id, test_id, score) VALUES ('$user_id', '$test_id', '$correctAnswersCount')";
    if ($conn->query($sql_insert_result) === TRUE) {
        echo "Результат тестування успішно збережено";
    } else {
        echo "Помилка при збереженні результату тестування: " . $conn->error;
    }
    
    echo "Загальна кількість правильних відповідей: " . $correctAnswersCount;
} else {
    http_response_code(405);
    echo "Метод не дозволяється";
}

// Закриття з'єднання з базою даних
$conn->close();
?>
