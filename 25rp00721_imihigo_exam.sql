

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";




CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `admins` (`id`, `username`, `email`, `password`) VALUES
(2, '25rp00721', 'admin@duhigure.rw', '$2y$10$LsOFnlnd9sFYI5aTtucHRu9torWp71C5UTVgh.c61YuDrNLKCajuy');



CREATE TABLE `contracts` (
  `id` int(11) NOT NULL,
  `family_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `contracts` (`id`, `family_id`, `title`, `description`, `created_at`) VALUES
(4, 4, 'Pat', '', '2026-12-09 17:52:37'),
(5, 5, 'Bizamana harvest', '', '2026-12-09 18:32:18');



CREATE TABLE `families` (
  `id` int(11) NOT NULL,
  `head_name` varchar(100) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `sector` varchar(50) NOT NULL,
  `cell` varchar(50) NOT NULL,
  `village` varchar(50) NOT NULL,
  `other_details` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `families` (`id`, `head_name`, `contact`, `email`, `sector`, `cell`, `village`, `other_details`, `created_at`) VALUES
(4, 'Rwemalika', '0794994873', 'byiringirojeanbosco001@gmail.com', 'Gatunda', 'cyerezo', 'tumba', '', '2026-12-09 17:50:02'),
(5, 'Bizimana Xavier', '07888888', 'xavier@gmail.com', 'Gatunda', 'Kabare', 'tumba', '', '2026-12-09 18:29:24');



CREATE TABLE `family_members` (
  `id` int(11) NOT NULL,
  `family_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `dob` date NOT NULL,
  `relationship` varchar(50) NOT NULL,
  `other_info` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `family_members` (`id`, `family_id`, `first_name`, `last_name`, `gender`, `dob`, `relationship`, `other_info`) VALUES
(4, 4, 'Byiringiro', 'Jean Bosco', 'Male', '2005-11-11', 'Child', ''),
(5, 5, 'Bizimana', 'Xavier', 'Male', '1995-06-15', 'Parent', '');



CREATE TABLE `individual_duties` (
  `id` int(11) NOT NULL,
  `contract_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `description` text NOT NULL,
  `target` varchar(150) DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `status` varchar(30) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `individual_duties` (`id`, `contract_id`, `member_id`, `description`, `target`, `deadline`, `status`) VALUES
(4, 4, 4, 'havesting', '500kg of maize', '2026-12-12', 'Pending'),
(5, 5, 5, 'this person has the duty of havesting beans', '50kg beans', '2026-12-11', 'In Progress');



CREATE TABLE `shared_duties` (
  `id` int(11) NOT NULL,
  `contract_id` int(11) NOT NULL,
  `description` text NOT NULL,
  `target` varchar(150) DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `status` varchar(30) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `shared_duties` (`id`, `contract_id`, `description`, `target`, `deadline`, `status`) VALUES
(4, 4, 'Eating', '50kg rice', '2026-12-11', 'Completed'),
(5, 5, 'Cleaning house', 'cleanig and gardening', '2026-12-26', 'Completed');


ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);


ALTER TABLE `contracts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `family_id` (`family_id`);


ALTER TABLE `families`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `family_members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `family_id` (`family_id`);


ALTER TABLE `individual_duties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contract_id` (`contract_id`),
  ADD KEY `member_id` (`member_id`);


ALTER TABLE `shared_duties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contract_id` (`contract_id`);


ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;


ALTER TABLE `contracts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;


ALTER TABLE `families`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;


ALTER TABLE `family_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;


ALTER TABLE `individual_duties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;


ALTER TABLE `shared_duties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;



ALTER TABLE `contracts`
  ADD CONSTRAINT `contracts_ibfk_1` FOREIGN KEY (`family_id`) REFERENCES `families` (`id`) ON DELETE CASCADE;


ALTER TABLE `family_members`
  ADD CONSTRAINT `family_members_ibfk_1` FOREIGN KEY (`family_id`) REFERENCES `families` (`id`) ON DELETE CASCADE;


ALTER TABLE `individual_duties`
  ADD CONSTRAINT `individual_duties_ibfk_1` FOREIGN KEY (`contract_id`) REFERENCES `contracts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `individual_duties_ibfk_2` FOREIGN KEY (`member_id`) REFERENCES `family_members` (`id`) ON DELETE CASCADE;


ALTER TABLE `shared_duties`
  ADD CONSTRAINT `shared_duties_ibfk_1` FOREIGN KEY (`contract_id`) REFERENCES `contracts` (`id`) ON DELETE CASCADE;
COMMIT;

