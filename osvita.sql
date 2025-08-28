-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Час створення: Квт 13 2025 р., 03:03
-- Версія сервера: 8.0.30
-- Версія PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База даних: `osvita`
--

-- --------------------------------------------------------

--
-- Структура таблиці `lessons`
--

CREATE TABLE `lessons` (
  `lesson_id` int NOT NULL,
  `lesson_name` varchar(255) NOT NULL,
  `lesson_description` text,
  `lesson_duration` time DEFAULT NULL,
  `lesson_difficulty` enum('easy','medium','hard') DEFAULT 'easy',
  `lesson_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп даних таблиці `lessons`
--

INSERT INTO `lessons` (`lesson_id`, `lesson_name`, `lesson_description`, `lesson_duration`, `lesson_difficulty`, `lesson_image`, `created_at`) VALUES
(1, 'Англійська для початківців', 'Основи англійської мови для новачків, включаючи граматику та лексику.', '00:30:00', 'easy', 'images/english_for_beginners.jpg', '2025-04-12 23:48:20'),
(2, 'Граматика англійської мови', 'Детальний огляд граматичних правил англійської мови.', '01:00:00', 'medium', 'images/english_grammar.jpg', '2025-04-12 23:48:20'),
(3, 'Ідіоми та фразеологізми', 'Вивчення англійських ідіом та фразеологізмів для покращення мовлення.', '00:45:00', 'medium', 'images/idioms.jpg', '2025-04-12 23:48:20'),
(4, 'Поглиблене вивчення англійської', 'Уроки для просунутих учнів з фокусом на складну лексику та граматику.', '01:30:00', 'hard', 'images/advanced_english.jpg', '2025-04-12 23:48:20'),
(5, 'Підготовка до TOEFL', 'Уроки для підготовки до іспиту TOEFL, включаючи вправи для всіх частин тесту.', '02:00:00', 'hard', 'images/toefl_preparation.jpg', '2025-04-12 23:48:20');

-- --------------------------------------------------------

--
-- Структура таблиці `options`
--

CREATE TABLE `options` (
  `option_id` int NOT NULL,
  `question_id` int DEFAULT NULL,
  `option_text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп даних таблиці `options`
--

INSERT INTO `options` (`option_id`, `question_id`, `option_text`) VALUES
(1, 1, '5'),
(2, 1, '6'),
(3, 1, '2'),
(4, 2, '1'),
(5, 2, '2'),
(6, 2, '5'),
(7, 3, '2'),
(8, 3, '5');

-- --------------------------------------------------------

--
-- Структура таблиці `Questions`
--

CREATE TABLE `Questions` (
  `question_id` int NOT NULL,
  `test_id` int DEFAULT NULL,
  `question_text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `correct_answer` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп даних таблиці `Questions`
--

INSERT INTO `Questions` (`question_id`, `test_id`, `question_text`, `correct_answer`) VALUES
(1, 1, 'Скільки букв в слові start?', '5'),
(2, 1, 'A це яка буква алфавіту?', '1'),
(3, 1, 'При транскрипції me скільки букв пишеться?', '2'),
(4, 9, 'Якої букви немає в англійському алфавіті (вказати номер a,s,w,q, ☼', '4'),
(5, 9, 'Скільки букв в англійському алфавіті?', '26');

-- --------------------------------------------------------

--
-- Структура таблиці `TestResults`
--

CREATE TABLE `TestResults` (
  `result_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `test_id` int DEFAULT NULL,
  `score` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп даних таблиці `TestResults`
--

INSERT INTO `TestResults` (`result_id`, `user_id`, `test_id`, `score`) VALUES
(1, 1, 1, 3),
(2, 1, 1, 2),
(3, 6, 1, 3);

-- --------------------------------------------------------

--
-- Структура таблиці `Tests`
--

CREATE TABLE `Tests` (
  `test_id` int NOT NULL,
  `topic_id` int DEFAULT NULL,
  `test_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп даних таблиці `Tests`
--

INSERT INTO `Tests` (`test_id`, `topic_id`, `test_name`) VALUES
(1, 1, 'Easy '),
(9, 1, 'Easy '),
(10, 3, 'Easy ');

-- --------------------------------------------------------

--
-- Структура таблиці `Topics`
--

CREATE TABLE `Topics` (
  `topic_id` int NOT NULL,
  `topic_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп даних таблиці `Topics`
--

INSERT INTO `Topics` (`topic_id`, `topic_name`) VALUES
(1, 'Англійська мова'),
(3, 'Італійська мова');

-- --------------------------------------------------------

--
-- Дублююча структура для представлення `topic_tests_view`
-- (Див. нижче для фактичного подання)
--
CREATE TABLE `topic_tests_view` (
`test_id` int
,`test_name` varchar(100)
,`topic_id` int
,`topic_name` varchar(100)
);

-- --------------------------------------------------------

--
-- Структура таблиці `users`
--

CREATE TABLE `users` (
  `user_id` int NOT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('student','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп даних таблиці `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `role`) VALUES
(1, 'test', '$2y$10$Xf7GiflJDaiY3Ld.xaug.eVFwagzIyK6fxNL2.FiTBTHp0DEias0y', 'student'),
(2, 'admin', '$2y$10$VMTgLaYkZ2ufsAPi041uBuLh037D6yAPGJyN2Tqu2Lr3R/MburY8m', 'admin'),
(3, 'newstudent', '$2y$10$l19uUzMWPhnEuOIVZM.meepSgXqc3eFRTMLH6rZWJarE8KNmm20D.', 'student'),
(4, 'newadmin', '$2y$10$.Aa/QPQDkfzroaFRvMxZdum/2NVkZRIjVBuWEiS1fbpSsrl8aMHL6', 'admin'),
(5, 'test11', '$2y$10$8//cNLugIRmnl094/i1tVusO6oDR85rd8EaDLru6yTcQj9PHoGfy2', 'student'),
(6, 'test111', '$2y$10$01JazFN0.BINjp5D.EuanO6GwdrMlahKXlX1qo666wvEgtpnMEWSG', 'student');

-- --------------------------------------------------------

--
-- Структура таблиці `user_answers`
--

CREATE TABLE `user_answers` (
  `question_id` int DEFAULT NULL,
  `option_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп даних таблиці `user_answers`
--

INSERT INTO `user_answers` (`question_id`, `option_id`, `user_id`) VALUES
(1, 1, 1),
(2, 4, 1),
(3, 7, 1),
(1, 1, 1),
(2, 4, 1),
(3, 8, 1),
(1, 1, 6),
(2, 4, 6),
(3, 7, 6);

-- --------------------------------------------------------

--
-- Структура для представлення `topic_tests_view`
--
DROP TABLE IF EXISTS `topic_tests_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`%` SQL SECURITY DEFINER VIEW `topic_tests_view`  AS SELECT `t`.`topic_id` AS `topic_id`, `t`.`topic_name` AS `topic_name`, `ts`.`test_id` AS `test_id`, `ts`.`test_name` AS `test_name` FROM (`topics` `t` join `tests` `ts` on((`t`.`topic_id` = `ts`.`topic_id`)))  ;

--
-- Індекси збережених таблиць
--

--
-- Індекси таблиці `lessons`
--
ALTER TABLE `lessons`
  ADD PRIMARY KEY (`lesson_id`);

--
-- Індекси таблиці `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`option_id`),
  ADD KEY `question_id` (`question_id`);

--
-- Індекси таблиці `Questions`
--
ALTER TABLE `Questions`
  ADD PRIMARY KEY (`question_id`),
  ADD KEY `test_id` (`test_id`);

--
-- Індекси таблиці `TestResults`
--
ALTER TABLE `TestResults`
  ADD PRIMARY KEY (`result_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `test_id` (`test_id`);

--
-- Індекси таблиці `Tests`
--
ALTER TABLE `Tests`
  ADD PRIMARY KEY (`test_id`),
  ADD KEY `topic_id` (`topic_id`);

--
-- Індекси таблиці `Topics`
--
ALTER TABLE `Topics`
  ADD PRIMARY KEY (`topic_id`);

--
-- Індекси таблиці `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Індекси таблиці `user_answers`
--
ALTER TABLE `user_answers`
  ADD KEY `question_id` (`question_id`),
  ADD KEY `option_id` (`option_id`),
  ADD KEY `fk_user` (`user_id`);

--
-- AUTO_INCREMENT для збережених таблиць
--

--
-- AUTO_INCREMENT для таблиці `lessons`
--
ALTER TABLE `lessons`
  MODIFY `lesson_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблиці `options`
--
ALTER TABLE `options`
  MODIFY `option_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT для таблиці `Questions`
--
ALTER TABLE `Questions`
  MODIFY `question_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблиці `TestResults`
--
ALTER TABLE `TestResults`
  MODIFY `result_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблиці `Tests`
--
ALTER TABLE `Tests`
  MODIFY `test_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблиці `Topics`
--
ALTER TABLE `Topics`
  MODIFY `topic_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблиці `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Обмеження зовнішнього ключа збережених таблиць
--

--
-- Обмеження зовнішнього ключа таблиці `options`
--
ALTER TABLE `options`
  ADD CONSTRAINT `options_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `questions` (`question_id`);

--
-- Обмеження зовнішнього ключа таблиці `Questions`
--
ALTER TABLE `Questions`
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`test_id`) REFERENCES `Tests` (`test_id`);

--
-- Обмеження зовнішнього ключа таблиці `TestResults`
--
ALTER TABLE `TestResults`
  ADD CONSTRAINT `testresults_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `Users` (`user_id`),
  ADD CONSTRAINT `testresults_ibfk_2` FOREIGN KEY (`test_id`) REFERENCES `Tests` (`test_id`);

--
-- Обмеження зовнішнього ключа таблиці `Tests`
--
ALTER TABLE `Tests`
  ADD CONSTRAINT `tests_ibfk_1` FOREIGN KEY (`topic_id`) REFERENCES `Topics` (`topic_id`);

--
-- Обмеження зовнішнього ключа таблиці `user_answers`
--
ALTER TABLE `user_answers`
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_answers_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `questions` (`question_id`),
  ADD CONSTRAINT `user_answers_ibfk_2` FOREIGN KEY (`option_id`) REFERENCES `options` (`option_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
