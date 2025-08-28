<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Обрати по категоріям</title>
    <style>
        /* Reset CSS */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body styles */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f8ff;
            color: #333;
        }

        /* Header styles */
        header {
            background-color: #ff6347;  /* Яркий фон */
            color: white;
            padding: 30px 0;
            text-align: center;
            position: relative;
        }

        header h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        header img {
            position: absolute;
            top: 20px;
            left: 20px;
            height: 50px;
        }

        /* Navigation styles */
        nav ul {
            list-style-type: none;
            padding: 0;
            text-align: center;
            margin-top: 20px;
        }

        nav li {
            display: inline;
            margin-right: 20px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 8px;
            background-color: #2D4471;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        nav a:hover {
            background-color: #3A5A98;
            color: #fff;
        }

        /* Section styles */
        section {
            background-color: white;
            padding: 40px;
            margin: 20px auto;
            max-width: 900px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        section h2 {
            font-size: 28px;
            margin-bottom: 20px;
            color: #ff6347;
        }

        section p {
            font-size: 18px;
            line-height: 1.6;
        }

        ul {
            list-style-type: none;
        }

        ul li {
            margin-bottom: 10px;
            font-size: 18px;
        }

        /* Footer styles */
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background-color: #333;
            color: white;
            padding: 20px 0;
            text-align: center;
        }

        footer p {
            font-size: 16px;
        }

    </style>
</head>
<body>
    <header>
        <img src="https://png.pngtree.com/png-vector/20240907/ourmid/pngtree-happy-kids-walking-to-school-clip-art-illustration-png-image_13777074.png" alt="Logo"> <!-- Путь к картинке -->
        <h1>Список доступних категорій </h1>
    </header>
    
    <nav>
        <ul>
            <li><a href="login.php">Увійти</a></li>
            <li><a href="register.php">Зареєструватися</a></li>
        </ul>
    </nav>

    <section>
        <h2>Список категорій тестів</h2>
        <ul>
            <?php
            require_once "database.php";
            connectDB();

            $sql = "SELECT * FROM topic_tests_view";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<li>Тема: " . $row["topic_name"] . " - Тестування: " . $row["test_name"] . "</li>";
                }
            } else {
                echo "<li>Не знайдено нічого</li>";
            }

            $conn->close();
            ?>
        </ul>
    </section>

    <footer>
        <p>&copy; 2024 Всі права захищені.</p>
    </footer>
</body>
</html>
