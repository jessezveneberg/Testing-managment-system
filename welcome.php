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

// Отримання ролі користувача
$user_id = $_SESSION["id"];
$sql_role = "SELECT role FROM users WHERE user_id = ?";
if ($stmt = $mysqli->prepare($sql_role)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($role);
    $stmt->fetch();
    $stmt->close();
}

// Отримання списку категорій тестів
$sql_topics = "SELECT topic_id, topic_name FROM topics";
$result_topics = $mysqli->query($sql_topics);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Особистий кабінет</title>
    <style>
        body {
            font-family: 'Comic Sans MS', sans-serif;
            background-color: #fef9d7;
            color: #444;
        }

        /* Header styles */
        header {
            background-color: #ff8c42;
            color: white;
            padding: 30px 0;
            text-align: center;
        }

        header h1 {
            font-size: 36px;
            margin-bottom: 10px;
            font-family: 'Roboto', sans-serif;
        }

        header img {
            height: 100px;
            margin-bottom: 15px;
        }

        /* Wrapper styles */
        .wrapper {
            width: 80%;
            margin: 30px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            color: #ff6347;
            font-size: 32px;
            margin-bottom: 15px;
        }

        p {
            font-size: 18px;
            text-align: center;
            color: #444;
        }

        .btn {
            display: inline-block;
            background-color: #ff6347;
            color: white;
            font-size: 18px;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            margin: 10px 0;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #ff4500;
        }

        .topics-list ul {
            list-style-type: none;
            padding: 0;
            margin-top: 20px;
            font-size: 18px;
        }

        .topics-list li {
            margin: 10px 0;
            background-color: #ffeb3b;
            padding: 10px;
            border-radius: 8px;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
        }

        .register-link a {
            color: #ff6347;
            text-decoration: none;
            font-weight: bold;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        /* Додаткові стилі для кнопки уроків */
        .lesson-btn {
            background-color: #28a745;
            margin-top: 10px;
        }
        .lesson-btn:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

    <header>
        <img src="https://png.pngtree.com/png-vector/20240907/ourmid/pngtree-happy-kids-walking-to-school-clip-art-illustration-png-image_13777074.png" alt="Logo"> <!-- Яркое изображение -->
        <h1>Ласкаво просимо, <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b>!</h1>
    </header>

    <div class="wrapper">
        <p>
            <a href="reset-password.php" class="btn">Змінити пароль</a>
            <a href="logout.php" class="btn">Вийти з аккаунту</a>
        </p>

        <div class="topics-list">
            <h2>Виберіть категорію тестів</h2>
            <?php if ($result_topics->num_rows > 0): ?>
                <ul>
                    <?php while ($row_topic = $result_topics->fetch_assoc()): ?>
                        <li>
                            <h3><?php echo htmlspecialchars($row_topic['topic_name']); ?></h3>
                            <?php
                            $topic_id = $row_topic['topic_id'];
                            $sql_tests = "SELECT test_id, test_name FROM tests WHERE topic_id = $topic_id";
                            $result_tests = $mysqli->query($sql_tests);
                            ?>
                            <?php if ($result_tests->num_rows > 0): ?>
                                <ul>
                                    <?php while ($row_test = $result_tests->fetch_assoc()): ?>
                                        <li>
                                            <a href="test.php?topic_id=<?php echo $row_topic['topic_id']; ?>&test_id=<?php echo $row_test['test_id']; ?>" class="btn"><?php echo htmlspecialchars($row_test['test_name']); ?></a>
                                            <?php if ($role === 'admin'): ?>
                                                <a href="add_questions.php?test_id=<?php echo $row_test['test_id']; ?>" class="btn" title="Додати питання">+ Додати питання</a>
                                                <a href="edit_test.php?topic_id=<?php echo $row_topic['topic_id']; ?>&test_id=<?php echo $row_test['test_id']; ?>" class="btn" title="Редагувати">✏️ Редагувати</a>
                                                <a href="delete_test.php?test_id=<?php echo $row_test['test_id']; ?>" class="btn" title="Видалити">❌ Видалити</a>
                                            <?php endif; ?>
                                        </li>
                                    <?php endwhile; ?>
                                </ul>
                            <?php else: ?>
                                <p>Немає доступних тестів</p>
                            <?php endif; ?>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p>Немає доступних категорій тестів</p>
            <?php endif; ?>
        </div>

        <div class="lesson-section">
            <h2>Додатково: Уроки</h2>
            <a href="lessons.php" class="btn lesson-btn">Перейти до уроків</a>
        </div>

        <?php if ($role === 'admin'): ?>
            <div class="admin-actions">
                <h2>Дії адміністратора</h2>
                <a href="add_tests.php" class="btn">Додати тест</a>
                <h3>Управління категоріями</h3>
                <a href="add_topic.php" class="btn">Додати категорію</a>
                <a href="delete_topic.php" class="btn">Видалити категорію</a>
                <a href="showresult.php" class="btn">Показати результати</a>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>

<?php
// Закриття з'єднання з базою даних
$mysqli->close();
?>
