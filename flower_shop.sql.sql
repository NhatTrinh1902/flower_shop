-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2025 at 02:24 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `blog`
--

-- --------------------------------------------------------

--
-- Table structure for table `abouts`
--

CREATE TABLE `abouts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `abouts`
--

INSERT INTO `abouts` (`id`, `content`, `created_at`) VALUES
(8, '<h3 data-start=\"676\" data-end=\"697\"><strong data-start=\"680\" data-end=\"697\">Who We Are</strong></h3><p data-start=\"699\" data-end=\"936\">Founded by a team of passionate journalists, editors, and media professionals,<br data-start=\"777\" data-end=\"780\">\r\nour mission is to deliver <strong data-start=\"806\" data-end=\"818\">accurate</strong>, <strong data-start=\"820\" data-end=\"832\">balanced</strong>, and <strong data-start=\"838\" data-end=\"859\">thought-provoking</strong> content that matters to your life, your community, and the world around you.</p><p data-start=\"938\" data-end=\"1060\">We are proudly independent, free from political and commercial influence.<br data-start=\"1011\" data-end=\"1014\">\r\n<em data-start=\"1014\" data-end=\"1060\">That means our priority is YOU — the reader.</em></p><p data-start=\"222\" data-end=\"463\">\r\n\r\n\r\n</p><p data-start=\"1062\" data-end=\"1225\">Our newsroom operates 24/7, with contributors and correspondents across various regions,<br data-start=\"1150\" data-end=\"1153\">\r\nensuring you never miss an important headline — no matter where you are.</p><h3 data-start=\"1232\" data-end=\"1256\"><strong data-start=\"1236\" data-end=\"1256\">What We Cover</strong></h3><p data-start=\"1258\" data-end=\"1322\">We deliver coverage across a wide spectrum of topics, including:</p><ul data-start=\"1324\" data-end=\"1979\">\r\n<li data-start=\"1324\" data-end=\"1411\">\r\n<p data-start=\"1326\" data-end=\"1411\"><strong data-start=\"1326\" data-end=\"1354\">Breaking News &amp; Politics</strong> — <em data-start=\"1357\" data-end=\"1409\">From government decisions to grassroots movements.</em></p>\r\n</li>\r\n<li data-start=\"1412\" data-end=\"1516\">\r\n<p data-start=\"1414\" data-end=\"1516\"><strong data-start=\"1414\" data-end=\"1441\">Technology &amp; Innovation</strong> — <em data-start=\"1444\" data-end=\"1514\">Updates on the future of AI, gadgets, software, and digital culture.</em></p>\r\n</li>\r\n<li data-start=\"1517\" data-end=\"1617\">\r\n<p data-start=\"1519\" data-end=\"1617\"><strong data-start=\"1519\" data-end=\"1541\">Business &amp; Economy</strong> — <em data-start=\"1544\" data-end=\"1615\">Global markets, startup news, and insights into your financial world.</em></p>\r\n</li>\r\n<li data-start=\"1618\" data-end=\"1707\">\r\n<p data-start=\"1620\" data-end=\"1707\"><strong data-start=\"1620\" data-end=\"1641\">Health &amp; Wellness</strong> — <em data-start=\"1644\" data-end=\"1705\">Public health, mental wellbeing, and medical breakthroughs.</em></p>\r\n</li>\r\n<li data-start=\"1708\" data-end=\"1805\">\r\n<p data-start=\"1710\" data-end=\"1805\"><strong data-start=\"1710\" data-end=\"1735\">Environment &amp; Climate</strong> — <em data-start=\"1738\" data-end=\"1803\">Reporting on sustainability, energy, and global climate action.</em></p>\r\n</li>\r\n<li data-start=\"1806\" data-end=\"1890\">\r\n<p data-start=\"1808\" data-end=\"1890\"><strong data-start=\"1808\" data-end=\"1831\">Education &amp; Society</strong> — <em data-start=\"1834\" data-end=\"1888\">Stories that shape the minds and values of tomorrow.</em></p>\r\n</li>\r\n<li data-start=\"1891\" data-end=\"1979\">\r\n<p data-start=\"1893\" data-end=\"1979\"><strong data-start=\"1893\" data-end=\"1922\">Entertainment &amp; Lifestyle</strong> — <em data-start=\"1925\" data-end=\"1979\">From film and fashion to travel and cultural voices.</em></p>\r\n</li>\r\n</ul><p data-start=\"1062\" data-end=\"1225\">\r\n\r\n\r\n</p><p data-start=\"1981\" data-end=\"2149\">We also publish <strong data-start=\"1997\" data-end=\"2021\">exclusive interviews</strong>, <strong data-start=\"2023\" data-end=\"2042\">expert opinions</strong>, and <strong data-start=\"2048\" data-end=\"2084\">long-form investigative features</strong> that give context and depth to the stories behind the headlines.</p><h3 data-start=\"2156\" data-end=\"2179\"><strong data-start=\"2160\" data-end=\"2179\">&nbsp;Why We Exist</strong></h3><p data-start=\"2181\" data-end=\"2288\"><strong data-start=\"2181\" data-end=\"2200\">Our core belief</strong> is simple: <em data-start=\"2212\" data-end=\"2254\">Informed people make stronger societies.</em><br data-start=\"2254\" data-end=\"2257\">\r\nThat’s why we are committed to:</p><ul data-start=\"2290\" data-end=\"2401\">\r\n<li data-start=\"2290\" data-end=\"2315\">\r\n<p data-start=\"2292\" data-end=\"2315\"><strong data-start=\"2292\" data-end=\"2313\">Truth over trends</strong></p>\r\n</li>\r\n<li data-start=\"2316\" data-end=\"2346\">\r\n<p data-start=\"2318\" data-end=\"2346\"><strong data-start=\"2318\" data-end=\"2344\">Clarity over clickbait</strong></p>\r\n</li>\r\n<li data-start=\"2347\" data-end=\"2401\">\r\n<p data-start=\"2349\" data-end=\"2401\"><strong data-start=\"2349\" data-end=\"2401\">Journalism with purpose over content for traffic</strong></p>\r\n</li>\r\n</ul><p data-start=\"1981\" data-end=\"2149\">\r\n\r\n\r\n</p><p data-start=\"2403\" data-end=\"2653\">We want to create a space where readers can <strong data-start=\"2447\" data-end=\"2467\">think critically</strong>, <strong data-start=\"2469\" data-end=\"2485\">stay curious</strong>, and <strong data-start=\"2491\" data-end=\"2514\">engage respectfully</strong> with different ideas and viewpoints.<br data-start=\"2551\" data-end=\"2554\">\r\nOur content is carefully verified, sourced from reputable institutions, and written with integrity.</p><h3 data-start=\"2660\" data-end=\"2689\"><strong data-start=\"2664\" data-end=\"2689\">Join Our Community</strong></h3><p data-start=\"2691\" data-end=\"2833\">At <strong data-start=\"2694\" data-end=\"2722\">[Your News Website Name]</strong>, we don’t just report the news —<br data-start=\"2755\" data-end=\"2758\">\r\n<strong data-start=\"2758\" data-end=\"2833\">we build a community of engaged, thoughtful, and empowered individuals.</strong></p><p data-start=\"2835\" data-end=\"2852\">We invite you to:</p><ul data-start=\"2854\" data-end=\"3042\">\r\n<li data-start=\"2854\" data-end=\"2885\">\r\n<p data-start=\"2856\" data-end=\"2885\">Subscribe to our newsletter</p>\r\n</li>\r\n<li data-start=\"2886\" data-end=\"2915\">\r\n<p data-start=\"2888\" data-end=\"2915\">Follow us on social media</p>\r\n</li>\r\n<li data-start=\"2916\" data-end=\"2979\">\r\n<p data-start=\"2918\" data-end=\"2979\">Share your voice through comments and letters to the editor</p>\r\n</li>\r\n<li data-start=\"2980\" data-end=\"3042\">\r\n<p data-start=\"2982\" data-end=\"3042\">Reach out to us with questions, tips, or collaboration ideas</p>\r\n</li>\r\n</ul><p data-start=\"2403\" data-end=\"2653\">\r\n\r\n\r\n\r\n</p><p data-start=\"3044\" data-end=\"3232\">Whether you\'re a student, professional, policymaker, or simply someone who wants to stay informed —<br data-start=\"3143\" data-end=\"3146\">\r\n<strong data-start=\"3146\" data-end=\"3232\">we’re here to support your journey with meaningful, trustworthy content every day.</strong></p>', '2025-06-13 18:26:10');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(1, 'Hoa tươi ', '2025-06-13 18:04:54'),
(2, 'Hoa khai trương', '2025-06-13 18:05:04'),
(3, 'Hoa cưới', '2025-06-13 18:05:11'),
(4, 'Hoa sáp', '2025-11-19 01:04:40');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `post_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `name`, `message`, `post_id`, `created_at`) VALUES
(1, 'user', 'very good', 1, '2025-06-13 19:02:55');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `website`, `message`, `created_at`) VALUES
(1, 'admin', 'admin@dev.com', 'https://www.fairobserver.com', 'The United States under Donald Trump and India under Narendra ', '2025-06-13 18:07:09');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `shipping_fee` decimal(10,2) DEFAULT NULL,
  `voucher_discount` decimal(10,2) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address_detail` text DEFAULT NULL,
  `ward` varchar(255) DEFAULT NULL,
  `district` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `shipping_method` varchar(255) DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `subtotal`, `shipping_fee`, `voucher_discount`, `name`, `phone`, `email`, `address_detail`, `ward`, `district`, `province`, `shipping_method`, `payment_method`, `notes`, `status`, `created_at`) VALUES
(1, NULL, '620000.00', '620000.00', '0.00', '0.00', 'Lan Anh ', '0352543458', 'nguyenthilananh9126@gmail.com', 'b', 'Phúc Xá', '1', '1', 'standard', 'cod', 'yh', 'đang xử lí', '2025-12-10 01:02:53'),
(2, NULL, '610000.00', '610000.00', '0.00', '0.00', 'Lan Anh ', '0352543458', 'nguyenthilananh9126@gmail.com', '111 Lê Lai', 'Đa Kao', '1', '2', 'standard', 'cod', '', 'đang xử lí', '2025-12-10 01:06:36');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `price`, `qty`) VALUES
(1, 1, 44, '310000.00', 2),
(2, 2, 40, '610000.00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tags` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `price` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `name`, `title`, `content`, `image`, `author`, `tags`, `category_id`, `created_at`, `price`) VALUES
(1, 'Hoa hồng chùm sofia', 'Hoa hồng pastel cổ điển', '', 'images/1763514803.jpg', 'bcham', NULL, 1, '2025-06-13 18:57:35', '500000.00'),
(11, 'Hoa lan xanh mix lily', 'Bó hoa trong hình có những bông hoa chủ yếu có màu xanh da trời', '', 'images/1763514958.jpg', 'bcham', NULL, 1, '2025-06-13 18:57:35', '450000.00'),
(25, 'Hoa cẩm chướng ', 'Các loài hoa trong bó này đều là những loài hoa thường được dùng trong các dịp lễ tình nhân, sinh nhật hoặc các buổi tiệc trang trọng.', '', 'images/1763515102.jpg', 'bcham', NULL, 1, '2025-11-19 01:18:22', '300000.00'),
(26, 'Hoa hồng ', 'Đây là một loại hoa phổ biến dùng trong các dịp đặc biệt như sinh nhật, kỷ niệm, hoặc ngày lễ tình nhân.', '', 'images/1763515203.jpg', 'bcham', NULL, 1, '2025-11-19 01:20:03', '570000.00'),
(27, 'Một bouquet mix nhiều loại ', 'Phối với hoa hồng tím , cẩm chướng thêm một chút ngọt ngào của linh lan và lan hồ điệp', '', 'images/1763515457.jpg', 'bcham', NULL, 1, '2025-11-19 01:24:17', '550000.00'),
(28, 'Hoa cưới', '  ', '', 'images/1763515765.jpg', 'bcham', NULL, 3, '2025-11-19 01:29:25', '250000.00'),
(29, 'Hoa tươi ', '  ', '', 'images/1763515827.jpg', 'bcham', NULL, 1, '2025-11-19 01:30:27', '320000.00'),
(30, 'Hoa cưới', ' ', '', 'images/1763516269.jpg', 'bcham', NULL, 3, '2025-11-19 01:37:49', '340000.00'),
(31, 'Hoa cưới', ' ', '', 'images/1763516285.jpg', 'bcham', NULL, 3, '2025-11-19 01:38:05', '390000.00'),
(32, 'Hoa cưới', ' ', '', 'images/1763516299.jpg', 'bcham', NULL, 3, '2025-11-19 01:38:19', '310000.00'),
(33, 'Hoa cưới', ' ', '', 'images/1763516310.jpg', 'bcham', NULL, 3, '2025-11-19 01:38:30', '410000.00'),
(34, 'Hoa cưới', ' ', '', 'images/1763516328.jpg', 'bcham', NULL, 3, '2025-11-19 01:38:48', '300000.00'),
(35, 'Hoa cưới', ' ', '', 'images/1763516343.jpg', 'bcham', NULL, 3, '2025-11-19 01:39:03', '320000.00'),
(36, 'Hoa cưới', ' ', '', 'images/1763516357.jpg', 'bcham', NULL, 3, '2025-11-19 01:39:17', '290000.00'),
(37, 'Hoa khai trương', ' ', '', 'images/1763519126.jpg', 'bcham', NULL, 2, '2025-11-19 02:25:26', '290000.00'),
(38, 'Hoa khai trương', ' ', '', 'images/1763519138.jpg', 'bcham', NULL, 2, '2025-11-19 02:25:38', '510000.00'),
(39, 'Hoa khai trương', ' ', '', 'images/1763519171.jpg', 'bcham', NULL, 2, '2025-11-19 02:26:11', '890000.00'),
(40, 'Hoa khai trương', ' ', '', 'images/1763519184.jpg', 'bcham', NULL, 2, '2025-11-19 02:26:24', '610000.00'),
(41, 'Hoa khai trương', ' ', '', 'images/1763519500.jpg', 'bcham', NULL, 2, '2025-11-19 02:31:40', '650000.00'),
(42, 'Hoa sáp', ' ', '', 'images/1763519545.jpg', 'bcham', NULL, 4, '2025-11-19 02:32:25', '550000.00'),
(43, 'Hoa sáp', ' ', '', 'images/1763519560.jpg', 'bcham', NULL, 4, '2025-11-19 02:32:40', '250000.00'),
(44, 'Hoa sáp', ' ', '', 'images/1763519572.jpg', 'bcham', NULL, 4, '2025-11-19 02:32:52', '310000.00'),
(45, 'Hoa sáp', ' ', '', 'images/1763519581.jpg', 'bcham', NULL, 4, '2025-11-19 02:33:01', '320000.00');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `email`, `phone`, `description`, `contact`, `address`, `created_at`) VALUES
(4, 'trinhminhnhat1922004@gmail.com', '0363565822', '33 vĩnh viễn quận 10', '<p data-start=\"0\" data-end=\"55\">Cảm ơn bạn đã ghé thăm trang web tin tức của chúng tôi!</p><p data-start=\"57\" data-end=\"386\">Chúng tôi là nguồn tin đáng tin cậy cho những tin tức mới nhất, phân tích sâu sắc và cập nhật từ khắp nơi trên thế giới. Chúng tôi cam kết duy trì sự minh bạch, chính xác và giao tiếp mở với độc giả. Chính vì vậy, chúng tôi khuyến khích bạn liên hệ với chúng tôi để đặt câu hỏi, chia sẻ phản hồi hoặc bày tỏ mối quan tâm của bạn.</p><p data-start=\"388\" data-end=\"773\">Dù bạn có một gợi ý về một câu chuyện tin tức, muốn báo cáo lỗi trong một bài viết, hay đơn giản chỉ muốn chia sẻ suy nghĩ về một bài viết gần đây, chúng tôi luôn sẵn sàng lắng nghe. Các nhóm biên tập và hỗ trợ của chúng tôi làm việc không mệt mỏi để đảm bảo một trải nghiệm suôn sẻ và bổ ích cho tất cả người dùng, và phản hồi của bạn giúp chúng tôi tiếp tục phát triển và hoàn thiện.</p><p data-start=\"775\" data-end=\"1104\">Bạn có thể liên hệ trực tiếp với chúng tôi qua email, điện thoại, hoặc điền vào mẫu liên hệ dưới đây. Chúng tôi hoan nghênh tất cả các loại yêu cầu — từ cơ hội truyền thông và quảng cáo đến các vấn đề kỹ thuật hoặc câu hỏi liên quan đến nội dung. Chúng tôi cam kết trả lời mọi tin nhắn trong vòng 24–48 giờ vào các ngày làm việc.</p><p data-start=\"144\" data-end=\"474\">\r\n\r\n\r\n\r\n</p><p data-start=\"1106\" data-end=\"1425\" data-is-last-node=\"\" data-is-only-node=\"\">Tại Tiệm hoa , chúng tôi tin rằng giao tiếp mạnh mẽ xây dựng sự tin tưởng, và chúng tôi coi trọng mọi tin nhắn gửi đến. Lời nói của bạn rất quan trọng đối với chúng tôi, và chúng tôi rất biết ơn khi có bạn là một phần của cộng đồng độc giả ngày càng phát triển của chúng tôi. Cảm ơn bạn đã ủng hộ.</p>', '156, tổ 3, ấp 1, xã lạc An, huyện Bắc Tân Uyên, Tỉnh Bình Dương', '2025-11-19 01:59:49');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `name`, `author`, `image`, `category_id`, `created_at`) VALUES
(3, 'TIỆM HOA LOOWER NLOSINS', 'Lan Anh', 'images/1763517216.jpg', 1, '2025-06-13 18:40:23'),
(4, 'Hoa cưới', 'Lan Anh', 'images/1763516938.jpg', 3, '2025-11-19 01:48:58'),
(5, 'Hoa khai trương', 'Lan Anh', 'images/1763517149.jpg', 2, '2025-11-19 01:52:09'),
(6, 'Hoa tươi ', 'Lan Anh', 'images/1763517262.jpg', 1, '2025-11-19 01:54:22');

-- --------------------------------------------------------

--
-- Table structure for table `socials`
--

CREATE TABLE `socials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `socials`
--

INSERT INTO `socials` (`id`, `name`, `url`, `image`, `created_at`) VALUES
(1, 'Facbook', 'https://www.facebook.com', 'images/1749839540.png', '2025-06-13 18:32:20'),
(2, 'Instagram', 'https://www.instagram.com', 'images/1749839645.png', '2025-06-13 18:34:05'),
(4, 'Tiktok', 'https://www.tiktok.com', 'images/1749839822.webp', '2025-06-13 18:37:02');

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscribers`
--

INSERT INTO `subscribers` (`id`, `email`, `created_at`) VALUES
(1, 'phuandev@gmail.com', '2025-06-13 18:06:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'admin', 'admin@dev.com', 'admin', '2025-06-13 17:58:46'),
(2, 'user 1', 'user1@dev.vn', '1234567', '2025-06-13 18:05:50'),
(3, 'Lan Anh', NULL, '123456', '2025-11-19 00:47:16'),
(4, 'b', 'ngthibaotram0@gmail.com', '$2y$10$BcYe27k2ygr5Rjbkd74xP.6KfKaqxLaKwAESd7GuE.SVm4fn0Hfne', '2025-12-02 16:52:30'),
(5, 'bcham', NULL, '$2y$10$1eGgn3t0Qo3p.dmdYPR9Pe31rFaIy89DQpN1jeHuZ3jTPYeDj25ai', '2025-12-02 17:52:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `abouts`
--
ALTER TABLE `abouts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_post_id_foreign` (`post_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `posts_category_id_foreign` (`category_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sliders_category_id_foreign` (`category_id`);

--
-- Indexes for table `socials`
--
ALTER TABLE `socials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `abouts`
--
ALTER TABLE `abouts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `socials`
--
ALTER TABLE `socials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sliders`
--
ALTER TABLE `sliders`
  ADD CONSTRAINT `sliders_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
