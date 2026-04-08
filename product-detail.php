<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<main class="detail-page">
    <div class="breadcrumb-container">
        <div class="container-detail">
            <nav class="breadcrumb">
                <a href="index.php">Trang chủ</a> > <a href="product-list.php">Đồng hồ nam</a> > <span>Đồng hồ Orient Golden Eye II</span>
            </nav>
        </div>
    </div>

    <div class="container-detail">
        <div class="product-essential">
            <div class="product-gallery">
                <div class="main-image-wrapper">
                    <img src="assets/images/watch1.png" id="main-img" alt="Orient Golden Eye II">
                </div>
                <div class="thumb-list">
                    <img src="assets/images/watch1.png" class="thumb active" onclick="changeImg(this.src, this)">
                    <img src="assets/images/watch2.png" class="thumb" onclick="changeImg(this.src, this)">
                    <img src="assets/images/watch3.png" class="thumb" onclick="changeImg(this.src, this)">
                </div>
            </div>

            <div class="product-info">
                <h1>Đồng hồ Orient Golden Eye II</h1>
                <p class="rating">⭐⭐⭐⭐⭐ <span>(Lượt đánh giá)</span></p>
                <p class="price-detail">4.500.000 đ</p>
                <p class="short-desc">Sự kết hợp hoàn hảo giữa nghệ thuật cổ điển và công nghệ hiện đại.</p>

                <div class="options-container">
                    <div class="opt-group">
                        <label>Chọn màu sắc:</label>
                        <div class="color-options option-list">
                            <span class="color-dot yellow" onclick="selectVariant(this)"></span>
                            <span class="color-dot red" onclick="selectVariant(this)"></span>
                            <span class="color-dot grey" onclick="selectVariant(this)"></span>
                        </div>
                    </div>
                    <div class="opt-group">
                        <label>Chọn kích thước:</label>
                        <div class="size-options option-list">
                            <button onclick="selectVariant(this)">40 mm</button> 
                            <button onclick="selectVariant(this)">42 mm</button> 
                            <button onclick="selectVariant(this)">44 mm</button>
                        </div>
                    </div>
                    <div class="opt-group">
                        <label>Chọn dây:</label>
                        <div class="strap-options option-list">
                            <button onclick="selectVariant(this)">Dây da</button> 
                            <button onclick="selectVariant(this)">Cao su</button> 
                            <button onclick="selectVariant(this)">Thép</button>
                        </div>
                    </div>

                    <div class="opt-group quantity-section">
                        <label>Số lượng:</label>
                        <div class="luxury-quantity-input">
                            <button type="button" class="qty-btn" onclick="changeQty(-1)">-</button>
                            <input type="number" id="product-qty" value="1" min="1" readonly>
                            <button type="button" class="qty-btn" onclick="changeQty(1)">+</button>
                        </div>
                    </div>
                </div>

                <div class="action-buttons">
                    <button class="btn-cart"><i class="fas fa-shopping-cart"></i> Thêm vào giỏ hàng</button>
                    <button class="btn-buy-now">MUA NGAY</button>
                </div>
            </div>
        </div>
    </div>

    <div class="gray-background-section">
        <div class="container-detail">
            <div class="product-tabs">
                <div class="tab-header">
                    <button class="tab-btn active" onclick="openTab(event, 'spec')">Thông số</button>
                    <button class="tab-btn" onclick="openTab(event, 'desc')">Mô tả</button>
                    <button class="tab-btn" onclick="openTab(event, 'review')">Đánh giá</button>
                </div>
                
                <div class="tab-content-container">
                    <div id="spec" class="tab-content active">
                        <table class="spec-table">
                            <tr><td>Thương hiệu</td><td>Orient</td></tr>
                            <tr><td>Loại máy</td><td>Automatic</td></tr>
                            <tr><td>Mặt kính</td><td>Sapphire</td></tr>
                        </table>
                    </div>
                    <div id="desc" class="tab-content">Nội dung mô tả...</div>
                    <div id="review" class="tab-content">Đánh giá khách hàng...</div>
                </div>
            </div>

            <div class="details-custom-bg">
    <div class="container-detail">
        
        <section class="related-products">
    <h2 class="related-title-center">SẢN PHẨM LIÊN QUAN</h2>
    <div class="product-grid-horizontal">
        <?php 
        // 1. Đọc lại file JSON nếu biến $data chưa tồn tại
        if (!isset($data) || empty($data)) {
            $json_path = "data.json"; 
            if (file_exists($json_path)) {
                $data = json_decode(file_get_contents($json_path), true);
            } else {
                $data = []; 
            }
        }

        // 2. Kiểm tra xem $data có phải là mảng không trước khi cắt
        if (is_array($data) && count($data) > 0) {
            $related_items = array_slice($data, 0, 3); 
            
            foreach($related_items as $p): 
        ?>
            <div class="product-card-mini">
                <div class="mini-img-wrapper">
                    <img src="<?= $p['image'] ?>" alt="<?= $p['name'] ?>">
                </div>
                <h4><?= $p['name'] ?></h4>
                <p class="mini-price"><?= number_format($p['price'], 0, ',', '.') ?> đ</p>
                <a href="product-detail.php?id=<?= $p['id'] ?>" class="btn-mini-detail">Xem chi tiết</a>
            </div>
        <?php 
            endforeach; 
        } else {
            echo "<p style='text-align:center;'>Không có sản phẩm liên quan nào.</p>";
        }
        ?>
    </div>
</section>

    </div>
</div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>