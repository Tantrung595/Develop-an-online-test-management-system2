-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 31, 2019 at 07:33 PM
-- Server version: 10.1.34-MariaDB
-- PHP Version: 7.2.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `motel_room`
--

-- --------------------------------------------------------

--
-- Table structure for table `comment`
--

CREATE TABLE `comment` (
  `id` int(11) NOT NULL,
  `id_room` int(11) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `noi_dung` text COLLATE utf8_unicode_ci,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `comment`
--

INSERT INTO `comment` (`id`, `id_room`, `id_user`, `noi_dung`, `created_at`, `updated_at`) VALUES
(21, 111, 6, 'nha dep lam', '2019-04-14 16:00:32', '2019-04-14 16:00:32'),
(22, 111, 7, 'nha dep lắm . tuyệt vời', '2019-04-14 19:47:43', '2019-04-14 19:47:43'),
(24, 117, 6, 'Ế quá', '2019-08-22 07:38:56', '2019-08-22 07:38:56'),
(25, 134, 6, 'Phòng này đẹp mình vừa dặt', '2019-08-26 07:45:51', '2019-08-26 07:45:51'),
(26, 120, 6, 'trường đẹp tuyệt vời', '2019-08-26 10:55:26', '2019-08-26 10:55:26');

-- --------------------------------------------------------

--
-- Table structure for table `decentralization`
--

CREATE TABLE `decentralization` (
  `id` int(11) NOT NULL,
  `code` int(11) DEFAULT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `status` int(11) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `decentralization`
--

INSERT INTO `decentralization` (`id`, `code`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Supper Admin', 0, '2019-05-15 00:00:00', '2019-06-03 10:26:51'),
(2, 2, 'Trưởng ban xuất bản', 0, '2019-05-29 00:00:00', '2019-05-28 00:00:00'),
(3, 3, 'Quản Lý Booking', 0, '2019-05-09 00:00:00', '2019-06-03 11:49:02'),
(4, 4, 'Quản lý Account', 0, '2019-05-28 00:00:00', '2019-06-03 11:47:47'),
(5, 5, 'Phân quyền và tạo account', 0, '2019-05-24 00:00:00', '2019-06-03 11:46:21'),
(6, 6, 'Quản lý tài khoản quản trị', 0, NULL, '2019-06-03 11:35:21'),
(7, NULL, 'Giám đốc', 0, '2019-06-03 11:54:14', '2019-06-03 11:55:53');

-- --------------------------------------------------------

--
-- Table structure for table `decentralization_user`
--

CREATE TABLE `decentralization_user` (
  `id` int(11) DEFAULT NULL,
  `post` int(11) DEFAULT '0',
  `report` int(11) DEFAULT '0',
  `account` int(11) DEFAULT '0',
  `booking` int(11) DEFAULT '0',
  `thongke` int(11) DEFAULT '0',
  `phanquyen` int(11) DEFAULT '0',
  `quanlyanh` int(11) DEFAULT '0',
  `thuoctinh` int(11) DEFAULT '0',
  `index` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `decentralization_user`
--

INSERT INTO `decentralization_user` (`id`, `post`, `report`, `account`, `booking`, `thongke`, `phanquyen`, `quanlyanh`, `thuoctinh`, `index`, `created_at`, `updated_at`) VALUES
(9, 1, 1, 1, 1, 1, 1, 1, 1, 1, NULL, '2019-08-21 07:26:43'),
(29, 0, 0, 0, 0, 0, 0, 0, 0, 2, '2019-08-26 13:46:50', '2019-08-26 13:51:21');

-- --------------------------------------------------------

--
-- Table structure for table `devvn_quanhuyen`
--

CREATE TABLE `devvn_quanhuyen` (
  `id` varchar(5) CHARACTER SET utf8 NOT NULL,
  `name` varchar(100) CHARACTER SET utf8 NOT NULL,
  `type` varchar(30) CHARACTER SET utf8 NOT NULL,
  `matp` varchar(5) CHARACTER SET utf8 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `devvn_quanhuyen`
--

INSERT INTO `devvn_quanhuyen` (`id`, `name`, `type`, `matp`) VALUES
('001', 'Quận Ba Đình', 'Quận', '1'),
('002', 'Quận Hoàn Kiếm', 'Quận', '1'),
('003', 'Quận Tây Hồ', 'Quận', '1'),
('004', 'Quận Long Biên', 'Quận', '1'),
('005', 'Quận Cầu Giấy', 'Quận', '1'),
('006', 'Quận Đống Đa', 'Quận', '1'),
('007', 'Quận Hai Bà Trưng', 'Quận', '1'),
('008', 'Quận Hoàng Mai', 'Quận', '1'),
('009', 'Quận Thanh Xuân', 'Quận', '1'),
('016', 'Huyện Sóc Sơn', 'Huyện', '1'),
('017', 'Huyện Đông Anh', 'Huyện', '1'),
('018', 'Huyện Gia Lâm', 'Huyện', '1'),
('019', 'Quận Nam Từ Liêm', 'Quận', '1'),
('020', 'Huyện Thanh Trì', 'Huyện', '1'),
('021', 'Quận Bắc Từ Liêm', 'Quận', '1'),
('024', 'Thành phố Hà Giang', 'Thành phố', '2'),
('026', 'Huyện Đồng Văn', 'Huyện', '2'),
('027', 'Huyện Mèo Vạc', 'Huyện', '2'),
('028', 'Huyện Yên Minh', 'Huyện', '2'),
('029', 'Huyện Quản Bạ', 'Huyện', '2'),
('030', 'Huyện Vị Xuyên', 'Huyện', '2'),
('031', 'Huyện Bắc Mê', 'Huyện', '2'),
('032', 'Huyện Hoàng Su Phì', 'Huyện', '2'),
('033', 'Huyện Xín Mần', 'Huyện', '2'),
('034', 'Huyện Bắc Quang', 'Huyện', '2'),
('035', 'Huyện Quang Bình', 'Huyện', '2'),
('040', 'Thành phố Cao Bằng', 'Thành phố', '4'),
('042', 'Huyện Bảo Lâm', 'Huyện', '4'),
('043', 'Huyện Bảo Lạc', 'Huyện', '4'),
('044', 'Huyện Thông Nông', 'Huyện', '4'),
('045', 'Huyện Hà Quảng', 'Huyện', '4'),
('046', 'Huyện Trà Lĩnh', 'Huyện', '4'),
('047', 'Huyện Trùng Khánh', 'Huyện', '4'),
('048', 'Huyện Hạ Lang', 'Huyện', '4'),
('049', 'Huyện Quảng Uyên', 'Huyện', '4'),
('050', 'Huyện Phục Hoà', 'Huyện', '4'),
('051', 'Huyện Hoà An', 'Huyện', '4'),
('052', 'Huyện Nguyên Bình', 'Huyện', '4'),
('053', 'Huyện Thạch An', 'Huyện', '4'),
('058', 'Thành Phố Bắc Kạn', 'Thành phố', '6'),
('060', 'Huyện Pác Nặm', 'Huyện', '6'),
('061', 'Huyện Ba Bể', 'Huyện', '6'),
('062', 'Huyện Ngân Sơn', 'Huyện', '6'),
('063', 'Huyện Bạch Thông', 'Huyện', '6'),
('064', 'Huyện Chợ Đồn', 'Huyện', '6'),
('065', 'Huyện Chợ Mới', 'Huyện', '6'),
('066', 'Huyện Na Rì', 'Huyện', '6'),
('070', 'Thành phố Tuyên Quang', 'Thành phố', '6'),
('071', 'Huyện Lâm Bình', 'Huyện', '6'),
('072', 'Huyện Nà Hang', 'Huyện', '6'),
('073', 'Huyện Chiêm Hóa', 'Huyện', '8'),
('074', 'Huyện Hàm Yên', 'Huyện', '8'),
('075', 'Huyện Yên Sơn', 'Huyện', '8'),
('076', 'Huyện Sơn Dương', 'Huyện', '8'),
('080', 'Thành phố Lào Cai', 'Thành phố', '10'),
('082', 'Huyện Bát Xát', 'Huyện', '10'),
('083', 'Huyện Mường Khương', 'Huyện', '10'),
('084', 'Huyện Si Ma Cai', 'Huyện', '10'),
('085', 'Huyện Bắc Hà', 'Huyện', '10'),
('086', 'Huyện Bảo Thắng', 'Huyện', '10'),
('087', 'Huyện Bảo Yên', 'Huyện', '10'),
('088', 'Huyện Sa Pa', 'Huyện', '10'),
('089', 'Huyện Văn Bàn', 'Huyện', '10'),
('094', 'Thành phố Điện Biên Phủ', 'Thành phố', '11'),
('095', 'Thị Xã Mường Lay', 'Thị xã', '11'),
('096', 'Huyện Mường Nhé', 'Huyện', '11'),
('097', 'Huyện Mường Chà', 'Huyện', '11'),
('098', 'Huyện Tủa Chùa', 'Huyện', '11'),
('099', 'Huyện Tuần Giáo', 'Huyện', '11'),
('100', 'Huyện Điện Biên', 'Huyện', '11'),
('101', 'Huyện Điện Biên Đông', 'Huyện', '11'),
('102', 'Huyện Mường Ảng', 'Huyện', '11'),
('103', 'Huyện Nậm Pồ', 'Huyện', '11'),
('105', 'Thành phố Lai Châu', 'Thành phố', '12'),
('106', 'Huyện Tam Đường', 'Huyện', '12'),
('107', 'Huyện Mường Tè', 'Huyện', '12'),
('108', 'Huyện Sìn Hồ', 'Huyện', '12'),
('109', 'Huyện Phong Thổ', 'Huyện', '12'),
('110', 'Huyện Than Uyên', 'Huyện', '12'),
('111', 'Huyện Tân Uyên', 'Huyện', '12'),
('112', 'Huyện Nậm Nhùn', 'Huyện', '12'),
('116', 'Thành phố Sơn La', 'Thành phố', '14'),
('118', 'Huyện Quỳnh Nhai', 'Huyện', '14'),
('119', 'Huyện Thuận Châu', 'Huyện', '14'),
('120', 'Huyện Mường La', 'Huyện', '14'),
('121', 'Huyện Bắc Yên', 'Huyện', '14'),
('122', 'Huyện Phù Yên', 'Huyện', '14'),
('123', 'Huyện Mộc Châu', 'Huyện', '14'),
('124', 'Huyện Yên Châu', 'Huyện', '14'),
('125', 'Huyện Mai Sơn', 'Huyện', '14'),
('126', 'Huyện Sông Mã', 'Huyện', '14'),
('127', 'Huyện Sốp Cộp', 'Huyện', '14'),
('128', 'Huyện Vân Hồ', 'Huyện', '14'),
('132', 'Thành phố Yên Bái', 'Thành phố', '15'),
('133', 'Thị xã Nghĩa Lộ', 'Thị xã', '15'),
('135', 'Huyện Lục Yên', 'Huyện', '15'),
('136', 'Huyện Văn Yên', 'Huyện', '15'),
('137', 'Huyện Mù Căng Chải', 'Huyện', '15'),
('138', 'Huyện Trấn Yên', 'Huyện', '15'),
('139', 'Huyện Trạm Tấu', 'Huyện', '15'),
('140', 'Huyện Văn Chấn', 'Huyện', '15'),
('141', 'Huyện Yên Bình', 'Huyện', '15'),
('148', 'Thành phố Hòa Bình', 'Thành phố', '17'),
('150', 'Huyện Đà Bắc', 'Huyện', '17'),
('151', 'Huyện Kỳ Sơn', 'Huyện', '17'),
('152', 'Huyện Lương Sơn', 'Huyện', '17'),
('153', 'Huyện Kim Bôi', 'Huyện', '17'),
('154', 'Huyện Cao Phong', 'Huyện', '17'),
('155', 'Huyện Tân Lạc', 'Huyện', '17'),
('156', 'Huyện Mai Châu', 'Huyện', '17'),
('157', 'Huyện Lạc Sơn', 'Huyện', '17'),
('158', 'Huyện Yên Thủy', 'Huyện', '17'),
('159', 'Huyện Lạc Thủy', 'Huyện', '17'),
('164', 'Thành phố Thái Nguyên', 'Thành phố', '19'),
('165', 'Thành phố Sông Công', 'Thành phố', '19'),
('167', 'Huyện Định Hóa', 'Huyện', '19'),
('168', 'Huyện Phú Lương', 'Huyện', '19'),
('169', 'Huyện Đồng Hỷ', 'Huyện', '19'),
('170', 'Huyện Võ Nhai', 'Huyện', '19'),
('171', 'Huyện Đại Từ', 'Huyện', '19'),
('172', 'Thị xã Phổ Yên', 'Thị xã', '19'),
('173', 'Huyện Phú Bình', 'Huyện', '19'),
('178', 'Thành phố Lạng Sơn', 'Thành phố', '20'),
('180', 'Huyện Tràng Định', 'Huyện', '20'),
('181', 'Huyện Bình Gia', 'Huyện', '20'),
('182', 'Huyện Văn Lãng', 'Huyện', '20'),
('183', 'Huyện Cao Lộc', 'Huyện', '20'),
('184', 'Huyện Văn Quan', 'Huyện', '20'),
('185', 'Huyện Bắc Sơn', 'Huyện', '20'),
('186', 'Huyện Hữu Lũng', 'Huyện', '20'),
('187', 'Huyện Chi Lăng', 'Huyện', '20'),
('188', 'Huyện Lộc Bình', 'Huyện', '20'),
('189', 'Huyện Đình Lập', 'Huyện', '20'),
('193', 'Thành phố Hạ Long', 'Thành phố', '22'),
('194', 'Thành phố Móng Cái', 'Thành phố', '22'),
('195', 'Thành phố Cẩm Phả', 'Thành phố', '22'),
('196', 'Thành phố Uông Bí', 'Thành phố', '22'),
('198', 'Huyện Bình Liêu', 'Huyện', '22'),
('199', 'Huyện Tiên Yên', 'Huyện', '22'),
('200', 'Huyện Đầm Hà', 'Huyện', '22'),
('201', 'Huyện Hải Hà', 'Huyện', '22'),
('202', 'Huyện Ba Chẽ', 'Huyện', '22'),
('203', 'Huyện Vân Đồn', 'Huyện', '22'),
('204', 'Huyện Hoành Bồ', 'Huyện', '22'),
('205', 'Thị xã Đông Triều', 'Thị xã', '22'),
('206', 'Thị xã Quảng Yên', 'Thị xã', '22'),
('207', 'Huyện Cô Tô', 'Huyện', '22'),
('213', 'Thành phố Bắc Giang', 'Thành phố', '24'),
('215', 'Huyện Yên Thế', 'Huyện', '24'),
('216', 'Huyện Tân Yên', 'Huyện', '24'),
('217', 'Huyện Lạng Giang', 'Huyện', '24'),
('218', 'Huyện Lục Nam', 'Huyện', '24'),
('219', 'Huyện Lục Ngạn', 'Huyện', '24'),
('220', 'Huyện Sơn Động', 'Huyện', '24'),
('221', 'Huyện Yên Dũng', 'Huyện', '24'),
('222', 'Huyện Việt Yên', 'Huyện', '24'),
('223', 'Huyện Hiệp Hòa', 'Huyện', '24'),
('227', 'Thành phố Việt Trì', 'Thành phố', '25'),
('228', 'Thị xã Phú Thọ', 'Thị xã', '25'),
('230', 'Huyện Đoan Hùng', 'Huyện', '25'),
('231', 'Huyện Hạ Hoà', 'Huyện', '25'),
('232', 'Huyện Thanh Ba', 'Huyện', '25'),
('233', 'Huyện Phù Ninh', 'Huyện', '25'),
('234', 'Huyện Yên Lập', 'Huyện', '25'),
('235', 'Huyện Cẩm Khê', 'Huyện', '25'),
('236', 'Huyện Tam Nông', 'Huyện', '25'),
('237', 'Huyện Lâm Thao', 'Huyện', '25'),
('238', 'Huyện Thanh Sơn', 'Huyện', '25'),
('239', 'Huyện Thanh Thuỷ', 'Huyện', '25'),
('240', 'Huyện Tân Sơn', 'Huyện', '25'),
('243', 'Thành phố Vĩnh Yên', 'Thành phố', '26'),
('244', 'Thị xã Phúc Yên', 'Thị xã', '26'),
('246', 'Huyện Lập Thạch', 'Huyện', '26'),
('247', 'Huyện Tam Dương', 'Huyện', '26'),
('248', 'Huyện Tam Đảo', 'Huyện', '26'),
('249', 'Huyện Bình Xuyên', 'Huyện', '26'),
('250', 'Huyện Mê Linh', 'Huyện', '01'),
('251', 'Huyện Yên Lạc', 'Huyện', '26'),
('252', 'Huyện Vĩnh Tường', 'Huyện', '26'),
('253', 'Huyện Sông Lô', 'Huyện', '26'),
('256', 'Thành phố Bắc Ninh', 'Thành phố', '27'),
('258', 'Huyện Yên Phong', 'Huyện', '27'),
('259', 'Huyện Quế Võ', 'Huyện', '27'),
('260', 'Huyện Tiên Du', 'Huyện', '27'),
('261', 'Thị xã Từ Sơn', 'Thị xã', '27'),
('262', 'Huyện Thuận Thành', 'Huyện', '27'),
('263', 'Huyện Gia Bình', 'Huyện', '27'),
('264', 'Huyện Lương Tài', 'Huyện', '27'),
('268', 'Quận Hà Đông', 'Quận', '01'),
('269', 'Thị xã Sơn Tây', 'Thị xã', '01'),
('271', 'Huyện Ba Vì', 'Huyện', '01'),
('272', 'Huyện Phúc Thọ', 'Huyện', '01'),
('273', 'Huyện Đan Phượng', 'Huyện', '01'),
('274', 'Huyện Hoài Đức', 'Huyện', '01'),
('275', 'Huyện Quốc Oai', 'Huyện', '01'),
('276', 'Huyện Thạch Thất', 'Huyện', '01'),
('277', 'Huyện Chương Mỹ', 'Huyện', '01'),
('278', 'Huyện Thanh Oai', 'Huyện', '01'),
('279', 'Huyện Thường Tín', 'Huyện', '01'),
('280', 'Huyện Phú Xuyên', 'Huyện', '01'),
('281', 'Huyện Ứng Hòa', 'Huyện', '01'),
('282', 'Huyện Mỹ Đức', 'Huyện', '01'),
('288', 'Thành phố Hải Dương', 'Thành phố', '30'),
('290', 'Thị xã Chí Linh', 'Thị xã', '30'),
('291', 'Huyện Nam Sách', 'Huyện', '30'),
('292', 'Huyện Kinh Môn', 'Huyện', '30'),
('293', 'Huyện Kim Thành', 'Huyện', '30'),
('294', 'Huyện Thanh Hà', 'Huyện', '30'),
('295', 'Huyện Cẩm Giàng', 'Huyện', '30'),
('296', 'Huyện Bình Giang', 'Huyện', '30'),
('297', 'Huyện Gia Lộc', 'Huyện', '30'),
('298', 'Huyện Tứ Kỳ', 'Huyện', '30'),
('299', 'Huyện Ninh Giang', 'Huyện', '30'),
('300', 'Huyện Thanh Miện', 'Huyện', '30'),
('303', 'Quận Hồng Bàng', 'Quận', '31'),
('304', 'Quận Ngô Quyền', 'Quận', '31'),
('305', 'Quận Lê Chân', 'Quận', '31'),
('306', 'Quận Hải An', 'Quận', '31'),
('307', 'Quận Kiến An', 'Quận', '31'),
('308', 'Quận Đồ Sơn', 'Quận', '31'),
('309', 'Quận Dương Kinh', 'Quận', '31'),
('311', 'Huyện Thuỷ Nguyên', 'Huyện', '31'),
('312', 'Huyện An Dương', 'Huyện', '31'),
('313', 'Huyện An Lão', 'Huyện', '31'),
('314', 'Huyện Kiến Thuỵ', 'Huyện', '31'),
('315', 'Huyện Tiên Lãng', 'Huyện', '31'),
('316', 'Huyện Vĩnh Bảo', 'Huyện', '31'),
('317', 'Huyện Cát Hải', 'Huyện', '31'),
('318', 'Huyện Bạch Long Vĩ', 'Huyện', '31'),
('323', 'Thành phố Hưng Yên', 'Thành phố', '33'),
('325', 'Huyện Văn Lâm', 'Huyện', '33'),
('326', 'Huyện Văn Giang', 'Huyện', '33'),
('327', 'Huyện Yên Mỹ', 'Huyện', '33'),
('328', 'Huyện Mỹ Hào', 'Huyện', '33'),
('329', 'Huyện Ân Thi', 'Huyện', '33'),
('330', 'Huyện Khoái Châu', 'Huyện', '33'),
('331', 'Huyện Kim Động', 'Huyện', '33'),
('332', 'Huyện Tiên Lữ', 'Huyện', '33'),
('333', 'Huyện Phù Cừ', 'Huyện', '33'),
('336', 'Thành phố Thái Bình', 'Thành phố', '34'),
('338', 'Huyện Quỳnh Phụ', 'Huyện', '34'),
('339', 'Huyện Hưng Hà', 'Huyện', '34'),
('340', 'Huyện Đông Hưng', 'Huyện', '34'),
('341', 'Huyện Thái Thụy', 'Huyện', '34'),
('342', 'Huyện Tiền Hải', 'Huyện', '34'),
('343', 'Huyện Kiến Xương', 'Huyện', '34'),
('344', 'Huyện Vũ Thư', 'Huyện', '34'),
('347', 'Thành phố Phủ Lý', 'Thành phố', '35'),
('349', 'Huyện Duy Tiên', 'Huyện', '35'),
('350', 'Huyện Kim Bảng', 'Huyện', '35'),
('351', 'Huyện Thanh Liêm', 'Huyện', '35'),
('352', 'Huyện Bình Lục', 'Huyện', '35'),
('353', 'Huyện Lý Nhân', 'Huyện', '35'),
('356', 'Thành phố Nam Định', 'Thành phố', '36'),
('358', 'Huyện Mỹ Lộc', 'Huyện', '36'),
('359', 'Huyện Vụ Bản', 'Huyện', '36'),
('360', 'Huyện Ý Yên', 'Huyện', '36'),
('361', 'Huyện Nghĩa Hưng', 'Huyện', '36'),
('362', 'Huyện Nam Trực', 'Huyện', '36'),
('363', 'Huyện Trực Ninh', 'Huyện', '36'),
('364', 'Huyện Xuân Trường', 'Huyện', '36'),
('365', 'Huyện Giao Thủy', 'Huyện', '36'),
('366', 'Huyện Hải Hậu', 'Huyện', '36'),
('369', 'Thành phố Ninh Bình', 'Thành phố', '37'),
('370', 'Thành phố Tam Điệp', 'Thành phố', '37'),
('372', 'Huyện Nho Quan', 'Huyện', '37'),
('373', 'Huyện Gia Viễn', 'Huyện', '37'),
('374', 'Huyện Hoa Lư', 'Huyện', '37'),
('375', 'Huyện Yên Khánh', 'Huyện', '37'),
('376', 'Huyện Kim Sơn', 'Huyện', '37'),
('377', 'Huyện Yên Mô', 'Huyện', '37'),
('380', 'Thành phố Thanh Hóa', 'Thành phố', '38'),
('381', 'Thị xã Bỉm Sơn', 'Thị xã', '38'),
('382', 'Thị xã Sầm Sơn', 'Thị xã', '38'),
('384', 'Huyện Mường Lát', 'Huyện', '38'),
('385', 'Huyện Quan Hóa', 'Huyện', '38'),
('386', 'Huyện Bá Thước', 'Huyện', '38'),
('387', 'Huyện Quan Sơn', 'Huyện', '38'),
('388', 'Huyện Lang Chánh', 'Huyện', '38'),
('389', 'Huyện Ngọc Lặc', 'Huyện', '38'),
('390', 'Huyện Cẩm Thủy', 'Huyện', '38'),
('391', 'Huyện Thạch Thành', 'Huyện', '38'),
('392', 'Huyện Hà Trung', 'Huyện', '38'),
('393', 'Huyện Vĩnh Lộc', 'Huyện', '38'),
('394', 'Huyện Yên Định', 'Huyện', '38'),
('395', 'Huyện Thọ Xuân', 'Huyện', '38'),
('396', 'Huyện Thường Xuân', 'Huyện', '38'),
('397', 'Huyện Triệu Sơn', 'Huyện', '38'),
('398', 'Huyện Thiệu Hóa', 'Huyện', '38'),
('399', 'Huyện Hoằng Hóa', 'Huyện', '38'),
('400', 'Huyện Hậu Lộc', 'Huyện', '38'),
('401', 'Huyện Nga Sơn', 'Huyện', '38'),
('402', 'Huyện Như Xuân', 'Huyện', '38'),
('403', 'Huyện Như Thanh', 'Huyện', '38'),
('404', 'Huyện Nông Cống', 'Huyện', '38'),
('405', 'Huyện Đông Sơn', 'Huyện', '38'),
('406', 'Huyện Quảng Xương', 'Huyện', '38'),
('407', 'Huyện Tĩnh Gia', 'Huyện', '38'),
('412', 'Thành phố Vinh', 'Thành phố', '40'),
('413', 'Thị xã Cửa Lò', 'Thị xã', '40'),
('414', 'Thị xã Thái Hoà', 'Thị xã', '40'),
('415', 'Huyện Quế Phong', 'Huyện', '40'),
('416', 'Huyện Quỳ Châu', 'Huyện', '40'),
('417', 'Huyện Kỳ Sơn', 'Huyện', '40'),
('418', 'Huyện Tương Dương', 'Huyện', '40'),
('419', 'Huyện Nghĩa Đàn', 'Huyện', '40'),
('420', 'Huyện Quỳ Hợp', 'Huyện', '40'),
('421', 'Huyện Quỳnh Lưu', 'Huyện', '40'),
('422', 'Huyện Con Cuông', 'Huyện', '40'),
('423', 'Huyện Tân Kỳ', 'Huyện', '40'),
('424', 'Huyện Anh Sơn', 'Huyện', '40'),
('425', 'Huyện Diễn Châu', 'Huyện', '40'),
('426', 'Huyện Yên Thành', 'Huyện', '40'),
('427', 'Huyện Đô Lương', 'Huyện', '40'),
('428', 'Huyện Thanh Chương', 'Huyện', '40'),
('429', 'Huyện Nghi Lộc', 'Huyện', '40'),
('430', 'Huyện Nam Đàn', 'Huyện', '40'),
('431', 'Huyện Hưng Nguyên', 'Huyện', '40'),
('432', 'Thị xã Hoàng Mai', 'Thị xã', '40'),
('436', 'Thành phố Hà Tĩnh', 'Thành phố', '42'),
('437', 'Thị xã Hồng Lĩnh', 'Thị xã', '42'),
('439', 'Huyện Hương Sơn', 'Huyện', '42'),
('440', 'Huyện Đức Thọ', 'Huyện', '42'),
('441', 'Huyện Vũ Quang', 'Huyện', '42'),
('442', 'Huyện Nghi Xuân', 'Huyện', '42'),
('443', 'Huyện Can Lộc', 'Huyện', '42'),
('444', 'Huyện Hương Khê', 'Huyện', '42'),
('445', 'Huyện Thạch Hà', 'Huyện', '42'),
('446', 'Huyện Cẩm Xuyên', 'Huyện', '42'),
('447', 'Huyện Kỳ Anh', 'Huyện', '42'),
('448', 'Huyện Lộc Hà', 'Huyện', '42'),
('449', 'Thị xã Kỳ Anh', 'Thị xã', '42'),
('450', 'Thành Phố Đồng Hới', 'Thành phố', '44'),
('452', 'Huyện Minh Hóa', 'Huyện', '44'),
('453', 'Huyện Tuyên Hóa', 'Huyện', '44'),
('454', 'Huyện Quảng Trạch', 'Thị xã', '44'),
('455', 'Huyện Bố Trạch', 'Huyện', '44'),
('456', 'Huyện Quảng Ninh', 'Huyện', '44'),
('457', 'Huyện Lệ Thủy', 'Huyện', '44'),
('458', 'Thị xã Ba Đồn', 'Huyện', '44'),
('461', 'Thành phố Đông Hà', 'Thành phố', '45'),
('462', 'Thị xã Quảng Trị', 'Thị xã', '45'),
('464', 'Huyện Vĩnh Linh', 'Huyện', '45'),
('465', 'Huyện Hướng Hóa', 'Huyện', '45'),
('466', 'Huyện Gio Linh', 'Huyện', '45'),
('467', 'Huyện Đa Krông', 'Huyện', '45'),
('468', 'Huyện Cam Lộ', 'Huyện', '45'),
('469', 'Huyện Triệu Phong', 'Huyện', '45'),
('470', 'Huyện Hải Lăng', 'Huyện', '45'),
('471', 'Huyện Cồn Cỏ', 'Huyện', '45'),
('474', 'Thành phố Huế', 'Thành phố', '46'),
('476', 'Huyện Phong Điền', 'Huyện', '46'),
('477', 'Huyện Quảng Điền', 'Huyện', '46'),
('478', 'Huyện Phú Vang', 'Huyện', '46'),
('479', 'Thị xã Hương Thủy', 'Thị xã', '46'),
('480', 'Thị xã Hương Trà', 'Thị xã', '46'),
('481', 'Huyện A Lưới', 'Huyện', '46'),
('482', 'Huyện Phú Lộc', 'Huyện', '46'),
('483', 'Huyện Nam Đông', 'Huyện', '46'),
('490', 'Quận Liên Chiểu', 'Quận', '48'),
('491', 'Quận Thanh Khê', 'Quận', '48'),
('492', 'Quận Hải Châu', 'Quận', '48'),
('493', 'Quận Sơn Trà', 'Quận', '48'),
('494', 'Quận Ngũ Hành Sơn', 'Quận', '48'),
('495', 'Quận Cẩm Lệ', 'Quận', '48'),
('497', 'Huyện Hòa Vang', 'Huyện', '48'),
('498', 'Huyện Hoàng Sa', 'Huyện', '48'),
('502', 'Thành phố Tam Kỳ', 'Thành phố', '49'),
('503', 'Thành phố Hội An', 'Thành phố', '49'),
('504', 'Huyện Tây Giang', 'Huyện', '49'),
('505', 'Huyện Đông Giang', 'Huyện', '49'),
('506', 'Huyện Đại Lộc', 'Huyện', '49'),
('507', 'Thị xã Điện Bàn', 'Thị xã', '49'),
('508', 'Huyện Duy Xuyên', 'Huyện', '49'),
('509', 'Huyện Quế Sơn', 'Huyện', '49'),
('510', 'Huyện Nam Giang', 'Huyện', '49'),
('511', 'Huyện Phước Sơn', 'Huyện', '49'),
('512', 'Huyện Hiệp Đức', 'Huyện', '49'),
('513', 'Huyện Thăng Bình', 'Huyện', '49'),
('514', 'Huyện Tiên Phước', 'Huyện', '49'),
('515', 'Huyện Bắc Trà My', 'Huyện', '49'),
('516', 'Huyện Nam Trà My', 'Huyện', '49'),
('517', 'Huyện Núi Thành', 'Huyện', '49'),
('518', 'Huyện Phú Ninh', 'Huyện', '49'),
('519', 'Huyện Nông Sơn', 'Huyện', '49'),
('522', 'Thành phố Quảng Ngãi', 'Thành phố', '51'),
('524', 'Huyện Bình Sơn', 'Huyện', '51'),
('525', 'Huyện Trà Bồng', 'Huyện', '51'),
('526', 'Huyện Tây Trà', 'Huyện', '51'),
('527', 'Huyện Sơn Tịnh', 'Huyện', '51'),
('528', 'Huyện Tư Nghĩa', 'Huyện', '51'),
('529', 'Huyện Sơn Hà', 'Huyện', '51'),
('530', 'Huyện Sơn Tây', 'Huyện', '51'),
('531', 'Huyện Minh Long', 'Huyện', '51'),
('532', 'Huyện Nghĩa Hành', 'Huyện', '51'),
('533', 'Huyện Mộ Đức', 'Huyện', '51'),
('534', 'Huyện Đức Phổ', 'Huyện', '51'),
('535', 'Huyện Ba Tơ', 'Huyện', '51'),
('536', 'Huyện Lý Sơn', 'Huyện', '51'),
('540', 'Thành phố Qui Nhơn', 'Thành phố', '52'),
('542', 'Huyện An Lão', 'Huyện', '52'),
('543', 'Huyện Hoài Nhơn', 'Huyện', '52'),
('544', 'Huyện Hoài Ân', 'Huyện', '52'),
('545', 'Huyện Phù Mỹ', 'Huyện', '52'),
('546', 'Huyện Vĩnh Thạnh', 'Huyện', '52'),
('547', 'Huyện Tây Sơn', 'Huyện', '52'),
('548', 'Huyện Phù Cát', 'Huyện', '52'),
('549', 'Thị xã An Nhơn', 'Thị xã', '52'),
('550', 'Huyện Tuy Phước', 'Huyện', '52'),
('551', 'Huyện Vân Canh', 'Huyện', '52'),
('555', 'Thành phố Tuy Hoà', 'Thành phố', '54'),
('557', 'Thị xã Sông Cầu', 'Thị xã', '54'),
('558', 'Huyện Đồng Xuân', 'Huyện', '54'),
('559', 'Huyện Tuy An', 'Huyện', '54'),
('560', 'Huyện Sơn Hòa', 'Huyện', '54'),
('561', 'Huyện Sông Hinh', 'Huyện', '54'),
('562', 'Huyện Tây Hoà', 'Huyện', '54'),
('563', 'Huyện Phú Hoà', 'Huyện', '54'),
('564', 'Huyện Đông Hòa', 'Huyện', '54'),
('568', 'Thành phố Nha Trang', 'Thành phố', '56'),
('569', 'Thành phố Cam Ranh', 'Thành phố', '56'),
('570', 'Huyện Cam Lâm', 'Huyện', '56'),
('571', 'Huyện Vạn Ninh', 'Huyện', '56'),
('572', 'Thị xã Ninh Hòa', 'Thị xã', '56'),
('573', 'Huyện Khánh Vĩnh', 'Huyện', '56'),
('574', 'Huyện Diên Khánh', 'Huyện', '56'),
('575', 'Huyện Khánh Sơn', 'Huyện', '56'),
('576', 'Huyện Trường Sa', 'Huyện', '56'),
('582', 'Thành phố Phan Rang-Tháp Chàm', 'Thành phố', '58'),
('584', 'Huyện Bác Ái', 'Huyện', '58'),
('585', 'Huyện Ninh Sơn', 'Huyện', '58'),
('586', 'Huyện Ninh Hải', 'Huyện', '58'),
('587', 'Huyện Ninh Phước', 'Huyện', '58'),
('588', 'Huyện Thuận Bắc', 'Huyện', '58'),
('589', 'Huyện Thuận Nam', 'Huyện', '58'),
('593', 'Thành phố Phan Thiết', 'Thành phố', '60'),
('594', 'Thị xã La Gi', 'Thị xã', '60'),
('595', 'Huyện Tuy Phong', 'Huyện', '60'),
('596', 'Huyện Bắc Bình', 'Huyện', '60'),
('597', 'Huyện Hàm Thuận Bắc', 'Huyện', '60'),
('598', 'Huyện Hàm Thuận Nam', 'Huyện', '60'),
('599', 'Huyện Tánh Linh', 'Huyện', '60'),
('600', 'Huyện Đức Linh', 'Huyện', '60'),
('601', 'Huyện Hàm Tân', 'Huyện', '60'),
('602', 'Huyện Phú Quí', 'Huyện', '60'),
('608', 'Thành phố Kon Tum', 'Thành phố', '62'),
('610', 'Huyện Đắk Glei', 'Huyện', '62'),
('611', 'Huyện Ngọc Hồi', 'Huyện', '62'),
('612', 'Huyện Đắk Tô', 'Huyện', '62'),
('613', 'Huyện Kon Plông', 'Huyện', '62'),
('614', 'Huyện Kon Rẫy', 'Huyện', '62'),
('615', 'Huyện Đắk Hà', 'Huyện', '62'),
('616', 'Huyện Sa Thầy', 'Huyện', '62'),
('617', 'Huyện Tu Mơ Rông', 'Huyện', '62'),
('618', 'Huyện Ia H\' Drai', 'Huyện', '62'),
('622', 'Thành phố Pleiku', 'Thành phố', '64'),
('623', 'Thị xã An Khê', 'Thị xã', '64'),
('624', 'Thị xã Ayun Pa', 'Thị xã', '64'),
('625', 'Huyện KBang', 'Huyện', '64'),
('626', 'Huyện Đăk Đoa', 'Huyện', '64'),
('627', 'Huyện Chư Păh', 'Huyện', '64'),
('628', 'Huyện Ia Grai', 'Huyện', '64'),
('629', 'Huyện Mang Yang', 'Huyện', '64'),
('630', 'Huyện Kông Chro', 'Huyện', '64'),
('631', 'Huyện Đức Cơ', 'Huyện', '64'),
('632', 'Huyện Chư Prông', 'Huyện', '64'),
('633', 'Huyện Chư Sê', 'Huyện', '64'),
('634', 'Huyện Đăk Pơ', 'Huyện', '64'),
('635', 'Huyện Ia Pa', 'Huyện', '64'),
('637', 'Huyện Krông Pa', 'Huyện', '64'),
('638', 'Huyện Phú Thiện', 'Huyện', '64'),
('639', 'Huyện Chư Pưh', 'Huyện', '64'),
('643', 'Thành phố Buôn Ma Thuột', 'Thành phố', '66'),
('644', 'Thị Xã Buôn Hồ', 'Thị xã', '66'),
('645', 'Huyện Ea H\'leo', 'Huyện', '66'),
('646', 'Huyện Ea Súp', 'Huyện', '66'),
('647', 'Huyện Buôn Đôn', 'Huyện', '66'),
('648', 'Huyện Cư M\'gar', 'Huyện', '66'),
('649', 'Huyện Krông Búk', 'Huyện', '66'),
('650', 'Huyện Krông Năng', 'Huyện', '66'),
('651', 'Huyện Ea Kar', 'Huyện', '66'),
('652', 'Huyện M\'Đrắk', 'Huyện', '66'),
('653', 'Huyện Krông Bông', 'Huyện', '66'),
('654', 'Huyện Krông Pắc', 'Huyện', '66'),
('655', 'Huyện Krông A Na', 'Huyện', '66'),
('656', 'Huyện Lắk', 'Huyện', '66'),
('657', 'Huyện Cư Kuin', 'Huyện', '66'),
('660', 'Thị xã Gia Nghĩa', 'Thị xã', '67'),
('661', 'Huyện Đăk Glong', 'Huyện', '67'),
('662', 'Huyện Cư Jút', 'Huyện', '67'),
('663', 'Huyện Đắk Mil', 'Huyện', '67'),
('664', 'Huyện Krông Nô', 'Huyện', '67'),
('665', 'Huyện Đắk Song', 'Huyện', '67'),
('666', 'Huyện Đắk R\'Lấp', 'Huyện', '67'),
('667', 'Huyện Tuy Đức', 'Huyện', '67'),
('672', 'Thành phố Đà Lạt', 'Thành phố', '68'),
('673', 'Thành phố Bảo Lộc', 'Thành phố', '68'),
('674', 'Huyện Đam Rông', 'Huyện', '68'),
('675', 'Huyện Lạc Dương', 'Huyện', '68'),
('676', 'Huyện Lâm Hà', 'Huyện', '68'),
('677', 'Huyện Đơn Dương', 'Huyện', '68'),
('678', 'Huyện Đức Trọng', 'Huyện', '68'),
('679', 'Huyện Di Linh', 'Huyện', '68'),
('680', 'Huyện Bảo Lâm', 'Huyện', '68'),
('681', 'Huyện Đạ Huoai', 'Huyện', '68'),
('682', 'Huyện Đạ Tẻh', 'Huyện', '68'),
('683', 'Huyện Cát Tiên', 'Huyện', '68'),
('688', 'Thị xã Phước Long', 'Thị xã', '70'),
('689', 'Thị xã Đồng Xoài', 'Thị xã', '70'),
('690', 'Thị xã Bình Long', 'Thị xã', '70'),
('691', 'Huyện Bù Gia Mập', 'Huyện', '70'),
('692', 'Huyện Lộc Ninh', 'Huyện', '70'),
('693', 'Huyện Bù Đốp', 'Huyện', '70'),
('694', 'Huyện Hớn Quản', 'Huyện', '70'),
('695', 'Huyện Đồng Phú', 'Huyện', '70'),
('696', 'Huyện Bù Đăng', 'Huyện', '70'),
('697', 'Huyện Chơn Thành', 'Huyện', '70'),
('698', 'Huyện Phú Riềng', 'Huyện', '70'),
('703', 'Thành phố Tây Ninh', 'Thành phố', '72'),
('705', 'Huyện Tân Biên', 'Huyện', '72'),
('706', 'Huyện Tân Châu', 'Huyện', '72'),
('707', 'Huyện Dương Minh Châu', 'Huyện', '72'),
('708', 'Huyện Châu Thành', 'Huyện', '72'),
('709', 'Huyện Hòa Thành', 'Huyện', '72'),
('710', 'Huyện Gò Dầu', 'Huyện', '72'),
('711', 'Huyện Bến Cầu', 'Huyện', '72'),
('712', 'Huyện Trảng Bàng', 'Huyện', '72'),
('718', 'Thành phố Thủ Dầu Một', 'Thành phố', '74'),
('719', 'Huyện Bàu Bàng', 'Huyện', '74'),
('720', 'Huyện Dầu Tiếng', 'Huyện', '74'),
('721', 'Thị xã Bến Cát', 'Thị xã', '74'),
('722', 'Huyện Phú Giáo', 'Huyện', '74'),
('723', 'Thị xã Tân Uyên', 'Thị xã', '74'),
('724', 'Thị xã Dĩ An', 'Thị xã', '74'),
('725', 'Thị xã Thuận An', 'Thị xã', '74'),
('726', 'Huyện Bắc Tân Uyên', 'Huyện', '74'),
('731', 'Thành phố Biên Hòa', 'Thành phố', '75'),
('732', 'Thị xã Long Khánh', 'Thị xã', '75'),
('734', 'Huyện Tân Phú', 'Huyện', '75'),
('735', 'Huyện Vĩnh Cửu', 'Huyện', '75'),
('736', 'Huyện Định Quán', 'Huyện', '75'),
('737', 'Huyện Trảng Bom', 'Huyện', '75'),
('738', 'Huyện Thống Nhất', 'Huyện', '75'),
('739', 'Huyện Cẩm Mỹ', 'Huyện', '75'),
('740', 'Huyện Long Thành', 'Huyện', '75'),
('741', 'Huyện Xuân Lộc', 'Huyện', '75'),
('742', 'Huyện Nhơn Trạch', 'Huyện', '75'),
('747', 'Thành phố Vũng Tàu', 'Thành phố', '77'),
('748', 'Thành phố Bà Rịa', 'Thành phố', '77'),
('750', 'Huyện Châu Đức', 'Huyện', '77'),
('751', 'Huyện Xuyên Mộc', 'Huyện', '77'),
('752', 'Huyện Long Điền', 'Huyện', '77'),
('753', 'Huyện Đất Đỏ', 'Huyện', '77'),
('754', 'Huyện Tân Thành', 'Huyện', '77'),
('755', 'Huyện Côn Đảo', 'Huyện', '77'),
('760', 'Quận 1', 'Quận', '79'),
('761', 'Quận 12', 'Quận', '79'),
('762', 'Quận Thủ Đức', 'Quận', '79'),
('763', 'Quận 9', 'Quận', '79'),
('764', 'Quận Gò Vấp', 'Quận', '79'),
('765', 'Quận Bình Thạnh', 'Quận', '79'),
('766', 'Quận Tân Bình', 'Quận', '79'),
('767', 'Quận Tân Phú', 'Quận', '79'),
('768', 'Quận Phú Nhuận', 'Quận', '79'),
('769', 'Quận 2', 'Quận', '79'),
('770', 'Quận 3', 'Quận', '79'),
('771', 'Quận 10', 'Quận', '79'),
('772', 'Quận 11', 'Quận', '79'),
('773', 'Quận 4', 'Quận', '79'),
('774', 'Quận 5', 'Quận', '79'),
('775', 'Quận 6', 'Quận', '79'),
('776', 'Quận 8', 'Quận', '79'),
('777', 'Quận Bình Tân', 'Quận', '79'),
('778', 'Quận 7', 'Quận', '79'),
('783', 'Huyện Củ Chi', 'Huyện', '79'),
('784', 'Huyện Hóc Môn', 'Huyện', '79'),
('785', 'Huyện Bình Chánh', 'Huyện', '79'),
('786', 'Huyện Nhà Bè', 'Huyện', '79'),
('787', 'Huyện Cần Giờ', 'Huyện', '79'),
('794', 'Thành phố Tân An', 'Thành phố', '80'),
('795', 'Thị xã Kiến Tường', 'Thị xã', '80'),
('796', 'Huyện Tân Hưng', 'Huyện', '80'),
('797', 'Huyện Vĩnh Hưng', 'Huyện', '80'),
('798', 'Huyện Mộc Hóa', 'Huyện', '80'),
('799', 'Huyện Tân Thạnh', 'Huyện', '80'),
('800', 'Huyện Thạnh Hóa', 'Huyện', '80'),
('801', 'Huyện Đức Huệ', 'Huyện', '80'),
('802', 'Huyện Đức Hòa', 'Huyện', '80'),
('803', 'Huyện Bến Lức', 'Huyện', '80'),
('804', 'Huyện Thủ Thừa', 'Huyện', '80'),
('805', 'Huyện Tân Trụ', 'Huyện', '80'),
('806', 'Huyện Cần Đước', 'Huyện', '80'),
('807', 'Huyện Cần Giuộc', 'Huyện', '80'),
('808', 'Huyện Châu Thành', 'Huyện', '80'),
('815', 'Thành phố Mỹ Tho', 'Thành phố', '82'),
('816', 'Thị xã Gò Công', 'Thị xã', '82'),
('817', 'Thị xã Cai Lậy', 'Huyện', '82'),
('818', 'Huyện Tân Phước', 'Huyện', '82'),
('819', 'Huyện Cái Bè', 'Huyện', '82'),
('820', 'Huyện Cai Lậy', 'Thị xã', '82'),
('821', 'Huyện Châu Thành', 'Huyện', '82'),
('822', 'Huyện Chợ Gạo', 'Huyện', '82'),
('823', 'Huyện Gò Công Tây', 'Huyện', '82'),
('824', 'Huyện Gò Công Đông', 'Huyện', '82'),
('825', 'Huyện Tân Phú Đông', 'Huyện', '82'),
('829', 'Thành phố Bến Tre', 'Thành phố', '83'),
('831', 'Huyện Châu Thành', 'Huyện', '83'),
('832', 'Huyện Chợ Lách', 'Huyện', '83'),
('833', 'Huyện Mỏ Cày Nam', 'Huyện', '83'),
('834', 'Huyện Giồng Trôm', 'Huyện', '83'),
('835', 'Huyện Bình Đại', 'Huyện', '83'),
('836', 'Huyện Ba Tri', 'Huyện', '83'),
('837', 'Huyện Thạnh Phú', 'Huyện', '83'),
('838', 'Huyện Mỏ Cày Bắc', 'Huyện', '83'),
('842', 'Thành phố Trà Vinh', 'Thành phố', '84'),
('844', 'Huyện Càng Long', 'Huyện', '84'),
('845', 'Huyện Cầu Kè', 'Huyện', '84'),
('846', 'Huyện Tiểu Cần', 'Huyện', '84'),
('847', 'Huyện Châu Thành', 'Huyện', '84'),
('848', 'Huyện Cầu Ngang', 'Huyện', '84'),
('849', 'Huyện Trà Cú', 'Huyện', '84'),
('850', 'Huyện Duyên Hải', 'Huyện', '84'),
('851', 'Thị xã Duyên Hải', 'Thị xã', '84'),
('855', 'Thành phố Vĩnh Long', 'Thành phố', '86'),
('857', 'Huyện Long Hồ', 'Huyện', '86'),
('858', 'Huyện Mang Thít', 'Huyện', '86'),
('859', 'Huyện  Vũng Liêm', 'Huyện', '86'),
('860', 'Huyện Tam Bình', 'Huyện', '86'),
('861', 'Thị xã Bình Minh', 'Thị xã', '86'),
('862', 'Huyện Trà Ôn', 'Huyện', '86'),
('863', 'Huyện Bình Tân', 'Huyện', '86'),
('866', 'Thành phố Cao Lãnh', 'Thành phố', '87'),
('867', 'Thành phố Sa Đéc', 'Thành phố', '87'),
('868', 'Thị xã Hồng Ngự', 'Thị xã', '87'),
('869', 'Huyện Tân Hồng', 'Huyện', '87'),
('870', 'Huyện Hồng Ngự', 'Huyện', '87'),
('871', 'Huyện Tam Nông', 'Huyện', '87'),
('872', 'Huyện Tháp Mười', 'Huyện', '87'),
('873', 'Huyện Cao Lãnh', 'Huyện', '87'),
('874', 'Huyện Thanh Bình', 'Huyện', '87'),
('875', 'Huyện Lấp Vò', 'Huyện', '87'),
('876', 'Huyện Lai Vung', 'Huyện', '87'),
('877', 'Huyện Châu Thành', 'Huyện', '87'),
('883', 'Thành phố Long Xuyên', 'Thành phố', '89'),
('884', 'Thành phố Châu Đốc', 'Thành phố', '89'),
('886', 'Huyện An Phú', 'Huyện', '89'),
('887', 'Thị xã Tân Châu', 'Thị xã', '89'),
('888', 'Huyện Phú Tân', 'Huyện', '89'),
('889', 'Huyện Châu Phú', 'Huyện', '89'),
('890', 'Huyện Tịnh Biên', 'Huyện', '89'),
('891', 'Huyện Tri Tôn', 'Huyện', '89'),
('892', 'Huyện Châu Thành', 'Huyện', '89'),
('893', 'Huyện Chợ Mới', 'Huyện', '89'),
('894', 'Huyện Thoại Sơn', 'Huyện', '89'),
('899', 'Thành phố Rạch Giá', 'Thành phố', '91'),
('900', 'Thị xã Hà Tiên', 'Thị xã', '91'),
('902', 'Huyện Kiên Lương', 'Huyện', '91'),
('903', 'Huyện Hòn Đất', 'Huyện', '91'),
('904', 'Huyện Tân Hiệp', 'Huyện', '91'),
('905', 'Huyện Châu Thành', 'Huyện', '91'),
('906', 'Huyện Giồng Riềng', 'Huyện', '91'),
('907', 'Huyện Gò Quao', 'Huyện', '91'),
('908', 'Huyện An Biên', 'Huyện', '91'),
('909', 'Huyện An Minh', 'Huyện', '91'),
('910', 'Huyện Vĩnh Thuận', 'Huyện', '91'),
('911', 'Huyện Phú Quốc', 'Huyện', '91'),
('912', 'Huyện Kiên Hải', 'Huyện', '91'),
('913', 'Huyện U Minh Thượng', 'Huyện', '91'),
('914', 'Huyện Giang Thành', 'Huyện', '91'),
('916', 'Quận Ninh Kiều', 'Quận', '92'),
('917', 'Quận Ô Môn', 'Quận', '92'),
('918', 'Quận Bình Thuỷ', 'Quận', '92'),
('919', 'Quận Cái Răng', 'Quận', '92'),
('923', 'Quận Thốt Nốt', 'Quận', '92'),
('924', 'Huyện Vĩnh Thạnh', 'Huyện', '92'),
('925', 'Huyện Cờ Đỏ', 'Huyện', '92'),
('926', 'Huyện Phong Điền', 'Huyện', '92'),
('927', 'Huyện Thới Lai', 'Huyện', '92'),
('930', 'Thành phố Vị Thanh', 'Thành phố', '93'),
('931', 'Thị xã Ngã Bảy', 'Thị xã', '93'),
('932', 'Huyện Châu Thành A', 'Huyện', '93'),
('933', 'Huyện Châu Thành', 'Huyện', '93'),
('934', 'Huyện Phụng Hiệp', 'Huyện', '93'),
('935', 'Huyện Vị Thuỷ', 'Huyện', '93'),
('936', 'Huyện Long Mỹ', 'Huyện', '93'),
('937', 'Thị xã Long Mỹ', 'Thị xã', '93'),
('941', 'Thành phố Sóc Trăng', 'Thành phố', '94'),
('942', 'Huyện Châu Thành', 'Huyện', '94'),
('943', 'Huyện Kế Sách', 'Huyện', '94'),
('944', 'Huyện Mỹ Tú', 'Huyện', '94'),
('945', 'Huyện Cù Lao Dung', 'Huyện', '94'),
('946', 'Huyện Long Phú', 'Huyện', '94'),
('947', 'Huyện Mỹ Xuyên', 'Huyện', '94'),
('948', 'Thị xã Ngã Năm', 'Thị xã', '94'),
('949', 'Huyện Thạnh Trị', 'Huyện', '94'),
('950', 'Thị xã Vĩnh Châu', 'Thị xã', '94'),
('951', 'Huyện Trần Đề', 'Huyện', '94'),
('954', 'Thành phố Bạc Liêu', 'Thành phố', '95'),
('956', 'Huyện Hồng Dân', 'Huyện', '95'),
('957', 'Huyện Phước Long', 'Huyện', '95'),
('958', 'Huyện Vĩnh Lợi', 'Huyện', '95'),
('959', 'Thị xã Giá Rai', 'Thị xã', '95'),
('960', 'Huyện Đông Hải', 'Huyện', '95'),
('961', 'Huyện Hoà Bình', 'Huyện', '95'),
('964', 'Thành phố Cà Mau', 'Thành phố', '96'),
('966', 'Huyện U Minh', 'Huyện', '96'),
('967', 'Huyện Thới Bình', 'Huyện', '96'),
('968', 'Huyện Trần Văn Thời', 'Huyện', '96'),
('969', 'Huyện Cái Nước', 'Huyện', '96'),
('970', 'Huyện Đầm Dơi', 'Huyện', '96'),
('971', 'Huyện Năm Căn', 'Huyện', '96'),
('972', 'Huyện Phú Tân', 'Huyện', '96'),
('973', 'Huyện Ngọc Hiển', 'Huyện', '96');

-- --------------------------------------------------------

--
-- Table structure for table `devvn_tinhthanhpho`
--

CREATE TABLE `devvn_tinhthanhpho` (
  `id` varchar(5) CHARACTER SET utf8 NOT NULL,
  `name` varchar(100) CHARACTER SET utf8 NOT NULL,
  `type` varchar(30) CHARACTER SET utf8 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;

--
-- Dumping data for table `devvn_tinhthanhpho`
--

INSERT INTO `devvn_tinhthanhpho` (`id`, `name`, `type`) VALUES
('01', 'Thành phố Hà Nội', 'Thành phố Trung ương'),
('02', 'Tỉnh Hà Giang', 'Tỉnh'),
('04', 'Tỉnh Cao Bằng', 'Tỉnh'),
('06', 'Tỉnh Bắc Kạn', 'Tỉnh'),
('08', 'Tỉnh Tuyên Quang', 'Tỉnh'),
('10', 'Tỉnh Lào Cai', 'Tỉnh'),
('11', 'Tỉnh Điện Biên', 'Tỉnh'),
('12', 'Tỉnh Lai Châu', 'Tỉnh'),
('14', 'Tỉnh Sơn La', 'Tỉnh'),
('15', 'Tỉnh Yên Bái', 'Tỉnh'),
('17', 'Tỉnh Hoà Bình', 'Tỉnh'),
('19', 'Tỉnh Thái Nguyên', 'Tỉnh'),
('20', 'Tỉnh Lạng Sơn', 'Tỉnh'),
('22', 'Tỉnh Quảng Ninh', 'Tỉnh'),
('24', 'Tỉnh Bắc Giang', 'Tỉnh'),
('25', 'Tỉnh Phú Thọ', 'Tỉnh'),
('26', 'Tỉnh Vĩnh Phúc', 'Tỉnh'),
('27', 'Tỉnh Bắc Ninh', 'Tỉnh'),
('30', 'Tỉnh Hải Dương', 'Tỉnh'),
('31', 'Thành phố Hải Phòng', 'Thành phố Trung ương'),
('33', 'Tỉnh Hưng Yên', 'Tỉnh'),
('34', 'Tỉnh Thái Bình', 'Tỉnh'),
('35', 'Tỉnh Hà Nam', 'Tỉnh'),
('36', 'Tỉnh Nam Định', 'Tỉnh'),
('37', 'Tỉnh Ninh Bình', 'Tỉnh'),
('38', 'Tỉnh Thanh Hóa', 'Tỉnh'),
('40', 'Tỉnh Nghệ An', 'Tỉnh'),
('42', 'Tỉnh Hà Tĩnh', 'Tỉnh'),
('44', 'Tỉnh Quảng Bình', 'Tỉnh'),
('45', 'Tỉnh Quảng Trị', 'Tỉnh'),
('46', 'Tỉnh Thừa Thiên Huế', 'Tỉnh'),
('48', 'Thành phố Đà Nẵng', 'Thành phố Trung ương'),
('49', 'Tỉnh Quảng Nam', 'Tỉnh'),
('51', 'Tỉnh Quảng Ngãi', 'Tỉnh'),
('52', 'Tỉnh Bình Định', 'Tỉnh'),
('54', 'Tỉnh Phú Yên', 'Tỉnh'),
('56', 'Tỉnh Khánh Hòa', 'Tỉnh'),
('58', 'Tỉnh Ninh Thuận', 'Tỉnh'),
('60', 'Tỉnh Bình Thuận', 'Tỉnh'),
('62', 'Tỉnh Kon Tum', 'Tỉnh'),
('64', 'Tỉnh Gia Lai', 'Tỉnh'),
('66', 'Tỉnh Đắk Lắk', 'Tỉnh'),
('67', 'Tỉnh Đắk Nông', 'Tỉnh'),
('68', 'Tỉnh Lâm Đồng', 'Tỉnh'),
('70', 'Tỉnh Bình Phước', 'Tỉnh'),
('72', 'Tỉnh Tây Ninh', 'Tỉnh'),
('74', 'Tỉnh Bình Dương', 'Tỉnh'),
('75', 'Tỉnh Đồng Nai', 'Tỉnh'),
('77', 'Tỉnh Bà Rịa - Vũng Tàu', 'Tỉnh'),
('79', 'Thành phố Hồ Chí Minh', 'Thành phố Trung ương'),
('80', 'Tỉnh Long An', 'Tỉnh'),
('82', 'Tỉnh Tiền Giang', 'Tỉnh'),
('83', 'Tỉnh Bến Tre', 'Tỉnh'),
('84', 'Tỉnh Trà Vinh', 'Tỉnh'),
('86', 'Tỉnh Vĩnh Long', 'Tỉnh'),
('87', 'Tỉnh Đồng Tháp', 'Tỉnh'),
('89', 'Tỉnh An Giang', 'Tỉnh'),
('91', 'Tỉnh Kiên Giang', 'Tỉnh'),
('92', 'Thành phố Cần Thơ', 'Thành phố Trung ương'),
('93', 'Tỉnh Hậu Giang', 'Tỉnh'),
('94', 'Tỉnh Sóc Trăng', 'Tỉnh'),
('95', 'Tỉnh Bạc Liêu', 'Tỉnh'),
('96', 'Tỉnh Cà Mau', 'Tỉnh');

-- --------------------------------------------------------

--
-- Table structure for table `kt_comment`
--

CREATE TABLE `kt_comment` (
  `id` int(11) NOT NULL,
  `id_comment` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `noi_dung` text COLLATE utf8_unicode_ci NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `kt_comment`
--

INSERT INTO `kt_comment` (`id`, `id_comment`, `id_user`, `noi_dung`, `updated_at`, `created_at`) VALUES
(1, 7, 9, 'nha dep balalalalal\r\n', '2019-02-15 00:00:00', '2019-02-11 00:00:00'),
(2, 5, 8, 'asdgajsdghjasd', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(3, 5, 9, 'asdasdasdasdasdasd', '2019-02-26 00:00:00', '2019-02-27 00:00:00'),
(4, 4, 8, 'hahahahahhaa', NULL, NULL),
(5, 1, 9, 'áiukdhaksjhd', '2019-02-09 18:40:01', '2019-02-09 18:40:01'),
(6, 1, 9, 'ạdjkahsd', '2019-02-09 18:41:04', '2019-02-09 18:41:04'),
(7, 1, 9, 'chắc không mày', '2019-02-09 18:47:57', '2019-02-09 18:47:57'),
(8, 1, 9, 'chắc không đó 3', '2019-02-09 19:08:51', '2019-02-09 19:08:51'),
(9, 2, 9, 'vậy hả', '2019-02-09 19:19:26', '2019-02-09 19:19:26'),
(10, 1, 9, 'tui thấy cái nay đẹp', '2019-02-09 19:31:56', '2019-02-09 19:31:56'),
(11, 14, 8, 'asidgaisdgjashgdasd', '2019-02-11 00:37:20', '2019-02-11 00:37:20'),
(12, 13, 9, 'vay har', '2019-02-12 16:55:36', '2019-02-12 16:55:36'),
(13, 14, 10, 'đẹp', '2019-02-23 00:01:56', '2019-02-23 00:01:56'),
(14, 17, 8, 'hahaha', '2019-02-25 23:31:56', '2019-02-25 23:31:56'),
(15, 18, 13, 'asjdgh', '2019-02-26 07:45:31', '2019-02-26 07:45:31'),
(16, 21, 6, 'nha dep', '2019-04-14 16:03:58', '2019-04-14 16:03:58'),
(17, 21, 7, 'like', '2019-04-14 19:47:27', '2019-04-14 19:47:27'),
(18, 25, 6, 'Ahiji', '2019-08-26 07:46:08', '2019-08-26 07:46:08'),
(19, 26, 11, 'cảm ơn bạn', '2019-08-26 10:59:25', '2019-08-26 10:59:25'),
(20, 26, 7, 'ahihi', '2019-08-26 11:00:15', '2019-08-26 11:00:15');

-- --------------------------------------------------------

--
-- Table structure for table `likeroom`
--

CREATE TABLE `likeroom` (
  `id` int(11) NOT NULL,
  `id_room` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `likeroom`
--

INSERT INTO `likeroom` (`id`, `id_room`, `id_user`, `created_at`, `updated_at`) VALUES
(19, 106, 10, '2019-06-10 20:03:46', '2019-06-10 20:03:46'),
(22, 91, 7, '2019-06-10 22:47:12', '2019-06-10 22:47:12'),
(23, 109, 7, '2019-06-10 22:50:22', '2019-06-10 22:50:22'),
(29, 28, 7, '2019-06-30 13:03:47', '2019-06-30 13:03:47'),
(34, 33, 7, '2019-06-30 13:43:29', '2019-06-30 13:43:29'),
(37, 114, 7, '2019-06-30 13:45:39', '2019-06-30 13:45:39'),
(38, 117, 11, '2019-07-06 11:45:13', '2019-07-06 11:45:13'),
(42, 112, 11, '2019-07-13 15:51:55', '2019-07-13 15:51:55'),
(43, 121, 11, '2019-07-13 15:54:02', '2019-07-13 15:54:02'),
(44, 120, 11, '2019-07-13 15:54:04', '2019-07-13 15:54:04'),
(45, 121, 6, '2019-07-15 18:28:30', '2019-07-15 18:28:30'),
(46, 121, 24, '2019-07-20 12:38:13', '2019-07-20 12:38:13'),
(55, 120, 7, '2019-08-26 11:03:01', '2019-08-26 11:03:01');

-- --------------------------------------------------------

--
-- Table structure for table `loai_hinh`
--

CREATE TABLE `loai_hinh` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `name1` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `loai_hinh`
--

INSERT INTO `loai_hinh` (`id`, `name`, `name1`, `created_at`, `updated_at`) VALUES
(1, 'Trọ Cho Thuê', 'tro-cho-thue', '2019-02-05 00:00:00', '0000-00-00 00:00:00'),
(2, 'Thuê Nhà', 'thue-nha', '2019-02-05 00:00:00', '2019-02-05 00:00:00'),
(5, 'Ở Ghép', 'o-ghep', '2019-02-07 09:15:15', '2019-02-07 09:15:15'),
(6, 'Nhà Nghỉ', 'nha-nghi', '2019-02-07 09:15:15', '2019-02-07 09:15:15');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `id` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_user1` int(11) DEFAULT NULL,
  `id_room` int(11) DEFAULT NULL,
  `id_room1` int(11) DEFAULT NULL,
  `id_room2` int(11) DEFAULT NULL,
  `id_room3` int(11) DEFAULT NULL,
  `id_room4` int(11) DEFAULT NULL,
  `id_room5` int(11) DEFAULT NULL,
  `id_room6` int(11) DEFAULT NULL,
  `id_oder1` int(11) DEFAULT NULL,
  `id_oder2` int(11) DEFAULT NULL,
  `id_oder3` int(11) DEFAULT NULL,
  `id_cmt` int(11) DEFAULT NULL,
  `id_cmt1` int(11) DEFAULT NULL,
  `noi_dung` text COLLATE utf8_unicode_ci,
  `is_view` int(11) DEFAULT '0',
  `is_view1` int(11) DEFAULT '0',
  `del` int(11) DEFAULT '0',
  `del1` int(11) DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`id`, `id_user`, `id_user1`, `id_room`, `id_room1`, `id_room2`, `id_room3`, `id_room4`, `id_room5`, `id_room6`, `id_oder1`, `id_oder2`, `id_oder3`, `id_cmt`, `id_cmt1`, `noi_dung`, `is_view`, `is_view1`, `del`, `del1`, `created_at`, `updated_at`) VALUES
(1, 7, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 1, '2019-08-21 18:17:53', '2019-08-21 18:18:28'),
(2, 7, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 1, 0, 0, '2019-08-21 18:17:53', '2019-08-21 18:19:27'),
(3, 7, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 0, '2019-08-21 18:17:53', '2019-08-21 18:17:53'),
(4, 7, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 0, '2019-08-21 18:17:53', '2019-08-21 18:17:53'),
(5, 23, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 0, '2019-08-21 18:17:53', '2019-08-21 18:17:53'),
(6, 8, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 0, '2019-08-21 18:17:53', '2019-08-21 18:17:53'),
(7, 8, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 0, '2019-08-21 18:17:53', '2019-08-21 18:17:53'),
(8, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 0, '2019-08-21 18:17:53', '2019-08-21 18:17:53'),
(9, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 11, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 0, '2019-08-21 18:17:53', '2019-08-21 18:17:53'),
(10, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 0, '2019-08-21 18:17:53', '2019-08-21 18:17:53'),
(11, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 14, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 0, '2019-08-21 18:17:53', '2019-08-21 18:17:53'),
(12, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 15, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 0, '2019-08-21 18:17:53', '2019-08-21 18:17:53'),
(13, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 16, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 1, '2019-08-21 18:17:54', '2019-08-21 18:18:07'),
(14, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 17, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 1, '2019-08-21 18:17:54', '2019-08-21 18:18:13'),
(15, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 18, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 1, '2019-08-21 18:17:54', '2019-08-21 18:18:15'),
(16, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 19, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 1, '2019-08-21 18:17:54', '2019-08-21 18:18:16'),
(17, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 1, '2019-08-21 18:17:54', '2019-08-21 18:18:17'),
(18, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 21, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 1, '2019-08-21 18:17:54', '2019-08-21 18:18:18'),
(19, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 22, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 1, '2019-08-21 18:17:54', '2019-08-21 18:18:19'),
(20, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 23, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 1, '2019-08-21 18:17:54', '2019-08-21 18:18:20'),
(21, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 24, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 1, '2019-08-21 18:17:54', '2019-08-21 18:18:21'),
(22, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 25, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 1, '2019-08-21 18:17:54', '2019-08-21 18:18:22'),
(23, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 26, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 1, '2019-08-21 18:17:54', '2019-08-21 18:18:23'),
(24, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 29, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 1, '2019-08-21 18:17:54', '2019-08-21 18:18:25'),
(25, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 30, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 1, '2019-08-21 18:17:54', '2019-08-21 18:18:26'),
(26, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 13, NULL, NULL, 'Lâu quá', 0, 0, 0, 0, '2019-08-21 18:23:12', '2019-08-21 18:23:12'),
(27, NULL, 11, NULL, NULL, 128, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, '2019-08-21 19:24:00', '2019-08-21 19:24:00'),
(28, NULL, 11, NULL, NULL, 126, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, '2019-08-21 19:24:21', '2019-08-21 19:24:21'),
(29, NULL, 11, NULL, NULL, 134, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, '2019-08-21 19:32:58', '2019-08-21 19:32:58'),
(30, NULL, 11, NULL, NULL, 129, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, '2019-08-21 19:33:57', '2019-08-21 19:33:57'),
(31, 7, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 0, '2019-08-21 19:36:53', '2019-08-21 19:36:53'),
(32, 7, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 0, '2019-08-21 19:43:20', '2019-08-21 19:43:20'),
(33, 7, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 0, '2019-08-21 19:45:30', '2019-08-21 19:45:30'),
(34, 7, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 0, '2019-08-21 19:45:42', '2019-08-21 19:45:42'),
(35, NULL, 11, NULL, NULL, NULL, NULL, 135, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, '2019-08-22 07:34:04', '2019-08-22 07:34:04'),
(36, 6, 11, 129, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Không còn phòng,,', 0, 0, 0, 0, '2019-08-22 07:37:18', '2019-08-22 07:37:18'),
(37, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 40, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 0, '2019-08-25 23:48:03', '2019-08-25 23:48:03'),
(38, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 36, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 0, '2019-08-26 00:09:45', '2019-08-26 00:09:45'),
(39, NULL, 11, NULL, NULL, NULL, NULL, NULL, NULL, 127, NULL, NULL, NULL, NULL, NULL, '123123', 0, 0, 0, 0, '2019-08-26 00:10:02', '2019-08-26 00:10:02'),
(40, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 41, NULL, NULL, NULL, NULL, NULL, 0, 1, 1, 0, '2019-08-26 07:44:13', '2019-08-26 10:41:15'),
(41, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 41, NULL, NULL, NULL, NULL, 1, 0, 0, 0, '2019-08-26 10:43:27', '2019-08-26 10:43:42'),
(42, 7, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 42, NULL, NULL, NULL, NULL, NULL, 0, 1, 0, 0, '2019-08-26 10:44:42', '2019-08-26 10:45:25'),
(43, 7, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 42, NULL, NULL, NULL, NULL, 0, 1, 0, 0, '2019-08-26 10:45:28', '2019-08-26 10:46:06'),
(44, 7, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 43, NULL, NULL, NULL, NULL, NULL, 1, 1, 0, 0, '2019-08-26 10:49:07', '2019-08-26 10:52:38'),
(45, 7, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 44, NULL, NULL, NULL, NULL, NULL, 1, 1, 0, 0, '2019-08-26 10:51:11', '2019-08-26 10:53:19'),
(46, 7, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 43, NULL, NULL, NULL, NULL, 1, 0, 0, 0, '2019-08-26 10:52:40', '2019-08-26 10:52:52'),
(47, 7, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 44, NULL, NULL, NULL, NULL, 1, 0, 0, 0, '2019-08-26 10:53:21', '2019-08-26 10:53:29'),
(48, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 45, NULL, NULL, NULL, NULL, NULL, 0, 1, 0, 0, '2019-08-26 10:54:45', '2019-08-26 10:55:00'),
(49, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 45, NULL, NULL, NULL, NULL, 0, 0, 0, 0, '2019-08-26 10:55:02', '2019-08-26 10:55:02'),
(50, 6, 11, 134, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Không còn phòng,,', 1, 0, 0, 0, '2019-08-26 14:10:20', '2019-09-01 00:30:24'),
(51, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 46, NULL, NULL, NULL, NULL, NULL, 0, 1, 0, 0, '2019-08-26 15:32:43', '2019-08-26 15:35:03'),
(52, 7, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, NULL, NULL, '1123', 0, 0, 0, 0, '2019-08-27 14:07:05', '2019-08-27 14:07:05'),
(53, 6, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 46, NULL, NULL, 'Đã hết hạn nên tự huỷ', 0, 0, 0, 0, '2019-09-01 00:26:31', '2019-09-01 00:26:31');

-- --------------------------------------------------------

--
-- Table structure for table `oder`
--

CREATE TABLE `oder` (
  `id` int(11) NOT NULL,
  `id_room` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `SumPrice` int(11) DEFAULT NULL,
  `slRoom` int(11) DEFAULT NULL,
  `id_nguoidang` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `noi_dung` text COLLATE utf8_unicode_ci,
  `nguoiviet` int(25) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `oder`
--

INSERT INTO `oder` (`id`, `id_room`, `id_user`, `SumPrice`, `slRoom`, `id_nguoidang`, `date`, `status`, `noi_dung`, `nguoiviet`, `created_at`, `updated_at`) VALUES
(1, 3, 7, 500000, 1, 11, '2019-06-06', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-06-06 17:46:17', '2019-08-21 19:45:42'),
(2, 23, 7, 25000000, 1, 11, '2019-06-30', 2, 'em thích', 11, '2019-06-07 11:20:43', '2019-06-07 11:24:34'),
(3, 24, 7, 25000000, 1, 11, '2019-06-30', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-06-07 11:21:59', '2019-08-21 18:17:53'),
(4, 3, 7, 500000, 1, 11, '2031-12-30', 3, '1123', 9, '2019-06-07 14:26:22', '2019-08-27 14:07:05'),
(5, 114, 7, 500000, 1, 11, '2019-06-30', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-06-15 18:36:23', '2019-08-21 18:17:53'),
(6, 113, 7, 500000, 1, 11, '2019-06-30', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-06-16 07:53:37', '2019-08-21 18:17:53'),
(7, 114, 23, 500000, 1, 11, '2019-07-05', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-04 10:14:10', '2019-08-21 18:17:53'),
(8, 114, 8, 500000, 1, 11, '2019-07-20', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-04 13:30:19', '2019-08-21 18:17:53'),
(9, 86, 8, 500000, 1, 11, '2019-07-19', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-04 13:31:09', '2019-08-21 18:17:53'),
(10, 110, 6, 500000, 1, 11, '2019-07-26', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-04 13:32:42', '2019-08-21 18:17:53'),
(11, 90, 6, 500000, 1, 11, '2019-07-23', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-04 13:36:10', '2019-08-21 18:17:53'),
(12, 91, 6, 500000, 1, 11, '2019-07-31', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-04 13:49:52', '2019-08-21 18:17:53'),
(13, 92, 6, 500000, 1, 11, '2019-08-20', 3, 'Lâu quá', 9, '2019-07-04 13:57:03', '2019-08-21 18:23:12'),
(14, 93, 6, 500000, 1, 11, '2019-07-19', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-04 13:57:48', '2019-08-21 18:17:53'),
(15, 94, 6, 500000, 1, 11, '2019-07-27', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-04 13:58:59', '2019-08-21 18:17:54'),
(16, 95, 6, 500000, 1, 11, '2019-07-31', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-04 14:06:50', '2019-08-21 18:17:54'),
(17, 96, 6, 500000, 1, 11, '2019-07-31', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-04 14:07:29', '2019-08-21 18:17:54'),
(18, 97, 6, 500000, 1, 11, '2019-07-24', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-04 14:11:45', '2019-08-21 18:17:54'),
(19, 86, 6, 500000, 1, 11, '2019-07-31', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-04 14:12:29', '2019-08-21 18:17:54'),
(20, 85, 6, 500000, 1, 11, '2019-07-31', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-04 14:15:21', '2019-08-21 18:17:54'),
(21, 84, 6, 500000, 1, 11, '2019-07-11', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-04 14:16:32', '2019-08-21 18:17:54'),
(22, 83, 6, 500000, 1, 11, '2019-07-26', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-04 14:19:37', '2019-08-21 18:17:54'),
(23, 82, 6, 500000, 1, 11, '2019-07-24', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-04 14:24:12', '2019-08-21 18:17:54'),
(24, 80, 6, 500000, 1, 11, '2019-07-19', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-04 14:24:47', '2019-08-21 18:17:54'),
(25, 78, 6, 500000, 1, 11, '2019-07-25', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-04 14:25:32', '2019-08-21 18:17:54'),
(26, 77, 6, 500000, 1, 11, '2019-07-31', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-04 14:37:02', '2019-08-21 18:17:54'),
(27, 111, 6, 500000, 1, 11, '2019-07-31', 2, NULL, NULL, '2019-07-07 16:12:03', '2019-07-08 21:37:22'),
(28, 22, 6, 25000000, 1, 11, '2154-09-03', 2, NULL, NULL, '2019-07-07 16:53:16', '2019-07-08 21:35:50'),
(29, 23, 6, 25000000, 1, 11, '2019-07-31', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-07 16:56:25', '2019-08-21 18:17:54'),
(30, 122, 6, 4000000, 1, 11, '2019-07-23', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-07-22 19:57:08', '2019-08-21 18:17:54'),
(31, 124, 6, 8000000, 1, 11, '2019-08-31', 2, NULL, NULL, '2019-08-21 11:13:12', '2019-08-21 11:13:12'),
(32, 124, 6, 8000000, 1, 11, '2019-08-31', 1, NULL, NULL, '2019-08-21 11:35:08', '2019-08-21 11:35:08'),
(33, 116, 6, 500000, 1, 11, '2019-08-31', 1, NULL, NULL, '2019-08-21 11:52:26', '2019-08-21 11:52:26'),
(34, 119, 6, 500000, 1, 11, '2019-08-31', 1, NULL, NULL, '2019-08-21 12:21:50', '2019-08-21 12:21:50'),
(35, 118, 6, 500000, 1, 11, '2019-08-31', 1, NULL, NULL, '2019-08-21 12:23:37', '2019-08-21 12:23:37'),
(36, 51, 6, 500000, 1, 11, '2019-08-23', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-08-21 12:25:25', '2019-08-26 00:09:45'),
(37, 52, 6, 500000, 1, 11, '2019-08-30', 4, NULL, NULL, '2019-08-21 12:50:32', '2019-08-21 12:50:59'),
(38, 53, 6, 500000, 1, 11, '2019-08-30', 4, NULL, NULL, '2019-08-21 12:53:17', '2019-08-21 12:53:55'),
(39, 53, 6, 500000, 1, 11, '2019-08-30', 2, NULL, NULL, '2019-08-21 12:55:35', '2019-08-21 14:35:45'),
(40, 54, 6, 50000, 1, 11, '2019-08-22', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-08-21 12:57:09', '2019-08-25 23:48:03'),
(41, 134, 6, 5000000, 1, 11, '2022-08-26', 2, NULL, NULL, '2019-08-26 07:44:13', '2019-08-26 10:43:27'),
(42, 134, 7, 5000000, 1, 11, '2020-01-07', 2, NULL, NULL, '2019-08-26 10:44:42', '2019-08-26 10:45:28'),
(43, 126, 7, 3000000, 1, 11, '2019-08-29', 2, NULL, NULL, '2019-08-26 10:49:07', '2019-08-26 10:52:40'),
(44, 120, 7, 670000000, 1, 11, '2019-08-31', 2, NULL, NULL, '2019-08-26 10:51:11', '2019-08-26 10:53:21'),
(45, 120, 6, 670000000, 1, 11, '2019-08-29', 2, NULL, NULL, '2019-08-26 10:54:45', '2019-08-26 10:55:02'),
(46, 128, 6, 12000000, 2, 11, '2019-08-28', 3, 'Đã hết hạn nên tự huỷ', 0, '2019-08-26 15:32:43', '2019-09-01 00:26:31');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`email`, `token`, `created_at`) VALUES
('dinhcongmanh208@gmail.com', '$2y$10$9KJ7Y9CSNV5xkND7e5ZiBOwmn3j/sffV8xYcNZ4Xie8lddGLylZn2', '2019-08-20 04:24:15'),
('hocnuahocmaiduoithinghi@gmail.com', '$2y$10$zgiQB.izF.jwT9.aq5Az6.RyKJh0hSdmRdZpJRmDHV.nYUa35B4i.', '2019-08-26 07:59:35');

-- --------------------------------------------------------

--
-- Table structure for table `rate`
--

CREATE TABLE `rate` (
  `id` int(11) NOT NULL,
  `id_room` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `rate` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `rate`
--

INSERT INTO `rate` (`id`, `id_room`, `id_user`, `rate`, `created_at`, `updated_at`) VALUES
(1, 117, 6, 1, '2019-05-25 23:01:33', '2019-05-25 23:06:28'),
(3, 11, 6, 5, '2019-05-25 23:17:34', '2019-05-25 23:17:34'),
(4, 117, 7, 4, '2019-05-30 00:00:00', '2019-05-29 00:00:00'),
(5, 134, 6, 5, '2019-08-26 10:43:49', '2019-08-26 10:43:49'),
(6, 126, 7, 5, '2019-08-26 10:52:59', '2019-08-26 10:52:59'),
(7, 120, 7, 5, '2019-08-26 10:53:35', '2019-08-26 10:53:35'),
(8, 120, 6, 4, '2019-08-26 10:55:09', '2019-08-26 10:55:09');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `id_room` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `noi_dung` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `status` int(11) DEFAULT NULL,
  `read_report` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `id_room`, `id_user`, `noi_dung`, `status`, `read_report`, `created_at`, `updated_at`) VALUES
(33, 10, 6, 'Không còn phòng,,', 2, 2, '2019-04-14 13:47:40', '2019-04-14 20:00:15'),
(34, 117, 6, 'Không còn phòng,,', 2, 2, '2019-05-26 09:58:05', '2019-05-29 22:45:12'),
(35, 9, 7, 'Sai Thông Tin,,', 1, 2, '2019-06-07 10:20:56', '2019-06-19 17:32:43'),
(36, 10, 7, 'Không còn phòng,,', 1, 2, '2019-06-07 10:23:08', '2019-06-19 20:27:22'),
(37, 3, 7, 'Sai Thông Tin,,', 1, 2, '2019-06-07 13:42:43', '2019-08-22 07:37:39'),
(38, 129, 6, 'Không còn phòng,,', 1, 2, '2019-08-22 07:37:18', '2019-08-22 07:37:46'),
(39, 134, 6, 'Không còn phòng,,', 1, 2, '2019-08-26 14:10:20', '2019-08-26 14:10:32');

-- --------------------------------------------------------

--
-- Table structure for table `room`
--

CREATE TABLE `room` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `lat` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `lng` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `price` int(255) NOT NULL DEFAULT '0',
  `img` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `area` varchar(11) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tien_nghi` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `info` text COLLATE utf8_unicode_ci,
  `soluong` int(11) NOT NULL,
  `loai_hinh` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `hot` int(11) DEFAULT NULL,
  `view` int(11) NOT NULL DEFAULT '0',
  `updated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `room`
--

INSERT INTO `room` (`id`, `title`, `address`, `lat`, `lng`, `price`, `img`, `area`, `tien_nghi`, `info`, `soluong`, `loai_hinh`, `id_user`, `status`, `hot`, `view`, `updated_at`, `created_at`) VALUES
(3, 'Cho Thuê Nhà Giá Rẻ', '1/1 Trường Chinh, Phường 13, Tân Bình, Hồ Chí Minh, Vietnam', '10.800147', '106.64023889999999', 500000, '1931096765.jpg', '20', 'Có Bếp, An ninh Trật tự, Free Wifi,', 'qưe', 10, 1, 11, 2, 2, 22, '2019-08-27 14:07:19', '2019-01-01 23:23:01'),
(4, 'Cho Thuê nhà ', '16 Lê Lợi, Vĩnh Ninh, Thành phố Huế, Thừa Thiên Huế, Vietnam', '16.462504', '107.58727899999997', 5000000, '1936465079.JPG', '22', 'Có Wifi, Có Bếp, An ninh Trật tự,', 'áđá', 10, 2, 11, 2, 2, 1, '2019-03-13 17:29:18', '2019-02-02 23:25:47'),
(6, 'Cho Thuê Nhà Giá Rẻ', '1/1 Trường Chinh, Phường 13, Tân Bình, Hồ Chí Minh, Vietnam', '10.800147', '106.64023889999999', 500000, '1185545426.jpg', '1', 'Có Bếp, An ninh Trật tự, Có chổ để xe, Free Wifi,', '123123', 10, 1, 11, 2, 1, 50, '2019-08-26 07:49:46', '2019-02-06 11:23:20'),
(7, 'Cho Thuê Nhà Giá Rẻ', '1/1 Trường Chinh, Phường 13, Tân Bình, Hồ Chí Minh, Vietnam', '10.800147', '106.64023889999999', 500000, '1435286494.jpg', '1', 'Có Bếp, An ninh Trật tự, Có chổ để xe, Free Wifi,', '1/1 Trường Chinh, Phường 13, Tân Bình, Hồ Chí Minh, Vietnam1/1 Trường Chinh, Phường 13, Tân Bình, Hồ Chí Minh, Vietnam1/1 Trường Chinh, Phường 13, Tân Bình, Hồ Chí Minh, Vietnam1/1 Trường Chinh, Phường 13, Tân Bình, Hồ Chí Minh, Vietnam', 10, 1, 11, 2, 2, 66, '2019-08-26 10:40:57', '2019-02-06 11:24:13'),
(8, 'Cho Thuê Nhà Giá Rẻ', '36 Phố Dân Lập, Dư Hàng Kênh, Lê Chân, Hải Phòng, Vietnam', '20.8384909', '106.68770540000003', 5000000, '503015394.JPG', '30', 'Có Wifi, Có Bếp,', 'ákdhạksgdkágdjhagsdhjagsdhjgạhsghdhj', 10, 1, 11, 2, 2, 7, '2019-06-06 17:10:35', '2019-02-07 00:07:37'),
(9, 'Bán nhà nguyên căn', '1 Đường Võ Thị Sáu, TT. Dương Đông, Phú Quốc, tỉnh Kiên Giang, Vietnam', '10.2143511', '103.95858799999996', 5000000, '36920620.JPG', '100', 'Có Wifi, Có Bếp, An ninh Trật tự,', 'Ven biển ,.....ádkga jsdgạ hsgdjáhgd hj', 10, 2, 11, 2, 2, 115, '2019-06-08 13:31:27', '2019-02-07 08:39:55'),
(10, 'Trọ cho thuê', 'Cửa Dương, Tp. Phú Quốc, tỉnh Kiên Giang, Vietnam', '10.289879', '103.98401999999999', 2500000, '1654451070.jpg', '28', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác,', 'aksdhaksjdhkáhdkjáh dkjáh jkhád', 10, 1, 11, 2, 2, 304, '2019-06-10 22:41:36', '2019-02-07 08:41:57'),
(11, 'Phòng khách sạn', '5 Đường Nguyễn Đình Chiểu, TT. Dương Đông, Phú Quốc, tỉnh Kiên Giang, Vietnam', '10.2183311', '103.96007320000001', 500000, '1011797965.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 15, 6, 11, 2, 2, 28, '2019-05-26 10:03:11', '2019-02-07 08:44:20'),
(12, 'Cho thuê phòng giá rẻ', '74 Đường Chi Lăng, Bình San, Hà Tiên, tỉnh Kiên Giang, Vietnam', '10.3835871', '104.48568449999993', 500000, '1436895787.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 2, 13, '2019-06-08 13:31:28', '2019-02-07 08:46:34'),
(13, 'Cần người ở ghép', '17 Trần Hưng Đạo, Núi Tô, Tri Tôn, An Giang, Vietnam', '10.3971591', '105.0071901', 500000, '1492918471.jpg', '30', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác,', 'áđâsđá', 40, 5, 11, 2, 2, 115, '2019-05-27 21:17:34', '2019-02-07 08:58:14'),
(14, 'Cho Thuê Nhà Giá Rẻ', 'ĐT952, Tân Châu, An Giang, Vietnam', '10.843045', '105.18446180000001', 25000000, '532856363.jpg', NULL, 'Có Bếp, Có chổ để xe,', NULL, 10, 1, 11, 2, 2, 16, '2019-05-27 21:21:16', '2019-02-07 09:08:13'),
(15, 'Cho Thuê Nhà Giá Rẻ', '123, 1 Tôn Đức Thắng, Phú Tân, An Giang, Vietnam', '10.5768424', '105.35739739999997', 25000000, '309988899.jpg', '20', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 2, 34, '2019-06-08 13:31:23', '2019-02-07 09:08:52'),
(16, 'Cho Thuê Nhà Giá Rẻ', 'Hòa Bình, Chợ Mới, An Giang, Vietnam', '10.3935508', '105.45669620000001', 25000000, '549225266.jpg', '20', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 19, '2019-05-27 21:21:50', '2019-02-07 09:10:20'),
(17, 'Cho Thuê Nhà Giá Rẻ', '373b Đường Nguyễn Sinh Sắc, Tân Phú Đông, Sa Đéc, Đồng Tháp, Vietnam', '10.2899074', '105.75833209999996', 25000000, '1019072046.jpg', '20', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 3, '2019-05-27 21:22:50', '2019-02-07 09:10:47'),
(18, 'Cho Thuê Nhà Giá Rẻ', 'Đường Nguyễn Sinh Sắc, Sa Đéc, Đồng Tháp, Vietnam', '10.2903495', '105.76229439999997', 25000000, '2086423414.jpg', '20', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 1, 7, '2019-06-04 18:22:24', '2019-02-07 09:11:40'),
(19, 'Bán nhà nguyên căn 123', 'ấp Phú Mỹ Tt Cái Tàu Hạ Huyện Châu Thành, Phú Hựu, Châu Thành, Đồng Tháp, Vietnam', '10.2535915', '105.86719540000001', 5000000, '2024235031.jpg', NULL, 'Có chổ để xe,', NULL, 10, 1, 11, 2, 1, 7, '2019-06-19 22:21:31', '2019-02-07 09:12:32'),
(20, 'Cho Thuê Nhà Giá Rẻ', 'Đường Nguyễn Văn Cừ, An Hòa, Ninh Kiều, Cần Thơ, Vietnam', '10.0462988', '105.7678426', 25000000, '1995712799.jpg', '20', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 1, 2, '2019-03-15 09:25:41', '2019-01-23 09:13:06'),
(21, 'Cho Thuê Nhà Giá Rẻ', 'Quốc lộ 91B, Ninh Kiều, Cần Thơ, Vietnam', '10.0246054', '105.76033870000003', 25000000, '2024414749.jpg', '20', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 2, 0, '2019-06-08 13:31:33', '2019-02-07 09:13:25'),
(22, 'Bán Nhà', 'Ba Tháng Hai, Ngã Sáu, Châu Thành, Hậu Giang, Vietnam', '9.9281683', '105.8022277', 25000000, '943440830.jpg', '200', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 2, 3, '2019-07-07 16:53:21', '2019-02-07 09:16:05'),
(23, 'Bán Nhà', 'Ấp Sơn Phú 2A, Tân, Tân Thành, Ngã Bảy, Hậu Giang, Vietnam', '9.8605135', '105.83415450000007', 25000000, '425470421.jpg', '200', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 499, 2, 11, 2, 2, 4, '2019-07-07 16:56:30', '2019-02-07 09:16:34'),
(24, 'Bán Nhà', '23 Đường Trương Công Định, Kiên Bình, Kiên Lương, tỉnh Kiên Giang, Vietnam', '10.2823873', '104.64440250000007', 25000000, '761879226.jpg', '200', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 2, 3, '2019-06-08 13:31:36', '2019-02-07 09:17:28'),
(25, 'Bán Nhà', '91 Nguyễn Văn Linh, Phường 2, Sóc Trăng, Vietnam', '9.6041425', '105.96535360000007', 25000000, '1812151262.jpg', '200', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 2, 1, '2019-06-19 22:22:06', '2019-02-07 09:17:48'),
(26, 'Bán Nhà', '91 Nguyễn Văn Linh, Phường 2, Sóc Trăng, Vietnam', '9.6041425', '105.96535360000007', 25000000, '2070864951.jpg', '200', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 1, 0, '2019-02-15 11:52:30', '2019-02-07 09:18:03'),
(27, 'Cần người ở ghép', '37 Trần Huỳnh, Phường 7, Bạc Liêu, Vietnam', '9.2926422', '105.71714780000002', 200000, '1223477821.jpg', '200', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 5, 11, 2, 1, 0, '2019-02-15 11:52:32', '2019-02-07 09:19:17'),
(28, 'Cho Thuê Nhà Giá Rẻ', 'Phố Ngô Tất Tố, Văn Miếu, Đống Đa, Hà Nội, Vietnam', '21.0279348', '105.83644529999992', 250000, '1235783780.jpg', NULL, 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', NULL, 10, 1, 11, 2, 1, 0, '2019-02-14 22:24:00', '2019-02-07 09:21:29'),
(29, 'Bán nhà nguyên căn', '12 Hàng Lược, Hàng Mã, Hà Nội, Vietnam', '21.0379228', '105.84760269999992', 25000000, '1530382749.jpg', '30', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 1, 1, '2019-04-13 21:10:59', '2019-02-07 09:22:21'),
(30, 'Cho thuê phòng giá rẻ', '713 Lạc Long Quân, Phú Thượng, Tây Hồ, Hà Nội, Vietnam', '21.081065', '105.81706830000007', 500000, '1760452837.jpg', '30', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 15, '2019-06-19 22:16:57', '2019-02-07 09:23:22'),
(31, 'Cho thuê phòng giá rẻ', '382 Hai Bà Trưng, Tiền Châu, Phúc Yên, Vĩnh Phúc, Vietnam', '21.2310571', '105.69711860000007', 500000, '989586900.jpg', '30', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 2, 0, '2019-06-08 13:31:40', '2019-02-07 09:23:47'),
(32, 'Cho thuê phòng giá rẻ', '5 Nguyễn Huệ, P. Nguyễn Trãi, Hà Giang, Vietnam', '22.830455', '104.98149250000006', 500000, '1447736837.jpg', '30', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 2, 2, '2019-06-08 13:31:41', '2019-02-07 09:24:46'),
(33, 'Bán nhà nguyên căn', '300 Đường Lý Tự Trọng, P. Trần Phú, Hà Giang, Vietnam', '22.8312101', '104.99106389999997', 250000000, '1959044051.jpg', '30', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 2, 3, '2019-06-08 13:31:42', '2019-02-07 09:25:37'),
(34, 'Bán nhà nguyên căn', '97 Lý Thường Kiệt, Ngọc Hà, Hà Giang, Vietnam', '22.8383796', '104.99323720000007', 2500000, '1229168219.jpg', '30', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 2, 2, '2019-06-08 13:31:44', '2019-02-07 09:26:35'),
(35, 'Bán nhà nguyên căn', 'Tổ 13, P. Ngọc Xuân, Đường Ngọc Xuân, Ngọc Xuân, Tp. Cao Bằng, Cao Bằng 22000, Vietnam', '22.6741494', '106.25722289999999', 250000000, '1556116785.jpg', '30', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 2, 0, '2019-06-08 13:31:45', '2019-02-07 09:27:54'),
(36, 'Bán nhà nguyên căn', '83 Vườn Cam, P. Hợp giang, Cao Bằng, Vietnam', '22.6683376', '106.25941639999996', 2500000, '1842759224.jpg', '30', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 1, '2019-02-24 18:55:14', '2019-02-07 09:28:53'),
(37, 'Bán nhà nguyên căn', 'Sông Cầu, Tp. Bắc Kạn, Bắc Kạn, Vietnam', '22.1436327', '105.82022340000003', 2500000, '1303026427.jpg', '30', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 0, '2019-02-15 11:53:53', '2019-02-07 09:29:42'),
(38, 'Bán nhà nguyên căn', 'Phạm Văn Đồng, Tuyên Quang, Vietnam', '21.7872292', '105.22005469999999', 2500000, '1925955339.jpg', '30', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 0, '2019-02-15 11:54:14', '2019-02-07 09:30:24'),
(39, 'Bán nhà nguyên căn', '310 Khánh Yên, Phố Mới, TX.Lào Cai, Lào Cai, Vietnam', '22.4916987', '103.97829339999998', 500000, '1535734317.jpg', '30', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 0, '2019-02-15 11:54:18', '2019-02-07 09:31:10'),
(40, 'Trọ cho thuê', 'QL12, Mường Chà, Điện Biên, Vietnam', '21.9008851', '103.13093479999998', 500000, '1734649631.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 0, '2019-02-15 11:54:22', '2019-02-07 09:32:57'),
(41, 'Trọ cho thuê', 'Lai Chau, Vietnam', '22.3686613', '103.31190850000007', 5000000, '314906647.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 0, '2019-02-15 11:54:26', '2019-02-07 09:33:16'),
(42, 'Trọ cho thuê', 'Son La, Vietnam', '21.1022284', '103.72891670000001', 500000, '1170860700.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 0, '2019-02-15 11:54:30', '2019-02-07 09:33:33'),
(43, 'Trọ cho thuê', '311 Hòa Bình, P.Hồng Hà, Thành phố Yên Bái, Yên Bái, Vietnam', '21.70385079999999', '104.87470499999995', 500000, '1598257784.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 0, '2019-02-15 11:54:40', '2019-02-07 09:33:54'),
(44, 'Trọ cho thuê', 'Bản Cai, Sơn A, Văn Chấn District, Yên Bái, Vietnam', '21.64242429999999', '104.50072380000006', 500000, '313120100.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 1, 0, '2019-02-15 11:54:44', '2019-02-07 09:34:07'),
(45, 'Trọ cho thuê', 'ĐT2, Kim Bôi, Hòa Bình, Vietnam', '20.757852', '105.49507590000007', 500000, '2044042414.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 0, '2019-02-15 11:54:48', '2019-02-07 09:36:01'),
(46, 'Trọ cho thuê', 'Cách Mạng Tháng 8, Cam Giá, Thành phố Thái Nguyên, Thái Nguyên 250000, Vietnam', '21.562707', '105.85490200000004', 500000, '2028370776.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 5, 11, 2, 1, 1, '2019-04-18 13:20:47', '2019-02-07 09:36:57'),
(47, 'Trọ cho thuê', '30, Le Loi Street, Vĩnh Trại, Thành phố Lạng Sơn, Lạng Sơn, Vietnam', '21.853234', '106.760309', 500000, '736804926.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 0, '2019-02-15 11:54:56', '2019-02-07 09:37:29'),
(48, 'Trọ cho thuê', 'Yên Thọ, tx. Đông Triều, Quảng Ninh, Vietnam', '21.0600334', '106.62371719999999', 500000, '372267433.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 0, '2019-02-15 11:55:00', '2019-02-07 09:37:52'),
(49, 'Trọ cho thuê', '119 Nguyễn Thị Lưu, Phường Ngô Quyền, Bắc Giang, Vietnam', '21.2801924', '106.19772949999992', 500000, '397329787.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp cô\r\nng nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 1, 0, '2019-02-15 11:55:02', '2019-02-07 09:38:17'),
(50, 'Trọ cho thuê', 'QL2, Thành phố Việt Trì, Phú Thọ, Vietnam', '21.3519502', '105.3570909', 500000, '293505911.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp cô\r\nng nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 5, 11, 2, 1, 0, '2019-02-15 11:55:10', '2019-02-07 09:39:46'),
(51, 'Trọ cho thuê', '377 Lam Sơn, Tích Sơn, Vĩnh Yên, Vĩnh Phúc, Vietnam', '21.3001711', '105.58159799999999', 500000, '2127973489.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp cô\r\nng nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 4, '2019-08-21 12:25:31', '2019-02-07 09:40:34'),
(52, 'Trọ cho thuê', '37 Đường Lý Thái Tổ, P.Ninh Xá, Bắc Ninh, Vietnam', '21.1724455', '106.06295249999994', 500000, '768901764.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp cô\r\nng nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 2, '2019-08-21 12:50:38', '2019-02-07 09:41:16'),
(53, 'Trọ cho thuê', 'Nguyễn Lương Bằng, Thành phố Hải Dương, Hải Dương, Vietnam', '20.93692889999999', '106.30530109999995', 500000, '1023978601.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp cô\r\nng nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 1, 4, '2019-08-21 12:55:40', '2019-02-07 09:42:01'),
(54, 'Trọ cho thuê', '6 Nguyễn Tri Phương, Minh Khai, Hồng Bàng, Hải Phòng, Vietnam', '20.8632582', '106.68079779999994', 50000, '295921979.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp cô\r\nng nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 5, 11, 2, 1, 2, '2019-08-21 12:57:17', '2019-02-07 09:42:22'),
(55, 'Trọ cho thuê', 'Thôn Yên Lịch, Xã Dân Tiến, Huyện Khoái Châu, Dân Tiến, Khoái Châu, Hưng Yên, Vietnam', '20.8436255', '106.00666419999993', 500000, '1543896146.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp cô\r\nng nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 0, '2019-02-15 11:55:37', '2019-02-07 09:42:57'),
(56, 'Trọ cho thuê', '458 Lý Bôn, P. Đề Thám, Thái Bình, 04084, Vietnam', '20.4457376', '106.33692739999992', 500000, '2094810041.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp cô\r\nng nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 0, '2019-02-15 11:55:44', '2019-02-07 09:45:36'),
(57, 'Cho Thuê Nhà Giá Rẻ', '90 Trần Phú, Quang Trung, Phủ Lý, Hà Nam, Vietnam', '20.5467475', '105.91227809999998', 500000, '1275142629.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 0, '2019-02-07 09:46:20', '2019-02-07 09:46:20');
INSERT INTO `room` (`id`, `title`, `address`, `lat`, `lng`, `price`, `img`, `area`, `tien_nghi`, `info`, `soluong`, `loai_hinh`, `id_user`, `status`, `hot`, `view`, `updated_at`, `created_at`) VALUES
(58, 'Cho Thuê Nhà Giá Rẻ', '16 Hai Bà Trưng, Trần Hưng Đạo, TP. Nam Định, Nam Định, Vietnam', '20.4244646', '106.17765400000008', 500000, '1162321689.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 1, 0, '2019-02-07 09:46:43', '2019-02-07 09:46:43'),
(59, 'Cho Thuê Nhà Giá Rẻ', 'Tien Dong Zone, Lê Thái Tổ, Ninh Khánh, Ninh Bình, Vietnam', '20.2744018', '105.95855729999994', 500000, '428206213.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 5, 11, 2, 1, 0, '2019-02-07 09:47:09', '2019-02-07 09:47:09'),
(60, 'Cho Thuê Nhà Giá Rẻ', 'Nguyễn Đức Tịnh, Thành phố Huế, Thừa Thiên Huế, Vietnam', '16.4604478', '107.60360709999998', 500000, '382357427.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 5, 11, 2, 1, 0, '2019-02-07 09:48:05', '2019-02-07 09:48:05'),
(61, 'Cho Thuê Nhà Giá Rẻ', 'Da Nang, Hải Châu, Đà Nẵng, Vietnam', '16.0544068', '108.20216670000002', 500000, '613180347.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 2, '2019-04-29 17:42:52', '2019-02-07 09:53:28'),
(62, 'Cho Thuê Nhà Giá Rẻ', '102, Hùng Vương, Phường An Mỹ, Tam Kỳ, Quảng Nam, Vietnam', '15.5670389', '108.47704620000002', 500000, '204757802.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 0, '2019-02-07 09:54:13', '2019-02-07 09:54:13'),
(63, 'Cho Thuê Nhà Giá Rẻ', 'Nghĩa Chánh Bắc, Quảng Ngãi, Vietnam', '15.1196045', '108.81069019999995', 500000, '314852143.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 0, '2019-02-07 09:56:20', '2019-02-07 09:56:20'),
(64, 'Cho Thuê Nhà Giá Rẻ', '141 Phan Bội Châu, Trần Hưng Đạo, Thành phố Qui Nhơn, Bình Định, Vietnam', '13.7746428', '109.23181950000003', 500000, '1020392821.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 1, 0, '2019-02-07 09:58:00', '2019-02-07 09:58:00'),
(65, 'Cho Thuê Nhà Giá Rẻ', '2A Tran Hung Dao StreetTuy Hoa City, Phường 4, Tuy Hòa, Phú Yên, Vietnam', '13.0880197', '109.31156550000003', 500000, '184255868.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 5, 11, 2, 1, 0, '2019-02-07 09:58:17', '2019-02-07 09:58:17'),
(66, 'Cho Thuê Nhà Giá Rẻ', '1B Trần Hưng Đạo, P. Lộc Thọ, Nha Trang, Khánh Hòa, Lộc Thọ, Thành phố Nha Trang, Khánh Hòa 650000, Vietnam', '12.2485814', '109.19479960000001', 500000, '716003969.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 0, '2019-03-13 12:32:31', '2019-02-07 10:01:07'),
(67, 'Cho Thuê Nhà Giá Rẻ', '136 Hai Muoi Mot Thang Tam Street, Phuoc My Ward, Phan Rang-Thap Cham City, Ninh Thuan Province, Phước Mỹ, Phan Rang-Tháp Chàm, Ninh Thuận, Vietnam', '11.5775102', '108.97927879999997', 500000, '181238337.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 0, '2019-02-07 10:02:44', '2019-02-07 10:02:44'),
(68, 'Cho Thuê Nhà Giá Rẻ', 'Thôn 1, Xã Tân Bình, Thị Xã La Gi, Tân Bình, Hàm Tân, Bình Thuận, Vietnam', '10.7171286', '107.77546499999994', 500000, '33903435.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 1, 0, '2019-02-07 10:03:30', '2019-02-07 10:03:30'),
(69, 'Cho Thuê Nhà Giá Rẻ', '204 Trần Phú, Trường Chinh, Kon Tum, Vietnam', '14.3609153', '108.00939089999997', 500000, '1287618600.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 5, 11, 2, 1, 0, '2019-02-07 10:04:36', '2019-02-07 10:04:36'),
(70, 'Cho Thuê Nhà Giá Rẻ', '28,, Pham Van Dong Street, Hoa Lu Ward, Pleiku City, Gia Lai Province, P. Hoa Lư, Thành phố Pleiku, Gia Lai 600000, Vietnam', '13.9875176', '108.00630309999997', 500000, '559378927.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 0, '2019-02-07 10:05:10', '2019-02-07 10:05:10'),
(71, 'Cho Thuê Nhà Giá Rẻ', '345 Nguyễn Văn Cừ, Tân Lập, Thành phố Buôn Ma Thuột, Đắk Lắk, Vietnam', '12.6842777', '108.07577739999999', 500000, '1479737614.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 0, '2019-02-07 10:05:35', '2019-02-07 10:05:35'),
(72, 'Cho Thuê Nhà Giá Rẻ', 'số 22, Ngô Mây, Phường Nghĩa Thành, Gia Nghĩa, Đăk Nông, Vietnam', '12.0158988', '107.68804290000003', 500000, '614263709.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 1, 0, '2019-02-07 10:05:59', '2019-02-07 10:05:59'),
(73, 'Cho Thuê Nhà Giá Rẻ', 'Phường 9, Thành phố Đà Lạt, Thành phố Đà Lạt Lâm Đồng, Vietnam', '11.9591338', '108.47387690000005', 500000, '1414375223.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 5, 11, 2, 1, 0, '2019-02-07 10:10:19', '2019-02-07 10:10:19'),
(74, 'Cho Thuê Nhà Giá Rẻ', 'Khu Phố Thanh Bình, Phường Tân Bình, Thị Xã Đồng Xoài, Tân Bình, Đồng Xoài, Bình Phước, Vietnam', '11.5190638', '106.88569329999996', 500000, '229648836.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 0, '2019-02-07 10:14:04', '2019-02-07 10:14:04'),
(75, 'Cho Thuê Nhà Giá Rẻ', 'Lô A13.1-5, Đường D3, Khu Công Nghiệp Thành Thành Công, An Hoà, Trảng Bàng, Tây Ninh, Vietnam', '11.0248553', '106.31237450000003', 500000, '1535407885.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 0, '2019-02-07 10:20:15', '2019-02-07 10:20:15'),
(76, 'Cho Thuê Nhà Giá Rẻ', 'Đại lộ Bình Dương, Phú Lợi, Tp. Thủ Dầu Một, Bình Dương, Vietnam', '10.9643653', '106.68753240000001', 500000, '2064289356.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 0, '2019-02-07 10:20:37', '2019-02-07 10:20:37'),
(77, 'Cho Thuê Nhà Giá Rẻ', 'Bùi Văn Hòa, Long Bình, Thành phố Biên Hòa, Đồng Nai, Vietnam', '10.9279192', '106.87752560000001', 500000, '2121814067.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 1, 2, '2019-07-04 14:37:08', '2019-02-07 10:21:28'),
(78, 'Cho Thuê Nhà Giá Rẻ', 'Thùy Vân, Phường 2, Vũng Tàu, Bà Rịa - Vũng Tàu, Vietnam', '10.330879', '107.08891389999997', 500000, '537305594.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 1, 2, '2019-07-04 14:25:36', '2019-02-07 10:27:25'),
(79, 'Cho Thuê Nhà Giá Rẻ', 'Thùy Vân, Phường Thắng Tam, Thành phố Vũng Tầu, Bà Rịa - Vũng Tàu 790000, Vietnam', '10.3396667', '107.09258869999996', 500000, '441933314.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 1, 1, '2019-07-04 14:25:17', '2019-02-07 10:28:27'),
(80, 'Cho Thuê Nhà Giá Rẻ', 'Minh Phụng, phường 2, Quận 11, Hồ Chí Minh, Vietnam', '10.7564747', '106.64351069999998', 500000, '1543917218.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 5, 11, 2, 1, 12, '2019-07-04 14:30:14', '2019-02-07 10:36:28'),
(81, 'Cho Thuê Nhà Giá Rẻ', 'Số 86 Lê Thánh Tôn, Bến Nghé, Quận 1, Hồ Chí Minh 710212, Vietnam', '10.776561', '106.70097199999998', 500000, '1309716985.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 0, '2019-02-07 10:36:58', '2019-02-07 10:36:58'),
(82, 'Cho Thuê Nhà Giá Rẻ', '256 Đường Nguyễn Duy Trinh, Phường Bình Trưng Tây, Quận 2, Hồ Chí Minh, Vietnam', '10.7875219', '106.76550099999997', 500000, '2351130.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 1, '2019-07-04 14:24:12', '2019-02-07 10:37:37'),
(83, 'Cho Thuê Nhà Giá Rẻ', 'Hoàng Sa, Quận 3, Hồ Chí Minh, Vietnam', '10.7868931', '106.67326109999999', 500000, '1418001366.jpg', '40', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 3, '2019-07-04 14:20:29', '2019-02-07 11:11:12'),
(84, 'Cho Thuê Nhà Giá Rẻ', 'phường 6, District 4, Ho Chi Minh City, Vietnam', '10.7607895', '106.6999207', 500000, '708380115.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 1, 3, '2019-07-04 14:19:22', '2019-02-07 11:11:56'),
(85, 'Cho Thuê Nhà Giá Rẻ', '215 Hồng Bàng, Phường 11, Quận 5, Hồ Chí Minh, Vietnam', '10.7552216', '106.6643603', 500000, '353663243.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 5, 11, 2, 1, 3, '2019-07-04 14:15:24', '2019-02-07 11:12:55'),
(86, 'Cho Thuê Nhà Giá Rẻ', 'Đường Hậu Giang, Quận 6, Hồ Chí Minh, Vietnam', '10.7495323', '106.64090750000003', 500000, '1381666621.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 5, '2019-07-04 14:12:32', '2019-02-07 11:13:28'),
(87, 'Cho Thuê Nhà Giá Rẻ', '808 Nguyễn Văn Linh, P, Quận 7, Hồ Chí Minh 700000, Vietnam', '10.7307155', '106.71810479999999', 500000, '1477441622.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 1, '2019-05-25 13:22:01', '2019-02-07 11:14:04'),
(88, 'Cho Thuê Nhà Giá Rẻ', '193/32 Phú Định, Phường 16, Quận 8, Hồ Chí Minh, Vietnam', '10.724973', '106.62902800000006', 500000, '1685749784.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 0, '2019-02-07 11:17:16', '2019-02-07 11:17:16'),
(89, 'Cho Thuê Nhà Giá Rẻ', '754 Nguyễn Xiển, Long Bình, Quận 9, Hồ Chí Minh, Vietnam', '10.8595248', '106.83647270000006', 500000, '1649036189.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 1, 0, '2019-02-07 11:18:00', '2019-02-07 11:18:00'),
(90, 'Cho Thuê Nhà Giá Rẻ', '324 Hoà Hưng, Phường 12, Quận 10, Hồ Chí Minh, Vietnam', '10.7781496', '106.671017', 500000, '964205481.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 5, 11, 2, 1, 3, '2019-07-06 11:43:30', '2019-02-07 11:18:31'),
(91, 'Cho Thuê Nhà Giá Rẻ', '283 Lãnh Binh Thăng, Phường 8, Quận 11, Hồ Chí Minh, Vietnam', '10.763733', '106.64862300000004', 500000, '1201104240.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 2, '2019-07-04 13:56:46', '2019-02-07 11:19:08'),
(92, 'Cho Thuê Nhà Giá Rẻ', '67 Đường Nguyễn Thị Búp, Hiệp Thành, Quận 12, Hồ Chí Minh, Vietnam', '10.8719713', '106.63418590000003', 500000, '917536707.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 3, '2019-07-04 13:57:36', '2019-02-07 11:20:17'),
(93, 'Cho Thuê Nhà Giá Rẻ', 'Bảo Lộc, Lâm Đồng, Vietnam', '11.5731051', '107.8346924', 500000, '2090484974.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 3, '2019-07-04 13:58:51', '2019-02-07 11:22:18'),
(94, 'Cho Thuê Nhà Giá Rẻ', 'Phan Thiet Beach, Phan Thiet, Bình Thuận Province, Vietnam', '10.9322332', '108.13170309999998', 500000, '966555491.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 2, '2019-07-04 14:03:35', '2019-02-07 11:23:21'),
(95, 'Cho Thuê Nhà Giá Rẻ', '779 Bời Lời, Ninh Sơn, Tây Ninh, Vietnam', '11.3353376', '106.11044830000003', 500000, '1744387405.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 4, '2019-07-04 14:07:11', '2019-02-07 11:24:13'),
(96, 'Cho Thuê Nhà Giá Rẻ', 'Cai Suc Bridge, Hamlet 3, Xa Phu Nhuan, Phú Nhuận, Bến Tre, Vietnam', '10.2187704', '106.37423209999997', 500000, '331188379.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 3, '2019-07-07 16:52:42', '2019-02-07 11:24:35'),
(97, 'Cho Thuê Nhà Giá Rẻ', 'Thanh Hóa, Thanh Hoa, Vietnam', '19.806692', '105.78518159999999', 500000, '1402103101.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 1, 93, '2019-07-04 14:12:13', '2019-02-07 11:26:04'),
(98, 'Cho Thuê Nhà Giá Rẻ', '74 Đường Lê Hồng Phong, Hưng Bình, Thành phố Vinh, Nghệ An, Vietnam', '18.6756824', '105.68409010000005', 500000, '1799315382.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 2, 11, 2, 1, 1, '2019-06-15 11:56:25', '2019-02-07 11:29:31'),
(99, 'Cho Thuê Nhà Giá Rẻ', '158 Trần Phú, Hà Tĩnh, Vietnam', '18.346858', '105.8882241', 500000, '52660796.jpg', '50', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 6, 11, 2, 1, 0, '2019-02-15 11:56:48', '2019-02-07 11:30:16'),
(100, 'Cho Thuê Nhà Giá Rẻ', 'Đường Phạm Văn Đồng, Đồng Hới, Quảng Bình, Vietnam', '17.459134', '106.61460880000004', 500000, '685111265.jpg', '50', 'Có Bếp, An ninh Trật tự, Có chổ để xe, Free Wifi,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 18, '2019-07-13 15:42:05', '2019-02-07 11:30:54'),
(101, 'Cho Thuê Nhà Giá Rẻ', 'Hùng Vương, Đông Hà, Quảng Trị, Vietnam', '16.8067537', '107.10447690000001', 500000, '1751127759.jpg', '50', 'Có chổ để xe, Free Wifi,', 'Với phương châm ” Khách Hàng Là Thượng Đế ” đem công nghệ phát triển rộng rãi phục vụ nhu cầu cho mọi người Worldtech luôn tự hào có thể đem lại những sản phẩm chất lượng nhất ,dịch vụ chăm sóc khách hàng chu đáo nhất.Thiết bị được hợp tác sản xuất cùng Singapore,quốc gia có nền công nghiệp công nghệ hàng đầu thế giới.\r\n\r\nNgoài các thiết bị công nghệ thông minh chúng tôi còn cung cấp dịch vụ thi công lắp đặt , tư vấn thiết kế hệ thống nhà thông minh Smart Home miễn phí,lắp đặt nhanh chóng,bảo hành chu đáo thông qua bộ điều khiển trung tâm ngôi nhà và phần mềm điều khiển nhà thông minh Worldtech.\r\n\r\nVới các sản phẩm và dịch vụ tại Worldtech Quý khách có thể sống một cuộc sống tiện nghi an toàn hơn,một cuộc sống viên mãn đầy yêu thương và hạnh phúc !', 10, 1, 11, 2, 1, 0, '2019-07-13 15:41:07', '2019-02-07 11:31:27'),
(102, 'cho thuê nhà', '231 Cộng Hòa, Phường 15, Tân Bình, Hồ Chí Minh, Vietnam', '10.8060638', '106.63619289999997', 500000, '1711542238.jpg', '22', 'Có chổ để xe, Free Wifi,', 'Laravel\'s database query builder provides a convenient, fluent interface to creating and running database queries. It can be used to perform most database operations in your application and works on all supported database systems.\r\n\r\nThe Laravel query builder uses PDO parameter binding to protect your application against SQL injection attacks. There is no need to clean strings being passed as bindings.', 10, 1, 11, 2, 1, 8, '2019-07-13 15:45:07', '2019-02-07 16:33:05'),
(103, 'cho thuê nhà', '78 Đường Hoàng Hoa Thám, Phường 12, Tân Bình, Hồ Chí Minh, Vietnam', '10.7989404', '106.64744619999999', 500000, '1551593709.jpg', '22', 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe, Free Wifi,', 'Laravel\'s database query builder provides a convenient, fluent interface to creating and running database queries. It can be used to perform most database operations in your application and works on all supported database systems.\r\n\r\nThe Laravel query builder uses PDO parameter binding to protect your application against SQL injection attacks. There is no need to clean strings being passed as bindings.', 10, 1, 11, 2, 1, 19, '2019-07-13 15:40:16', '2019-02-07 16:33:32'),
(104, 'cho thuê nhà', '142/18 Cộng Hòa, Phường 4, Tân Bình, Hồ Chí Minh, Vietnam', '10.8039973', '106.65621020000003', 500000, '1958175802.jpg', '22', 'Có Wifi, Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Laravel\'s database query builder provides a convenient, fluent interface to creating and running database queries. It can be used to perform most database operations in your application and works on all supported database systems.\r\n\r\nThe Laravel query builder uses PDO parameter binding to protect your application against SQL injection attacks. There is no need to clean strings being passed as bindings.', 10, 1, 11, 2, 1, 2, '2019-06-09 11:00:24', '2019-02-07 16:33:58');
INSERT INTO `room` (`id`, `title`, `address`, `lat`, `lng`, `price`, `img`, `area`, `tien_nghi`, `info`, `soluong`, `loai_hinh`, `id_user`, `status`, `hot`, `view`, `updated_at`, `created_at`) VALUES
(105, 'Geolocation', '15 Nguyễn Cư Trinh, Phường Nguyễn Cư Trinh, Quận 1, Hồ Chí Minh, Vietnam', '10.764044', '106.68820400000004', 500000, '2092324049.jpg', '30', 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe, Free Wifi,', 'táhdgákđáhgsfdhfgsdfgkáhdkfhákjdfhshdfkshadkfhskdfhkshdfksdhfkshdfkhsdkfhksh', 10, 1, 11, 3, 1, 0, '2019-08-20 11:11:53', '2019-02-08 23:35:15'),
(106, 'Cho Thuê Nhà Giá Rẻ', 'Thủ Đức, Ho Chi Minh City, Vietnam', '10.8494094', '106.75370550000002', 500000, '528824871.jpg', '1', 'Có Bếp, An ninh Trật tự, Giờ tự do, Có chổ để xe, Free Wifi,', 'asdasdasdasdasd', 10, 1, 11, 2, 1, 44, '2019-07-13 10:36:12', '2019-02-10 14:53:34'),
(107, 'Bán nhà nguyên căn 123123', '1 Nguyễn Văn Lượng, Phường 6, Gò Vấp, Hồ Chí Minh, Vietnam', '10.838841', '106.68031489999998', 5000000, '159412756.jpg', NULL, 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe, Free Wifi,', 'Nhaf cos 5 nag tien', 10, 1, 11, 2, 1, 1, '2019-07-13 15:39:09', '2019-01-05 15:38:37'),
(108, 'Cho Thuê Nhà Giá Rẻ', 'Đường Nguyễn Văn Quá, Tân Thới Hiệp, Quận 12, Hồ Chí Minh, Vietnam', '10.8541755', '106.63847399999997', 500000, '1886448604.jpg', '50', 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe, Free Wifi,', 'The orderBy method allows you to sort the result of the query by a given column. The first argument to the orderBy method should be the column you wish to sort by, while the second argument controls the direction of the sort and may be either asc or desc:', 20, 1, 11, 2, 1, 1, '2019-07-13 10:22:50', '2019-02-15 13:14:44'),
(109, 'Nhà cho thuê', 'quầy 4 Tây Sơn, Trung Liệt, Đống Đa, Hà Nội, Vietnam', '21.009566', '105.82448', 500000, '860581518.jpg', '50', 'An ninh Trật tự, Có chổ để xe,', 'gần trường đại học,....', 20, 1, 11, 2, 1, 3, '2019-07-13 10:21:23', '2019-02-24 16:15:39'),
(110, 'Using MySQL and PHP with Maps', 'Tân Kỳ Tân Quý, Bình Tân, Hồ Chí Minh, Vietnam', '10.7949075', '106.61063220000005', 500000, '2125233759.jpg', '34', 'Có gác, Có chổ để xe, Free Wifi,', 'qưẻtyuioplkjhgfdsãzcvbnm', 18, 1, 11, 2, 1, 3, '2019-07-13 10:20:38', '2019-02-24 16:23:17'),
(111, 'cho thuê nhà giá sinh viên', 'Bình Long, Hồ Chí Minh, Vietnam', '10.7935977', '106.6152353', 500000, '131204905.jpg', '20', 'Có Bếp,', 'gần nghĩa địa ,...', 10, 1, 11, 2, 1, 27, '2019-07-13 10:29:03', '2019-02-24 18:16:22'),
(112, 'Cho Thuê căn hộ giá rẻ', '81 Cộng Hòa, Phường 4, Tân Bình, Hồ Chí Minh, Vietnam', '10.800938', '106.65535190000003', 500000, '1537090476.jpg', '50', 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe, Free Wifi,', 'Gần vinmart  cộng hoà', 10, 1, 11, 2, 1, 5, '2019-07-13 10:19:37', '2019-03-07 20:05:29'),
(113, 'Bán nhà nguyên căn', '624 Âu Cơ, Phường 10, Tân Bình, Hồ Chí Minh, Vietnam', '10.7840659', '106.64260480000007', 500000, '927197324.jpg', '6000', 'An ninh Trật tự, Có gác, Có chổ để xe, Free Wifi,', 'nha dep', 10, 1, 11, 2, 1, 61, '2019-07-13 10:19:09', '2019-03-11 16:19:15'),
(114, 'cho thue nha gia re', '60 Đường Hoàng Hoa Thám, Phường 12, Tân Bình, Hồ Chí Minh, Vietnam', '10.8109301', '106.62602689999994', 500000, '2090392695.jpg', '47', 'An ninh Trật tự, Có chổ để xe, Free Wifi,', 'gan cong vien  gan truong hoc ,....', 10, 1, 11, 2, 1, 21, '2019-08-21 07:28:51', '2019-03-20 15:58:47'),
(115, 'Giáp Thanh Quốc', '22 Xô Viết Nghệ Tĩnh, Phường 19, Bình Thạnh, Hồ Chí Minh, Vietnam', '10.7929673', '106.70788800000003', 500000, '1363190276.jpg', '15', 'Có Bếp, Có chổ để xe,', 'Facebook\r\n\r\nHọc Lập Trình Web (Freetuts.net)\r\n\r\nGiap\r\nTrang chủ\r\nTạo\r\nLời mời kết bạn\r\nTin nhắn\r\nThông báo\r\nChuyển tài khoản\r\nCài đặt tài khoản\r\nHọc Lập Trình Web (Freetuts.net)\r\nNhóm kín\r\nGiới thiệu\r\nThảo luận\r\nCuộc trò chuyện\r\nCông bố\r\nThành viên\r\nSự kiện\r\nVideo\r\nẢnh\r\nFile\r\nTìm kiếm trong nhóm này\r\nTìm kiếm trong nhóm này\r\nLối tắt\r\n\r\nShare Key & Giúp Kích Hoạt Bản Quyền Windows_Office Tất Cả Các Phiên Bản\r\n20+\r\n\r\nHọc Lập Trình Web (Freetuts.net)\r\n\r\nVHU - Công Nghệ Thông Tin (K-2015)\r\n1\r\n\r\nKteam - Lập Trình C/C++, C#, SQL, Unity3D, Java, Android, PHP, ASP.NET\r\n20+\r\n\r\nVõ Lâm 2 - Private\r\n11\r\nXem thêm\r\n\r\ncover photo, Không có mô tả ảnh.\r\nĐã tham gia\r\nThông báo\r\nChia sẻ\r\nsettingsKhác\r\nMỜI THÀNH VIÊN\r\nNhập tên hoặc địa chỉ email...\r\nnote\r\n49.664 thành viên\r\nTHÀNH VIÊN\r\n\r\n\r\n\r\n\r\n\r\n\r\nMÔ TẢ\r\nMÔ TẢ\r\nGroup trao đổi kiến thức lập trình web, chia sẻ các bài viết về ... Xem thêm\r\nLOẠI NHÓM\r\nLOẠI NHÓM\r\nTổng quát\r\nTẠO NHÓM MỚI\r\nVới nhóm, bạn có thể chia sẻ với bạn bè, gia đình và thành viên trong đội ngũ của mình dễ dàng hơn bao giờ hết.\r\nTạo nhóm\r\nẢNH GẦN ĐÂY CỦA NHÓMXem tất cả\r\nẢnh của Việt Huy.\r\nẢnh của Phạm Nga.\r\nẢnh của Bùi Trí Tâm.\r\nNhóm được gợi ý\r\nXem tất cả\r\nẢnh của Hà Trần.\r\nMISA FRESHER\r\n220 thành viên\r\nplusTham gia nhóm\r\nẢnh của Mai Ánh Hồng.\r\nK59PM - ĐHXD\r\n124 thành viên\r\nplusTham gia nhóm\r\nẢnh của Duy Hưng.\r\nLớp J1708A --FPT Jetking\r\n35 thành viên\r\nplusTham gia nhóm\r\nTiếng Việt · English (US) · 中文(台灣) · Español · Português (Brasil)\r\nQuyền riêng tư · Điều khoản · Quảng cáo · Lựa chọn quảng cáo · Cookie · \r\nXem thêm\r\nFacebook © 2019\r\n \r\nViết bàiThêm ảnh/videoVideo trực tiếp\r\nKhác\r\n\r\nBạn viết gì đi...\r\nẢnh/Video\r\n\r\nXem chung\r\nGắn thẻ bạn bè\r\nBảng tin\r\nNỔI BẬT\r\n\r\nSơn Nguyễn\r\n1 giờ\r\nCác bạn cho mình hỏi gửi dữ liệu kết nối api bằng phương thức POST theo array, lấy dữ liệu api trả về, thì đoạn code như thế nào, mình cũng đã tìm kiếm trên mạng rồi, nhưng ko được, mình cảm ơn.\r\n77\r\n5 bình luận\r\nThích\r\nBình luận\r\nBình luận\r\nNguyễn Khoa\r\nNguyễn Khoa Xài ajax gửi array trong body\r\nẨn hoặc báo cáo bình luận này\r\nThích\r\n · Trả lời · 1 giờ\r\nSơn Nguyễn\r\nSơn Nguyễn Mình làm được rồi bạn, hi, cảm ơn bạn\r\nẨn hoặc báo cáo bình luận này\r\nThích\r\n · Trả lời · 1 giờ\r\nThiện Nhân\r\nThiện Nhân Api dễ k nhỉ? \r\nĐang tính tìm tòi . \r\nCho mk hỏi cái restAPI là về API pk bro?\r\nẨn hoặc báo cáo bình luận này\r\nThích\r\n · Trả lời · 1 giờ\r\nVăn Vinh\r\nVăn Vinh gửi bằng ajax ý b...\r\nẨn hoặc báo cáo bình luận này\r\nThích\r\n · Trả lời · 57 phút\r\nHoàng Võ\r\nHoàng Võ value =\"nameParam[]\"\r\nẨn hoặc báo cáo bình luận này\r\nThích\r\n · Trả lời · Xem bản dịch · 29 phút\r\nGiap Thanh Quoc\r\nViết bình luận...\r\n\r\nBÀI VIẾT HÀNG ĐẦU\r\n\r\nViệt Huy\r\nChuyên gia kể chuyện qua hình ảnh · 4 giờ\r\nBên mình đang dư 5 suất miễn phí khóa đào tạo lập trình website với html, css, php, wordpress, dành cho người mới & người chưa biết gì\r\nMục tiêu: kiến thức cơ bản về website & tự làm được 1 cái website cơ bản.\r\nBạn nào có hứng thú & đam mê muốn học thì inbox trực tiếp fb mình nhé\r\n=========================\r\nSố điện thoại liên hệ: 0948.769.559 (Huy)...\r\nXem thêm\r\nKhông có mô tả ảnh.\r\n131131\r\n23 bình luận\r\nThích\r\nBình luận\r\nBình luận\r\nXem thêm 13 bình luận khác\r\nPhan Minh Tiến\r\nPhan Minh Tiến em còn vướng css về các phần, cho em xin với ạ\r\nẨn hoặc báo cáo bình luận này\r\nThích\r\n · Trả lời · 34 phút\r\nDương Văn Đạt\r\nDương Văn Đạt + cho mình dki với nha\r\nẨn hoặc báo cáo bình luận này\r\nThích', 10, 1, 11, 2, 1, 0, '2019-07-13 10:28:02', '2019-04-14 13:55:54'),
(116, 'Cho Thuê Nhà Giá Rẻ', '23 Lê Thánh Tông, Thắng Lợi, Thành phố Buôn Ma Thuột, Đắk Lắk, Vietnam', '12.6833315', '108.04692539999996', 500000, '2008634123.png', '20', 'Có chổ để xe,', 'jQuery là một thư viện được xây dựng từ Javascript nhằm giúp lập trình viên xây dựng những chức năng có sử dụng Javascript trở nên dễ dàng hơn. jQuery được tích hợp nhiều module khác nhau từ module hiệu ứng cho đến module truy vấn selector. jQuery được sử dụng đến 99% trên tổng số website trên thế giới (trừ những website sử dụng JS Framework).', 10, 1, 11, 2, 2, 6, '2019-08-21 12:25:14', '2019-04-15 08:25:49'),
(117, 'Cho thuê nhà', '669 Điện Biên Phủ, Phường 1, Quận 3, Hồ Chí Minh, Vietnam', '10.7680812', '106.67493349999995', 500000, '1113694355.jpg', '200', 'Có Bếp, Có chổ để xe,', 'gần trường đại học', 10, 1, 11, 2, 1, 48, '2019-08-22 07:39:14', '2019-05-25 21:53:39'),
(118, 'Cho thuê văn phòng To', '215 Nam Kỳ Khởi Nghĩa, Phường 7, Quận 3, Hồ Chí Minh, Vietnam', '10.7879597', '106.68545840000002', 500000, '895054569.jpg', '60', 'Có Bếp, Có chổ để xe,', 'Facebook\r\n\r\nHọc Lập Trình Web (Freetuts.net)\r\n\r\nGiap\r\nTrang chủ\r\nTạo\r\nLời mời kết bạn\r\nTin nhắn\r\nThông báo\r\nChuyển tài khoản\r\nCài đặt tài khoản\r\nHọc Lập Trình Web (Freetuts.net)\r\nNhóm kín\r\nGiới thiệu\r\nThảo luận\r\nCuộc trò chuyện\r\nCông bố\r\nThành viên\r\nSự kiện\r\nVideo\r\nẢnh\r\nFile\r\nTìm kiếm trong nhóm này\r\nTìm kiếm trong nhóm này\r\nLối tắt\r\n\r\nShare Key & Giúp Kích Hoạt Bản Quyền Windows_Office Tất Cả Các Phiên Bản\r\n20+\r\n\r\nHọc Lập Trình Web (Freetuts.net)\r\n\r\nVHU - Công Nghệ Thông Tin (K-2015)\r\n1\r\n\r\nKteam - Lập Trình C/C++, C#, SQL, Unity3D, Java, Android, PHP, ASP.NET\r\n20+\r\n\r\nVõ Lâm 2 - Private\r\n11\r\nXem thêm\r\n\r\ncover photo, Không có mô tả ảnh.\r\nĐã tham gia\r\nThông báo\r\nChia sẻ\r\nsettingsKhác\r\nMỜI THÀNH VIÊN\r\nNhập tên hoặc địa chỉ email...\r\nnote\r\n49.664 thành viên\r\nTHÀNH VIÊN\r\n\r\n\r\n\r\n\r\n\r\n\r\nMÔ TẢ\r\nMÔ TẢ\r\nGroup trao đổi kiến thức lập trình web, chia sẻ các bài viết về ... Xem thêm\r\nLOẠI NHÓM\r\nLOẠI NHÓM\r\nTổng quát\r\nTẠO NHÓM MỚI\r\nVới nhóm, bạn có thể chia sẻ với bạn bè, gia đình và thành viên trong đội ngũ của mình dễ dàng hơn bao giờ hết.\r\nTạo nhóm\r\nẢNH GẦN ĐÂY CỦA NHÓMXem tất cả\r\nẢnh của Việt Huy.\r\nẢnh của Phạm Nga.\r\nẢnh của Bùi Trí Tâm.\r\nNhóm được gợi ý\r\nXem tất cả\r\nẢnh của Hà Trần.\r\nMISA FRESHER\r\n220 thành viên\r\nplusTham gia nhóm\r\nẢnh của Mai Ánh Hồng.\r\nK59PM - ĐHXD\r\n124 thành viên\r\nplusTham gia nhóm\r\nẢnh của Duy Hưng.\r\nLớp J1708A --FPT Jetking\r\n35 thành viên\r\nplusTham gia nhóm\r\nTiếng Việt · English (US) · 中文(台灣) · Español · Português (Brasil)\r\nQuyền riêng tư · Điều khoản · Quảng cáo · Lựa chọn quảng cáo · Cookie · \r\nXem thêm\r\nFacebook © 2019\r\n \r\nViết bàiThêm ảnh/videoVideo trực tiếp\r\nKhác\r\n\r\nBạn viết gì đi...\r\nẢnh/Video\r\n\r\nXem chung\r\nGắn thẻ bạn bè\r\nBảng tin\r\nNỔI BẬT\r\n\r\nSơn Nguyễn\r\n1 giờ\r\nCác bạn cho mình hỏi gửi dữ liệu kết nối api bằng phương thức POST theo array, lấy dữ liệu api trả về, thì đoạn code như thế nào, mình cũng đã tìm kiếm trên mạng rồi, nhưng ko được, mình cảm ơn.\r\n77\r\n5 bình luận\r\nThích\r\nBình luận\r\nBình luận\r\nNguyễn Khoa\r\nNguyễn Khoa Xài ajax gửi array trong body\r\nẨn hoặc báo cáo bình luận này\r\nThích\r\n · Trả lời · 1 giờ\r\nSơn Nguyễn\r\nSơn Nguyễn Mình làm được rồi bạn, hi, cảm ơn bạn\r\nẨn hoặc báo cáo bình luận này\r\nThích\r\n · Trả lời · 1 giờ\r\nThiện Nhân\r\nThiện Nhân Api dễ k nhỉ? \r\nĐang tính tìm tòi . \r\nCho mk hỏi cái restAPI là về API pk bro?\r\nẨn hoặc báo cáo bình luận này\r\nThích\r\n · Trả lời · 1 giờ\r\nVăn Vinh\r\nVăn Vinh gửi bằng ajax ý b...\r\nẨn hoặc báo cáo bình luận này\r\nThích\r\n · Trả lời · 57 phút\r\nHoàng Võ\r\nHoàng Võ value =\"nameParam[]\"\r\nẨn hoặc báo cáo bình luận này\r\nThích\r\n · Trả lời · Xem bản dịch · 29 phút\r\nGiap Thanh Quoc\r\nViết bình luận...\r\n\r\nBÀI VIẾT HÀNG ĐẦU\r\n\r\nViệt Huy\r\nChuyên gia kể chuyện qua hình ảnh · 4 giờ\r\nBên mình đang dư 5 suất miễn phí khóa đào tạo lập trình website với html, css, php, wordpress, dành cho', 10, 1, 11, 2, 2, 4, '2019-08-21 12:23:54', '2019-06-06 16:56:19'),
(119, 'cho thuê hồ', 'Hanoi, Hoàn Kiếm, Hanoi, Vietnam', '21.0277644', '105.83415979999995', 500000, '249250825.jpg', '60', 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Free Wifi,', 'gần hồ hoàn kiếm', 99, 1, 11, 2, 1, 9, '2019-08-21 12:53:06', '2019-06-07 14:06:25'),
(120, 'Cho thuê truong', '613 Âu Cơ, Phú Trung, Tân Bình, Hồ Chí Minh, Vietnam', '10.784277', '106.64137729999993', 670000000, '1293296961.jpg', '6000', 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe, Free Wifi,', 'cho sinh viên', 253, 1, 11, 2, 1, 31, '2019-08-26 15:31:32', '2019-07-04 10:21:10'),
(121, 'Cho thuê trọ', '123 Lê Thị Riêng, Phường Phạm Ngũ Lão, Quận 1, Hồ Chí Minh, Vietnam', '10.770747', '106.69004659999996', 3000000, '209488274.jpg', '50', 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe, Free Wifi,', 'Gần công viên lê văn tám gần trường đại học avc gần nhà hát hoà bình,...', 10, 1, 11, 2, 1, 0, '2019-07-13 00:01:54', '2019-07-12 20:35:48'),
(122, 'Cho thuê nhà', '123 Trường Chinh, Phương Liệt, Hai Bà Trưng, Hà Nội, Vietnam', '20.9976502', '105.84145319999993', 4000000, '643741380.jpg', '50', 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe, Free Wifi,', 'Gần bệnh viện bạch mai', 10, 1, 11, 2, 1, 2, '2019-07-22 19:57:16', '2019-07-13 15:56:44'),
(123, 'Ở ghép', '12 Hai Bà Trưng, Tràng Tiền, Hoàn Kiếm, Hoàn Kiếm Hà Nội, Vietnam', '21.0240162', '105.85434550000002', 500000, '1507588305.jpg', '50', 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe, Free Wifi,', 'Gần bảo tàn phụ nữ việt nam', 10, 5, 11, 2, 1, 0, '2019-07-31 15:32:44', '2019-07-13 18:30:12'),
(124, 'Cho thuê nhà', '9 Trịnh Hoài Đức, Cát Linh, Đống Đa, Hà Nội, Vietnam', '21.02952699999999', '105.83219899999995', 8000000, '1472175966.jpg', '50', 'Có gác, Giờ tự do,', 'gần trường đại học y tế hà nội', 98, 6, 11, 2, 1, 5, '2019-08-21 11:35:15', '2019-07-13 18:39:55'),
(125, 'Cho thuê nhà', '418 Đường La Thành, Chợ Dừa, Ba Đình, Hà Nội, Vietnam', '21.0240174', '105.82287940000003', 8000000, '2101680223.jpg', '50', 'Có gác, Giờ tự do,', 'gần trường đại học y tế hà nội', 10, 6, 11, 5, 1, 0, '2019-08-21 10:51:40', '2019-07-13 18:41:43'),
(126, 'Cho thuê nhà', '200 Ni Sư Huỳnh Liên, Phường 10, Tân Bình, Hồ Chí Minh, Vietnam', '10.7862763', '106.64537760000007', 3000000, '565221097.jpg', '50', 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe, Free Wifi,', 'Gần chùa gần trường học văn hiến có view đẹp', 9, 2, 11, 2, 1, 6, '2019-08-26 10:53:24', '2019-08-21 13:45:24'),
(127, 'Cho thuê văn phòng', '52 Thoại Ngọc Hầu, Hoà Thanh, Tân Phú, Hồ Chí Minh, Vietnam', '10.7839164', '106.63868619999994', 6000000, '1835644413.jpg', '40', 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe, Free Wifi,', 'Nhà to sạch đẹp', 10, 2, 11, 5, 1, 0, '2019-08-26 00:10:02', '2019-08-21 13:47:42'),
(128, 'Cho thuê văn phòng', '52 Thoại Ngọc Hầu, Hoà Thanh, Tân Phú, Hồ Chí Minh, Vietnam', '10.7839164', '106.63868619999994', 6000000, '807621933.jpg', '40', 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe, Free Wifi,', 'Nhà to sạch đẹp', 8, 2, 11, 2, 1, 2, '2019-08-26 15:32:49', '2019-08-21 13:48:20'),
(129, 'Cho thuê nhà', 'Thoại Ngọc Hầu, Hoà Thạnh, Tân Phú, Hồ Chí Minh, Vietnam', '10.7824072', '106.63675890000002', 8000000, '1557974264.jpg', '30', 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe,', 'Gần trường học', 10, 2, 11, 2, 1, 2, '2019-08-22 07:37:18', '2019-08-21 13:49:22'),
(130, 'Cho thuê nhà', '52 Thoại Ngọc Hầu, Hoà Thanh, Tân Phú, Hồ Chí Minh, Vietnam', '10.7839164', '106.63868619999994', 500000, '1144988867.jpg', '50', 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do,', 'Gần khu đô thị', 10, 2, 11, 1, 1, 0, '2019-08-21 13:50:24', '2019-08-21 13:50:24'),
(131, 'Cho thuê nhà', '52 Thoại Ngọc Hầu, Hoà Thanh, Tân Phú, Hồ Chí Minh, Vietnam', '10.7839164', '106.63868619999994', 500000, '490396336.jpg', '50', 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do,', 'Gần khu đô thị', 10, 2, 11, 3, 1, 0, '2019-08-21 14:09:53', '2019-08-21 13:50:35'),
(132, 'Cho thuê nhà', '600 Âu Cơ, Phường 13, Tân Phú, Hồ Chí Minh, Vietnam', '10.7894317', '106.64040599999998', 500000, '1907576374.jpg', '50', 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do,', 'Gần khu đô thị', 0, 2, 11, 2, 1, 2, '2019-08-26 10:44:27', '2019-08-21 13:52:44'),
(133, 'Cho thuê nhà', '600 Âu Cơ, Phú Trung, Tân Bình, Hồ Chí Minh, Vietnam', '10.7820835', '106.64301639999996', 500000, '697149952.jpg', '50', 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do,', 'Gần khu đô thị', 10, 2, 11, 5, 1, 0, '2019-08-21 14:05:43', '2019-08-21 13:53:34'),
(134, 'Cho thuê sảnh', '615A Âu Cơ, Phường 10, Tân Bình, Hồ Chí Minh, Vietnam', '10.785263', '106.64143839999997', 5000000, '550264696.jpg', '97', 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe, Free Wifi,', 'Gần công viên , gần trường , đường thoáng', 8, 2, 11, 2, 1, 17, '2019-09-01 00:30:25', '2019-08-21 13:56:39'),
(135, 'Cho thuê sảnh', '615A Âu Cơ, Phường 10, Tân Bình, Hồ Chí Minh, Vietnam', '10.785263', '106.64143839999997', 5000000, 'no.png', '97', 'Có Bếp, An ninh Trật tự, Có gác, Giờ tự do, Có chổ để xe, Free Wifi,', 'Gần công viên , gần trường , đường thoáng', 10, 2, 11, 4, 1, 0, '2019-08-22 07:34:04', '2019-08-21 13:59:00');

-- --------------------------------------------------------

--
-- Table structure for table `setdecentralization`
--

CREATE TABLE `setdecentralization` (
  `id` int(11) NOT NULL,
  `stt` int(11) DEFAULT NULL,
  `read_post` int(11) DEFAULT '1',
  `post_status` int(11) DEFAULT '1',
  `unPost` int(11) DEFAULT '1',
  `RP_read` int(11) DEFAULT '1',
  `RP_status` int(11) DEFAULT '1',
  `read_account_user` int(11) DEFAULT '1',
  `update_user` int(11) DEFAULT '1',
  `block_account_user` int(11) DEFAULT '1',
  `unBlock_account` int(11) DEFAULT '1',
  `AddAccount` int(11) DEFAULT '1',
  `block_account` int(11) DEFAULT '1',
  `decentralization` int(11) DEFAULT '1',
  `add_tien_nghi` int(11) DEFAULT '1',
  `del_tien_nghi` int(11) DEFAULT '1',
  `change_tien_nghi` int(11) DEFAULT '1',
  `add_cv` int(11) DEFAULT '1',
  `del_cv` int(11) NOT NULL DEFAULT '1',
  `change_cv` int(11) NOT NULL DEFAULT '1',
  `del_img` int(11) NOT NULL DEFAULT '1',
  `thongke` int(11) DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `setdecentralization`
--

INSERT INTO `setdecentralization` (`id`, `stt`, `read_post`, `post_status`, `unPost`, `RP_read`, `RP_status`, `read_account_user`, `update_user`, `block_account_user`, `unBlock_account`, `AddAccount`, `block_account`, `decentralization`, `add_tien_nghi`, `del_tien_nghi`, `change_tien_nghi`, `add_cv`, `del_cv`, `change_cv`, `del_img`, `thongke`, `created_at`, `updated_at`) VALUES
(1, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, NULL, '2019-08-21 10:47:30'),
(2, NULL, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, 1, 1, 1, 1, 1, NULL, '2019-05-30 15:05:35'),
(3, NULL, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, 1, 1, 1, 1, 1, '2019-05-30 14:15:29', '2019-05-30 14:45:21'),
(4, NULL, 1, 1, 1, 1, 1, 0, 0, 0, 1, 1, 1, 1, 1, 0, 1, 1, 1, 1, 1, 1, '2019-05-30 14:47:54', '2019-05-30 15:05:27'),
(5, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 1, 1, 1, 1, 1, 1, '2019-05-30 14:12:58', '2019-05-30 14:12:58'),
(6, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 1, 1, 1, 1, 1, 1, '2019-05-30 14:12:18', '2019-05-30 14:12:18'),
(7, NULL, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, '2019-06-03 22:29:47', '2019-06-03 22:29:47');

-- --------------------------------------------------------

--
-- Table structure for table `slide`
--

CREATE TABLE `slide` (
  `id` int(11) NOT NULL,
  `id_room` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `so_sanh`
--

CREATE TABLE `so_sanh` (
  `id` int(11) NOT NULL,
  `id_room` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `so_sanh`
--

INSERT INTO `so_sanh` (`id`, `id_room`, `id_user`, `updated_at`, `created_at`) VALUES
(4, 114, 7, '2019-06-15 10:56:16', '2019-06-15 10:56:16'),
(5, 117, 7, '2019-06-15 10:56:24', '2019-06-15 10:56:24'),
(6, 134, 6, '2019-08-26 07:19:24', '2019-08-26 07:19:24'),
(7, 132, 6, '2019-08-26 07:19:39', '2019-08-26 07:19:39');

-- --------------------------------------------------------

--
-- Table structure for table `tien_nghi`
--

CREATE TABLE `tien_nghi` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `tien_nghi`
--

INSERT INTO `tien_nghi` (`id`, `name`, `updated_at`, `created_at`) VALUES
(2, 'Có Bếp', NULL, NULL),
(3, 'An ninh Trật tự', NULL, NULL),
(4, 'Có gác', NULL, NULL),
(5, 'Giờ tự do', '2019-02-13 00:00:00', '2019-02-15 00:00:00'),
(6, 'Có chổ để xe', NULL, NULL),
(10, 'Free Wifi', '2019-06-03 11:43:13', '2019-06-03 11:43:13');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `FullName` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `img` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `img1` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `date` date DEFAULT NULL,
  `phone` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `status` int(11) DEFAULT NULL,
  `lv` int(11) DEFAULT NULL,
  `code` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `remember_token` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `FullName`, `img`, `img1`, `date`, `phone`, `email`, `email_verified_at`, `password`, `status`, `lv`, `code`, `created_at`, `updated_at`, `remember_token`) VALUES
(6, 'user', 'Giáp Thanh Quốc', '1879675200.png', '666560484.jpg', '1999-06-17', '0368309409', 'hocnuahocmaiduoithinghi@gmail.com', NULL, '$2y$10$6kf3CiOKssl0W.Sk0VrOyesqU51XUUa5pQ3VBsv6/aIdoqUaawqIC', 1, 1, NULL, '2019-02-05 15:57:36', '2019-09-01 00:25:51', 'vpeYdDuBmOzjRUsZOtMiTy0tCQrfD33NFuV8NwthOHzHGRH2TZiIwYgIaXDI'),
(7, 'user1', 'Cô tám bán bún', '1646379140.png', '1147479814.JPG', '2019-02-06', '0368309409', 'giapthanhquoc@gmail.com', NULL, '$2y$10$f4h3lQKv2to4cPQxMaI1R.9jcn526a.a/LvWV4NFSRl0JNpXEoVXK', 1, 1, NULL, '2019-02-06 17:03:26', '2019-08-26 11:00:28', 'f9eYTrSKlrAqiAFdD3Mgcp5O4NZA4144T73f67L25a6ELuCr2XSAtb2G1QIv'),
(9, 'admin', 'Quản trị viên', '1956002093.jpg', NULL, '1997-06-12', '0368309409', NULL, NULL, '$2y$10$O4MaUee58GtX4A3hTIydKeggBkyWtLjbA9kpvih5xBDmM3RCDNLnu', 1, 2, 1, '2019-02-17 00:00:00', '2019-07-12 23:52:07', 'Iw00Nc80YFUe1dWrXsb1lQvj7r2hO99oQUqLs7unm9CQbh0dQJ2VksP9gUUf'),
(11, 'chothue', 'Bé Lê Văn Đạt', '1661066867.jpg', '2086596720.jpg', '2019-01-01', '0368309409', 'dinhcongmanh208@gmail.com', NULL, '$2y$10$JYGmw9Qnkqi1qtwvXJbrAu2klyuc/pAXsTYy4cdIp1ub3tcb5tNw2', 1, 3, NULL, '2019-05-25 21:14:22', '2019-08-26 11:48:49', '4qGueHQtXRTKsNdK8ZwERLfEm7ZKtqnqcINcmZcZQgsT5Xv1RCE12R0l9WZr'),
(28, 'user5', 'Giáp Thanh Quốc', NULL, NULL, '1997-12-21', '3988152653', 'dinhcongmanh207334@gmail.com', NULL, '$2y$10$Aque4/fjfPX7EdpKTttJJOqa/Wc2aQ/UxXEq/Xy0A0.P9lFlZMVaW', 1, 1, NULL, '2019-08-26 13:40:26', '2019-08-26 14:09:39', 'aXdKnnEAssH5MFwia1JuVhWYuqGkglJW8829C6JXMf1tTAxqDZgmYkBOKyR1'),
(29, 'admin2', 'Linh Xe Ôm', '595902618.jpg', NULL, '1997-09-03', '3988152651', 'admin@gmail.com', NULL, '$2y$10$9CLvoUM.Z3Fb1BCnyrivHu4i8NuZ3k/CY66WoO4qTI/2buF8ZzuiC', 1, 2, 2, '2019-08-26 13:46:50', '2019-08-26 13:48:49', 'EJ09Hkrho9SuvY33tboPnzQBIo3F0THCRn9po2Tt9t2eTIDduTSlOJNNpNBT');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comment`
--
ALTER TABLE `comment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `decentralization`
--
ALTER TABLE `decentralization`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `decentralization_user`
--
ALTER TABLE `decentralization_user`
  ADD PRIMARY KEY (`index`);

--
-- Indexes for table `devvn_quanhuyen`
--
ALTER TABLE `devvn_quanhuyen`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `devvn_tinhthanhpho`
--
ALTER TABLE `devvn_tinhthanhpho`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kt_comment`
--
ALTER TABLE `kt_comment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `likeroom`
--
ALTER TABLE `likeroom`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loai_hinh`
--
ALTER TABLE `loai_hinh`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `oder`
--
ALTER TABLE `oder`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rate`
--
ALTER TABLE `rate`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `room`
--
ALTER TABLE `room`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `setdecentralization`
--
ALTER TABLE `setdecentralization`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slide`
--
ALTER TABLE `slide`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `so_sanh`
--
ALTER TABLE `so_sanh`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tien_nghi`
--
ALTER TABLE `tien_nghi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comment`
--
ALTER TABLE `comment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `decentralization`
--
ALTER TABLE `decentralization`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `decentralization_user`
--
ALTER TABLE `decentralization_user`
  MODIFY `index` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kt_comment`
--
ALTER TABLE `kt_comment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `likeroom`
--
ALTER TABLE `likeroom`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `loai_hinh`
--
ALTER TABLE `loai_hinh`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `oder`
--
ALTER TABLE `oder`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `rate`
--
ALTER TABLE `rate`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `room`
--
ALTER TABLE `room`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=136;

--
-- AUTO_INCREMENT for table `slide`
--
ALTER TABLE `slide`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `so_sanh`
--
ALTER TABLE `so_sanh`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tien_nghi`
--
ALTER TABLE `tien_nghi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comment`
--
ALTER TABLE `comment`
  ADD CONSTRAINT `comment_ibfk_1` FOREIGN KEY (`id`) REFERENCES `room` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
