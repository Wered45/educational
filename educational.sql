-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Фев 27 2026 г., 19:04
-- Версия сервера: 10.2.43-MariaDB
-- Версия PHP: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `educational`
--

-- --------------------------------------------------------

--
-- Структура таблицы `delet_ocenka`
--

CREATE TABLE `delet_ocenka` (
  `id_delet_ocn` int(11) NOT NULL,
  `ocenka` int(11) NOT NULL,
  `id_student` int(11) NOT NULL,
  `id_prepod` int(11) NOT NULL,
  `id_discp` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `delet_ocenka`
--

INSERT INTO `delet_ocenka` (`id_delet_ocn`, `ocenka`, `id_student`, `id_prepod`, `id_discp`) VALUES
(1, 4, 3, 1, 2);

-- --------------------------------------------------------

--
-- Структура таблицы `disceplina`
--

CREATE TABLE `disceplina` (
  `id_discp` int(11) NOT NULL,
  `name_discp` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `disceplina`
--

INSERT INTO `disceplina` (`id_discp`, `name_discp`) VALUES
(1, 'Высшая математика'),
(2, 'Программирование в компьютерных сетях'),
(3, 'Система зашиты от вирусов'),
(4, 'ОБЖ');

-- --------------------------------------------------------

--
-- Структура таблицы `grup`
--

CREATE TABLE `grup` (
  `id_grup` int(11) NOT NULL,
  `name_grup` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `colle_grup` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `grup`
--

INSERT INTO `grup` (`id_grup`, `name_grup`, `colle_grup`) VALUES
(1, 'Кожевники', 15),
(2, 'Швейники', 17),
(3, 'Программисты', 20);

-- --------------------------------------------------------

--
-- Структура таблицы `ocenka`
--

CREATE TABLE `ocenka` (
  `id_ocenka` int(11) NOT NULL,
  `ocenka` int(11) NOT NULL,
  `id_student` int(11) NOT NULL,
  `id_prepod` int(11) NOT NULL,
  `id_discp` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `ocenka`
--

INSERT INTO `ocenka` (`id_ocenka`, `ocenka`, `id_student`, `id_prepod`, `id_discp`) VALUES
(6, 5, 4, 1, 2),
(7, 4, 4, 1, 4),
(8, 5, 4, 1, 3),
(9, 3, 5, 1, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `plenty_discep`
--

CREATE TABLE `plenty_discep` (
  `id_plen_disp` int(11) NOT NULL,
  `id_discp` int(11) NOT NULL,
  `id_grup` int(11) NOT NULL,
  `id_prepod` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `plenty_discep`
--

INSERT INTO `plenty_discep` (`id_plen_disp`, `id_discp`, `id_grup`, `id_prepod`) VALUES
(1, 2, 3, 1),
(2, 4, 3, 1),
(3, 3, 3, 1),
(4, 1, 2, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `plenty_grup`
--

CREATE TABLE `plenty_grup` (
  `id_plenty_grup` int(11) NOT NULL,
  `id_student` int(11) NOT NULL,
  `id_grup` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `plenty_grup`
--

INSERT INTO `plenty_grup` (`id_plenty_grup`, `id_student`, `id_grup`) VALUES
(1, 3, 3),
(2, 4, 2),
(3, 5, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `prepod`
--

CREATE TABLE `prepod` (
  `id_prepod` int(11) NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `prepod`
--

INSERT INTO `prepod` (`id_prepod`, `id_user`) VALUES
(1, 4);

-- --------------------------------------------------------

--
-- Структура таблицы `role`
--

CREATE TABLE `role` (
  `id_role` int(11) NOT NULL,
  `name_role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `role`
--

INSERT INTO `role` (`id_role`, `name_role`) VALUES
(1, 'администратор'),
(2, 'преподователь'),
(3, 'студент');

-- --------------------------------------------------------

--
-- Структура таблицы `student`
--

CREATE TABLE `student` (
  `id_student` int(11) NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `student`
--

INSERT INTO `student` (`id_student`, `id_user`) VALUES
(3, 3),
(4, 5),
(5, 6);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `fio` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `login` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_role` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id_user`, `fio`, `phone`, `email`, `login`, `password`, `id_role`) VALUES
(2, 'Иван Иванов Сергеевич', '+7 (965) 455-80-51', 'admin@admin.ru', 'admin1', '123456', 1),
(3, 'Ульянко Михаил Сергеевич', '+7 (965) 455-80-51', 'michelle23uly@mail.ru', 'misha12', '123456', 3),
(4, 'Василий Михаил Серггевич', '+7(452)664-26-26', 'prepod23@mail.ru', 'prepod23', '123456', 2),
(5, 'Никитов Егор Сергеевия', '+7(423)234-35-26', 'egor3g2ra@mail.ru', 'egor32', 'egor5st', 3),
(6, 'Василий Никитов Сергеевич', '+7(890)623-22-43', 'nikitov12@mail.ru', 'nikito21', 'niki42451', 3);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `delet_ocenka`
--
ALTER TABLE `delet_ocenka`
  ADD PRIMARY KEY (`id_delet_ocn`),
  ADD KEY `id_discp` (`id_discp`),
  ADD KEY `id_prepod` (`id_prepod`),
  ADD KEY `id_student` (`id_student`);

--
-- Индексы таблицы `disceplina`
--
ALTER TABLE `disceplina`
  ADD PRIMARY KEY (`id_discp`);

--
-- Индексы таблицы `grup`
--
ALTER TABLE `grup`
  ADD PRIMARY KEY (`id_grup`);

--
-- Индексы таблицы `ocenka`
--
ALTER TABLE `ocenka`
  ADD PRIMARY KEY (`id_ocenka`),
  ADD KEY `id_student` (`id_student`),
  ADD KEY `id_prepod` (`id_prepod`),
  ADD KEY `id_discp` (`id_discp`);

--
-- Индексы таблицы `plenty_discep`
--
ALTER TABLE `plenty_discep`
  ADD PRIMARY KEY (`id_plen_disp`),
  ADD KEY `id_discp` (`id_discp`),
  ADD KEY `id_grup` (`id_grup`),
  ADD KEY `id_prepod` (`id_prepod`);

--
-- Индексы таблицы `plenty_grup`
--
ALTER TABLE `plenty_grup`
  ADD PRIMARY KEY (`id_plenty_grup`),
  ADD KEY `id_user` (`id_student`),
  ADD KEY `id_grup` (`id_grup`);

--
-- Индексы таблицы `prepod`
--
ALTER TABLE `prepod`
  ADD PRIMARY KEY (`id_prepod`),
  ADD KEY `id_user` (`id_user`);

--
-- Индексы таблицы `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id_role`);

--
-- Индексы таблицы `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`id_student`),
  ADD KEY `id_user` (`id_user`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD KEY `id_role` (`id_role`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `delet_ocenka`
--
ALTER TABLE `delet_ocenka`
  MODIFY `id_delet_ocn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `disceplina`
--
ALTER TABLE `disceplina`
  MODIFY `id_discp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `grup`
--
ALTER TABLE `grup`
  MODIFY `id_grup` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `ocenka`
--
ALTER TABLE `ocenka`
  MODIFY `id_ocenka` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `plenty_discep`
--
ALTER TABLE `plenty_discep`
  MODIFY `id_plen_disp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `plenty_grup`
--
ALTER TABLE `plenty_grup`
  MODIFY `id_plenty_grup` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `prepod`
--
ALTER TABLE `prepod`
  MODIFY `id_prepod` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `role`
--
ALTER TABLE `role`
  MODIFY `id_role` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `student`
--
ALTER TABLE `student`
  MODIFY `id_student` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `delet_ocenka`
--
ALTER TABLE `delet_ocenka`
  ADD CONSTRAINT `delet_ocenka_ibfk_1` FOREIGN KEY (`id_discp`) REFERENCES `disceplina` (`id_discp`),
  ADD CONSTRAINT `delet_ocenka_ibfk_2` FOREIGN KEY (`id_prepod`) REFERENCES `prepod` (`id_prepod`),
  ADD CONSTRAINT `delet_ocenka_ibfk_3` FOREIGN KEY (`id_student`) REFERENCES `student` (`id_student`);

--
-- Ограничения внешнего ключа таблицы `ocenka`
--
ALTER TABLE `ocenka`
  ADD CONSTRAINT `ocenka_ibfk_1` FOREIGN KEY (`id_student`) REFERENCES `student` (`id_student`),
  ADD CONSTRAINT `ocenka_ibfk_2` FOREIGN KEY (`id_prepod`) REFERENCES `prepod` (`id_prepod`),
  ADD CONSTRAINT `ocenka_ibfk_3` FOREIGN KEY (`id_discp`) REFERENCES `disceplina` (`id_discp`);

--
-- Ограничения внешнего ключа таблицы `plenty_discep`
--
ALTER TABLE `plenty_discep`
  ADD CONSTRAINT `plenty_discep_ibfk_2` FOREIGN KEY (`id_discp`) REFERENCES `disceplina` (`id_discp`),
  ADD CONSTRAINT `plenty_discep_ibfk_3` FOREIGN KEY (`id_grup`) REFERENCES `grup` (`id_grup`),
  ADD CONSTRAINT `plenty_discep_ibfk_4` FOREIGN KEY (`id_prepod`) REFERENCES `prepod` (`id_prepod`);

--
-- Ограничения внешнего ключа таблицы `plenty_grup`
--
ALTER TABLE `plenty_grup`
  ADD CONSTRAINT `plenty_grup_ibfk_2` FOREIGN KEY (`id_grup`) REFERENCES `grup` (`id_grup`),
  ADD CONSTRAINT `plenty_grup_ibfk_3` FOREIGN KEY (`id_student`) REFERENCES `student` (`id_student`);

--
-- Ограничения внешнего ключа таблицы `prepod`
--
ALTER TABLE `prepod`
  ADD CONSTRAINT `prepod_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Ограничения внешнего ключа таблицы `student`
--
ALTER TABLE `student`
  ADD CONSTRAINT `student_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`id_role`) REFERENCES `role` (`id_role`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
