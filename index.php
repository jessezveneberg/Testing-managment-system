<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Головна сторінка</title>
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
            background-color: #f7f7f7;
            color: #333;
        }

        /* Header styles */
        header {
            background-color: #ff6347;  /* Яркий цвет фона */
            color: white;
            padding: 30px 0;
            text-align: center;
            position: relative;
        }

        header h1 {
            font-size: 36px;
            margin-bottom: 10px;
            font-family: 'Roboto', sans-serif;
        }

        header img {
            height: 80px;
            display: block;
            margin: 0 auto;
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

        .additional-content {
            background-color: #fff;
            padding: 30px;
            margin: 20px auto;
            max-width: 900px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .additional-content h3 {
            font-size: 24px;
            margin-bottom: 20px;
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
        <img src="https://png.pngtree.com/png-vector/20240907/ourmid/pngtree-happy-kids-walking-to-school-clip-art-illustration-png-image_13777074.png" alt="Logo"> 
        <h1>Ласкаво просимо на головну сторінку</h1>
    </header>
    
    <nav>
        <ul>
            <li><a href="categories.php">Категорії</a></li>
            <li><a href="login.php">Увійти</a></li>
            <li><a href="register.php">Зареєструватися</a></li>
        </ul>
    </nav>

    <section>
        <h2>Основна інформація про сайт</h2>
        <p>На цьому сайті ви зможете пройти тести з різних тем. Тут ви знайдете великий вибір навчальних матеріалів, які допоможуть вам покращити свої знання.</p>
    </section>

    <div class="additional-content">
        <h3>Чому саме цей сайт?</h3>
        <p>Ми пропонуємо вам ефективні та цікаві тести, які покривають важливі навчальні теми. Використовуйте наші матеріали для підготовки до іспитів або просто для саморозвитку.</p>
    </div>

    <footer>
        <p>&copy; 2025 Всі права захищені.</p>
    </footer>
</body>
</html>
ы