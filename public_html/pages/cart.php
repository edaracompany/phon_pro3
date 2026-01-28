<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سلة المشتريات - قيمة فون</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="cart.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap">
</head>
<body>
    <!-- شاشة التحميل -->
    <div class="loading-screen" id="loadingScreen">
        <div class="loader">
            <div class="phone-icon">
                <img src="img/kd.png" alt="هاتف" style="width: 100px; height: 100px;">
            </div>
        </div>
        <div class="loading-text">جاري التحميل...</div>
    </div>

    <!-- التنقل العلوي -->
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <div class="logo-section">
                    <a href="../index.php" class="logo">
                        <div class="logo-image">
                            <img src="img/kd.png" alt="لوجو قيمة فون" style="width: 50px; height: 50px;">
                        </div>
                        <div class="logo-text">
                            <span class="brand-name">قيمة فون</span>
                            <span class="tagline">أفضل العروض على اكسسوارات الهواتف</span>
                        </div>
                    </a>
                </div>

                <ul class="nav-menu" id="navMenu">
                    <li><a href="../index.php" class="nav-link"><i class="fas fa-home"></i> الرئيسية</a></li>
                    <li><a href="products.php" class="nav-link"><i class="fas fa-box"></i> المنتجات</a></li>
                    <li><a href="cart.php" class="nav-link cart-link active">
                        <i class="fas fa-shopping-cart"></i> السلة
                        <span class="cart-count" id="headerCartCount">0</span>
                    </a></li>
                </ul>

                <div class="mobile-controls">
                    <a href="cart.php" class="mobile-cart active">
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
                    <a href="login.php" class="login-link">سجل الدخول للوصول لجميع المزايا</a>
                </div>
            </div>
        </div>
        <ul class="sidebar-menu">
            <li><a href="../index.php" class="sidebar-link"><i class="fas fa-home"></i> الرئيسية</a></li>
            <li><a href="products.php" class="sidebar-link"><i class="fas fa-box"></i> المنتجات</a></li>
            <li><a href="cart.php" class="sidebar-link active"><i class="fas fa-shopping-cart"></i> سلة المشتريات</a></li>
        </ul>
    </div>

    <!-- المحتوى الرئيسي -->
    <main class="main-content cart-page">
        <div class="container">
            <!-- رأس الصفحة -->
            <div class="page-header">
                <h1 class="page-title">سلة المشتريات</h1>
                <p class="page-description">راجع مشترياتك وأكمل عملية الشراء</p>
            </div>

            <div class="cart-container" id="cartContainer">
                <!-- محتوى السلة سيتم تعبئته بواسطة JavaScript -->
            </div>

            <!-- منتجات مقترحة -->
            <section class="suggested-products">
                <h2 class="section-title">منتجات قد تعجبك</h2>
                <div class="products-grid" id="suggestedProducts">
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
                        
                        // استعلام لجلب 6 منتجات عشوائية (3 من products_index و 3 من products_products)
                        $sql = "(
                            SELECT *, 'index' as source_table FROM products_index 
                            ORDER BY RAND() 
                            LIMIT 3
                        ) 
                        UNION 
                        (
                            SELECT *, 'products' as source_table FROM products_products 
                            ORDER BY RAND() 
                            LIMIT 3
                        )
                        ORDER BY RAND()
                        LIMIT 6";
                        
                        $result = $conn->query($sql);
                        
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                $formatted_price = number_format($row['price'], 0);
                                $short_description = strlen($row['description']) > 30 ? 
                                    substr($row['description'], 0, 30) . "..." : 
                                    $row['description'];
                                
                                echo '
                                <div class="product-card" data-id="' . $row['id'] . '" data-price="' . $row['price'] . '">
                                    <div class="product-image">
                                        <img src="' . ($row['image'] ?: 'https://via.placeholder.com/300x300?text=No+Image') . '" alt="' . htmlspecialchars($row['name']) . '" loading="lazy">
                                        <button class="favorite-btn" data-id="' . $row['id'] . '">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                        <span class="product-badge">' . ($row['source_table'] == 'index' ? 'الرئيسية' : 'المنتجات') . '</span>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-title">' . htmlspecialchars($row['name']) . '</h3>
                                        <p class="product-description">' . htmlspecialchars($short_description) . '</p>
                                        <div class="product-footer">
                                            <span class="product-price">' . $formatted_price . ' <span>جنيه</span></span>
                                            <button class="add-to-cart" data-id="' . $row['id'] . '">
                                                <i class="fas fa-cart-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>';
                            }
                        } else {
                            echo '<p class="no-suggested-products">لا توجد منتجات مقترحة حالياً</p>';
                        }
                        
                        $conn->close();
                        
                    } catch (Exception $e) {
                        echo '<p class="error">حدث خطأ في تحميل المنتجات المقترحة: ' . $e->getMessage() . '</p>';
                    }
                    ?>
                </div>
            </section>
        </div>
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
        <a href="../index.php" class="nav-item">
            <i class="fas fa-home"></i>
            <span>الرئيسية</span>
        </a>
        <a href="cart.php" class="nav-item active">
            <i class="fas fa-shopping-cart"></i>
            <span>السلة</span>
            <span class="badge" id="bottomCartCount">0</span>
        </a>
        <a href="products.php" class="nav-item">
            <i class="fas fa-box"></i>
            <span>المنتجات</span>
        </a>
    </nav>

    <!-- JavaScript -->
    <script>
        // ========================
        // تهيئة صفحة السلة
        // ========================
        document.addEventListener('DOMContentLoaded', function() {
            // إخفاء شاشة التحميل
            const loadingScreen = document.getElementById('loadingScreen');
            setTimeout(() => {
                loadingScreen.classList.add('hidden');
                setTimeout(() => {
                    loadingScreen.style.display = 'none';
                }, 500);
            }, 1000);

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

            // تحميل محتوى السلة
            loadCartItems();
            updateCartCount();

            // إضافة أحداث للأزرار
            initCartEvents();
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

        function calculateProductsTotal() {
            const cart = getCart();
            return cart.reduce((total, item) => total + (item.price * item.quantity), 0);
        }

        function calculateTotal() {
            const productsTotal = calculateProductsTotal();
            const shipping = 40; // 40 جنيه توصيل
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

        function getDiscount() {
            return parseFloat(localStorage.getItem('qimaPhoneDiscount')) || 0;
        }

        function saveDiscount(amount) {
            localStorage.setItem('qimaPhoneDiscount', amount.toString());
        }

        // ========================
        // تحميل وتحديث واجهة السلة
        // ========================
        function loadCartItems() {
            const cartContainer = document.getElementById('cartContainer');
            const cart = getCart();
            
            if (!cartContainer) return;
            
            if (cart.length === 0) {
                cartContainer.innerHTML = `
                    <div class="empty-cart">
                        <div class="empty-cart-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h3>سلة المشتريات فارغة</h3>
                        <p>لم تقم بإضافة أي منتجات إلى سلة المشتريات</p>
                        <a href="products.php" class="btn-primary">
                            <i class="fas fa-shopping-bag"></i> تصفح المنتجات
                        </a>
                    </div>
                `;
                return;
            }
            
            const totalInfo = calculateTotal();
            const discount = getDiscount();
            const discountApplied = discount > 0;
            
            let cartHTML = `
                <div class="cart-items">
                    <div class="cart-header">
                        <div class="header-product">المنتج</div>
                        <div class="header-price">السعر</div>
                        <div class="header-quantity">الكمية</div>
                        <div class="header-total">الإجمالي</div>
                        <div class="header-remove"></div>
                    </div>
            `;
            
            cart.forEach((item) => {
                const itemTotal = item.price * item.quantity;
                
                cartHTML += `
                    <div class="cart-item" data-id="${item.id}">
                        <div class="item-product">
                            <img src="${item.image}" alt="${item.name}" class="item-image" onerror="this.src='https://via.placeholder.com/300x300?text=No+Image'">
                            <div class="item-info">
                                <h4 class="item-name">${item.name}</h4>
                            </div>
                        </div>
                        <div class="item-price">${item.price} جنيه</div>
                        <div class="item-quantity">
                            <button class="quantity-btn quantity-minus">
                                <i class="fas fa-minus"></i>
                            </button>
                            <span class="quantity-value">${item.quantity}</span>
                            <button class="quantity-btn quantity-plus">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <div class="item-total">${itemTotal} جنيه</div>
                        <div class="item-remove">
                            <button class="remove-item" title="حذف المنتج">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
            });
            
            cartHTML += `
                </div>
                
                <!-- قسم الكوبون -->
                <div class="coupon-section">
                    <h3><i class="fas fa-tag"></i> كود الخصم</h3>
                    <div class="coupon-input">
                        <input type="text" id="couponCode" placeholder="أدخل كود الخصم هنا..." 
                            ${discountApplied ? 'disabled' : ''}
                            value="${discountApplied ? 'خصم13' : ''}">
                        <button class="apply-coupon" id="applyCouponBtn" ${discountApplied ? 'disabled' : ''}>
                            ${discountApplied ? '<i class="fas fa-check"></i> مطبق ✓' : '<i class="fas fa-check-circle"></i> تطبيق الكود'}
                        </button>
                    </div>
                    ${discountApplied ? `
                        <div class="coupon-success">
                            <span class="success-message">
                                <i class="fas fa-check-circle"></i> تم تطبيق خصم 13% بنجاح
                            </span>
                            <button class="remove-coupon" id="removeCouponBtn">
                                <i class="fas fa-times"></i> إزالة الخصم
                            </button>
                        </div>
                    ` : `
                        <div class="coupon-info">
                            <p><i class="fas fa-lightbulb"></i> <strong>الكود المتاح:</strong> <code>خصم13</code> - خصم 13% على إجمالي المنتجات</p>
                            <p class="coupon-hint">أدخل الكود أعلاه للحصول على خصم فوري!</p>
                        </div>
                    `}
                </div>
                
                <!-- ملخص الطلب -->
                <div class="cart-summary">
                    <h3><i class="fas fa-receipt"></i> ملخص الطلب</h3>
                    
                    <div class="summary-row">
                        <span>إجمالي المنتجات (${cart.length} منتج)</span>
                        <span class="summary-value">${totalInfo.products} جنيه</span>
                    </div>
                    
                    <div class="summary-row">
                        <span><i class="fas fa-truck"></i> مصاريف التوصيل</span>
                        <span class="summary-value">${totalInfo.shipping} جنيه</span>
                    </div>
                    
                    ${discountApplied ? `
                        <div class="summary-row discount">
                            <span><i class="fas fa-tag"></i> الخصم (13%)</span>
                            <span class="summary-value">-${totalInfo.discount} جنيه</span>
                        </div>
                    ` : ''}
                    
                    <div class="summary-row total">
                        <span><i class="fas fa-calculator"></i> الإجمالي الكلي</span>
                        <span class="summary-value">${totalInfo.total} جنيه</span>
                    </div>
                    
                    <button class="checkout-btn" id="checkoutBtn">
                        <i class="fab fa-whatsapp"></i>
                        إتمام الشراء عبر واتساب
                    </button>
                    
                    <div class="checkout-note">
                        <p><i class="fas fa-info-circle"></i> سوف يتم تحويلك إلى الواتساب لإتمام الطلب مع ممثل المبيعات</p>
                        <p><i class="fas fa-shipping-fast"></i> التوصيل خلال 2-5 أيام عمل داخل القاهرة والجيزة</p>
                        <p><i class="fas fa-phone"></i> للاستفسارات: 01068917317 - 01553453491</p>
                    </div>
                </div>
            `;
            
            cartContainer.innerHTML = cartHTML;
            
            // إضافة الأحداث بعد تحميل السلة
            setTimeout(() => {
                initCartEvents();
            }, 100);
        }

        // ========================
        // أحداث السلة
        // ========================
        function initCartEvents() {
            // زر زيادة الكمية
            document.querySelectorAll('.quantity-plus').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const cartItem = this.closest('.cart-item');
                    const productId = cartItem.dataset.id;
                    const quantityEl = cartItem.querySelector('.quantity-value');
                    let quantity = parseInt(quantityEl.textContent);
                    quantity++;
                    
                    updateQuantity(productId, quantity);
                });
            });
            
            // زر نقصان الكمية
            document.querySelectorAll('.quantity-minus').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const cartItem = this.closest('.cart-item');
                    const productId = cartItem.dataset.id;
                    const quantityEl = cartItem.querySelector('.quantity-value');
                    let quantity = parseInt(quantityEl.textContent);
                    
                    if (quantity > 1) {
                        quantity--;
                        updateQuantity(productId, quantity);
                    } else {
                        removeFromCart(productId);
                    }
                });
            });
            
            // زر حذف المنتج
            document.querySelectorAll('.remove-item').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const cartItem = this.closest('.cart-item');
                    const productId = cartItem.dataset.id;
                    
                    if (confirm('هل تريد حذف هذا المنتج من السلة؟')) {
                        removeFromCart(productId);
                    }
                });
            });
            
            // زر تطبيق الكوبون
            const applyCouponBtn = document.getElementById('applyCouponBtn');
            if (applyCouponBtn) {
                applyCouponBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    applyCoupon();
                });
            }
            
            // زر إزالة الكوبون
            const removeCouponBtn = document.getElementById('removeCouponBtn');
            if (removeCouponBtn) {
                removeCouponBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    removeDiscount();
                });
            }
            
            // زر إتمام الشراء
            const checkoutBtn = document.getElementById('checkoutBtn');
            if (checkoutBtn) {
                checkoutBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    completeOrder();
                });
            }
            
            // إدخال الكوبون عند الضغط على Enter
            const couponInput = document.getElementById('couponCode');
            if (couponInput) {
                couponInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        applyCoupon();
                    }
                });
            }
            
            // أحداث المنتجات المقترحة
            document.querySelectorAll('#suggestedProducts .add-to-cart').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const productCard = this.closest('.product-card');
                    
                    if (productCard) {
                        const product = {
                            id: productCard.dataset.id,
                            name: productCard.querySelector('.product-title')?.textContent || 'منتج',
                            price: parseFloat(productCard.dataset.price) || 0,
                            image: productCard.querySelector('img')?.src || ''
                        };
                        
                        addToCart(product);
                    }
                });
            });
            
            // أحداث أزرار المفضلة
            document.querySelectorAll('.favorite-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    this.classList.toggle('active');
                    const productId = this.dataset.id;
                    const isActive = this.classList.contains('active');
                    
                    if (isActive) {
                        this.innerHTML = '<i class="fas fa-heart" style="color:#e74c3c"></i>';
                        showNotification('تم إضافة المنتج إلى المفضلة');
                    } else {
                        this.innerHTML = '<i class="fas fa-heart"></i>';
                        showNotification('تم إزالة المنتج من المفضلة');
                    }
                });
            });
        }

        function updateQuantity(productId, newQuantity) {
            if (newQuantity < 1) {
                removeFromCart(productId);
                return;
            }
            
            const cart = getCart();
            const item = cart.find(item => item.id == productId);
            
            if (item) {
                item.quantity = newQuantity;
                saveCart(cart);
                loadCartItems();
                showNotification(`تم تحديث كمية "${item.name}" إلى ${newQuantity}`);
            }
        }

        function removeFromCart(productId) {
            let cart = getCart();
            const itemIndex = cart.findIndex(item => item.id == productId);
            
            if (itemIndex > -1) {
                const itemName = cart[itemIndex].name;
                cart.splice(itemIndex, 1);
                saveCart(cart);
                loadCartItems();
                showNotification(`تم إزالة "${itemName}" من السلة`);
            }
        }

        function addToCart(product) {
            const cart = getCart();
            const existingItem = cart.find(item => item.id == product.id);
            
            if (existingItem) {
                existingItem.quantity += 1;
                showNotification(`تم زيادة كمية "${product.name}" إلى ${existingItem.quantity}`);
            } else {
                cart.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    image: product.image,
                    quantity: 1
                });
                showNotification(`تم إضافة "${product.name}" إلى السلة`);
            }
            
            saveCart(cart);
            loadCartItems();
        }

        // ========================
        // نظام الكوبونات
        // ========================
        function applyCoupon() {
            const couponInput = document.getElementById('couponCode');
            if (!couponInput) return;
            
            const couponCode = couponInput.value.trim();
            const validCoupons = ['خصم13', 'WELCOME13', 'QIMA13'];
            
            if (validCoupons.includes(couponCode.toUpperCase())) {
                const productsTotal = calculateProductsTotal();
                const discount = Math.round(productsTotal * 0.13);
                
                if (productsTotal > 0) {
                    saveDiscount(discount);
                    showNotification(`تم تطبيق الخصم بنجاح! خصم: ${discount} جنيه`);
                    loadCartItems();
                } else {
                    showNotification('لا يمكن تطبيق الكوبون على سلة فارغة');
                }
            } else {
                showNotification('كود الخصم غير صحيح. الرجاء المحاولة مرة أخرى');
                saveDiscount(0);
                loadCartItems();
            }
        }

        function removeDiscount() {
            saveDiscount(0);
            showNotification('تم إزالة الخصم');
            loadCartItems();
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
            
            if (totalInfo.discount === 0) {
                orderDetails += `🎟️ *كود الخصم المتاح:*\n`;
                orderDetails += `   يمكنك استخدام الكود: *خصم13*\n`;
                orderDetails += `   للحصول على خصم 13% على طلبك\n\n`;
            }
            
            orderDetails += `📞 *للتواصل:* 01068917317 / 01553453491\n\n`;
            orderDetails += `📍 *عنوان التوصيل:* (يرجى كتابة العنوان)\n\n`;
            orderDetails += `📝 *ملاحظات إضافية:* (اختياري)\n\n`;
            orderDetails += `شكراً لثقتكم بمتجر قيمة فون 🫶\n`;
            orderDetails += `نتمنى لكم تجربة شراء ممتعة ❤️`;
            
            const encodedMessage = encodeURIComponent(orderDetails);
            const whatsappUrl = `https://wa.me/+201068917317?text=${encodedMessage}`;
            
            // فتح نافذة جديدة للواتساب
            window.open(whatsappUrl, '_blank');
            
            showNotification('يتم تحويلك إلى الواتساب لإتمام الطلب...');
            
            // تفريغ السلة بعد إرسال الطلب
            setTimeout(() => {
                localStorage.setItem('qimaPhoneCart', JSON.stringify([]));
                localStorage.setItem('qimaPhoneDiscount', '0');
                updateCartCount();
                loadCartItems();
            }, 2000);
        }

        // ========================
        // خدمات مساعدة
        // ========================
        function updateCartCount() {
            const cart = getCart();
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            
            document.querySelectorAll('.cart-count, #headerCartCount, #mobileCartCount, #bottomCartCount').forEach(counter => {
                if (counter) counter.textContent = totalItems;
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