<?php require 'header.php'; ?>

<style>
/* ====== BACKGROUND ====== */
.about-section {
    background: #000;
    color: #fff;
    padding: 60px 20px;
}

/* ====== TIÊU ĐỀ ====== */
.about-title {
    text-align: center;
    font-size: 2.6rem;
    font-weight: bold;
    color: #00ffff;
    letter-spacing: 3px;
    margin-bottom: 30px;
    text-shadow: 0 0 10px #00ffff, 0 0 20px #00e5ff;
    animation: wave 2s infinite ease-in-out;
}

@keyframes wave {
    0% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
    100% { transform: translateY(0); }
}

/* ====== MÔ TẢ ====== */
.about-desc {
    text-align: center;
    font-size: 1.2rem;
    line-height: 1.8;
    max-width: 900px;
    margin: 0 auto 50px;
    color: #ddd;
}

/* ====== KHỐI NỘI DUNG ====== */
.about-box {
    background: #0b0b0b;
    border-radius: 15px;
    padding: 30px;
    height: 100%;
    box-shadow: 0 0 15px rgba(0,255,255,0.15);
}

/* ====== TIÊU ĐỀ NHỎ ====== */
.about-box h4 {
    color: #00ffff;
    margin-bottom: 15px;
    font-size: 1.6rem;
    text-shadow: 0 0 8px #00ffff;
}

/* ====== DANH SÁCH ====== */
.about-box ul {
    list-style: none;
    padding-left: 0;
    font-size: 1.15rem;
}

.about-box ul li {
    margin-bottom: 10px;
    position: relative;
    padding-left: 22px;
}

.about-box ul li::before {
    content: "✔";
    color: #00ffff;
    position: absolute;
    left: 0;
}

/* ====== HÌNH ẢNH ====== */
.about-img {
    width: 100%;
    border-radius: 15px;
    box-shadow: 0 0 25px rgba(0,255,255,0.3);
    transition: transform 0.4s;
}

.about-img:hover {
    transform: scale(1.05);
}

/* ====== NÚT ====== */
.about-btn {
    display: block;
    width: fit-content;
    margin: 50px auto 0;
    font-size: 1.15rem;
}
</style>

<div class="about-section">

    <h2 class="about-title">GIỚI THIỆU SHOP LÓC CẢNH</h2>

    <p class="about-desc">
        <strong>Shop Lóc Cảnh</strong> là nơi dành cho người yêu cá cảnh, 
        chuyên cung cấp các dòng cá khỏe mạnh, màu sắc đẹp cùng phụ kiện chất lượng cao.<br>
        Chúng tôi hoạt động với tiêu chí:
        <span class="text-info fw-bold">UY TÍN – CHẤT LƯỢNG – GIÁ TỐT</span>
    </p>

    <div class="row g-4 align-items-center">

        <!-- HÌNH TRÁI -->
        <div class="col-md-6">
            <img src="images/about1.jpg" class="about-img" alt="Cá cảnh">
        </div>

        <!-- NỘI DUNG PHẢI -->
        <div class="col-md-6">
            <div class="about-box">
                <h4>🐟 Không gian & sản phẩm</h4>
                <ul>
                    <li>Môi trường nuôi cá đạt chuẩn</li>
                    <li>Cá khỏe mạnh – tuyển chọn kỹ</li>
                    <li>Nguồn nước ổn định – an toàn</li>
                    <li>Tư vấn chăm sóc tận tâm</li>
                </ul>
            </div>
        </div>

    </div>

    <div class="row g-4 align-items-center mt-5">

        <!-- NỘI DUNG TRÁI -->
        <div class="col-md-6">
            <div class="about-box">
                <h4>📦 Sản phẩm kinh doanh</h4>
                <ul>
                    <li>Cá cảnh các loại</li>
                    <li>Hồ cá – bể kính</li>
                    <li>Vi sinh – xử lý nước</li>
                    <li>Thức ăn & phụ kiện</li>
                </ul>
            </div>
        </div>

        <!-- HÌNH PHẢI -->
        <div class="col-md-6">
            <img src="images/about2.jpg" class="about-img" alt="Cá cảnh đẹp">
        </div>

    </div>

    <div class="row g-4 mt-5">

        <div class="col-md-6">
            <div class="about-box">
                <h4>🤝 Cam kết</h4>
                <ul>
                    <li>Sản phẩm đúng mô tả</li>
                    <li>Giá cả minh bạch</li>
                    <li>Hỗ trợ kỹ thuật lâu dài</li>
                </ul>
            </div>
        </div>

        <div class="col-md-6">
            <div class="about-box">
                <h4>📞 Liên hệ</h4>
                <ul>
                    <li><strong>SHOP LÓC CẢNH</strong></li>
                    <li>Email: support@shoploccanh.vn</li>
                    <li>Hotline: 0900 000 000</li>
                </ul>
            </div>
        </div>

    </div>

    <a href="index.php" class="btn btn-outline-info about-btn">
        ⬅ Quay lại trang chủ
    </a>

</div>

<?php require 'footer.php'; ?>
