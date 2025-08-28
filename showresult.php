<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результати тестування</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #333;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            color: #333;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f2f2f2;
        }

        td:last-child {
            text-align: center;
        }

        .empty-result {
            text-align: center;
            color: #666;
            font-style: italic;
        }
    </style>
</head>
<body>

<h2>Результати тестування</h2>

<table>
  <tr>
    <th>Ідентифікатор результату</th>
    <th>Користувач</th>
    <th>Назва тесту</th>
    <th>Результат</th>
  </tr>
<?php
// Підключення до бази даних
require_once "database.php";

// Запит для отримання результатів тестування з включенням інформації про користувача та назву тесту
$sql = "SELECT tr.result_id, u.username AS user_name, t.test_name, tr.score 
        FROM TestResults tr 
        JOIN users u ON tr.user_id = u.user_id 
        JOIN Tests t ON tr.test_id = t.test_id";

// Виконання запиту
$result = $mysqli->query($sql);

// Вивід результатів у вигляді HTML-таблиці
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr><td>".$row["result_id"]."</td><td>".$row["user_name"]."</td><td>".$row["test_name"]."</td><td>".$row["score"]."</td></tr>";
    }
} else {
    echo "<tr><td colspan='4'>Немає результатів тестування.</td></tr>";
}

// Закриття з'єднання з базою даних
$mysqli->close();
?>
</table>

</body>
</html>
