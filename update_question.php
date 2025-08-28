<?php
require_once "database.php";

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['test_id'])) {
        $test_id = intval($_POST['test_id']);

        foreach ($_POST as $key => $value) {
            if (strpos($key, 'question_') === 0) {
                $question_id = intval(substr($key, strlen('question_')));

                $sql_update_question = "UPDATE Questions SET question_text = ? WHERE question_id = ? AND test_id = ?";
                $stmt_update_question = $mysqli->prepare($sql_update_question);
                $stmt_update_question->bind_param("sii", $value, $question_id, $test_id);
                $stmt_update_question->execute();
                $stmt_update_question->close();

                $correct_answer_key = 'correct_answer_' . $question_id;
                if (isset($_POST[$correct_answer_key])) {
                    $correct_answer = $_POST[$correct_answer_key];

                    $sql_update_correct_answer = "UPDATE Questions SET correct_answer = ? WHERE question_id = ? AND test_id = ?";
                    $stmt_update_correct_answer = $mysqli->prepare($sql_update_correct_answer);
                    $stmt_update_correct_answer->bind_param("sii", $correct_answer, $question_id, $test_id);
                    $stmt_update_correct_answer->execute();
                    $stmt_update_correct_answer->close();
                }

                $sql_select_old_options = "SELECT option_id FROM options WHERE question_id = ?";
                $stmt_select_old_options = $mysqli->prepare($sql_select_old_options);
                $stmt_select_old_options->bind_param("i", $question_id);
                $stmt_select_old_options->execute();
                $result_old_options = $stmt_select_old_options->get_result();

                $option_ids = [];
                while ($row = $result_old_options->fetch_assoc()) {
                    $option_ids[] = $row['option_id'];
                }
                $stmt_select_old_options->close();

                if (!empty($option_ids)) {
                    $sql_delete_user_answers = "DELETE FROM user_answers WHERE option_id IN (" . implode(',', array_fill(0, count($option_ids), '?')) . ")";
                    $stmt_delete_user_answers = $mysqli->prepare($sql_delete_user_answers);
                    $stmt_delete_user_answers->bind_param(str_repeat('i', count($option_ids)), ...$option_ids);
                    $stmt_delete_user_answers->execute();
                    $stmt_delete_user_answers->close();
                }

                $sql_delete_old_options = "DELETE FROM options WHERE question_id = ?";
                $stmt_delete_old_options = $mysqli->prepare($sql_delete_old_options);
                $stmt_delete_old_options->bind_param("i", $question_id);
                $stmt_delete_old_options->execute();
                $stmt_delete_old_options->close();

                if (isset($_POST['options_' . $question_id]) && is_array($_POST['options_' . $question_id])) {
                    $options = $_POST['options_' . $question_id];
                    foreach ($options as $option_text) {
                        $sql_insert_option = "INSERT INTO options (question_id, option_text) VALUES (?, ?)";
                        $stmt_insert_option = $mysqli->prepare($sql_insert_option);
                        $stmt_insert_option->bind_param("is", $question_id, $option_text);
                        $stmt_insert_option->execute();
                        $stmt_insert_option->close();
                    }
                }
            }
        }

        $_SESSION['success_message'] = "Зміни успішно збережено.";

        header("location: edit_test.php?test_id=$test_id&success=true");
        exit;
    }
}

header("location: error.php");
exit;
?>
