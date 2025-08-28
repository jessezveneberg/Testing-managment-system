<?php
// Подключение к базе данных
require_once "database.php";

// Проверка, был ли передан параметр test_id
if (isset($_GET['test_id'])) {
    // Получение test_id из GET-параметров
    $test_id = intval($_GET['test_id']);

    // Подготовка SQL запроса для удаления записей из таблицы testresults
    $sql_delete_testresults = "DELETE FROM testresults WHERE test_id = ?";

    // Подготовка SQL запроса для удаления записей из таблицы options
    $sql_delete_options = "DELETE FROM options WHERE question_id IN (SELECT question_id FROM Questions WHERE test_id = ?)";

    // Подготовка SQL запроса для удаления записей из таблицы Questions
    $sql_delete_questions = "DELETE FROM Questions WHERE test_id = ?";

    // Выполнение SQL запроса для удаления записей из таблицы testresults
    $stmt_delete_testresults = $mysqli->prepare($sql_delete_testresults);
    $stmt_delete_testresults->bind_param("i", $test_id);
    $stmt_delete_testresults->execute();

    // Выполнение SQL запроса для удаления записей из таблицы options
    $stmt_delete_options = $mysqli->prepare($sql_delete_options);
    $stmt_delete_options->bind_param("i", $test_id);
    $stmt_delete_options->execute();

    // Выполнение SQL запроса для удаления записей из таблицы Questions
    $stmt_delete_questions = $mysqli->prepare($sql_delete_questions);
    $stmt_delete_questions->bind_param("i", $test_id);
    $stmt_delete_questions->execute();

    // Подготовка SQL запроса для удаления записей из таблицы Tests
    $sql_delete_test = "DELETE FROM Tests WHERE test_id = ?";

    // Выполнение SQL запроса для удаления записей из таблицы Tests
    $stmt_delete_test = $mysqli->prepare($sql_delete_test);
    $stmt_delete_test->bind_param("i", $test_id);
    $stmt_delete_test->execute();

    // Перенаправление на страницу списка тестов с сообщением об успешном удалении
    header("location: welcome.php?success=true");
    exit;
} else {
    // Если не был передан параметр test_id, перенаправляем на страницу ошибки
    header("location: error.php");
    exit;
}
?>
