<?php include 'includes/header.php'; ?>

<!-- Banner -->
<section class="banner">
  <!-- images slider -->
  <img class="banner-img active" src="assets/images/watch-hero.jpg" alt="">
  <img class="banner-img" src="assets/images/banner2.png" alt="">
  <img class="banner-img" src="assets/images/banner3.png" alt="">

  <!-- overlay text -->
  <div class="banner-overlay">
    <h1>CHINH PHỤC THỜI GIAN</h1>
    <h1>NÂNG TẦM PHONG CÁCH</h1>
    <p>KHÁM PHÁ BỘ SƯU TẬP LUXURY WATCHES</p>
    <a href="product-list.php" style="text-decoration: none;">
        <button>MUA NGAY</button>
    </a>
  </div>
</section>

<!-- ===== BỘ SƯU TẬP MỚI ===== -->
<section class="new-products">
  <h2 class="section-title">BỘ SƯU TẬP MỚI</h2>

  <div class="slider-wrapper">

    <!-- Nút trái -->
    <button class="nav prev">❮</button>

    <!-- Slider -->
    <div class="slider-container">
      <div class="slider-track" id="slider-track">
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
            <p><?= number_format($p['price'], 0, ',', '.') ?>đ</p>

            <div class="product-actions">
                <a href="product-detail.php?id=<?= $p['id'] ?>" class="btn-detail">Xem chi tiết</a>
                <a href="#" class="btn-buy">Mua ngay</a>
            </div>

          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Nút phải -->
    <button class="nav next">❯</button>

  </div>

  <!-- DOTS -->
  <div class="dots" id="dots"></div>
</section>
<!-- ===== SẢN PHẨM BÁN CHẠY ===== -->
<section class="best-sellers">
  <div class="container-bs">
    <h2 class="section-title">SẢN PHẨM BÁN CHẠY</h2>
    
    <div class="best-seller-grid">
      <?php
      // 1. Đọc dữ liệu từ file JSON
      $json_data = file_get_contents("data.json");
      $all_products = json_decode($json_data, true);

      // 2. Thuật toán sắp xếp: Sắp xếp theo 'sold_count' GIẢM DẦN
      usort($all_products, function($a, $b) {
          // Nếu không có sold_count thì mặc định là 0
          $countA = $a['sold_count'] ?? 0;
          $countB = $b['sold_count'] ?? 0;
          return $countB <=> $countA; 
      });

      // 3. Lấy ra 8 sản phẩm đầu tiên sau khi đã sắp xếp
      $top_sellers = array_slice($all_products, 0, 8);

      foreach ($top_sellers as $p):
      ?>
        <div class="product-card bs-card">
          <div class="product-img">
            <img src="<?= $p['image'] ?>" alt="">
            <span class="badge">Đã bán: <?= $p['sold_count'] ?></span>
          </div>

          <h4><?= $p['name'] ?></h4>
          <p><?= number_format($p['price'], 0, ',', '.') ?>đ</p>

          <div class="product-actions">
              <a href="product-detail.php?id=<?= $p['id'] ?>" class="btn-detail">Xem chi tiết</a>
              <a href="#" class="btn-buy">Mua ngay</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="craft-section">
    <h2 class="section-title">TINH HOA CHẾ TÁC</h2>

    <div class="craft-feature">
        <div class="craft-image">
            <img src="assets/images/watch_craft_dark_1.png" alt="Feature">
        </div>

        <div class="craft-content">
            <p class="craft-description">
                Sự kết hợp hoàn hảo giữa nghệ thuật cổ điển và công nghệ hiện đại, mang lại trải nghiệm đẳng cấp vượt thời gian.
            </p>

            <ul class="craft-features-list">
                <li><i class="fas fa-check"></i> Vỏ thép không gỉ 316L cao cấp</li>
                <li><i class="fas fa-check"></i> Mặt kính Sapphire chống trầy xước tuyệt đối</li>
                <li><i class="fas fa-check"></i> Bộ máy Automatic trữ cót lên đến 80 giờ</li>
            </ul>

            <div class="craft-action">
                <a href="#" class="btn-luxury">
                    Khám phá ngay 
                    <span class="line"></span>
                </a>
            </div>

            <div class="craft-trust-badges">
                <div class="badge-item">
                    <strong>100%</strong>
                    <span>Chính hãng</span>
                </div>
                <div class="badge-item">
                    <strong>FREE</strong>
                    <span>Vận chuyển</span>
                </div>
                <div class="badge-item">
                    <strong>10 Yrs</strong>
                    <span>Bảo hành</span>
                </div>
            </div>
        </div>
    </div>

    <div class="craft-gallery">
        <div class="craft-item big">
            <img src="assets/images/watch1.png">
            <div class="overlay">Cổ điển</div>
        </div>
        <div class="craft-side-col">
            <div class="craft-item small">
                <img src="assets/images/watch2.png">
                <div class="overlay">Sang trọng</div>
            </div>
            <div class="craft-item small">
                <img src="assets/images/watch3.png">
                <div class="overlay">Thể thao</div>
            </div>
        </div>
    </div>
</section>
<!-- ===== REVIEWS ===== -->
<section class="reviews-section">
  <h2>ĐÁNH GIÁ KHÁCH HÀNG</h2>

  <div class="review-list">
    <div class="review-card">
        <div class="stars">⭐⭐⭐⭐⭐</div>
        <p>"Chất lượng tuyệt vời"</p>
        <h4>- Khách hàng A</h4>
    </div>

    <div class="review-card">
        <div class="stars">⭐⭐⭐⭐⭐</div>
        <p>"Thiết kế rất đẹp"</p>
        <h4>- Khách hàng B</h4>
    </div>

    <div class="review-card">
        <div class="stars">⭐⭐⭐⭐⭐</div>
        <p>"Đáng tiền"</p>
        <h4>- Khách hàng C</h4>
    </div>


    <div class="review-card">
        <div class="stars">⭐⭐⭐⭐⭐</div>
        <p>"Thanh lịch và phong độ lắm"</p>
        <h4>- Khách hàng D</h4>
    </div>
</section>

<?php include 'includes/footer.php'; ?>