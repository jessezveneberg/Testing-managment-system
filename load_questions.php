<?php
require_once "database.php";

// Загрузка вопросов и вариантов ответов из базы данных
$sql = "SELECT q.question_id, q.question_text, o.option_id, o.option_text 
        FROM questions q 
        INNER JOIN options o ON q.question_id = o.question_id";
$result = $conn->query($sql);

$currentQuestionId = null;
while($row = $result->fetch_assoc()) {
    // Если это новый вопрос, вывести текст вопроса
    if ($row["question_id"] !== $currentQuestionId) {
        echo "<div>" . $row["question_text"] . "</div>";
        $currentQuestionId = $row["question_id"];
    }
    
    // Вывод варианта ответа для данного вопроса
    echo "<label><input type='radio' name='answer_$currentQuestionId' value='" . $row["option_id"] . "'>" . $row["option_text"] . "</label><br>";
}

// Закрытие соединения с базой данных
$conn->close();
?>
