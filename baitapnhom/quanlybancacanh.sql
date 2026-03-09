-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th3 04, 2026 lúc 12:32 PM
-- Phiên bản máy phục vụ: 10.4.27-MariaDB
-- Phiên bản PHP: 8.0.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `quanlybancacanh`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietdonhang`
--

CREATE TABLE `chitietdonhang` (
  `MaCT` int(11) NOT NULL,
  `MaDH` int(11) NOT NULL,
  `MaSP` int(11) NOT NULL,
  `SoLuong` int(11) NOT NULL,
  `DonGia` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_520_ci;

--
-- Đang đổ dữ liệu cho bảng `chitietdonhang`
--

INSERT INTO `chitietdonhang` (`MaCT`, `MaDH`, `MaSP`, `SoLuong`, `DonGia`) VALUES
(1, 1, 3, 1, '1200000.00');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietgiohang`
--

CREATE TABLE `chitietgiohang` (
  `MaCTGH` int(11) NOT NULL,
  `MaGH` int(11) NOT NULL,
  `MaSP` int(11) NOT NULL,
  `SoLuong` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_520_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `donhang`
--

CREATE TABLE `donhang` (
  `MaDH` int(11) NOT NULL,
  `MaND` int(11) NOT NULL,
  `NgayDat` datetime DEFAULT current_timestamp(),
  `TongTien` decimal(15,2) NOT NULL,
  `TrangThai` enum('Chờ xử lý','Đã xác nhận','Đang giao','Hoàn thành','Đã hủy') DEFAULT 'Chờ xử lý',
  `TenNguoiNhan` varchar(100) DEFAULT NULL,
  `DienThoaiNhan` varchar(20) DEFAULT NULL,
  `DiaChiNhan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_520_ci;

--
-- Đang đổ dữ liệu cho bảng `donhang`
--

INSERT INTO `donhang` (`MaDH`, `MaND`, `NgayDat`, `TongTien`, `TrangThai`, `TenNguoiNhan`, `DienThoaiNhan`, `DiaChiNhan`) VALUES
(1, 1, '2026-02-03 20:12:26', '1200000.00', 'Chờ xử lý', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `giohang`
--

CREATE TABLE `giohang` (
  `MaGH` int(11) NOT NULL,
  `MaND` int(11) NOT NULL,
  `NgayTao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_520_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `gioithieu`
--

CREATE TABLE `gioithieu` (
  `MaGT` int(11) NOT NULL,
  `TieuDe` varchar(255) DEFAULT NULL,
  `NoiDung` text DEFAULT NULL,
  `HinhAnh` varchar(255) DEFAULT NULL,
  `ThuTu` int(11) DEFAULT 0,
  `TrangThai` tinyint(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_520_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `loaisanpham`
--

CREATE TABLE `loaisanpham` (
  `MaLoai` int(11) NOT NULL,
  `TenLoai` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `loaisanpham`
--

INSERT INTO `loaisanpham` (`MaLoai`, `TenLoai`) VALUES
(1, 'Cá cảnh'),
(2, 'Phụ kiện'),
(3, 'Thức ăn'),
(4, 'Hồ cá'),
(5, 'Thuốc & vi sinh');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nguoidung`
--

CREATE TABLE `nguoidung` (
  `MaND` int(11) NOT NULL,
  `HoTen` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `MatKhau` varchar(255) NOT NULL,
  `DienThoai` varchar(20) DEFAULT NULL,
  `DiaChi` varchar(255) DEFAULT NULL,
  `VaiTro` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nguoidung`
--

INSERT INTO `nguoidung` (`MaND`, `HoTen`, `Email`, `MatKhau`, `DienThoai`, `DiaChi`, `VaiTro`) VALUES
(1, 'Admin', 'admin@gmail.com', '123456', NULL, NULL, 'admin');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sanpham`
--

CREATE TABLE `sanpham` (
  `MaSP` int(11) NOT NULL,
  `TenSP` varchar(100) NOT NULL,
  `HinhAnh` varchar(255) DEFAULT NULL,
  `GiaBan` decimal(15,2) NOT NULL,
  `SoLuong` int(11) DEFAULT 0,
  `MoTaNgan` text DEFAULT NULL,
  `MoTaChiTiet` text DEFAULT NULL,
  `MaLoai` int(11) NOT NULL,
  `UuTien` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `sanpham`
--

INSERT INTO `sanpham` (`MaSP`, `TenSP`, `HinhAnh`, `GiaBan`, `SoLuong`, `MoTaNgan`, `MoTaChiTiet`, `MaLoai`, `UuTien`) VALUES
(1, 'Cá lóc Hoàng Đế', 'hoangde.jpg', '150000000.00', 20, 'Cá lóc hoàng đế còn được mệnh danh là một trong những loài cá cảnh có giá bán đắt nhất thế giới. Đặc biệt là cá lóc hoàng đế đang được dân chơi cá ưa chuộng và phát triển mạnh ở Mỹ, Nhật Bản, Singapore, Trung Quốc và Việt Nam.', NULL, 1, 1),
(2, 'Cá Lóc Andrao', 'andrao.jpg', '2500000.00', 5, 'Channa andrao hoặc cá lóc cầu vồng vây xanh là một loài cá lóc trong họ Channidae thuộc chi Channa, được phát hiện và miêu tả năm 2013 tại miền đông Himalaya.', 'Chúng được phát hiện trong khu vực đầm lầy Lefraguri ở Tây Bengal, Ấn Độ. Đây là loài cá lóc xanh kỳ lạ, có khả năng rạch và sống sót tới 4 ngày trên cạn nên trong tiếng Anh còn được gọi là walking fish (cá đi bộ).', 1, 0),
(3, 'Cá Lóc Nữ Hoàng', 'nuhoang.jpg', '1200000.00', 10, 'Cá Lóc Nữ Hoàng', 'Cá Lóc Nữ Hoàng (Channa Aurantimaculata) là một trong những loài cá lóc cảnh đẹp nhất và được yêu thích nhất hiện nay. Với vẻ ngoài rực rỡ cùng tập tính độc đáo, loài cá này đã chinh phục được trái tim của nhiều người chơi cá cảnh.', 1, 0),
(4, 'Cá Lóc Lửa Băng', 'luabang.jpg', '3000000.00', 12, 'Cá lóc lửa băng (Channa Fire & Ice) là một dòng cá lóc cảnh lai tạo nổi bật.', 'Cá có màu xanh đen như băng và đỏ cam như lửa, tạo nên vẻ ngoài đối lập ấn tượng. Chúng bơi khỏe, có phản xạ nhanh, cần hồ có nhiều chỗ ẩn nấp và điều kiện nước sạch, nhiệt độ 22–28°C, độ pH 6.0–7.5 để sống khỏe và lên màu đẹp.', 1, 0),
(5, 'Cá Lóc Pháo Hoa Đốm Vàng', 'phaohoa.jpg', '2000000.00', 10, 'Cá lóc pháo hoa đốm vàng (Peacock Snakehead) có nguồn gốc từ Myanmar.', 'Thân cá có màu xám tro, phủ nhiều đốm đen nhỏ và mảng cam vàng nổi bật tạo nên hoa văn pháo hoa độc đáo. Đây là loài cá phối màu tự nhiên, rất được giới chơi cá săn lùng.', 1, 1),
(6, 'Cá Lóc Vảy Rồng Đỏ', 'rongdo.jpg', '2000000.00', 7, 'Cá Lóc Vảy Rồng Đỏ (Red Barito).', 'Với tên khoa học Channa micropeltes, loài cá này nổi bật với màu đỏ rực rỡ và lớp vảy lớn óng ánh như rồng, rất được giới chơi cá cảnh săn đón.', 1, 1),
(7, 'Cá Lóc Vảy Rồng Vàng', 'rongvang.jpg', '1500000.00', 8, 'Cá Lóc Vảy Rồng Vàng (Channa marulioides).', 'Sở hữu màu vàng rực rỡ cùng những chiếc vảy lớn nổi bật, loài cá này mang vẻ đẹp sang trọng, mạnh mẽ và rất phù hợp cho hồ cá lớn.', 1, 0),
(8, 'Cá Lóc Trân Châu Đen', 'tranchau.jpg', '1500000.00', 8, 'Cá lóc trân châu đen là loài cá cảnh nước ngọt quý hiếm.', 'Loài cá này sở hữu những đốm trân châu ánh kim trên thân đen tuyền, tạo vẻ đẹp huyền bí và giá trị kinh tế cao.', 1, 1),
(9, 'Máy bơm Baoyu', 'maybom.jpg', '150000.00', 12, 'Máy bơm nước hồ cá Baoyu BY siêu êm tiết kiệm điện', NULL, 2, 0),
(10, 'Máy bơm Sobo', 'maybomsobo.jpg', '250000.00', 2, 'Máy bơm chìm hút cặn đáy hồ cá bể cá', NULL, 2, 0),
(11, 'Máy bơm Solar', 'densolar.jpg', '350000.00', 7, 'Đèn lên màu cho cá - Đỏ cá không đỏ nước', NULL, 2, 0),
(12, 'Kệ hồ', 'keho.jpg', '800000.00', 9, 'Đa dạng về mẫu mã, chủng loại', NULL, 2, 0),
(13, 'Cát đen Platinum', 'catden.jpg', '30000.00', 5, 'Cát đen Platinum', 'Làm nền hồ cá cảnh, hồ thủy sinh làm nổi màu cá (đặc biệt cá trắng, đỏ, vàng, cá lóc cảnh, cá rồng, cá betta…)', 2, 0),
(14, 'Cát thạch anh', 'cat_thach.jpg', '50000.00', 7, 'Cát thạch anh rất đa dụng có thể dùng làm nền hồ cá hoặc làm hệ thống lọc nước', NULL, 2, 0),
(15, 'Cám Finy', 'finy.jpg', '38000.00', 14, 'Cám Finy hỗ trợ vây, kì cho cá lóc lạnh', NULL, 3, 0),
(16, 'Cám Cá Lóc Lexus Channa', 'lexus.jpg', '65000.00', 19, 'Thích Hợp Cho Cá Lóc Lạnh', 'Lexus Channa là một sản phẩm chất lượng cao được thiết kế để hỗ trợ phát triển vây và kích thước tối đa cho các dòng lóc LẠNH. Với hàm lượng canxi và protein cực cao, sản phẩm giúp tăng cường sức khỏe và sự phát triển của lóc. Không chỉ vậy, Lexus Channa còn giúp tăng cường màu sắc cho các dòng lóc lạnh, giúp chúng có màu sắc đẹp và thu hút sự chú ý của người chơi.', 3, 0),
(17, 'Cám Viền Vảy Naga BERKILAU', 'naga.jpg', '63000.00', 10, 'Công thức indo sản xuất tại Việt Nam', 'Sản phẩm hỗ trợ tăng viền cải thiện nhân phẩm cá lóc vẩy rồng từ nhỏ đến lớn.\r\nSản phẩm hỗ trợ bổ sung các dưỡng chất thiết yếu cho cá phát triển trong thời kỳ bung vẩy và hình thành vẩy', 3, 0),
(18, 'Cá chép mồi', 'camoi.jpg', '10000.00', 10, 'Cá mồi sạch không mầm bệnh', 'Gúp cá nhanh sung, hỗ trợ sắc tố màu trên cá', 3, 0),
(19, 'Sâu rồng', 'sau.jpg', '10000.00', 100, 'Sâu rồng, hay còn gọi là sâu Superworm', 'Giúp cá tăng sức đề kháng và phát triển tốt nhờ chứa nhiều axit amin', 3, 0),
(20, 'Dế ta', 'de.jpg', '10000.00', 100, 'Dế là thức ăn hỗ trợ cá sung kè nhanh nhất và giúp cá tiêu hóa tốt, không bẩn hồ nuôi', NULL, 3, 0),
(21, 'Lọc thác Atman HF-0600', 'locthac.jpg', '180000.00', 6, 'Lọc thác cho hồ cá nhỏ', 'Lọc thác Atman giúp lọc cặn hiệu quả, tạo dòng chảy nhẹ, phù hợp hồ cá cảnh và cá lóc size nhỏ.', 2, 0),
(22, 'Máy sủi oxy đôi', 'sui.jpg', '120000.00', 7, 'Sủi oxy cho hồ cá', 'Tăng oxy hòa tan trong nước, giúp cá khỏe mạnh và giảm stress.', 2, 0),
(23, 'Đèn LED hồ cá 60cm', 'denled.jpg', '150000.00', 8, 'Đèn LED tiết kiệm điện', 'Đèn LED làm nổi màu cá lóc cảnh, cá rồng, cá betta.', 2, 0),
(24, 'Sưởi hồ cá Atman 200W', 'suoi.jpg', '220000.00', 5, 'Sưởi ổn định nhiệt độ', 'Duy trì nhiệt độ ổn định cho cá lóc lạnh và cá cảnh nhiệt đới.', 2, 0),
(25, 'Vợt bắt cá inox', 'vot.jpg', '50000.00', 10, 'Vợt bắt cá cán inox', 'Dùng để bắt cá và vệ sinh hồ cá an toàn.', 2, 0),
(26, 'Ống hút cặn đáy hồ', 'hutcan.jpg', '90000.00', 6, 'Ống hút vệ sinh hồ cá', 'Giúp hút cặn bẩn dưới đáy hồ mà không làm ảnh hưởng cá.', 2, 0),
(27, 'Nhiệt kế dán hồ cá', 'nhietke.jpg', '30000.00', 12, 'Nhiệt kế đo nhiệt độ nước', 'Giúp theo dõi nhiệt độ hồ cá chính xác.', 2, 0),
(28, 'Hồ cá kính 60x40x40', 'ho60.jpg', '750000.00', 4, 'Hồ cá kính dày 8mm', 'Phù hợp nuôi cá lóc cảnh, cá rồng size nhỏ.', 4, 0),
(29, 'Hồ cá mini để bàn', 'homini.jpg', '250000.00', 6, 'Hồ cá nhỏ gọn', 'Phù hợp nuôi betta và cá cảnh nhỏ.', 4, 1),
(30, 'Hồ cá lóc cảnh 1m2', 'ho120.jpg', '1800000.00', 2, 'Hồ cá kích thước lớn', 'Giúp cá lóc cảnh phát triển tốt và lên màu đẹp.', 4, 0),
(31, 'Combo hồ cá + lọc', 'comboho.jpg', '1200000.00', 3, 'Combo hồ cá tiện lợi', 'Bao gồm hồ kính và hệ thống lọc cho người mới chơi.', 4, 0),
(32, 'Hồ cá thủy sinh 80cm', 'hothuysinh.jpg', '1400000.00', 3, 'Hồ cá thủy sinh', 'Thiết kế đẹp, phù hợp nuôi cá cảnh kết hợp cây thủy sinh.', 4, 1),
(33, 'Muối hột hồ cá', 'muoi.jpg', '30000.00', 20, 'Muối chuyên dùng cho hồ cá', 'Hỗ trợ sát khuẩn nhẹ và giảm stress cho cá.', 5, 0),
(34, 'Vi sinh Bio Aqua', 'visinh.jpg', '90000.00', 12, 'Vi sinh xử lý nước', 'Giúp phân hủy chất thải và ổn định môi trường nước.', 5, 0),
(35, 'Thuốc trị nấm cá', 'nam.jpg', '85000.00', 8, 'Đặc trị nấm cá', 'Điều trị các bệnh nấm trắng thường gặp.', 5, 0),
(36, 'Thuốc trị ký sinh trùng', 'kysinh.jpg', '95000.00', 6, 'Trị ký sinh trùng', 'Loại bỏ ký sinh trùng ngoài da và mang cá.', 5, 0),
(37, 'Dung dịch khử clo', 'khoclo.jpg', '70000.00', 10, 'Khử clo nước máy', 'Loại bỏ clo và kim loại nặng khi thay nước.', 5, 0);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD PRIMARY KEY (`MaCT`),
  ADD KEY `ctdh_ibfk_1` (`MaDH`),
  ADD KEY `ctdh_ibfk_2` (`MaSP`);

--
-- Chỉ mục cho bảng `chitietgiohang`
--
ALTER TABLE `chitietgiohang`
  ADD PRIMARY KEY (`MaCTGH`),
  ADD UNIQUE KEY `uk_gh_sp` (`MaGH`,`MaSP`),
  ADD KEY `ctgh_ibfk_2` (`MaSP`);

--
-- Chỉ mục cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD PRIMARY KEY (`MaDH`),
  ADD KEY `MaND` (`MaND`);

--
-- Chỉ mục cho bảng `giohang`
--
ALTER TABLE `giohang`
  ADD PRIMARY KEY (`MaGH`),
  ADD KEY `MaND` (`MaND`);

--
-- Chỉ mục cho bảng `gioithieu`
--
ALTER TABLE `gioithieu`
  ADD PRIMARY KEY (`MaGT`);

--
-- Chỉ mục cho bảng `loaisanpham`
--
ALTER TABLE `loaisanpham`
  ADD PRIMARY KEY (`MaLoai`);

--
-- Chỉ mục cho bảng `nguoidung`
--
ALTER TABLE `nguoidung`
  ADD PRIMARY KEY (`MaND`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Chỉ mục cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  ADD PRIMARY KEY (`MaSP`),
  ADD KEY `MaLoai` (`MaLoai`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  MODIFY `MaCT` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `chitietgiohang`
--
ALTER TABLE `chitietgiohang`
  MODIFY `MaCTGH` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `donhang`
--
ALTER TABLE `donhang`
  MODIFY `MaDH` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `giohang`
--
ALTER TABLE `giohang`
  MODIFY `MaGH` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `gioithieu`
--
ALTER TABLE `gioithieu`
  MODIFY `MaGT` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `loaisanpham`
--
ALTER TABLE `loaisanpham`
  MODIFY `MaLoai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `nguoidung`
--
ALTER TABLE `nguoidung`
  MODIFY `MaND` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  MODIFY `MaSP` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD CONSTRAINT `ctdh_ibfk_1` FOREIGN KEY (`MaDH`) REFERENCES `donhang` (`MaDH`) ON DELETE CASCADE,
  ADD CONSTRAINT `ctdh_ibfk_2` FOREIGN KEY (`MaSP`) REFERENCES `sanpham` (`MaSP`);

--
-- Các ràng buộc cho bảng `chitietgiohang`
--
ALTER TABLE `chitietgiohang`
  ADD CONSTRAINT `ctgh_ibfk_1` FOREIGN KEY (`MaGH`) REFERENCES `giohang` (`MaGH`) ON DELETE CASCADE,
  ADD CONSTRAINT `ctgh_ibfk_2` FOREIGN KEY (`MaSP`) REFERENCES `sanpham` (`MaSP`);

--
-- Các ràng buộc cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD CONSTRAINT `donhang_ibfk_1` FOREIGN KEY (`MaND`) REFERENCES `nguoidung` (`MaND`);

--
-- Các ràng buộc cho bảng `giohang`
--
ALTER TABLE `giohang`
  ADD CONSTRAINT `giohang_ibfk_1` FOREIGN KEY (`MaND`) REFERENCES `nguoidung` (`MaND`);

--
-- Các ràng buộc cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  ADD CONSTRAINT `sanpham_ibfk_1` FOREIGN KEY (`MaLoai`) REFERENCES `loaisanpham` (`MaLoai`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
