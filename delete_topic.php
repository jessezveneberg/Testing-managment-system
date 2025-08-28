<?php
// Початок сесії
session_start();

// Перевірка, чи користувач авторизований та є адміністратором
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'admin') {
    header("location: login.php");
    exit;
}

// Підключення до бази даних
require_once "database.php";

// Оголошення змінних
$topic_id_err = "";

// Обробка даних форми при її відправці
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Перевірка, чи вибрано категорію
    if (empty(trim($_POST["topic_id"]))) {
        $topic_id_err = "Будь ласка, виберіть категорію для видалення.";
    } else {
        $topic_id = trim($_POST["topic_id"]);
    }

    // Видалення категорії з бази даних
    if (empty($topic_id_err)) {
        $sql = "DELETE FROM topics WHERE topic_id = ?";

        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("i", $param_topic_id);
            $param_topic_id = $topic_id;

            if ($stmt->execute()) {
                // Перенаправлення на головну сторінку
                header("location: welcome.php");
                exit;
            } else {
                echo "Щось пішло не так. Спробуйте ще раз пізніше.";
            }

            $stmt->close();
        }
    }

    $mysqli->close();
}

// Отримання списку категорій
$sql_topics = "SELECT topic_id, topic_name FROM topics";
$result_topics = $mysqli->query($sql_topics);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Видалити категорію</title>
    <style>
        body {
            font: 14px sans-serif;
            text-align: center;
        }

        .wrapper {
            width: 350px;
            padding: 20px;
            margin: auto;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            color: #fff;
            background-color: #dc3545;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            margin: 5px 0; /* Додаємо відступ між кнопками */
        }

        .btn:hover {
            background-color: #c82333;
        }

        .form-control {
            display: block;
            width: 100%;
            padding: .375rem .75rem;
            font-size: 1rem;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: .25rem;
            transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
            margin: 10px 0; /* Додаємо відступ для форми */
        }

        .invalid-feedback {
            display: block;
            width: 100%;
            margin-top: .25rem;
            font-size: .875rem;
            color: #dc3545;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <h2>Видалити категорію</h2>
    <p>Будь ласка, виберіть категорію для видалення.</p>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div>
            <label>Категорія</label>
            <select name="topic_id" class="form-control <?php echo (!empty($topic_id_err)) ? 'is-invalid' : ''; ?>">
                <option value="">Виберіть категорію</option>
                <?php while ($row_topic = $result_topics->fetch_assoc()): ?>
                    <option value="<?php echo $row_topic['topic_id']; ?>"><?php echo htmlspecialchars($row_topic['topic_name']); ?></option>
                <?php endwhile; ?>
            </select>
            <span class="invalid-feedback"><?php echo $topic_id_err; ?></span>
        </div>
        <div>
            <input type="submit" class="btn btn-danger" value="Видалити">
        </div>
        <div>
            <a href="welcome.php" class="btn btn-secondary">Назад</a>
        </div>
    </form>
</div>
</body>
</html>

<?php
// Закриття з'єднання з базою даних
$mysqli->close();
?>
