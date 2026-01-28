<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قيمة فون - متجر الهواتف الذكية</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css">
    
    <!-- CSS مضمن -->
    <style>
        /* ========================
           تحسينات للتطبيق
        ========================= */
        /* زر الواتساب العائم */
        .whatsapp-float {
            position: fixed;
            bottom: 90px;
            left: 20px;
            width: 60px;
            height: 60px;
            background: #25D366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
            box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3);
            z-index: 998;
            animation: float 3s ease-in-out infinite;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .whatsapp-float:hover {
            background: #128C7E;
            transform: scale(1.1);
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* تحسين أزرار إضافة للسلة */
        .add-to-cart {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            font-family: 'Cairo', sans-serif;
            font-size: 0.9rem;
        }

        .add-to-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .add-to-cart.added {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            animation: cartBounce 0.5s ease;
        }

        @keyframes cartBounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* تحسين عدادات السلة */
        .cart-count {
            background: #e74c3c;
            color: white;
            font-size: 0.7rem;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            top: -5px;
            right: -5px;
            font-weight: bold;
        }

        /* تحسين التجاوب للزر العائم */
        @media (max-width: 768px) {
            .whatsapp-float {
                bottom: 80px;
                left: 15px;
                width: 50px;
                height: 50px;
                font-size: 1.5rem;
            }
            
            .add-to-cart {
                padding: 8px 16px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- شاشة التحميل -->
    <div class="loading-screen" id="loadingScreen">
        <div class="loader">
            <div class="phone-icon">
                <img src="pages/img/kd.png" alt="هاتف" style="width: 100px; height: 100px;">
            </div>
        </div>
        <div class="loading-text">جاري التحميل...</div>
    </div>

    <!-- التنقل العلوي -->
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <div class="logo-section">
                    <a href="index.html" class="logo">
                        <div class="logo-image">
                            <img src="pages/img/kd.png" alt="لوجو قيمة فون" style="width: 50px; height: 50px;">
                        </div>
                        <div class="logo-text">
                            <span class="brand-name">قيمة فون</span>
                            <span class="tagline">أفضل العروض على اكسسوارات الهواتف</span>
                        </div>
                    </a>
                </div>

                <!-- القائمة الرئيسية -->
                <ul class="nav-menu" id="navMenu">
                    <li><a href="index.php" class="nav-link active"><i class="fas fa-home"></i> الرئيسية</a></li>
                    <li><a href="pages/products.php" class="nav-link"><i class="fas fa-box"></i> المنتجات</a></li>
                    <li><a href="pages/cart.php" class="nav-link cart-link">
                        <i class="fas fa-shopping-cart"></i> السلة
                        <span class="cart-count" id="headerCartCount">0</span>
                    </a></li>
                </ul>

                <!-- قائمة الجوال -->
                <div class="mobile-controls">
                    <a href="pages/cart.php" class="mobile-cart">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count" id="mobileCartCount">0</span>
                    </a>
                    <div class="hamburger" id="hamburger">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <!-- قائمة الجوال الجانبية -->
    <div class="mobile-sidebar" id="mobileSidebar">
        <div class="sidebar-header">
            <div class="user-info">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="user-details">
                    <span class="user-name">مرحباً بك</span>
                    <a href="pages/login.php" class="login-link">أفضل العروض على اكسسوارات الهواتف</a>
                </div>
            </div>
        </div>
        <ul class="sidebar-menu">
            <li><a href="index.php" class="sidebar-link active"><i class="fas fa-home"></i> الرئيسية</a></li>
            <li><a href="pages/products.php" class="sidebar-link"><i class="fas fa-box"></i> المنتجات</a></li>
            <li><a href="pages/cart.php" class="sidebar-link"><i class="fas fa-shopping-cart"></i> سلة المشتريات</a></li>
        </ul>
    </div>

    <!-- المحتوى الرئيسي -->
    <main class="main-content">
        <!-- سلايدر الهيرو -->
      <!-- سلايدر الهيرو -->
<section class="hero-slider">
    <div class="swiper heroSwiper">
        <div class="swiper-wrapper">
            <?php
            // الاتصال بقاعدة البيانات
            $servername = "localhost";
            $username = "u334145118_root";
            $password = "tbpgd:>BI8;G";
            $dbname = "u334145118_phonevalue";
            
            try {
                $conn = new mysqli($servername, $username, $password, $dbname);
                
                if ($conn->connect_error) {
                    throw new Exception("فشل الاتصال: " . $conn->connect_error);
                }
                
                $conn->set_charset("utf8mb4");
                
                // استعلام لجلب 3 منتجات مميزة للسلايدر
                $sql = "SELECT * FROM products_index WHERE featured = 1 ORDER BY RAND() LIMIT 3";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $formatted_price = number_format($row['price'], 0);
                        
                        echo '
                        <div class="swiper-slide hero-slide">
                            <div class="slide-content">
                                <h2 class="slide-title">' . htmlspecialchars($row['name']) . '</h2>
                                <p class="slide-description">' . htmlspecialchars($row['description']) . '</p>
                                <div class="slide-price">' . $formatted_price . ' <span>جنيه</span></div>
                                <a href="pages/products.php?product_id=' . $row['id'] . '" class="slide-btn">تسوق الآن</a>
                            </div>
                            <div class="slide-image">
                                <img src="' . ($row['image'] ?: 'https://via.placeholder.com/500x500?text=No+Image') . '" 
                                     alt="' . htmlspecialchars($row['name']) . '"
                                     onerror="this.src=\'https://via.placeholder.com/500x500?text=No+Image\'">
                            </div>
                        </div>';
                    }
                } else {
                    // عرض سلايدرات افتراضية إذا لم توجد منتجات
                    echo '
                    <!-- باور بانك جيروم -->
                    <div class="swiper-slide hero-slide">
                        <div class="slide-content">
                            <h2 class="slide-title">باور بانك جيروم الأصلي</h2>
                            <p class="slide-description">شحن سريع، سعة عالية، تصميم عملي يناسب الاستخدام اليومي والسفر</p>
                            <div class="slide-price">249 <span>جنيه</span></div>
                            <a href="pages/products.php" class="slide-btn">تسوق الآن</a>
                        </div>
                        <div class="slide-image">
                            <img src="https://images.unsplash.com/photo-1594736797933-d0301006a0fa" alt="باور بانك جيروم">
                        </div>
                    </div>

                    <!-- ايربودز برو 2 -->
                    <div class="swiper-slide hero-slide">
                        <div class="slide-content">
                            <h2 class="slide-title">إيربودز برو 2</h2>
                            <p class="slide-description">عزل ضوضاء ذكي، صوت نقي، راحة مثالية طوال اليوم</p>
                            <div class="slide-price">899 <span>جنيه</span></div>
                            <a href="pages/products.php" class="slide-btn">اطلب الآن</a>
                        </div>
                        <div class="slide-image">
                            <img src="https://images.unsplash.com/photo-1606220945770-b5b6c2c55bf1" alt="ايربودز برو 2">
                        </div>
                    </div>

                    <!-- هيدفون ستوديو -->
                    <div class="swiper-slide hero-slide">
                        <div class="slide-content">
                            <h2 class="slide-title">هيدفون ستوديو الاحترافي</h2>
                            <p class="slide-description">صوت عميق، عزل ممتاز، مثالي للموسيقى والعمل والتركيز</p>
                            <div class="slide-price">1,199 <span>جنيه</span></div>
                            <a href="pages/products.php" class="slide-btn">اكتشف المنتج</a>
                        </div>
                        <div class="slide-image">
                            <img src="https://images.unsplash.com/photo-1484704849700-f032a568e944" alt="هيدفون ستوديو">
                        </div>
                    </div>';
                }
                
                $conn->close();
                
            } catch (Exception $e) {
                // في حالة الخطأ، عرض سلايدرات افتراضية
                echo '
                <div class="swiper-slide hero-slide">
                    <div class="slide-content">
                        <h2 class="slide-title">قيمة فون - أفضل العروض</h2>
                        <p class="slide-description">اكتشف أحدث عروض الهواتف والإكسسوارات بأفضل الأسعار</p>
                        <div class="slide-price">خصم يصل إلى 30%</div>
                        <a href="pages/products.php" class="slide-btn">تسوق الآن</a>
                    </div>
                    <div class="slide-image">
                        <img src="pages/img/3.jpeg" alt="قيمة فون">
                    </div>
                </div>


                <div class="swiper-slide hero-slide">
                    <div class="slide-content">
                        <h2 class="slide-title">قيمة فون - أفضل العروض</h2>
                        <p class="slide-description">اكتشف أحدث عروض الهواتف والإكسسوارات بأفضل الأسعار</p>
                        <div class="slide-price">أفضل الأسعار</div>
                        <a href="pages/products.php" class="slide-btn">تسوق الآن</a>
                    </div>
                    <div class="slide-image">
                        <img src="pages/img/1.jpeg" alt="قيمة فون">
                    </div>
                </div>  


                <div class="swiper-slide hero-slide">
                    <div class="slide-content">
                        <h2 class="slide-title">عروض خاصة محدودة</h2>
                        <p class="slide-description">استفد من عروضنا الحصرية على منتجات الهواتف الذكية</p>
                        <div class="slide-price">عروض مميزة</div>
                        <a href="pages/products.php" class="slide-btn">اكتشف العروض</a>
                    </div>
                    <div class="slide-image">
                        <img src="pages/img/2.jpeg" alt="عروض خاصة">
                    </div>
                </div>';
            }
            ?>
        </div>
        
        
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</section>

        <!-- قسم الفئات -->
        <section class="categories-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">تسوق حسب الأقسام</h2>
                    <a href="pages/products.php" class="view-all">عرض الكل <i class="fas fa-arrow-left"></i></a>
                </div>
                <div class="categories-grid">
                    <!-- باور بانك -->
                    <a href="pages/products.php?category=powerbank" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-battery-full"></i>
                        </div>
                        <h3 class="category-title">باور بانك</h3>
                        <p class="category-count">12 منتج</p>
                    </a>

                    <!-- شاحن -->
                    <a href="pages/products.php?category=charger" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h3 class="category-title">شاحن</h3>
                        <p class="category-count">18 منتج</p>
                    </a>

                    <!-- سماعة سلكية -->
                    <a href="pages/products.php?category=wire-earphone" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-headphones-alt"></i>
                        </div>
                        <h3 class="category-title">سماعات</h3>
                        <p class="category-count">10 منتج</p>
                    </a>

                    <!-- هيدفون -->
                    <a href="pages/products.php?category=headphone" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-headphones"></i>
                        </div>
                        <h3 class="category-title">هيدفون</h3>
                        <p class="category-count">8 منتج</p>
                    </a>

                    <!-- كيبورد -->
                    <a href="pages/products.php?category=keyboard" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-keyboard"></i>
                        </div>
                        <h3 class="category-title">كيبورد</h3>
                        <p class="category-count">5 منتج</p>
                    </a>

                    <!-- ماوس -->
                    <a href="pages/products.php?category=mouse" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-mouse"></i>
                        </div>
                        <h3 class="category-title">ماوس</h3>
                        <p class="category-count">7 منتج</p>
                    </a>
                </div>
            </div>
        </section>

        <!-- قسم المنتجات المميزة -->
        <section class="featured-products">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">أحدث المنتجات</h2>
                    <a href="pages/products.php" class="view-all">عرض الكل <i class="fas fa-arrow-left"></i></a>
                </div>

                <div class="products-grid">
                    <?php
                    // الاتصال بقاعدة البيانات
                    $servername = "localhost";
                    $username = "u334145118_root";
                    $password = "tbpgd:>BI8;G";
                    $dbname = "u334145118_phonevalue";
                    
                    try {
                        $conn = new mysqli($servername, $username, $password, $dbname);
                        
                        // التحقق من الاتصال
                        if ($conn->connect_error) {
                            throw new Exception("فشل الاتصال: " . $conn->connect_error);
                        }
                        
                        // تعيين الترميز
                        $conn->set_charset("utf8mb4");
                        
                        // استعلام لجلب المنتجات من جدول products_index
                        $sql = "SELECT * FROM products_index ORDER BY created_at DESC LIMIT 8";
                        $result = $conn->query($sql);
                        
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                $formatted_price = number_format($row['price'], 0);
                                $short_description = strlen($row['description']) > 50 ? 
                                    substr($row['description'], 0, 50) . "..." : 
                                    $row['description'];
                                
                                echo '
                                <div class="product-card" data-id="' . $row['id'] . '" data-price="' . $row['price'] . '">
                                    <div class="product-image">
                                        <img src="' . ($row['image'] ?: 'https://via.placeholder.com/300x300?text=No+Image') . '" alt="' . htmlspecialchars($row['name']) . '">
                                        <button class="favorite-btn"><i class="fas fa-heart"></i></button>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-title">' . htmlspecialchars($row['name']) . '</h3>
                                        <p class="product-description">' . htmlspecialchars($short_description) . '</p>
                                        <div class="product-footer">
                                            <span class="product-price">' . $formatted_price . ' <span>جنيه</span></span>
                                            <button class="add-to-cart" data-id="' . $row['id'] . '">إضافة للسلة</button>
                                        </div>
                                    </div>
                                </div>';
                            }
                        } else {
                            echo '<div class="no-products">
                                    <i class="fas fa-box-open"></i>
                                    <h3>لا توجد منتجات حالياً</h3>
                                    <p>سيتم إضافة منتجات قريباً</p>
                                  </div>';
                        }
                        
                        $conn->close();
                        
                    } catch (Exception $e) {
                        echo '<div class="error-message">
                                <i class="fas fa-exclamation-triangle"></i>
                                <h3>حدث خطأ في الاتصال بقاعدة البيانات</h3>
                                <p>' . $e->getMessage() . '</p>
                              </div>';
                        
                        // عرض المنتجات الافتراضية في حالة الخطأ
                        echo '
                        <div class="product-card" data-id="1" data-price="249">
                            <div class="product-image">
                                <img src="https://elmohandesstore.com/wp-content/uploads/2023/10/532304a8-b8e3-4ede-a34c-30f5734d2633-1545-00000152498abd7c.jpeg" alt="باور بانك جيروم">
                                <button class="favorite-btn"><i class="fas fa-heart"></i></button>
                            </div>
                            <div class="product-info">
                                <h3 class="product-title">باور بانك جيروم</h3>
                                <p class="product-description">شحن سريع، سعة 10000mAh، تصميم أنيق ومتين</p>
                                <div class="product-footer">
                                    <span class="product-price">249 <span>جنيه</span></span>
                                    <button class="add-to-cart" data-id="1">إضافة للسلة</button>
                                </div>
                            </div>
                        </div>';
                    }
                    ?>
                </div>
            </div>
        </section>
    </main>

    <!-- الفوتر -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <i class="fas fa-mobile-alt"></i>
                        <span>قيمة فون</span>
                    </div>
                    <p class="footer-description">
                        متجر قيمة فون هو وجهتك الأولى لشراء الهواتف الذكية والأجهزة اللوحية والإلكترونيات بأفضل الأسعار وأعلى جودة.
                    </p>
                    <div class="footer-social">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h4 class="footer-title">روابط سريعة</h4>
                    <ul class="footer-links">
                        <li><a href="index.php">الرئيسية</a></li>
                        <li><a href="pages/products.php">المنتجات</a></li>
                        <li><a href="pages/cart.php">سلة المشتريات</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4 class="footer-title">خدماتنا</h4>
                    <ul class="footer-links">
                        <li><a href="#">الشحن والتوصيل</a></li>
                        <li><a href="#">الأسئلة الشائعة</a></li>
                        <li><a href="#">سياسة الخصوصية</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4 class="footer-title">اتصل بنا</h4>
                    <div class="contact-info">
                        <p><i class="fas fa-phone"></i>01553453491</p>
                        <p><i class="fas fa-phone"></i>01068917317</p>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p class="copyright">&copy; 2025 قيمة فون. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>

    <!-- زر الواتساب العائم -->
    <a href="https://wa.me/+201068917317" target="_blank" class="whatsapp-float">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- التنقل السفلي للجوال -->
    <nav class="bottom-nav">
        <a href="index.php" class="nav-item active">
            <i class="fas fa-home"></i>
            <span>الرئيسية</span>
        </a>
        <a href="pages/cart.php" class="nav-item">
            <i class="fas fa-shopping-cart"></i>
            <span>السلة</span>
            <span class="badge" id="bottomCartCount">0</span>
        </a>
        <a href="pages/products.php" class="nav-item">
            <i class="fas fa-box"></i>
            <span>المنتجات</span>
        </a>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    
    <!-- JavaScript مضمن -->
    <script>
        // ========================
        // تهيئة التطبيق
        // ========================
        document.addEventListener('DOMContentLoaded', function() {
            // إخفاء شاشة التحميل
            const loadingScreen = document.getElementById('loadingScreen');
            setTimeout(() => {
                loadingScreen.classList.add('hidden');
                setTimeout(() => {
                    loadingScreen.style.display = 'none';
                }, 500);
            }, 1500);

            // عناصر الجوال
            const hamburger = document.getElementById('hamburger');
            const mobileSidebar = document.getElementById('mobileSidebar');

            if (hamburger && mobileSidebar) {
                hamburger.addEventListener('click', function (e) {
                    e.stopPropagation();
                    mobileSidebar.classList.toggle('active');
                    hamburger.classList.toggle('active');
                });

                mobileSidebar.addEventListener('click', function (e) {
                    e.stopPropagation();
                });

                document.addEventListener('click', function () {
                    mobileSidebar.classList.remove('active');
                    hamburger.classList.remove('active');
                });
            }

            // تهيئة سلايدر الهيرو
            const heroSwiper = new Swiper('.heroSwiper', {
                direction: 'horizontal',
                loop: true,
                speed: 800,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                effect: 'fade',
                fadeEffect: {
                    crossFade: true
                },
            });

            // تهيئة أزرار المنتجات
            initProductButtons();

            // تحديث عدد العناصر في السلة
            updateCartCount();

            // إضافة تأثيرات للمنتجات
            document.querySelectorAll('.product-card').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // تهيئة السلة إذا لم تكن موجودة
            if (!localStorage.getItem('qimaPhoneCart')) {
                localStorage.setItem('qimaPhoneCart', JSON.stringify([]));
            }
            
            // تهيئة الكوبونات
            if (!localStorage.getItem('qimaPhoneCoupons')) {
                localStorage.setItem('qimaPhoneCoupons', JSON.stringify(['خصم13', 'WELCOME13', 'QIMA13']));
            }
        });

        // ========================
        // نظام السلة
        // ========================
        function getCart() {
            return JSON.parse(localStorage.getItem('qimaPhoneCart')) || [];
        }

        function saveCart(cart) {
            localStorage.setItem('qimaPhoneCart', JSON.stringify(cart));
            updateCartCount();
        }

        function addToCart(product) {
            const cart = getCart();
            const existingItem = cart.find(item => item.id === product.id);
            
            if (existingItem) {
                existingItem.quantity += 1;
                showNotification(`تم زيادة كمية ${product.name} إلى ${existingItem.quantity}`);
            } else {
                cart.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    image: product.image,
                    quantity: 1
                });
                showNotification(`تم إضافة ${product.name} إلى السلة`);
            }
            
            saveCart(cart);
            
            // تحديث زر المنتج
            const button = document.querySelector(`.add-to-cart[data-id="${product.id}"]`);
            if (button) {
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check"></i> مضاف';
                button.classList.add('added');
                
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.classList.remove('added');
                }, 2000);
            }
        }

        function calculateProductsTotal() {
            const cart = getCart();
            return cart.reduce((total, item) => total + (item.price * item.quantity), 0);
        }

        function calculateTotal() {
            const productsTotal = calculateProductsTotal();
            const shipping = 40;
            const discount = getDiscount();
            
            let total = productsTotal + shipping;
            if (discount > 0) {
                total -= discount;
            }
            
            return {
                products: productsTotal,
                shipping: shipping,
                discount: discount,
                total: Math.max(0, total)
            };
        }

        function updateCartCount() {
            const cart = getCart();
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            
            document.querySelectorAll('.cart-count, #headerCartCount, #mobileCartCount, #bottomCartCount').forEach(counter => {
                if (counter) counter.textContent = totalItems;
            });
        }

        // ========================
        // نظام الكوبونات
        // ========================
        function getDiscount() {
            return parseFloat(localStorage.getItem('qimaPhoneDiscount')) || 0;
        }

        // ========================
        // نظام الطلب عبر الواتساب
        // ========================
        function completeOrder() {
            const cart = getCart();
            
            if (cart.length === 0) {
                showNotification('السلة فارغة، أضف منتجات أولاً');
                return;
            }
            
            let orderDetails = `*🚀 طلب جديد من متجر قيمة فون*\n\n`;
            orderDetails += `📅 *التاريخ:* ${new Date().toLocaleDateString('ar-EG')}\n`;
            orderDetails += `⏰ *الوقت:* ${new Date().toLocaleTimeString('ar-EG')}\n\n`;
            orderDetails += `🛒 *المنتجات المطلوبة:*\n`;
            orderDetails += `══════════════════════\n\n`;
            
            const totalInfo = calculateTotal();
            
            let itemCount = 1;
            cart.forEach((item) => {
                const itemTotal = item.price * item.quantity;
                
                orderDetails += `*${itemCount}. ${item.name}*\n`;
                orderDetails += `   🔹 الكمية: ${item.quantity}\n`;
                orderDetails += `   🔹 السعر: ${item.price} جنيه\n`;
                orderDetails += `   🔹 الإجمالي: ${itemTotal} جنيه\n\n`;
                itemCount++;
            });
            
            orderDetails += `══════════════════════\n`;
            orderDetails += `💰 *إجمالي المنتجات:* ${totalInfo.products} جنيه\n`;
            orderDetails += `🚚 *مصاريف التوصيل:* ${totalInfo.shipping} جنيه\n`;
            
            if (totalInfo.discount > 0) {
                orderDetails += `🎁 *الخصم (13%):* -${totalInfo.discount} جنيه\n`;
                orderDetails += `══════════════════════\n`;
            }
            
            orderDetails += `💰 *الإجمالي الكلي:* ${totalInfo.total} جنيه\n\n`;
            orderDetails += `🎟️ *كود الخصم:*\n`;
            orderDetails += `   يمكنك استخدام الكود: *خصم13*\n`;
            orderDetails += `   للحصول على خصم 13% على طلبك\n\n`;
            orderDetails += `📞 *للتواصل:* 01068917317 / 01553453491\n\n`;
            orderDetails += `شكراً لثقتكم بمتجر قيمة فون 🫶\n`;
            orderDetails += `نتمنى لكم تجربة شراء ممتعة ❤️`;
            
            const encodedMessage = encodeURIComponent(orderDetails);
            const whatsappUrl = `https://wa.me/+201068917317?text=${encodedMessage}`;
            
            window.open(whatsappUrl, '_blank');
            
            showNotification('يتم تحويلك إلى الواتساب لإتمام الطلب...');
            
            setTimeout(() => {
                localStorage.setItem('qimaPhoneCart', JSON.stringify([]));
                localStorage.setItem('qimaPhoneDiscount', '0');
                updateCartCount();
                
                if (window.location.pathname.includes('cart.php')) {
                    window.location.reload();
                }
            }, 1000);
        }

        // ========================
        // خدمات مساعدة
        // ========================
        function initProductButtons() {
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('add-to-cart') || e.target.closest('.add-to-cart')) {
                    const button = e.target.classList.contains('add-to-cart') ? e.target : e.target.closest('.add-to-cart');
                    const productCard = button.closest('.product-card');
                    
                    if (productCard) {
                        e.preventDefault();
                        e.stopPropagation();
                        
                        const product = {
                            id: productCard.dataset.id || Date.now().toString(),
                            name: productCard.querySelector('.product-title')?.textContent || 'منتج',
                            price: parseFloat(productCard.dataset.price) || 0,
                            image: productCard.querySelector('img')?.src || ''
                        };
                        
                        addToCart(product);
                    }
                }
                
                if (e.target.classList.contains('checkout-btn') || e.target.closest('.checkout-btn')) {
                    e.preventDefault();
                    completeOrder();
                }
            });
        }

        function showNotification(message) {
            const notification = document.createElement('div');
            notification.className = 'notification';
            notification.textContent = message;
            
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
                color: white;
                padding: 15px 25px;
                border-radius: 12px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                z-index: 10000;
                transform: translateX(100%);
                opacity: 0;
                transition: transform 0.3s ease, opacity 0.3s ease;
                font-weight: 500;
                max-width: 300px;
                text-align: right;
                direction: rtl;
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
                notification.style.opacity = '1';
            }, 10);
            
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                notification.style.opacity = '0';
                
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }
    </script>
</body>
</html>