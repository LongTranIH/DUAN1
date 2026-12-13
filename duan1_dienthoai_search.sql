-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 10, 2025 at 04:27 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `duan1_dienthoai_search`
--

-- --------------------------------------------------------

--
-- Table structure for table `address`
--

CREATE TABLE `address` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `address`
--

INSERT INTO `address` (`id`, `user_id`, `address`) VALUES
(17, 15, 'Vĩnh Long 123'),
(19, 21, 'Cầu Giấy , Hà Nội'),
(20, 24, 'Cao Lãnh, Đồng Tháp');

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` int NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `link` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `status` tinyint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `cart_id` int NOT NULL,
  `product_id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `product_price` int NOT NULL,
  `product_quantity` int NOT NULL,
  `product_image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`cart_id`, `product_id`, `user_id`, `product_name`, `product_price`, `product_quantity`, `product_image`) VALUES
(247, 85, 20, 'Xiaomi Redmi A5 3GB/64GB', 2740000, 1, '335917.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name`, `image`, `status`) VALUES
(2, 'Apple', 'iphone3.jpg', 1),
(4, 'Samsung', 'samung2.jpg', 1),
(6, 'Xiaomi', 'xiaomi.jpg', 1),
(16, 'Realmi', 'realmi.jpg', 1),
(17, 'OPPO', '10053754-dien-thoai-oppo-a17-4gb-64gb-den-1 (1).jpg', 1),
(19, 'Nokia', 'nokia.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int NOT NULL,
  `content` text COLLATE utf8mb4_general_ci NOT NULL,
  `date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0 ẩn 1 hiện',
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `parent_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`comment_id`, `content`, `date`, `status`, `user_id`, `product_id`, `parent_id`) VALUES
(25, 'tốt', '2025-11-01 20:46:26', 1, 20, 85, NULL),
(26, 'Sản phẩm tốt nha, nên mua', '2025-11-10 23:21:03', 1, 24, 86, NULL),
(27, 'Sản phẩm oki', '2025-11-10 23:21:21', 1, 24, 85, NULL),
(28, 'Bạn có đánh giá gì về sản phẩm', '2025-11-10 23:21:38', 1, 24, 85, 25);

-- --------------------------------------------------------

--
-- Table structure for table `orderdetails`
--

CREATE TABLE `orderdetails` (
  `orderdetails_id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orderdetails`
--

INSERT INTO `orderdetails` (`orderdetails_id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(123, 64, 52, 1, 34990000),
(124, 65, 17, 2, 7490000),
(125, 66, 86, 1, 3720000),
(126, 66, 85, 1, 2740000),
(127, 67, 21, 1, 250000),
(128, 67, 85, 1, 2740000),
(129, 67, 83, 1, 4790000),
(130, 68, 17, 1, 7490000),
(131, 68, 82, 1, 6790000),
(132, 69, 15, 1, 6870000),
(133, 70, 14, 1, 26450000),
(134, 71, 81, 1, 11560000),
(135, 71, 79, 1, 18490000),
(136, 72, 67, 1, 42990000),
(137, 72, 84, 1, 12740000),
(138, 72, 78, 1, 13990000),
(139, 73, 83, 1, 4790000),
(140, 73, 82, 1, 6790000),
(141, 73, 85, 1, 2740000),
(142, 74, 83, 1, 4790000),
(143, 74, 77, 1, 4690000),
(144, 75, 85, 1, 2740000),
(145, 76, 16, 1, 10300000),
(146, 76, 86, 1, 3720000);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int NOT NULL,
  `user_id` int NOT NULL,
  `date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total` int NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `note` text COLLATE utf8mb4_general_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `status_1_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `status_2_at` datetime DEFAULT NULL,
  `status_3_at` datetime DEFAULT NULL,
  `status_4_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `date`, `total`, `address`, `phone`, `note`, `status`, `status_1_at`, `status_2_at`, `status_3_at`, `status_4_at`) VALUES
(64, 20, '2025-11-01 19:50:16', 34990000, 'Ninh Kiều, Cần Thơ', '0399665555', '', 2, '2025-10-21 19:50:16', '2025-10-21 19:50:26', NULL, NULL),
(65, 20, '2025-11-02 14:49:59', 14980000, 'Ninh Kiều, Cần Thơ', '0399665555', '', 4, '2025-11-01 14:49:59', '2025-11-01 14:58:01', '2025-11-01 15:00:11', '2025-11-01 15:00:57'),
(66, 21, '2025-11-03 20:41:54', 6460000, 'Ninh kiều, Cần thơ', '0399669876', 'Giao hàng nhanh giúp tôi', 1, '2025-11-09 20:41:54', NULL, NULL, NULL),
(67, 21, '2025-11-04 20:43:15', 7780000, 'Ninh kiều, Cần thơ', '0399669876', 'Gói hàng kĩ giúp tôi', 1, '2025-11-09 20:43:15', NULL, NULL, NULL),
(68, 22, '2025-11-05 20:46:04', 14280000, 'Cầu Giấy, Hà Nội', '0399669876', 'Giao hàng nhanh giúp tôi, đóng gói kĩ. Cảm ơn shop.', 2, '2025-11-09 20:46:04', '2025-11-09 21:08:15', NULL, NULL),
(69, 22, '2025-11-06 20:48:32', 6870000, 'Cầu Giấy, Hà Nội', '0399669876', 'Shop nhớ gửi hướng dẫn', 1, '2025-11-09 20:48:32', NULL, NULL, NULL),
(70, 22, '2025-11-07 20:49:01', 26450000, 'Cầu Giấy, Hà Nội', '0399669876', 'Gói hàng kĩ giúp tôi', 1, '2025-11-09 20:49:01', NULL, NULL, NULL),
(71, 23, '2025-11-08 20:55:56', 30050000, 'Hà Đông, Hà Nội', '0399974873', 'Shop nhớ gửi hướng dẫn', 1, '2025-11-09 20:55:56', NULL, NULL, NULL),
(72, 23, '2025-11-09 20:56:47', 69720000, 'Hà Đông, Hà Nội', '0399974873', 'Shop nhớ gửi hướng dẫn, gói hàng kĩ', 1, '2025-11-09 20:56:47', NULL, NULL, NULL),
(73, 20, '2025-11-10 08:17:38', 14320000, 'ninh kiều, cần thơ', '0399661234', 'Giao hàng nhanh hehe', 3, '2025-11-09 08:17:38', '2025-11-09 08:30:20', '2025-11-11 10:20:20', NULL),
(74, 24, '2025-11-10 10:13:23', 9480000, 'Quận 1, TP HCM', '0909456123', 'Gói hàng kĩ giúp tôi', 2, '2025-11-10 23:13:23', '2025-11-10 23:20:40', NULL, NULL),
(75, 24, '2025-11-10 23:18:21', 2740000, 'Hà Đông, Hà Nội', '0909654789', 'Giao hàng nhanh nha, cảm ơn', 3, '2025-11-10 23:18:21', '2025-11-10 23:19:56', '2025-11-10 23:20:07', NULL),
(76, 24, '2025-11-10 23:23:38', 14020000, 'Hẻm 30, Quận 12, TP HCM', '0909789654', 'Gói hàng kĩ nha', 2, '2025-11-10 23:23:38', '2025-11-10 23:23:59', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `post_id` int NOT NULL,
  `category_id` int NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `author` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `content` text COLLATE utf8mb4_general_ci NOT NULL,
  `views` int NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`post_id`, `category_id`, `title`, `image`, `author`, `content`, `views`, `status`, `created_at`, `updated_at`) VALUES
(13, 1, '8 điểm mới trên iPhone 17 nhưng cũ trên Android', 'DSCF5974-5649-1757609848.jpg', 'Quản trị viên', '<p>Apple lần đầu đưa tản nhiệt buồng hơi, quay video đồng thời trước sau... lên iPhone 17 - những đặc điểm đã có trên smartphone Android từ lâu.</p><p>Tại sự kiện ngày 9/9, Apple giới thiệu <a href=\"https://vnexpress.net/chu-de/iphone-17-7706\">iPhone 17</a> với hàng loạt điểm mới liên quan đến camera, màn hình, chip. Tuy nhiên, một số nâng cấp không còn xa lạ với người dùng Android, khi đã được trải nghiệm từ nhiều năm trước.</p><p><strong>Cụm camera chữ nhật</strong></p><p>iPhone Air, iPhone 17 Pro và 17 Pro Max trang bị cụm camera sau với thiết kế Camera Plateau, tức nằm chiếm gần hết chiều ngang lưng máy, tạo điểm nhấn cho sản phẩm. Tuy nhiên, đây không phải điều mới mẻ trên điện thoại Xiaomi, Realme hay Google.</p><p><strong>Quay video kép Dual Capture</strong></p><p>Dual Capture được xem là một trong những điểm nhấn của iPhone 17, không có trên các thế hệ iPhone trước. Người dùng có thể quay đồng thời bằng máy ảnh phía trước và sau trong ứng dụng camera mặc định. Apple gọi đây là \"bước tiến lớn cho người làm vlog và sáng tạo nội dung\".</p><p>Thực tế từ năm 2014, Samsung đã trang bị Dual Shot trên Galaxy S4, cho phép chụp ảnh và quay video đồng thời với hai camera. Nhiều thương hiệu Android sau đó cũng trang bị cho smartphone của mình lại tính năng tương tự.</p><p><strong>\"Phổ cập\" màn hình 120 Hz và Always-on Display</strong></p><p><br>Apple lần đầu đưa màn hình 120 Hz ProMotion và tính năng luôn bật Always-on Display (AOD) xuống dòng iPhone 17 tiêu chuẩn, không còn giới hạn ở bản Pro. Nâng cấp này được nhiều người dùng mong chờ, giúp trải nghiệm iPhone mượt hơn.</p><p>Tuy nhiên, AOD có trên Galaxy S7 từ năm 2016, còn OnePlus 7T (2019) mở đầu cho làn sóng màn hình tần số quét cao trên Android. Hiện nay, 120 Hz trở thành thông số phổ thông có trên điện thoại Android cao cấp, thậm chí có ở cả mẫu tầm trung và giá rẻ.</p><p><strong>Tản nhiệt buồng hơi</strong></p><p>Để đáp ứng nhu cầu chơi game và sử dụng tác vụ \"nặng\" kéo dài, hai phiên bản iPhone 17 Pro và 17 Pro Max được trang bị tản nhiệt buồng hơi - hệ thống tiên tiến giúp \"hút\" nhiệt từ linh kiện bên trong qua chất lỏng và tản nhiệt qua lớp vỏ nhôm.</p><p>Giải pháp này đã quen thuộc các dòng cao cấp từ Xiaomi, Samsung, hay những mẫu chuyên game như Asus ROG Phone từ vài năm trước.</p><p><strong>Zoom xa</strong></p><p>Camera Fusion trên iPhone 17 dòng Pro cho phép zoom quang học tương đương 8x, kết hợp zoom kỹ thuật số 40x. Dù đây là thay đổi lớn trên iPhone thế hệ mới, nhưng điện thoại Android cao cấp có zoom quang 10x và zoom kỹ thuật số 100x, ví dụ trên Samsung Galaxy Ultra hay các điện thoại Xiaomi, Huawei.</p><p><strong>Dịch trực tiếp</strong></p><p>Tính năng Live Translation của Apple có mặt từ iOS 26, giúp người dùng giao tiếp xuyên ngôn ngữ trong các ứng dụng gọi điện, nhắn tin hay FaceTime và lần đầu xuất hiện trên iPhone. Với Android, Google Translate kết hợp Call Screen và Live Caption mang đến trải nghiệm gần tương tự từ trước đó. Gần đây, với việc tích hợp AI, hầu hết smartphone Android đều đã có chức năng dịch trực tiếp hội thoại. Trong đó, Samsung được đánh giá tiên phong về AI nhận biết và dịch tiếng Việt với Galaxy AI.</p><p><strong>RAM 12 GB</strong></p><p>Trừ iPhone 17 bản tiêu chuẩn với RAM 8 GB, các mẫu iPhone Air, iPhone 17 Pro và 17 Pro Max có RAM 12 GB - mức cao nhất trên điện thoại Apple. Trong khi đó, chỉ số này đã \"phổ cập\" trên Android, thậm chí nhiều mẫu có RAM 16 GB.</p><p><strong>Dung lượng pin vượt 5.000 mAh</strong></p><p>iPhone 17 Pro Max trang bị viên pin 5.088 mAh, trở thành iPhone đầu tiên có dung lượng vượt 5.000 mAh. Dù vậy, mức này đã tồn tại từ lâu trên smartphone Android. Nhờ công nghệ silicon carbon, ngày càng nhiều điện thoại Android với pin 7.000 mAh hoặc hơn được bán trên thị trường.</p>', 0, 1, '2025-10-30 19:25:44', '2025-10-30 19:25:44'),
(14, 2, 'Galaxy S25 FE cải tiến thiết kế, nâng cấp AI', 's25-fe-1.jpg', 'Quản trị viên', '<p>Galaxy S25 FE, phiên bản giá tốt của dòng S25, được làm mỏng nhẹ hơn trước, tích hợp Galaxy AI thế hệ mới nhiều tính năng hơn.</p><p>Galaxy S25 FE được công bố tại Việt Nam một ngày sau khi ra mắt thị trường quốc tế vào 4/9. Sản phẩm có giá từ 16,7 triệu đồng, rẻ hơn 300.000 đồng so với thế hệ trước, nằm ở phân khúc cận cao cấp cùng các model ra mắt trong năm nay như Oppo Reno14 Pro, Vivo V70, Honor 400 Pro...</p><p>Thiết kế của S25 FE không thay đổi so với trước nhưng nâng cấp vật liệu khung sườn Armor Aluminum giống các model cao cấp khác cho độ bền tốt hơn. Ngoài ra, máy cũng mỏng và nhẹ hơn khi dày 7,4 mm và nặng 190 gram so với 8 mm và 213 gram của S24 FE. Sản phẩm có khả năng chống nước IP68 cùng 4 màu xanh haze, đen, xanh navy và trắng.</p><p>Màn hình giữ kích thước 6,7 inch, tấm nền Dynamic AMOLED 2X, độ phân giải Full HD+, tần số quét 120 Hz và cảm biến vân tay ẩn dưới màn hình, điểm cải tiến là viền mỏng hơn trước.</p><p>Galaxy S25 FE chạy Android 15 với giao diện OneUI 8 mới. Điểm nhấn của S25 FE là hỗ trợ Galaxy AI thế hệ mới với các tính năng như Gemini Live, Now Bar, Now Breif... Dữ liệu đều được bảo mật bằng Knox Enhanced Encryption Protection, đảm bảo mỗi ứng dụng chỉ có thể truy cập vào dữ liệu của chính nó và lưu giữ toàn bộ dữ liệu và tùy chỉnh của người dùng ngay trên thiết bị.</p><p>Cụm ba camera sau có thông số giống thế hệ trước, gồm camera chính 50 megapixel chống rung quang học OIS, góc siêu rộng 12 megapixel và ống tele 8 megapixel hỗ trợ zoom quang 3x. Chất lượng ảnh tốt hơn nhờ Samsung đưa công nghệ ProVisual Engine từ dòng cao cấp vào dòng FE. Công nghệ này kết hợp Nightography (AI ISP cải thiện ảnh chụp thiếu sáng) với công nghệ nhận biết vật thể giúp tối ưu hóa màu sắc khi chụp Super HDR.</p><p>Với hình ảnh, Galaxy S25 FE trang bị nhiều tính năng AI hơn trước như chỉnh sửa ảnh tạo sinh tự động nhận diện người và vật thể ở nền và gợi ý chi tiết cần xóa thay vì phải chọn thủ công. Portrait Studio giúp tạo ảnh chân dung theo nhiều phong cách. Lọc âm thanh giúp phân biệt và loại bỏ tạp âm trong video, còn tính năng Auto Trim tự động đề xuất những đoạn phim ấn tượng.</p><p>Galaxy S25 FE bán tại Việt Nam trang bị chip Exynos 2400, RAM 8 GB. Samsung ra mắt thêm phiên bản 512 GB, bên cạnh hai phiên bản 128 và 256 GB giống thế hệ trước. Trong đó, bản 256 GB có giá 18,5 triệu còn model 512 GB là 22 triệu đồng.<br><br>So với các đối thủ, máy có dung lượng RAM thấp hơn nhưng Exynos 2400 có hiệu năng tốt hơn, hỗ trợ công nghệ Ray Tracing khi chơi game. Samsung cũng có lợi thế hơn khi được cập nhật phần mềm và bảo mật trong 7 năm, vượt xa các đối thủ.</p><p>Galaxy S25 FE sử dụng pin 4.900 mAh, cao hơn thế hệ trước 200 mAh. Công suất sạc nhanh cũng được tăng lên 45 W cao nhất của Samsung hiện nay, dù vậy Samsung vẫn chưa cạnh tranh được với các hãng Trung Quốc về dung lượng pin và tốc độ sạc.</p><p>Tuy nhiên, máy vẫn chỉ hỗ trợ sạc nhanh 25 W, thấp hơn các đối thủ từ Trung Quốc trang bị pin ở mức 5.000 mAh và sạc lên tới 120 W.</p>', 0, 1, '2025-10-30 19:30:49', '2025-10-30 19:38:41'),
(15, 9, 'Oppo Reno 14 ra mắt, hỗ trợ sâu AI tiếng Việt', 'DSC6777-1751383998.jpg', 'Quản trị viên', '<p><strong>Bộ đôi Reno 14 và Reno 14 Pro cải tiến cấu hình, pin, camera và tâp trung hỗ trợ nhiều tính năng AI hoạt động bằng tiếng Việt.</strong></p><p>Bộ đôi Reno 14 Pro 5G và Reno 14 5G vừa được Oppo ra mắt thị trường Việt Nam và sẽ bán từ ngày 12/7 với giá từ 16 triệu đồng. Sản phẩm sẽ cạnh tranh với các model cận cao cấp nổi bật hiện nay như Honor 400 series, Xiaomi 14T series.</p><p>Reno 14 (trái) và 14 Pro có thiết kế giống hệt nhau. Máy không thay đổi nhiều so với thế hệ trước, điểm khác biệt là cụm camera sau và hoa văn dạng đuôi cá. Mặt lưng được hoàn thiện với 12 lớp phủ cho hiệu ứng chuyển màu đẹp và độc đáo. Khả năng kháng nước cũng cao nhất phân khúc, đạt mức IP69, cho phép chịu độ sâu hai mét trong vòng 30 phút và tia nước áp lực cao ở nhiệt độ 80 độ C.</p><p>Bộ đôi đều sử dụng màn hình AMOLED, tần số quét 120 Hz với kích thước lần lượt 6,83 và 6,59 inch. Oppo công bố độ sáng màn hình của hai model là 1.200 nit, thấp hơn nhiều so với các smartphone mới ra mắt đều trên 3.000 nit, nhưng sử dụng thực tế ngoài trời nắng, màn hình vẫn hiển thị tốt về chi tiết, màu sắc, không bị bóng. Màn hình của Reno 14 series có thể sử dụng được khi tay bị ướt, dính dầu hay mang găng tay.</p><p>Reno 14 có ống kính chính và tele cùng độ phân giải 50 megapixel hỗ trợ OIS, ống góc siêu rộng 8 megapixel, còn bản Pro có camera siêu rộng độ phân giải 50 megapixel.</p><p>Điểm mới là hệ thống ba đèn flash thông minh, gồm flash kép cho camera chính và góc siêu rộng, cùng flash lấy nét cho ống tele. Hệ thống sử dụng AI giúp khi chụp chân dung thiếu sáng, chủ thể không bị cháy da hay hiện tượng mắt đỏ, tạo độ sâu gần giống việc sử dụng đèn chuyên dụng.</p><p>Camera trước 50 megapixel, cao nhất hiện nay trên thị trường.</p><p>So với thế hệ trước, Oppo nâng cấp mạnh tính năng AI, đặc biệt khả năng hỗ trợ tiếng Việt.</p><p>Ngoài các tính năng quen thuộc trên dòng Reno 13 như Tăng cường rõ nét AI, Làm nét khuôn mặt AI, Chống lóa AI, ở thế hệ mới, Oppo thêm công nghệ gợi ý bố cục AI cho phép tự động điều chỉnh bố cục, tỷ lệ khung hình và cắt ảnh hợp lý, chống méo hình, tăng cường độ nét và giọng nói bằng AI khi quay video... Ứng dụng AI Studio có nhiều tính năng chỉnh sửa, ghép hình, tạo video từ ảnh nhất so với các đối thủ.</p><p>Với công việc và cuộc sống hàng ngày, Gemini tích hợp sâu hơn, hỗ trợ tìm kiếm chuyên sâu hay hướng dẫn sử dụng thiết bị. Bên cạnh tính năng quen thuộc như dịch thuật, ghi âm và tóm tắt cuộc gọi, bộ công cụ AI bổ sung tính năng Mind Map AI, giúp người dùng chuyển đổi văn bản dài thành sơ đồ tư duy trực quan, hỗ trợ học tập và làm việc.</p><p>Về phần cứng, Reno 14 5G không thay đổi cấu hình so với trước khi vẫn dùng chip xử lý lên Dimensity 8350, RAM 12 GB, cùng hai phiên bản bộ nhớ trong 256 và 512 GB có giá lần lượt 16 và 17 triệu đồng. Đây vẫn là mức cấu hình tốt trong số smartphone tầm giá 16 triệu đồng.</p><p>Trong khi đó, Reno14 Pro là model đầu tiên sử dụng Dimensity 8450, chip di động mới nhất của MediaTek sản xuất trên tiến trình 4 nm, hỗ trợ công nghệ AI tiên tiến, chơi game và khả năng kết nối di động. Máy chỉ có một phiên bản RAM 12 GB và bộ nhớ trong 512 GB. Reno 14 Pro sẽ cạnh tranh trực tiếp với Honor 400 Pro, khi hai model có cùng mức giá, cấu hình cũng như đều tập trung mạnh vào AI.</p><p>Dung lượng pin của bộ đôi Reno 14 và 14 Pro cao hơn thế hệ trước 400 mAh, lên mức 6.000 và 6.200 mAh. Các smartphone Trung Quốc đang vượt trội các hãng khác về dung lượng pin nhờ công nghệ silicon-carbon có mật độ năng lượng cao hơn với cùng kích thước. Cả hai đều trang bị sạc nhanh 80 W, riêng bản Pro có thêm sạc nhanh không dây 50 W. Oppo vẫn trang bị cảm biến hồng ngoại trên dòng Reno14, cho phép điều khiển thiết bị ngoại vi như TV.</p>', 0, 1, '2025-10-30 19:35:31', '2025-10-30 19:36:42'),
(16, 2, 'Samsung có thể ra kính thông minh, smartphone gập ba cuối tháng 9', 'Samsungs-groundbreaking-tri-fo-3358-4452-1756742199.jpg', 'Quản trị viên', '<p>Samsung được cho là sẽ giới thiệu hai mẫu kính thông minh và smartphone gập ba tại sự kiện Unpacked ngày 29/9.</p><p>Theo truyền thông Hàn Quốc như <i>NewsPim, Newsworks</i> và <i>ETNews</i>, Samsung chuẩn bị công bố ba thiết bị mới tại sự kiện Unpacked lần thứ ba của hãng trong năm 2025. Hai trong số đó là kính thông minh hướng đến phân khúc người dùng khác nhau.</p><p>Mẫu đầu tiên là kính thực tế hỗn hợp XR tên mã Project Moohan, cạnh tranh với Apple Vision Pro hay <a href=\"https://vnexpress.net/vivo-trinh-lang-kinh-thong-minh-giong-apple-vision-pro-4929975.html\">Vivo Vision Discovery Edition</a>. Kính được Samsung trình diễn hồi tháng 5 tại sự kiện Google I/O. <i>ZDnet</i> khi đó cho biết đã trải nghiệm kính và đánh giá \"rất ấn tượng\".</p><p>Khi đó, Samsung mô tả kính rất nhẹ và tối ưu hóa về mặt công thái học để đem lại sự thoải mái tối đa, nhưng không tiết lộ trọng lượng sản phẩm. Hiện Vivo Vision Discovery Edition là kính XR nhẹ nhất với 398 gram.</p><p>Theo <i>NewsPim</i>, sau khi giới thiệu ngày 29/9, Project Moohan sẽ được bán từ ngày 13/10.</p><p>Kính thứ hai của Samsung là đối thủ trực tiếp với <a href=\"https://vnexpress.net/ong-chu-facebook-khong-dung-kinh-ai-se-gap-bat-loi-trong-tuong-lai-4920997.html\">Meta Ray-Ban</a>, được xem là điều bất ngờ mà công ty Hàn Quốc mang đến sự kiện cuối tháng. Tên mã Project Haean, kính chỉ hỗ trợ âm thanh, không camera, dùng chip AR1 của Qualcomm dành cho kính AI và dự kiến chạy Android XR.</p><p>Mẫu thiết bị thứ ba là điện thoại gập ba Galaxy G Fold. Hồi tháng 7, nguồn tin từ <i>The Bell</i> (Hàn Quốc) cho biết máy sẽ ra cùng Galaxy Z Fold7 và Z Flip7 tại sự kiện Unpacked ở New York ngày 9/7. Tuy nhiên, thiết bị không xuất hiện.</p><p>Galaxy G Fold được cho là sẽ trang bị bộ vi xử lý Snapdragon 8 Elite. Dung lượng pin có thể dưới 5.000 mAh, được đánh giá thấp trên thiết bị có màn hình chính 10 inch và màn hình phụ 6,5 inch. Sản phẩm ban đầu được phát hành giới hạn tại Hàn Quốc và Trung Quốc với giá 4 triệu won (3.000 USD), tương đương Huawei Mate XT, smartphone gập ba đầu tiên trên thế giới ra mắt năm ngoái.</p><p>Nếu Samsung Unpacked diễn ra cuối tháng 9, đây sẽ là lần đầu hãng tổ chức ba sự kiện Unpacked trong một năm. Anshel Sag, nhà phân tích của Moor Insights &amp; Strategy, cho rằng điều này hợp lý. \"Đó là ý tưởng hay, cho phép Samsung đưa ra sản phẩm mới mang tính rủi ro và thử nghiệm cao mà không làm mất sự chú ý vào dòng sản phẩm chủ lực\", Sag nói với <i>ZDnet</i>.</p>', 0, 1, '2025-10-30 19:39:48', '2025-10-30 19:39:48');

-- --------------------------------------------------------

--
-- Table structure for table `post_categories`
--

CREATE TABLE `post_categories` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post_categories`
--

INSERT INTO `post_categories` (`id`, `name`) VALUES
(1, 'Iphone'),
(2, 'Samsung'),
(9, 'Oppo');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int NOT NULL,
  `category_id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `quantity` int NOT NULL,
  `sell_quantity` int NOT NULL DEFAULT '0',
  `price` int NOT NULL,
  `sale_price` int NOT NULL,
  `create_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `views` int NOT NULL DEFAULT '0',
  `details` text COLLATE utf8mb4_general_ci NOT NULL,
  `short_description` text COLLATE utf8mb4_general_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `category_id`, `name`, `image`, `quantity`, `sell_quantity`, `price`, `sale_price`, `create_date`, `views`, `details`, `short_description`, `status`) VALUES
(1, 2, 'iPhone 17 Pro Max 256G', 'iphone_17_pro_512gb.jpg', 17, 3, 39990000, 37990000, '2023-11-18 08:22:03', 51, '<p><a href=\"https://www.thegioididong.com/dtdd/iphone-17-pro-max\">iPhone 17 Pro Max</a> là phiên bản cao cấp nhất trong dòng sản phẩm iPhone 17 series, được định vị là thiết bị tập trung vào công nghệ màn hình, hiệu năng xử lý và khả năng nhiếp ảnh. Phiên bản này giới thiệu một loạt nâng cấp về phần cứng và các tính năng đi kèm, hướng đến việc cung cấp một công cụ có cấu hình mạnh mẽ cho các nhu cầu sử dụng từ cơ bản đến chuyên sâu.</p><p>&nbsp;</p>', '', 1),
(2, 2, 'iPhone 16 Pro Max 256GB', 'iphone166.png', 10, 0, 33990000, 30590000, '2023-11-18 10:15:54', 13, '<p>iPhone 16 series mang đến nhiều nâng cấp quan trọng so với iPhone 15 series, từ hiệu năng, camera, đến các tính năng tiên tiến khác. Được trang bị chip A18 mạnh mẽ hơn, iPhone 16 mang lại hiệu suất vượt trội so với <a href=\"https://www.thegioididong.com/dtdd-apple-iphone-15-series\">iPhone 15</a> với chip A16, giúp cải thiện khả năng xử lý đồ họa và tiết kiệm năng lượng tốt hơn​.</p><p>iPhone 16 mang đến sự đột phá với camera \"Fusion\" 48 MP, giúp tạo ra những bức ảnh rõ nét, đặc biệt khi thiếu sáng. Tính năng quay video không gian và <a href=\"https://www.thegioididong.com/hoi-dap/che-do-chup-macro-la-gi-907851\">chụp ảnh macro</a> biến những khoảnh khắc thành ảnh và video 3D sống động. Nổi bật không kém là nút Camera Control, hỗ trợ thao tác nhanh chóng và điều khiển cảm ứng, đồng thời tương thích với nhiều ứng dụng bên thứ ba.</p><p>Màn hình của iPhone 16 series tiếp tục sử dụng công nghệ Dynamic Island từ iPhone 15, cùng với các cải tiến về True Tone, màu sắc rộng P3 và Haptic Touch, mang lại trải nghiệm hình ảnh sống động và mượt mà. Đặc biệt, các phiên bản iPhone 16 Pro và Pro Max hỗ trợ tần số làm mới 120Hz với ProMotion, giúp hiển thị mượt mà hơn​.</p><p>Về thời lượng pin, iPhone 16 Plus và Pro Max cung cấp thời lượng sử dụng lâu hơn, với <a href=\"https://www.thegioididong.com/hoi-dap/cong-nghe-magsafe-magsafe-2-la-gi-co-tren-thiet-bi-nao-cua-1241888\">MagSafe</a> hỗ trợ <a href=\"https://www.thegioididong.com/hoi-dap/cong-nghe-sac-khong-day-la-gi-761328\">sạc không dây</a> nhanh hơn ở công suất 25W, so với 15W trên iPhone 15. Tổng quan, iPhone 16 series thực sự mang đến những bước tiến lớn trong việc cải thiện hiệu suất, camera và trải nghiệm người dùng, đáng để nâng cấp từ iPhone 15​.</p>', '', 1),
(14, 17, 'OPPO Find X8 Pro 5G 16GB/512GB', '322129-600x600-7.jpg', 4, 1, 29450000, 26450000, '2023-11-20 22:54:49', 1, '', '', 1),
(15, 17, 'OPPO A5 Pro 8GB/256GB', '334323-600x600-6.jpg', 19, 1, 7470000, 6870000, '2023-11-20 23:05:47', 2, '', '', 1),
(16, 17, 'OPPO Reno14 F 5G 12GB/256GB', 'oppo-reno14-f-5g-blue-thumb-600x600.jpg', 6, 1, 10800000, 10300000, '2023-11-20 23:09:13', 3, '', '', 1),
(17, 17, 'OPPO A6 Pro 8GB/128GB', 'oppo-a6-pro-4g-pink-thumbai-600x600.jpg', 16, 3, 7990000, 7490000, '2023-11-20 23:12:48', 3, '', '', 1),
(20, 2, 'iPhone 14 Pro Max 256GB', 'iphone-14-pro-max-tim-thumb-600x600.jpg', 20, 0, 25000000, 24000000, '2023-11-20 23:31:04', 3, '<p>iPhone 16 series mang đến nhiều nâng cấp quan trọng so với iPhone 15 series, từ hiệu năng, camera, đến các tính năng tiên tiến khác. Được trang bị chip A18 mạnh mẽ hơn, iPhone 16 mang lại hiệu suất vượt trội so với <a href=\"https://www.thegioididong.com/dtdd-apple-iphone-15-series\">iPhone 15</a> với chip A16, giúp cải thiện khả năng xử lý đồ họa và tiết kiệm năng lượng tốt hơn​.</p>', '', 1),
(21, 19, 'Nokia 110 5G', 'nokia2.jpg', 19, 1, 350000, 250000, '2023-11-23 09:54:06', 2, '<h4>Nokia 220 4G là chiếc <a href=\"https://www.thegioididong.com/dtdd?g=dien-thoai-pho-thong\">điện thoại phổ thông</a> có một thiết kế bền bỉ, nhẹ nhàng và hiện đại. Với màn hình 2.8 inch rõ nét, hỗ trợ 4G VoLTE cho chất lượng cuộc gọi cao, cùng nhiều tiện ích thông minh, đây chính là lựa chọn đáng giá cho mọi nhu cầu liên lạc hằng ngày.</h4>', '', 1),
(23, 19, 'Nokia 105 4G', 'nokia1.jpg', 30, 0, 450000, 400000, '2023-11-23 12:19:16', 1, '<h4>Nokia 220 4G là chiếc <a href=\"https://www.thegioididong.com/dtdd?g=dien-thoai-pho-thong\">điện thoại phổ thông</a> có một thiết kế bền bỉ, nhẹ nhàng và hiện đại. Với màn hình 2.8 inch rõ nét, hỗ trợ 4G VoLTE cho chất lượng cuộc gọi cao, cùng nhiều tiện ích thông minh, đây chính là lựa chọn đáng giá cho mọi nhu cầu liên lạc hằng ngày.</h4>', '', 1),
(24, 19, 'Nokia 105', 'nokia.jpg', 20, 2, 500000, 350000, '2023-11-23 12:20:16', 5, '<h4>Nokia 220 4G là chiếc <a href=\"https://www.thegioididong.com/dtdd?g=dien-thoai-pho-thong\">điện thoại phổ thông</a> có một thiết kế bền bỉ, nhẹ nhàng và hiện đại. Với màn hình 2.8 inch rõ nét, hỗ trợ 4G VoLTE cho chất lượng cuộc gọi cao, cùng nhiều tiện ích thông minh, đây chính là lựa chọn đáng giá cho mọi nhu cầu liên lạc hằng ngày.</h4><p>&nbsp;</p>', '', 1),
(25, 4, 'Samsung Galaxy S24 Ultra 5G 12GB/256GB', 's24.jpg', 20, 0, 29450000, 22590000, '2023-11-23 16:21:03', 10, '<p><strong>Trong sự kiện Unpacked 2025, Samsung giới thiệu </strong><a href=\"https://www.thegioididong.com/dtdd/samsung-galaxy-s25\"><strong>Samsung Galaxy S25</strong></a><strong>&nbsp;- một bước đột phá với thiết kế hiện đại, camera vượt trội và hiệu suất mạnh mẽ. Được trang bị chip Snapdragon 8 Elite For Galaxy tích hợp AI, máy mang đến khả năng tối ưu hóa hiệu năng vượt bậc, đáp ứng mọi nhu cầu của người dùng, đồng thời thể hiện đẳng cấp trong từng chi tiết.</strong></p>', '', 1),
(28, 16, 'Realme 15 Pro 5G 12GB/256GB', 'realme-15t-pro-thumb-600x600.jpg', 10, 1, 15290000, 14990000, '2023-11-29 20:36:43', 17, '<p>realme 15 Pro 5G là mẫu cao cấp nhất trong dòng, sở hữu màn hình OLED cong 6.8 inch 2K, tần số quét 144 Hz và độ sáng tối đa 6.500 nits cùng công nghệ PWM dimming 4608 Hz. Máy chạy Snapdragon 7 Gen 4, kết hợp RAM tối đa 12 GB và bộ nhớ trong lên tới 512 GB. Cung cấp năng lượng cho máy là pin 7.000 mAh cùng sạc nhanh 80 W.</p><p>Thiết bị sở hữu bộ cụm camera AI 50 MP với cảm biến Sony IMX896, hỗ trợ quay video chuẩn 4K 60FPS và camera góc siêu rộng 50 MP. Về khả năng selfie, máy sở hữu camera trước 50 MP. Bên cạnh đó, các tính năng chỉnh sửa ảnh bằng AI như Edit Genie hay chế độ AI Tiệc Đêm giúp tạo nên những bức ảnh chất lượng.</p><p><br>&nbsp;</p>', '', 1),
(37, 4, 'Samsung Galaxy S25 Ultra 5G 12GB/256GB', 's25.jpg', 10, 0, 33380000, 27480000, '2025-09-23 23:48:41', 2, '<p>Samsung đã chính thức trình làng mẫu smartphone cao cấp mới mang tên <a href=\"https://www.thegioididong.com/dtdd/samsung-galaxy-s25-ultra\">Samsung Galaxy S25 Ultra</a>. Đây là mẫu sản phẩm được kỳ vọng là “danh mục” chiến lược của Samsung trong năm 2025, hứa hẹn tiếp tục đẩy mạnh vị thế dẫn đầu của hãng trong ngành công nghiệp di động với thiết kế thẩm mỹ, cấu hình và trợ năng AI đỉnh cao.</p>', '', 1),
(41, 16, 'Realme 15 5G 12GB/256GB', 'realme-15-5g-hong.jpg', 10, 0, 11790000, 11490000, '2025-09-24 00:08:51', 16, '<p><strong>Realme 15 5G 256GB</strong> là mẫu smartphone phổ thông mới của thương hiệu Realme được bán chính hãng tại Việt Nam trong tháng 9/2025.</p><p>Realme 15 256GB thu hút với chip MediaTek Dimensity 7300+ 5G, màn hình cong AMOLED 6,77″ 144 Hz siêu sáng (4.500 nits), 3 camera sau với cảm biến chính 50 MP, pin “trâu” 7.000 mAh và sạc nhanh 80 W.</p>', '', 1),
(42, 16, 'Realme 15T 5G 8GB/256GB', 'realme-15t-gray-thumb-600x600.jpg', 10, 0, 9490000, 8990000, '2025-09-24 00:09:32', 87, '<p>Sản phẩm <strong>Realme 15T</strong> 5G đã ra mắt cùng với các người anh Realme 14 và 14 Pro tại Trung Quốc. Vậy sản phẩm này có những điểm gì nổi bật đáng chờ đợi? Hãy cùng FPT PLAY tìm hiểu ngay nhé!</p><p>Realme trang bị cho <a href=\"https://mobilecity.vn/dien-thoai/realme-15t-5g.html\">Realme 15T</a> 5G viên pin siêu khủng lên tới 7000mAh cùng sạc nhanh 60W rất ấn tượng. Cung cấp sức mạnh cho máy là chip Dimensity 6400 Max&nbsp;cho hiệu năng mạnh mẽ.</p><p>Điểm nhấn của sản phẩm là camera selfie 50MP tích hợp AI và nhiều tính năng chụp ảnh đảm bảo trải nghiệm chụp ảnh ấn tượng.</p>', '', 1),
(44, 16, 'Realme 14T 5G 8GB/256GB', 'realme-14t-5g-black-thumb-600x600.jpg', 20, 0, 8590000, 8140000, '2025-10-02 20:15:58', 1, '<p><strong>realme 14T 5G có gì để cạnh tranh với các đối thủ trong tầm giá dưới 9 triệu?</strong></p><p>Phân khúc <a href=\"https://www.thegioididong.com/dtdd\">smartphone</a> tầm giá dưới 9 triệu đồng tại Việt Nam, sự cạnh tranh giữa các thương hiệu ngày càng khốc liệt. <a href=\"https://www.thegioididong.com/dtdd/realme-14t-5g\">realme 14T 5G</a> nổi bật như một lựa chọn đáng cân nhắc với thiết kế sang trọng, hiệu năng mạnh mẽ và những tính năng vượt trội so với các đối thủ cùng phân khúc. Sau đây mình sẽ phân tích 4 ưu điểm của realme 14T 5G để cạnh tranh với các đối thủ trong tầm giá dưới 9 triệu.</p><p><strong>Viên pin 6.000 mAh siêu trâu, dùng liên tục 10 tiếng</strong></p><p>Một trong những điểm mạnh lớn nhất của realme 14T 5G là viên pin dung lượng khủng 6.000 mAh, thuộc hàng dẫn đầu trong phân khúc. Với dung lượng này, người dùng có thể thoải mái sử dụng liên tục trong hơn 10 tiếng cho các tác vụ nặng như chơi game, xem phim hoặc lướt web mà không lo hết pin.</p><p>Theo thử nghiệm từ realme Lab, thiết bị chỉ tiêu tốn khoảng 20% pin sau 2 giờ sử dụng nặng, vượt trội so với mức trung bình 25% của các đối thủ cùng phân khúc. Kết hợp với khả năng tối ưu năng lượng từ chip MediaTek Dimensity 6300, tiến trình 6 nm, realme 14T 5G đảm bảo thời gian sử dụng lâu dài, đáp ứng nhu cầu của những người dùng bận rộn.</p><p><strong>Công nghệ sạc Bypass chơi game không sợ chai pin</strong></p><p>realme 14T 5G được trang bị công nghệ sạc nhanh SuperVOOC, cho phép sạc đầy viên pin 6.000 mAh chỉ trong khoảng một giờ. Điểm đặc biệt là công nghệ sạc Bypass, giúp cấp nguồn trực tiếp từ bộ sạc đến hệ thống, giảm nhiệt độ và hạn chế hao mòn pin khi chơi game trong lúc sạc.</p><p>Tính năng này không chỉ bảo vệ tuổi thọ pin mà còn đảm bảo trải nghiệm chơi game mượt mà, không bị gián đoạn. Trong khi nhiều đối thủ cùng tầm giá chỉ cung cấp sạc nhanh cơ bản hoặc không có tính năng bảo vệ pin tương tự, realme 14T 5G mang lại lợi thế rõ rệt cho các game thủ.</p>', '', 1),
(45, 16, 'Realme 14 5G 12GB/256GB', 'realme-14-5g-sliver-thumb-600x600.jpg', 10, 0, 10500000, 10300000, '2025-10-02 20:21:40', 3, '<p><a href=\"https://www.thegioididong.com/dtdd/realme-14-5g\">realme 14 5G</a> là smartphone tiên phong trong phân khúc tầm trung, sở hữu chip Snapdragon 6 Gen 4 5G đầu tiên thế giới, màn hình AMOLED 120 Hz, pin 6000 mAh, camera 50 MP có OIS và thiết kế hiện đại. Mang sức mạnh như flagship nhưng mức giá hợp lý, đây là lựa chọn lý tưởng cho GenZ yêu hiệu suất cao, thiết kế đẹp và trải nghiệm toàn diện.</p>', '', 1),
(46, 16, 'Realme Note 70 4GB/64GB', 'realme-note-70-4gb-64gb-160725-095001-095-600x600.jpg', 20, 0, 3490000, 3090000, '2025-10-02 20:26:51', 0, '<p>Realme Note 70 là mẫu smartphone mới từ realme, mang thiết kế hiện đại cùng độ bền ấn tượng để đồng hành cùng bạn trong mọi hoạt động hằng ngày. Thiết bị được trang bị nhiều tính năng tiện ích, hướng đến việc mang lại trải nghiệm mượt mà, ổn định và đáp ứng tốt nhu cầu của đa số người dùng, từ làm việc, giải trí đến kết nối.</p>', '', 1),
(47, 16, 'Realme C71 4GB/128GB', 'realme-c71-den-thumb-600x600.jpg', 20, 0, 4910000, 4410000, '2025-10-02 20:30:40', 7, '<p>Cấu hình &amp; Bộ nhớ</p><p>Hệ điều hành:Android 15</p><p>Chip xử lý (CPU):Unisoc T7250 8 nhân</p><p>Tốc độ CPU:1.8 GHz</p><p>Chip đồ họa (GPU):Mali-G57 MP1</p><p>RAM:6 GB</p><p>Dung lượng lưu trữ:128 GB</p><p>Dung lượng còn lại (khả dụng) khoảng:105 GB</p><p>Thẻ nhớ:MicroSD, hỗ trợ tối đa 256 GB</p><p>Danh bạ:Không giới hạn</p><h3>&nbsp;</h3>', '', 1),
(48, 16, 'Realme C75x 8GB/128GB', '335307.jpg', 20, 0, 5490000, 5200000, '2025-10-04 17:59:14', 3, '', '', 1),
(49, 16, 'Realme C75 8GB/128GB', 'c75.jpg', 15, 0, 5990000, 5490000, '2025-10-04 18:01:26', 1, '<p><a href=\"https://www.thegioididong.com/dtdd/realme-c75-8gb-128gb\">realme C75</a>&nbsp;là smartphone nổi bật với pin dung lượng lớn, màn hình 90 Hz mượt mà và chuẩn kháng nước, bụi IP69. Những tính năng này không chỉ giúp trải nghiệm sử dụng mượt mà, mà còn đảm bảo độ bền lâu dài, phù hợp cho người dùng yêu cầu sự bền bỉ và hiệu suất ổn định.</p>', '', 1),
(50, 16, 'Realme Note 60x 4GB/64GB', '60x.jpg', 20, 0, 3890000, 2940000, '2025-10-04 18:05:34', 2, '<p><a href=\"https://www.thegioididong.com/dtdd/realme-note-60x-4gb\">realme Note 60x 4GB</a>&nbsp;là chiếc smartphone hoàn hảo với thiết kế bền bỉ, màn hình IPS LCD 90 Hz sắc nét, viên pin 5000 mAh kéo dài cả ngày và hiệu năng mạnh mẽ. Máy đáp ứng tốt cả công việc lẫn giải trí, phù hợp cho mọi nhu cầu sử dụng hàng ngày.</p>', '', 1),
(51, 16, 'Realme Note 60 6GB/128GB', '60.jpg', 20, 0, 3730000, 3330000, '2025-10-04 18:07:37', 3, '<p><a href=\"https://www.thegioididong.com/dtdd/realme-note-60\">realme Note 60</a> là smartphone giá rẻ nổi bật với màn hình IPS LCD sắc nét, vi xử lý mạnh mẽ, pin bền bỉ và thiết kế hiện đại. Máy mang đến trải nghiệm mượt mà với nhiều tính năng đáp ứng tốt nhu cầu sử dụng hằng ngày của người dùng.</p>', '', 1),
(52, 2, 'iPhone 17 Pro 256GB', '17pro.jpg', 9, 1, 35490000, 34990000, '2025-10-04 18:19:46', 5, '<p><a href=\"https://www.thegioididong.com/dtdd/iphone-17-pro\">iPhone 17 Pro</a> là phiên bản mới nhất của Apple, mang đến nhiều nâng cấp tập trung vào hiệu năng, hệ thống camera và vật liệu thiết kế. Sản phẩm này giới thiệu những công nghệ mới nhằm cải thiện các tính năng cốt lõi và trải nghiệm sử dụng hàng ngày.</p>', '', 1),
(53, 2, 'iPhone Air 256GB', 'iphone-air-xanh-thumb-600x600.jpg', 10, 0, 32490000, 31990000, '2025-10-04 18:23:11', 0, '<p><a href=\"https://www.thegioididong.com/dtdd/iphone-air\">iPhone Air 256GB</a>&nbsp;là dòng sản phẩm mới của Apple, nổi bật với thiết kế siêu mỏng nhẹ nhưng vẫn mạnh mẽ. Máy được trang bị chip thế hệ mới, kết hợp cùng màn hình gần như không viền, mang lại trải nghiệm hiện đại và cao cấp. Đây là lựa chọn lý tưởng cho ai cần một chiếc điện thoại gọn gàng nhưng vẫn đáp ứng tốt cả công việc lẫn giải trí.</p>', '', 1),
(54, 2, 'iPhone 17 256GB', 'iphone-17-den-thumb-4-600x600.jpg', 15, 0, 25490000, 24990000, '2025-10-04 18:23:58', 0, '<p><a href=\"https://www.thegioididong.com/dtdd-apple-iphone-17-series\">iPhone 17</a> sử dụng chip A19 cùng iOS 26, tích hợp Apple Intelligence vào nhiều tính năng quen thuộc. Nhờ đó, máy xử lý nhanh, đáp ứng tốt nhu cầu làm việc, giải trí và liên lạc. Sự kết hợp chặt chẽ giữa phần cứng và phần mềm giúp mang lại trải nghiệm mượt mà, ổn định và tiện lợi cho người dùng mỗi ngày.</p>', '', 1),
(55, 2, 'iPhone 16 128GB', 'iphone-16-blue-600x600.png', 15, 0, 21990000, 19990000, '2025-10-04 18:27:50', 0, '<p>Sự kiện ra mắt <a href=\"https://www.thegioididong.com/dtdd/iphone-16\">iPhone 16 128GB</a>&nbsp;vào tháng 09/2024 đã thu hút sự chú ý toàn cầu. Apple tiếp tục chinh phục người dùng với thiết kế, hiệu năng, camera đến các tính năng độc đáo. iPhone 16 không chỉ đơn thuần là một bản nâng cấp mà còn mở ra một kỷ nguyên mới cho dòng smartphone nhà Táo với đột phá AI ấn tượng.</p>', '', 1),
(56, 2, 'iPhone 16e 128GB', 'iphone-16e-white-thumb-600x600.jpg', 20, 0, 16990000, 15990000, '2025-10-04 18:28:53', 0, '<p><a href=\"https://www.thegioididong.com/dtdd/iphone-16e\">iPhone 16e</a> vừa gia nhập đại gia đình iPhone của Apple, với thiết kế tinh gọn và hiệu suất xử lý ấn tượng. Mẫu điện thoại này có giá phải chăng, tích hợp Apple Intelligence và tính năng AI thông minh, hứa hẹn mang đến trải nghiệm thú vị cho người dùng.</p>', '', 1),
(57, 2, 'iPhone 15 128GB', 'iphone-15-xanh-thumb-600x600.jpg', 15, 0, 18990000, 15990000, '2025-10-04 18:31:34', 0, '<p><a href=\"https://www.thegioididong.com/dtdd/iphone-15\">iPhone 15 128GB</a>&nbsp;là mẫu điện thoại cao cấp được Apple cho ra mắt vào tháng 09/2023, máy nhận được nhiều sự chú ý đến từ người dùng khi mang trong mình bộ cấu hình cực khủng, vẻ ngoài thu hút cùng khả năng quay video - chụp ảnh đỉnh cao.</p>', '', 1),
(58, 2, 'iPhone 15 Plus 128GB', 'iphone-15-plus-hong-128gb-thumb-600x600.jpg', 15, 0, 21990000, 19590000, '2025-10-04 18:34:20', 1, '<p><a href=\"https://www.thegioididong.com/dtdd/iphone-15-plus\">iPhone 15 Plus</a>&nbsp;thu hút mọi ánh nhìn ngay khi ra mắt nhờ có vẻ ngoài cao cấp, trang bị bộ xử lý mạnh mẽ, cụm camera kép đặc trưng cho khả năng chụp ảnh cực nét cùng màn hình chất lượng cao, để bạn tận hưởng trải nghiệm sử dụng tuyệt vời.&nbsp;</p>', '', 1),
(59, 2, 'iPhone 13 128GB', 'iphone-13-midnight-2-600x600.jpg', 20, 0, 13990000, 11990000, '2025-10-04 18:35:25', 0, '<p>iPhone 13 tiếp tục khẳng định vị thế là một trong những dòng điện thoại được yêu thích của Apple, nhờ hiệu năng mạnh mẽ, thiết kế sang trọng và camera chất lượng. So với <a href=\"https://www.thegioididong.com/dtdd/iphone-12\">giá iPhone 12</a> hiện tại, iPhone 13 có mức giá nhỉnh hơn nhưng lại đi kèm với nhiều cải tiến vượt trội về hiệu năng, camera và thiết kế. Đây là sự lựa chọn đáng giá cho những ai muốn sở hữu một chiếc điện thoại mạnh mẽ hơn với mức giá hợp lý</p>', '', 1),
(60, 2, 'iPhone 14 128GB', 'iPhone-14-plus-thumb-xanh-600x600.jpg', 20, 0, 16990000, 12990000, '2025-10-04 18:36:35', 0, '<p><a href=\"https://www.thegioididong.com/dtdd/iphone-14\">iPhone 14 128GB</a> được xem là mẫu smartphone bùng nổ của nhà táo trong năm 2022, ấn tượng với ngoại hình trẻ trung, màn hình chất lượng đi kèm với những cải tiến về hệ điều hành và thuật toán xử lý hình ảnh, giúp máy trở thành cái tên thu hút được đông đảo người dùng quan tâm tại thời điểm ra mắt.</p>', '', 1),
(61, 2, 'iPhone 15 Pro Max 256GB', 'iphone-15-pro-max-blue-thumbnew-600x600.jpg', 20, 0, 29990000, 28990000, '2025-10-04 18:38:17', 1, '<p>iPhone 15 Pro Max là một chiếc điện thoại thông minh cao cấp được mong đợi nhất năm 2023. Với nhiều tính năng mới và cải tiến, iPhone 15 Pro Max chắc chắn sẽ là một lựa chọn tuyệt vời cho những người dùng đang tìm kiếm một chiếc điện thoại có hiệu năng mạnh mẽ, camera chất lượng và thiết kế sang trọng.</p>', '', 1),
(62, 2, 'iPhone 16 Plus 128GB', 'iphone-16-plus-xanh-mong-ket-thumbtgdd-600x600.png', 20, 0, 25990000, 22990000, '2025-10-04 18:39:26', 0, '<p>Sự ra mắt ấn tượng vào tháng 09/2024, Apple đã một lần nữa khẳng định vị thế dẫn đầu của mình trên thị trường smartphone với sự ra mắt của dòng <a href=\"https://www.thegioididong.com/dtdd-apple-iphone-16-series\">iPhone 16</a>. Với <a href=\"https://www.thegioididong.com/dtdd/iphone-16-plus\">iPhone 16 Plus</a> không chỉ kế thừa những ưu điểm vượt trội từ các phiên bản trước mà còn được trang bị nhiều cải tiến đột phá, chip mới mẻ hơn, thiết kế độc đáo hay tương thích thông minh tuyệt đối cho mọi “điểm chạm” của bạn trong cuộc sống</p>', '', 1),
(63, 2, 'iPhone 16 Pro 128GB', 'iphone-16-pro-titan-trang.png', 20, 0, 27990000, 25590000, '2025-10-04 18:40:57', 0, '<p>Với sự ra mắt bùng nổ của phiên bản <a href=\"https://www.thegioididong.com/dtdd-apple-iphone-16-series\">iPhone 16</a>, Apple đã tiếp tục khẳng định vị thế của mình trong thị trường điện thoại thông minh bằng những cải tiến mang tính cách mạng. Sở hữu thiết kế tinh tế, công nghệ tiên tiến và hiệu năng vượt trội đã làm cho&nbsp;<a href=\"https://www.thegioididong.com/dtdd/iphone-16-pro\">iPhone 16 Pro</a>&nbsp;trở thành một trong những sản phẩm công nghệ đáng chú ý nhất năm, mang đến cho người dùng trải nghiệm tương lai trong tầm tay.</p>', '', 1),
(64, 4, 'Samsung Galaxy S25 FE 5G 8GB/128GB', 'samsung-galaxy-s25-fe-blue-thumbai-600x600.jpg', 20, 0, 16690000, 14390000, '2025-10-04 19:21:34', 0, '', '', 1),
(65, 4, 'Samsung Galaxy A17 5G 8GB/128GB', 'galaxy-a17-5g-gray-thumbai-600x600.jpg', 20, 0, 7590000, 6190000, '2025-10-04 19:22:09', 0, '', '', 1),
(66, 4, 'Samsung Galaxy A07 4GB/64GB', 'samsung-galaxy-a07-violet-thumb-600x600.jpg', 20, 0, 3090000, 2890000, '2025-10-04 19:22:34', 0, '', '', 1),
(67, 4, 'Samsung Galaxy Z Fold7 5G 12GB/256GB', 'samsung-galaxy-z-fold7-black-thumb-1-600x600.jpg', 14, 1, 46990000, 42990000, '2025-10-04 19:26:12', 1, '', '', 1),
(68, 4, 'Samsung Galaxy A56 5G 12GB/256GB', 'a56.jpg', 20, 0, 11780000, 11080000, '2025-10-04 19:30:35', 0, '', '', 1),
(69, 4, 'Samsung Galaxy A26 5G 6GB/128GB', 'a26.jpg', 10, 0, 6470000, 6270000, '2025-10-04 19:31:00', 0, '', '', 1),
(70, 4, 'Samsung Galaxy A06 5G 6GB/128GB', 'a06.jpg', 10, 0, 4410000, 4010000, '2025-10-04 19:33:39', 0, '', '', 1),
(71, 4, 'Samsung Galaxy A36 5G 12GB/256GB', 'a36.jpg', 10, 0, 10110000, 9410000, '2025-10-04 19:34:04', 0, '', '', 1),
(72, 4, 'Samsung Galaxy S24 5G 8GB/256GB', 's24.jpg', 15, 0, 20610000, 16610000, '2025-10-04 19:35:06', 0, '', '', 1),
(73, 4, 'Samsung Galaxy Z Flip7 5G 12GB/256GB', 'samsung-galaxy-z-flip7-red-thumb-600x600.jpg', 10, 0, 28990000, 25990000, '2025-10-04 19:47:06', 0, '', '', 1),
(74, 4, 'Samsung Galaxy S24 FE 5G 8GB/256GB', 's24pe.jpg', 10, 0, 18160000, 15660000, '2025-10-04 19:49:08', 0, '', '', 1),
(75, 4, 'Samsung Galaxy S25 5G 12GB/256GB', 's25.jpg', 10, 0, 22580000, 17560000, '2025-10-04 19:54:52', 0, '', '', 1),
(76, 4, 'Samsung Galaxy Z Flip7 FE 5G 8GB/128GB', 'samsung-galaxy-z-flip7-fe-white-thumb-600x600.jpg', 10, 0, 22990000, 18990000, '2025-10-04 19:55:49', 0, '', '', 1),
(77, 4, 'Samsung Galaxy A17 4GB/128GB', 'samsung-galaxy-a17-lte-xam-thumb-600x600.jpg', 9, 1, 5190000, 4690000, '2025-10-04 19:56:11', 2, '', '', 1),
(78, 6, 'Xiaomi 15T 5G 12GB/256GB', 'xiaomi-15t-rose-gold-thumb-600x600.jpg', 9, 1, 15490000, 13990000, '2025-10-04 20:15:57', 2, '', '', 1),
(79, 6, 'Xiaomi 15T Pro 5G 12GB/256GB', 'xiaomi-15t-pro-rose-gold-thumb-600x600.jpg', 9, 1, 19990000, 18490000, '2025-10-04 20:16:26', 3, '', '', 1),
(81, 6, 'Xiaomi Redmi Note 14 Pro+ 5G 12GB/512GB', '14pro.jpg', 9, 1, 12760000, 11560000, '2025-10-04 20:20:23', 4, '', '', 1),
(82, 6, 'Xiaomi Redmi Note 14 5G 8GB/256GB', '14.jpg', 13, 2, 7160000, 6790000, '2025-10-04 20:20:48', 1, '', '', 1),
(83, 6, 'Xiaomi Redmi 15 8GB/128GB', 'xiaomi-redmi-15-vang-titan-thumbnew-600x600.jpg', 12, 3, 5190000, 4790000, '2025-10-04 20:22:46', 9, '', '', 1),
(84, 6, 'Xiaomi 14T 5G 12GB/512GB', '329939.jpg', 14, 1, 13740000, 12740000, '2025-10-04 20:31:00', 7, '', '', 1),
(85, 6, 'Xiaomi Redmi A5 3GB/64GB', '335917.jpg', 16, 4, 3740000, 2740000, '2025-10-04 20:31:31', 23, '', '', 1),
(86, 6, 'Xiaomi Redmi 13x 6GB/128GB', '335755.jpg', 13, 2, 4220000, 3720000, '2025-10-04 20:32:25', 9, '', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int NOT NULL,
  `username` varchar(100) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Tên đăng nhập',
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Họ tên',
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0 là khách hàng 1 là nhân viên',
  `active` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `full_name`, `image`, `email`, `phone`, `address`, `role`, `active`) VALUES
(8, 'admin', '$2y$10$Cm.2KiZ85WRGUTBk8vhMaOIQt46A53HKuzPfZh2jS.fdZzAr33dTi', 'Quản trị viên', 'user-default.png', 'admin@gmail.com', '0336216559', 'Cần Thơ', 1, 1),
(20, 'trana', '$2y$10$Cm.2KiZ85WRGUTBk8vhMaOIQt46A53HKuzPfZh2jS.fdZzAr33dTi', 'Nguyen Van A', 'user-default.png', 'nguyenvana@gmail.com', '0399661234', 'ninh kiều, cần thơ', 0, 1),
(21, 'tranvanc', '$2y$10$Cm.2KiZ85WRGUTBk8vhMaOIQt46A53HKuzPfZh2jS.fdZzAr33dTi', 'TRần Văn C', 'user-default.png', 'tranvanc@gmail.com', '0399669876', 'Ninh kiều, Cần thơ', 0, 1),
(22, 'lethic', '$2y$10$Cm.2KiZ85WRGUTBk8vhMaOIQt46A53HKuzPfZh2jS.fdZzAr33dTi', 'Lê Thị C', 'user-default.png', 'lethic@gmail.com', '0399669876', 'Cầu Giấy, Hà Nội', 0, 1),
(23, 'tranbaohan', '$2y$10$Cm.2KiZ85WRGUTBk8vhMaOIQt46A53HKuzPfZh2jS.fdZzAr33dTi', 'Trần Bảo Hân', 'user-default.png', 'tranbaohan@gmail.com', '0399974873', 'Hà Đông, Hà Nội', 0, 1),
(24, 'tranc', '$2y$10$5vmQg8FEFXSaqa/HwFKIcORd4D2qsx3Nhn4bypw4fo/Kz425YnDEq', 'Trần Văn C', 'avatar_it.png', 'tranc@gmail.com', '0909654789', 'Hà Đông, Hà Nội', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `warehouse`
--

CREATE TABLE `warehouse` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `price` int NOT NULL,
  `quantity` int NOT NULL,
  `sell` int NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `address`
--
ALTER TABLE `address`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `orderdetails`
--
ALTER TABLE `orderdetails`
  ADD PRIMARY KEY (`orderdetails_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `post_categories`
--
ALTER TABLE `post_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `fk_category` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `warehouse`
--
ALTER TABLE `warehouse`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `address`
--
ALTER TABLE `address`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `cart_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=256;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `orderdetails`
--
ALTER TABLE `orderdetails`
  MODIFY `orderdetails_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=147;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `post_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `post_categories`
--
ALTER TABLE `post_categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `warehouse`
--
ALTER TABLE `warehouse`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`),
  ADD CONSTRAINT `carts_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`),
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `comments_ibfk_3` FOREIGN KEY (`parent_id`) REFERENCES `comments` (`comment_id`);

--
-- Constraints for table `orderdetails`
--
ALTER TABLE `orderdetails`
  ADD CONSTRAINT `orderdetails_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `orderdetails_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `post_categories` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
