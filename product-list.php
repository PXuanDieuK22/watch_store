<?php include 'includes/header.php'; ?>

<div class="breadcrumb">
  <a href="index.php">Trang chủ</a>
  <span> / </span>
  <span>Đồng hồ nam</span>
</div>

<div class="product-listing-page">
    <div class="container-listing">
        
        <aside class="sidebar-filter">
            <h2 class="category-title">Đồng Hồ Nam</h2>

            <div class="filter-section">
                <h3>Khoảng giá</h3>
                 <div class="range-container">
                    <div id="range-tooltip" class="range-tooltip">1.000.000 đ</div>
                    <input type="range" min="1000000" max="20000000" step="500000" value="10000000" class="slider" id="price-slider">
                </div>
                <p class="price-display">1.000.000 đ - 20.000.000 đ</p>
            </div>

            <div class="filter-section">
                <div class="filter-header">
                    <h3>Thương Hiệu</h3>
                </div>
                <div class="filter-options">
                    <label class="check-container">Casio <input type="checkbox"><span class="checkmark"></span></label>
                    <label class="check-container">Seiko <input type="checkbox"><span class="checkmark"></span></label>
                    <label class="check-container">Rolex <input type="checkbox"><span class="checkmark"></span></label>
                </div>
            </div>

            <div class="filter-section">
                <div class="filter-header">
                    <h3>Vật Liệu</h3>
                </div>
                <div class="filter-options">
                    <label class="check-container">Dây da <input type="checkbox"><span class="checkmark"></span></label>
                    <label class="check-container">Dây thép <input type="checkbox"><span class="checkmark"></span></label>
                    <label class="check-container">Dây cao su <input type="checkbox"><span class="checkmark"></span></label>
                </div>
            </div>
        </aside>

        <main class="listing-content">
            <div class="listing-top-bar">
                <div class="sort-group">
                    <span>Sắp xếp theo:</span>
                    <select>
                        <option>Mới nhất</option>
                        <option>Giá tăng dần</option>
                        <option>Giá giảm dần</option>
                    </select>
                </div>
                <div class="display-group">
                    <span>Trạng thái:</span>
                    <select>
                        <option>Tất cả sản phẩm</option>
                        <option>Đang giảm giá</option>
                        <option>Mới về</option>
                        <option>Còn hàng</option>
                    </select>
                </div>
            </div>

            <div class="product-grid-listing">
                <?php
                $data = json_decode(file_get_contents("data.json"), true);
                foreach ($data as $p):
                ?>
                <div class="product-card">
                    <div class="product-img">
                        <img src="<?= $p['image'] ?>" alt="">
                        <?php if(isset($p['tag'])): ?>
                            <span class="badge"><?= $p['tag'] ?></span>
                        <?php endif; ?>
                    </div>
                    <h4><?= $p['name'] ?></h4>
                    <p class="price-text"><?= number_format($p['price'], 0, ',', '.') ?> đ</p>
                    <div class="product-actions">
                        <a href="product-detail.php?id=<?= $p['id'] ?>" class="btn-detail">Xem chi tiết</a>
                        <a href="#" class="btn-buy">Mua ngay</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>
</div>

<?php include 'includes/footer.php'; ?>