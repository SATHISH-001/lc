
CREATE TABLE `about_achievements` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(100) NOT NULL,
  `color` varchar(100) NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `about_content` (
  `id` int(11) NOT NULL,
  `section` varchar(50) NOT NULL,
  `title` varchar(100) NOT NULL,
  `content` text NOT NULL,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `about_team` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `position` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `role` enum('superadmin','admin') NOT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `force_password_change` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;


INSERT INTO `admin_users` (`id`, `username`, `password_hash`, `name`, `role`, `last_login`, `created_at`, `force_password_change`) VALUES
(4, 'sathish', '$2y$10$XxJhLKJ9s9z3mN4pQwZr0e.9dZ1Lb2vR7cWnYqVtUuIiOjKlMnopq', 'Super Admin', 'superadmin', NULL, '2025-08-01 10:48:32', 1),
(5, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Regular Admin', 'admin', NULL, '2025-08-01 10:48:32', 0),
(6, 'sathishkumar', '$2y$10$ih45u8QrmJxAmELnWrsMy.qa8Rz9h.MuE66iBQ/yKq8AxqqoEOyha', 'sathish', 'admin', '2025-08-02 21:43:57', '2025-08-01 10:56:02', 1);



CREATE TABLE `contact_info` (
  `id` int(11) NOT NULL,
  `address` text NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` text NOT NULL,
  `instagram_url` varchar(255) NOT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `twitter_url` varchar(255) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;



INSERT INTO `contact_info` (`id`, `address`, `email`, `phone`, `instagram_url`, `facebook_url`, `twitter_url`, `linkedin_url`, `last_updated`) VALUES
(1, 'LEO Club<br>Alagappa Chettiar Government College of Engineering and Technology<br>Karaikudi, Tamilnadu - 630006 da', 'leoclubacgcet@gmail.com', 'President Aakash +91 9677574657 <br>Secretary Dheva dharshini +91 6369991886 <br>Joint-Secretary Lohidha +91 9944344175', 'https://instagram.com/leoclubacgcet', '', '', '', '2025-08-02 17:42:16');



CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `responded` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`, `is_read`, `responded`) VALUES
(2, 'sathish', 'sathish@gmail.com', 'hghgh', 'sathish kumar', '2025-08-02 17:43:48', 1, 0);


CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `event_date` date NOT NULL,
  `event_time` time NOT NULL,
  `location` varchar(255) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `registration_type` enum('individual','team','','') NOT NULL,
  `max_team_members` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `event_registrations` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `registration_type` enum('individual','team') NOT NULL,
  `team_name` varchar(255) NOT NULL,
  `contact_person` varchar(255) NOT NULL,
  `contact_email` varchar(255) NOT NULL,
  `contact_phone` varchar(255) NOT NULL,
  `institution` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `event_team_members` (
  `id` int(11) NOT NULL,
  `registration_id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `footer_settings` (
  `id` int(11) NOT NULL,
  `description` text NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `copyright_text` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `footer_settings` (`id`, `description`, `email`, `phone`, `instagram`, `copyright_text`, `created_at`, `updated_at`) VALUES
(1, 'this website is designed by leo club members Sathish S', 'leoclubofacgcet@gmail.com', '+91 6380172840', 'https://instagram.com/leo_club_of_acgcet', '© %Y% LEO Club of ACGCET. All Rights Reserved. Designed by sathish kumar', '2025-08-02 18:46:24', '2025-08-02 19:00:54');



CREATE TABLE `homepage_settings` (
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text NOT NULL,
  `marquee_speed` varchar(10) DEFAULT '30',
  `marquee_show_news` tinyint(1) DEFAULT 1,
  `marquee_show_events` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `homepage_settings` (`setting_key`, `setting_value`, `marquee_speed`, `marquee_show_news`, `marquee_show_events`) VALUES
('counter1_label', 'Office Bearers', '30', 1, 1),
('counter2_label', 'Coordinators', '30', 1, 1),
('hero_title', 'WELCOME TO THE LEO CLUB  OF ACGCET', '30', 1, 1),
('marquee_show_events', '1', '30', 1, 1),
('marquee_show_news', '1', '30', 1, 1),
('marquee_speed', '15', '30', 1, 1),
('welcome_text', '', '30', 1, 1);



CREATE TABLE `leo_fam` (
  `id` int(11) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `instagram` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `leo_fam` (`id`, `photo`, `instagram`, `created_at`) VALUES
(1, 'leo_fam_688e3f5635059.jpg', 'leo_club_of_acgcet', '2025-08-01 18:36:37');


CREATE TABLE `members` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `department` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL DEFAULT 'UNIQUE',
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(50) NOT NULL DEFAULT 'member',
  `join_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_pic` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `members` (`id`, `name`, `phone`, `department`, `email`, `password`, `created_at`, `role`, `join_date`, `profile_pic`) VALUES
(1, 'sathish', '6380172840', 'CSE', 'sathish@gmail.com', '$2y$10$fk4jY.WsuzrsXVBxMRN.DeaKjd/EiHHICnDNLxtCt8ZLGrQIgzCXm', '2025-08-01 16:00:00', 'member', '2025-08-01 16:00:00', NULL);


CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `summary` text DEFAULT NULL,
  `author_id` int(11) NOT NULL,
  `publish_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `image_path` varchar(255) NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `office_bearers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `position` varchar(100) NOT NULL,
  `position_order` int(11) NOT NULL DEFAULT 0,
  `department` varchar(100) NOT NULL,
  `contact` varchar(100) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `year_type` enum('current','2nd_year','3rd_year','final_year','past') DEFAULT 'current'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `office_bearers` (`id`, `name`, `position`, `position_order`, `department`, `contact`, `photo`, `created_at`, `updated_at`, `year_type`) VALUES
(4, 'sathish', 'president', 1, 'cse', '_itz_sathish_001', '688e3f49a4b64.jpg', '2025-08-02 16:39:37', '2025-08-02 16:49:40', '2nd_year'),
(5, 'sathish', 'Chief-organizers', 1, 'cse', '_itz_sathish_001', '688e41d96d90f.jpg', '2025-08-02 16:50:33', '2025-08-02 17:53:45', 'current'),
(6, 'Lohidha', 'Join Secretary', 2, 'Mech', '_lohidha.v_', '688e616862a61.jpg', '2025-08-02 16:50:46', '2025-08-02 19:05:12', 'current'),
(7, 'sathish', 'president', 1, 'cse', '_itz_sathish_001', '688e420776939.jpg', '2025-08-02 16:51:19', '2025-08-02 16:51:19', '3rd_year');



CREATE TABLE `participants` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `college` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `year` varchar(255) DEFAULT NULL,
  `event_id` int(11) DEFAULT NULL,
  `team_id` int(11) DEFAULT NULL,
  `registration_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;



CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(50) NOT NULL,
  `value` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `teams` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;


ALTER TABLE `about_achievements`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `about_content`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `about_team`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);


ALTER TABLE `contact_info`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `event_registrations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`);


ALTER TABLE `event_team_members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `registration_id` (`registration_id`);


ALTER TABLE `footer_settings`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `homepage_settings`
  ADD PRIMARY KEY (`setting_key`);


ALTER TABLE `leo_fam`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `members`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `office_bearers`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `participants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `participants_ibfk_1` (`event_id`),
  ADD KEY `participants_ibfk_2` (`team_id`);


ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);


ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `about_achievements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `about_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `about_team`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;


ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;


ALTER TABLE `contact_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;


ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;


ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;


ALTER TABLE `event_registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `event_team_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `footer_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;


ALTER TABLE `leo_fam`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;


ALTER TABLE `members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;


ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;


ALTER TABLE `office_bearers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;


ALTER TABLE `participants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `site_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `teams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `event_registrations`
  ADD CONSTRAINT `event_registrations_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;


ALTER TABLE `event_team_members`
  ADD CONSTRAINT `event_team_members_ibfk_1` FOREIGN KEY (`registration_id`) REFERENCES `event_registrations` (`id`) ON DELETE CASCADE;


ALTER TABLE `participants`
  ADD CONSTRAINT `participants_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `participants_ibfk_2` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE SET NULL;
COMMIT;


