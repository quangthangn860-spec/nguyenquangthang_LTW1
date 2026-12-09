

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE TABLE `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `studentcode` varchar(20) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `gender` varchar(10) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `studentcode` (`studentcode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- SV001: đã cập nhật số điện thoại; SV002: đã xóa
INSERT INTO `students` (`id`, `studentcode`, `fullname`, `phone`, `gender`, `created_at`) VALUES
(1, 'SV001', 'NGUYEN THI NGU', '0912345678', 'BE DE', '2026-12-08 09:00:00'),
(3, 'SV003', 'NGUYEN THI GIOI', '0903456789', 'BE DE', '2026-12-08 09:02:00'),
(4, 'SV004', 'NGUYEN THI DOT', NULL, 'BE DE', '2026-12-08 09:03:00'),
(5, 'SV005', 'NGUYEN THI KHON', '0935678901', 'BE DE', '2026-12-08 09:04:00');

ALTER TABLE `students` AUTO_INCREMENT = 6;

-- ------------------------------------------------------------
-- Bảng courses
-- ------------------------------------------------------------
CREATE TABLE `courses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `course_code` varchar(20) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `credits` int(11) NOT NULL,
  `tuition_fee` decimal(10,0) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `courses` (`id`, `course_code`, `course_name`, `credits`, `tuition_fee`, `created_at`) VALUES
(1, 'PHP101', 'PHP MySQL', 3, 2700000, '2026-12-08 09:10:00'),
(3, 'DB301', 'Cơ sở dữ liệu', 3, 2200000, '2026-12-08 09:10:00'),
(4, 'JAVA101', 'Lập trình Java', 4, 3000000, '2026-12-08 09:10:00'),
(5, 'NET201', '.NET C#', 3, 2800000, '2026-12-08 09:10:00');

ALTER TABLE `courses` AUTO_INCREMENT = 6;

COMMIT;
