// ===== 1. BANNER (HOME PAGE) =====
const bannerImages = document.querySelectorAll(".banner-img");
if (bannerImages.length > 0) {
    let currentBanner = 0;
    bannerImages.forEach(img => {
        const preload = new Image();
        preload.src = img.src;
    });

    function changeBanner() {
        bannerImages[currentBanner].classList.remove("active");
        currentBanner = (currentBanner + 1) % bannerImages.length;
        bannerImages[currentBanner].classList.add("active");
    }
    setInterval(changeBanner, 4000);
}

// ===== 2. PRODUCT SLIDER (HOME PAGE) =====
const track = document.getElementById("slider-track"); 
const cards = document.querySelectorAll(".product-card");
const prevBtn = document.querySelector(".prev");
const nextBtn = document.querySelector(".next");
const dotsContainer = document.getElementById("dots");

// Kiểm tra xem có đang ở trang Home (có slider) không
if (track && cards.length > 0) {
    let currentIndex = 0;
    let visible = Math.floor(track.parentElement.offsetWidth / (cards[0].offsetWidth + 20));
    let totalSlides = Math.ceil(cards.length / visible);
    let dots = [];

    for (let i = 0; i < totalSlides; i++) {
        const dot = document.createElement("span");
        if (i === 0) dot.classList.add("active");
        dot.addEventListener("click", () => {
            currentIndex = i;
            updateSlider();
        });
        dotsContainer.appendChild(dot);
        dots.push(dot);
    }

    function updateSlider() {
        const cardWidth = cards[0].offsetWidth + 20;
        track.style.transform = `translateX(-${currentIndex * cardWidth * visible}px)`;
        dots.forEach(dot => dot.classList.remove("active"));
        if(dots[currentIndex]) dots[currentIndex].classList.add("active");
    }

    if(nextBtn) nextBtn.onclick = () => {
        currentIndex = (currentIndex + 1) % totalSlides;
        updateSlider();
    };

    if(prevBtn) prevBtn.onclick = () => {
        currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
        updateSlider();
    };
}

// ===== 3. PRICE RANGE TOOLTIP (LISTING PAGE) =====
const priceInput = document.getElementById('price-slider');
const tooltip = document.getElementById('range-tooltip');

if (priceInput && tooltip) {
    function updateTooltip() {
        const val = parseInt(priceInput.value);
        const min = parseInt(priceInput.min);
        const max = parseInt(priceInput.max);

        const formattedVal = new Intl.NumberFormat('vi-VN').format(val) + ' đ';
        tooltip.innerHTML = formattedVal;

        const percent = (val - min) / (max - min);

        const sliderWidth = priceInput.offsetWidth;

        const thumbWidth = 18; 
        const offset = percent * (sliderWidth - thumbWidth) + thumbWidth / 2;

        tooltip.style.left = offset + "px";
    }

    priceInput.addEventListener('input', updateTooltip);

    updateTooltip();
}

// ===== 4. UTILITIES =====
function scrollToSection(id) {
    const section = document.getElementById(id);
    if (section) {
        section.scrollIntoView({ behavior: "smooth" });
    }
}

// ==== 5. PRODUCT-DETAIL ====
function changeImg(src, thumbEl) { 
    document.getElementById('main-img').src = src; 
    document.querySelectorAll('.thumb').forEach(t => t.classList.remove('active'));
    thumbEl.classList.add('active');
}

function selectVariant(element) {
    var optionGroup = element.closest('.option-list');
    
    optionGroup.querySelectorAll('.color-dot, button').forEach(item => {
        item.classList.remove('active');
    });
    
    element.classList.add('active');
}

// Xử lý Tab
function openTab(evt, tabName) {
    var i, tabcontent, tablinks;
    tabcontent = document.getElementsByClassName("tab-content");
    for (i = 0; i < tabcontent.length; i++) tabcontent[i].classList.remove("active");
    tablinks = document.getElementsByClassName("tab-btn");
    for (i = 0; i < tablinks.length; i++) tablinks[i].classList.remove("active");
    document.getElementById(tabName).classList.add("active");
    evt.currentTarget.classList.add("active");
}

function changeQty(amount) {
    const qtyInput = document.getElementById('product-qty');
    let currentVal = parseInt(qtyInput.value);
    let newVal = currentVal + amount;
    if (newVal < 1) {
        newVal = 1;
    }
    qtyInput.value = newVal;
}