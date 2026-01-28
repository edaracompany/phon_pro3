<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المنتجات - قيمة فون</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="products.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap">
    
    <!-- CSS مضمن للتجاوب -->
    <style>
        /* ========================
           إصلاحات التجاوب للهاتف
        ========================= */
        
        /* تحسين شريط البحث والفلاتر للجوال */
        .products-controls {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .search-input {
            width: 100%;
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 25px;
            font-size: 1rem;
            font-family: 'Cairo', sans-serif;
            transition: all 0.3s ease;
            background: white;
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .filter-select {
            width: 100%;
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 25px;
            font-size: 1rem;
            font-family: 'Cairo', sans-serif;
            background: white;
            color: #333;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: left 15px center;
            background-size: 15px;
            padding-right: 15px;
            padding-left: 40px;
        }
        
        .price-slider-wrapper {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .price-slider-wrapper label {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        
        #priceRange {
            width: 100%;
            height: 8px;
            -webkit-appearance: none;
            background: #e0e0e0;
            border-radius: 4px;
            outline: none;
        }
        
        #priceRange::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 22px;
            height: 22px;
            background: var(--primary-color);
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        #priceRange::-moz-range-thumb {
            width: 22px;
            height: 22px;
            background: var(--primary-color);
            border-radius: 50%;
            cursor: pointer;
            border: none;
        }
        
        #priceValue {
            font-weight: 600;
            color: var(--primary-color);
            font-size: 1.1rem;
            text-align: center;
            padding: 5px;
            background: white;
            border-radius: 20px;
            border: 2px solid var(--primary-color);
            min-width: 120px;
            align-self: center;
        }
        
        /* تحسين شبكة المنتجات للجوال */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            padding: 10px;
        }
        
        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .product-image {
            position: relative;
            height: 220px;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .product-card:hover .product-image img {
            transform: scale(1.05);
        }
        
        .favorite-btn {
            position: absolute;
            top: 15px;
            left: 15px;
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.2rem;
            color: #ccc;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        .favorite-btn:hover,
        .favorite-btn.active {
            color: #e74c3c;
            transform: scale(1.1);
        }
        
        .product-info {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .product-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: #333;
            line-height: 1.4;
            min-height: 55px;
        }
        
        .product-description {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 15px;
            flex-grow: 1;
        }
        
        .product-price {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 15px;
            text-align: center;
        }
        
        .add-to-cart {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 14px 20px;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Cairo', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
        }
        
        .add-to-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .add-to-cart.added {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
        }
        
        /* رسالة عدم وجود منتجات */
        .no-products, .no-results {
            grid-column: 1 / -1;
            text-align: center;
            padding: 50px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .no-products i, .no-results i {
            font-size: 4rem;
            color: #ccc;
            margin-bottom: 20px;
        }
        
        .no-products h3, .no-results h3 {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 10px;
        }
        
        .no-products p, .no-results p {
            color: #666;
            margin-bottom: 25px;
            font-size: 1.1rem;
        }
        
        .btn-refresh, .btn-refresh {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Cairo', sans-serif;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .btn-refresh:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        /* رسالة الخطأ */
        .error-message {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px 20px;
            background: #fff3cd;
            border-radius: 15px;
            border: 2px solid #ffeaa7;
        }
        
        .error-message i {
            font-size: 3.5rem;
            color: #e74c3c;
            margin-bottom: 20px;
        }
        
        .error-message h3 {
            font-size: 1.6rem;
            color: #d63031;
            margin-bottom: 10px;
        }
        
        .error-message p {
            color: #666;
            margin-bottom: 10px;
        }
        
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
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        /* تحسينات للجوال */
        @media (max-width: 768px) {
            .products-controls {
                padding: 15px;
                gap: 12px;
            }
            
            .search-input,
            .filter-select {
                padding: 10px 15px;
                font-size: 0.95rem;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 20px;
                padding: 5px;
            }
            
            .product-image {
                height: 200px;
            }
            
            .product-title {
                font-size: 1.2rem;
                min-height: 50px;
            }
            
            .product-price {
                font-size: 1.5rem;
            }
            
            .add-to-cart {
                padding: 12px 15px;
                font-size: 0.95rem;
            }
            
            .whatsapp-float {
                bottom: 110px;
                left: 15px;
                width: 50px;
                height: 50px;
                font-size: 1.5rem;
            }
            
            /* التنقل السفلي للجوال */
            .bottom-nav {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                background: white;
                display: flex;
                justify-content: space-around;
                padding: 10px 5px;
                box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
                z-index: 999;
                border-top: 1px solid #eee;
            }
            
            .nav-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                text-decoration: none;
                color: #666;
                font-size: 0.8rem;
                padding: 8px 10px;
                border-radius: 10px;
                transition: all 0.3s ease;
                flex: 1;
                max-width: 100px;
            }
            
            .nav-item i {
                font-size: 1.3rem;
                margin-bottom: 5px;
            }
            
            .nav-item.active {
                color: var(--primary-color);
                background: rgba(102, 126, 234, 0.1);
            }
            
            .nav-item .badge {
                position: absolute;
                top: 0;
                right: 5px;
                background: #e74c3c;
                color: white;
                font-size: 0.7rem;
                width: 18px;
                height: 18px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
            }
        }
        
        @media (max-width: 576px) {
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
                gap: 15px;
            }
            
            .product-image {
                height: 180px;
            }
            
            .product-info {
                padding: 15px;
            }
            
            .product-title {
                font-size: 1.1rem;
                min-height: 45px;
            }
            
            .product-description {
                font-size: 0.9rem;
            }
            
            .product-price {
                font-size: 1.4rem;
            }
            
            .add-to-cart {
                padding: 10px 12px;
                font-size: 0.9rem;
            }
            
            .no-products, .no-results {
                padding: 30px 15px;
            }
            
            .no-products i, .no-results i {
                font-size: 3rem;
            }
            
            .no-products h3, .no-results h3 {
                font-size: 1.5rem;
            }
            
            .whatsapp-float {
                bottom: 90px;
                left: 10px;
                width: 45px;
                height: 45px;
                font-size: 1.3rem;
            }
        }
        
        @media (max-width: 400px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .product-card {
                max-width: 100%;
            }
            
            .nav-item {
                font-size: 0.7rem;
                padding: 5px;
            }
            
            .nav-item i {
                font-size: 1.1rem;
            }
        }
        
        /* ========================
           تحسينات التحميل
        ========================= */
        .loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease;
        }
        
        .loading-screen.hidden {
            opacity: 0;
            pointer-events: none;
        }
        
        .loader {
            position: relative;
            margin-bottom: 20px;
        }
        
        .phone-icon img {
            animation: pulse 1.5s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }
        
        .loading-text {
            font-size: 1.2rem;
            color: var(--primary-color);
            font-weight: 600;
            animation: fadeInOut 2s infinite;
        }
        
        @keyframes fadeInOut {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }
        .filter-select option {
    padding: 8px 12px;
    font-size: 14px;
}

.filter-select i,
.filter-select .material-icons,
.filter-select svg {
    margin-left: 8px;
    vertical-align: middle;
    font-size: 14px;
}

.filter-select svg {
    width: 16px;
    height: 16px;
    display: inline-block;
    margin-right: 6px;
}

.price-slider-wrapper i,
.price-slider-wrapper .material-icons {
    margin-left: 5px;
}
:root {
    --primary-color: #666564;
    --secondary-color: #1D1C1C;
    --bg-light: #f7f7f7;
    --card-bg: #ffffff;
}

/* شبكة المنتجات */
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 22px;
    padding: 10px 0;
}

/* كارت المنتج */
.product-card {
    background: var(--card-bg);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    transition: all 0.35s ease;
    display: flex;
    flex-direction: column;
    position: relative;
}

/* Hover Effect */
.product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 14px 35px rgba(0,0,0,0.15);
}

/* صورة المنتج */
.product-image {
    position: relative;
    background: var(--bg-light);
    padding: 18px;
    height: 220px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.product-image img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    transition: 0.4s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.08);
}

/* زر المفضلة */
.favorite-btn {
    position: absolute;
    top: 12px;
    right: 12px;
    background: #fff;
    border: none;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
    cursor: pointer;
    transition: 0.3s;
}

.favorite-btn i {
    color: var(--primary-color);
    font-size: 15px;
}

.favorite-btn:hover {
    background: var(--secondary-color);
}

.favorite-btn:hover i {
    color: #fff;
}

/* معلومات المنتج */
.product-info {
    padding: 16px 18px 20px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

/* العنوان */
.product-title {
    font-size: 15px;
    font-weight: 600;
    color: var(--secondary-color);
    margin-bottom: 6px;
    line-height: 1.4;
}

/* الوصف */
.product-description {
    font-size: 13px;
    color: #777;
    line-height: 1.6;
    margin-bottom: 12px;
    flex-grow: 1;
}

/* السعر */
.product-price {
    font-size: 18px;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 12px;
}

.product-price span {
    font-size: 13px;
    font-weight: 500;
}

/* زر السلة */
.add-to-cart {
    background: var(--secondary-color);
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 11px 14px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: 0.35s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
}

.add-to-cart i {
    font-size: 14px;
}

/* Hover الزر */
.add-to-cart:hover {
    background: var(--primary-color);
    transform: translateY(-2px);
}

/* لا يوجد منتجات */
.no-products,
.error-message {
    grid-column: 1 / -1;
    text-align: center;
    background: #fff;
    padding: 50px 20px;
    border-radius: 18px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

.no-products i,
.error-message i {
    font-size: 50px;
    color: var(--primary-color);
    margin-bottom: 15px;
}

.no-products h3,
.error-message h3 {
    color: var(--secondary-color);
    margin-bottom: 8px;
}

.no-products p,
.error-message p {
    color: #777;
    font-size: 14px;
}

/* زر تحديث */
.btn-refresh {
    margin-top: 15px;
    background: var(--secondary-color);
    color: #fff;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-refresh:hover {
    background: var(--primary-color);
}

/* موبايل */
@media (max-width: 768px) {
    .products-grid {
        gap: 15px;
    }

    .product-image {
        height: 190px;
        padding: 12px;
    }

    .product-title {
        font-size: 14px;
    }

    .product-price {
        font-size: 16px;
    }
}

/* شاشات صغيرة جدًا */
@media (max-width: 480px) {
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    }

    .add-to-cart {
        font-size: 13px;
        padding: 9px;
    }
}
/* موبايل: منتجين جنب بعض */
@media (max-width: 600px) {
    .products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .product-card {
        border-radius: 14px;
    }

    .product-image {
        height: 160px;
        padding: 10px;
    }

    .product-title {
        font-size: 13px;
    }

    .product-description {
        font-size: 12px;
        line-height: 1.4;
    }

    .product-price {
        font-size: 15px;
    }

    .add-to-cart {
        font-size: 12px;
        padding: 8px;
    }
}
/* رأس الصفحة */
.page-header {
    text-align: center;
    padding: 40px 15px 30px;
    margin-bottom: 25px;
}

/* العنوان */
.page-title {
    font-size: 28px;
    font-weight: 700;
    color: var(--secondary-color);
    margin-bottom: 8px;
    position: relative;
    display: inline-block;
}

/* خط تحت العنوان */
.page-title::after {
    content: "";
    width: 60%;
    height: 3px;
    background: var(--primary-color);
    display: block;
    margin: 8px auto 0;
    border-radius: 5px;
}

/* الوصف */
.page-description {
    font-size: 14px;
    color: #777;
    max-width: 500px;
    margin: 0 auto;
    line-height: 1.6;
}

    </style>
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
                
                <!-- القائمة الرئيسية -->
                <ul class="nav-menu" id="navMenu">
                    <li><a href="../index.php" class="nav-link"><i class="fas fa-home"></i> الرئيسية</a></li>
                    <li><a href="products.php" class="nav-link active"><i class="fas fa-box"></i> المنتجات</a></li>
                    <li><a href="cart.php" class="nav-link cart-link">
                        <i class="fas fa-shopping-cart"></i> السلة
                        <span class="cart-count" id="headerCartCount">0</span>
                    </a></li>
                </ul>

                <!-- قائمة الجوال -->
                <div class="mobile-controls">
                    <a href="cart.php" class="mobile-cart">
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
            <li><a href="products.php" class="sidebar-link active"><i class="fas fa-box"></i> المنتجات</a></li>
            <li><a href="cart.php" class="sidebar-link"><i class="fas fa-shopping-cart"></i> سلة المشتريات</a></li>
        </ul>
    </div>

    <!-- المحتوى الرئيسي -->
    <main class="main-content">
        <div class="container">
            <!-- رأس الصفحة -->
            <div class="page-header">
                <h1 class="page-title">جميع المنتجات</h1>
                <p class="page-description">اكتشف أحدث الاكسسوارات بأفضل الأسعار</p>
            </div>

            <section class="products-section">
                <div class="container">
                    <div class="section-header">
                        <h2 class="section-title">اكتشف منتجاتنا</h2>
                    </div>
 



                   <div class="products-controls">
    <input type="text" id="productSearch" placeholder="ابحث عن المنتج..." class="search-input">
    
    <select id="categoryFilter" class="filter-select">
        <option value=""><i class="fas fa-folder"></i> جميع الأقسام</option>
        <option value="powerbank"><i class="fas fa-battery-full"></i> باور بانك</option>
        <option value="charger"><i class="fas fa-charging-station"></i> شاحن</option>
        <option value="wire-earphone"><i class="fas fa-headphones-alt"></i> سماعات</option>
        <option value="headphone"><i class="fas fa-headset"></i> هيدفون</option>
        <option value="keyboard"><i class="fas fa-keyboard"></i> كيبورد</option>
        <option value="mouse"><i class="fas fa-mouse"></i> ماوس</option>
        <option value="accessory"><i class="fas fa-mobile-alt"></i> اكسسوارات</option>
    </select>

    <div class="price-slider-wrapper">
        <label><i class="fas fa-tag"></i> السعر:</label>
        <input type="range" id="priceRange" min="50" max="2000" value="2000" step="50">
        <span id="priceValue">2000 جنيه</span>
    </div>
</div>

                    <!-- شبكة عرض المنتجات -->
                    <div class="products-grid" id="productsGrid">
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
                            
                            // استعلام لجلب المنتجات من جدول products_products
                            $sql = "SELECT * FROM products_products ORDER BY created_at DESC";
                            $result = $conn->query($sql);
                            
                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    $formatted_price = number_format($row['price'], 0);
                                    $short_description = strlen($row['description']) > 50 ? 
                                        substr($row['description'], 0, 50) . "..." : 
                                        $row['description'];
                                    
                                    // استخراج الفئة من الاسم أو الوصف
                                    $category = 'accessory'; // افتراضي
                                    $name_lower = strtolower($row['name']);
                                    
                                    if (strpos($name_lower, 'باور') !== false || strpos($name_lower, 'شاحن') !== false) {
                                        $category = 'powerbank';
                                    } elseif (strpos($name_lower, 'شاحن') !== false) {
                                        $category = 'charger';
                                    } elseif (strpos($name_lower, 'سماعة') !== false || strpos($name_lower, 'ايربود') !== false) {
                                        $category = 'wire-earphone';
                                    } elseif (strpos($name_lower, 'هيدفون') !== false || strpos($name_lower, 'رأس') !== false) {
                                        $category = 'headphone';
                                    } elseif (strpos($name_lower, 'كيبورد') !== false || strpos($name_lower, 'لوحة') !== false) {
                                        $category = 'keyboard';
                                    } elseif (strpos($name_lower, 'ماوس') !== false) {
                                        $category = 'mouse';
                                    }
                                    
                                    echo '
                                    <div class="product-card" data-id="' . $row['id'] . '" data-category="' . $category . '" data-price="' . $row['price'] . '">
                                        <div class="product-image">
                                            <img src="' . ($row['image'] ?: 'https://via.placeholder.com/300x300?text=No+Image') . '" alt="' . htmlspecialchars($row['name']) . '" loading="lazy">
                                            <button class="favorite-btn" data-id="' . $row['id'] . '">
                                                <i class="fas fa-heart"></i>
                                            </button>
                                        </div>
                                        <div class="product-info">
                                            <h3 class="product-title">' . htmlspecialchars($row['name']) . '</h3>
                                            <p class="product-description">' . htmlspecialchars($short_description) . '</p>
                                            <div class="product-price">' . $formatted_price . ' <span>جنيه</span></div>
                                            <button class="add-to-cart" data-id="' . $row['id'] . '">
                                                <i class="fas fa-cart-plus"></i> أضف إلى السلة
                                            </button>
                                        </div>
                                    </div>';
                                }
                            } else {
                                echo '<div class="no-products">
                                        <i class="fas fa-box-open"></i>
                                        <h3>لا توجد منتجات حالياً</h3>
                                        <p>سيتم إضافة منتجات قريباً</p>
                                        <button onclick="window.location.reload()" class="btn-refresh">
                                            <i class="fas fa-redo"></i> تحديث الصفحة
                                        </button>
                                      </div>';
                            }
                            
                            $conn->close();
                            
                        } catch (Exception $e) {
                            echo '<div class="error-message">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    <h3>حدث خطأ في الاتصال بقاعدة البيانات</h3>
                                    <p>' . $e->getMessage() . '</p>
                                    <p>يتم الآن عرض منتجات تجريبية</p>
                                  </div>';
                            
                            // عرض المنتجات الافتراضية في حالة الخطأ
                            $default_products = [
                                [
                                    'id' => 1,
                                    'name' => 'باور بانك جيروم 10000mAh',
                                    'price' => 249,
                                    'category' => 'powerbank',
                                    'image' => 'https://elmohandesstore.com/wp-content/uploads/2023/10/532304a8-b8e3-4ede-a34c-30f5734d2633-1545-00000152498abd7c.jpeg',
                                    'description' => 'شحن سريع، سعة عالية، تصميم عملي'
                                ],
                                [
                                    'id' => 2,
                                    'name' => 'شاحن سريع Quick Charge',
                                    'price' => 89,
                                    'category' => 'charger',
                                    'image' => 'https://elmohandesstore.com/wp-content/uploads/2024/01/6c7a12ff-6f7a-40b4-9bb9-81bd7aa01851-847-0000006f34ff7ead-1.jpeg',
                                    'description' => 'شاحن USB-C قوي يدعم الشحن السريع'
                                ],
                                [
                                    'id' => 3,
                                    'name' => 'سماعة سلكية أيربودز',
                                    'price' => 149,
                                    'category' => 'wire-earphone',
                                    'image' => 'https://i.pinimg.com/originals/c9/5e/a2/c95ea2616047a11138cb6bea77a8ba02.jpg',
                                    'description' => 'صوت نقي، راحة مثالية'
                                ]
                            ];
                            
                            foreach ($default_products as $product) {
                                echo '
                                <div class="product-card" data-id="' . $product['id'] . '" data-category="' . $product['category'] . '" data-price="' . $product['price'] . '">
                                    <div class="product-image">
                                        <img src="' . $product['image'] . '" alt="' . htmlspecialchars($product['name']) . '" loading="lazy">
                                        <button class="favorite-btn" data-id="' . $product['id'] . '">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-title">' . htmlspecialchars($product['name']) . '</h3>
                                        <p class="product-description">' . htmlspecialchars($product['description']) . '</p>
                                        <div class="product-price">' . $product['price'] . ' <span>جنيه</span></div>
                                        <button class="add-to-cart" data-id="' . $product['id'] . '">
                                            <i class="fas fa-cart-plus"></i> أضف إلى السلة
                                        </button>
                                    </div>
                                </div>';
                            }
                        }
                        ?>
                    </div>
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
                        <li><a href="../index.php">الرئيسية</a></li>
                        <li><a href="products.php">المنتجات</a></li>
                        <li><a href="cart.php">سلة المشتريات</a></li>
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
        <a href="cart.php" class="nav-item">
            <i class="fas fa-shopping-cart"></i>
            <span>السلة</span>
            <span class="badge" id="bottomCartCount">0</span>
        </a>
        <a href="products.php" class="nav-item active">
            <i class="fas fa-box"></i>
            <span>المنتجات</span>
        </a>
    </nav>

    <script>
        // ========================
        // تهيئة صفحة المنتجات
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
            
            // تهيئة الفلترة والبحث
            initProductFilters();
            
            // تحديث عدد المنتجات في السلة
            updateCartCount();
            
            // تهيئة أحداث المنتجات
            initProductEvents();
            
            // إضافة تأثيرات للمنتجات عند التمرير
            initScrollAnimations();
        });

        // ========================
        // نظام الفلترة والبحث
        // ========================
        function initProductFilters() {
            const searchInput = document.getElementById('productSearch');
            const categoryFilter = document.getElementById('categoryFilter');
            const priceRange = document.getElementById('priceRange');
            const priceValue = document.getElementById('priceValue');
            
            // تحديث سعر السلايدر
            if (priceRange && priceValue) {
                priceValue.textContent = priceRange.value + ' جنيه';
                priceRange.addEventListener('input', function() {
                    priceValue.textContent = this.value + ' جنيه';
                    filterProducts();
                });
            }
            
            // أحداث البحث والفلاتر
            if (searchInput) {
                searchInput.addEventListener('input', filterProducts);
            }
            
            if (categoryFilter) {
                categoryFilter.addEventListener('change', filterProducts);
            }
            
            // إضافة فلترة في عنوان URL إذا وجدت
            const urlParams = new URLSearchParams(window.location.search);
            const categoryFromUrl = urlParams.get('category');
            if (categoryFromUrl && categoryFilter) {
                categoryFilter.value = categoryFromUrl;
                setTimeout(filterProducts, 100);
            }
        }

        function filterProducts() {
            const searchInput = document.getElementById('productSearch');
            const categoryFilter = document.getElementById('categoryFilter');
            const priceRange = document.getElementById('priceRange');
            const products = document.querySelectorAll('.product-card');
            
            const searchTerm = searchInput ? searchInput.value.toLowerCase().trim() : '';
            const selectedCategory = categoryFilter ? categoryFilter.value : '';
            const maxPrice = priceRange ? parseInt(priceRange.value) : 2000;
            
            let visibleCount = 0;
            
            products.forEach(product => {
                const productName = product.querySelector('.product-title')?.textContent.toLowerCase() || '';
                const productCategory = product.dataset.category || '';
                const productPrice = parseInt(product.dataset.price) || 0;
                
                const matchesSearch = !searchTerm || productName.includes(searchTerm);
                const matchesCategory = !selectedCategory || productCategory === selectedCategory;
                const matchesPrice = productPrice <= maxPrice;
                
                if (matchesSearch && matchesCategory && matchesPrice) {
                    product.style.display = 'block';
                    product.style.animation = 'fadeIn 0.5s ease';
                    visibleCount++;
                } else {
                    product.style.display = 'none';
                }
            });
            
            // عرض رسالة إذا لم توجد نتائج
            showNoResultsMessage(visibleCount === 0);
        }

        function showNoResultsMessage(show) {
            const productsGrid = document.getElementById('productsGrid');
            if (!productsGrid) return;
            
            let noResultsMsg = productsGrid.querySelector('.no-results');
            
            if (show && !noResultsMsg) {
                noResultsMsg = document.createElement('div');
                noResultsMsg.className = 'no-results';
                noResultsMsg.innerHTML = `
                    <i class="fas fa-search"></i>
                    <h3>لا توجد نتائج</h3>
                    <p>لم نعثر على منتجات تطابق بحثك. حاول استخدام كلمات أخرى.</p>
                    <button onclick="resetFilters()" class="btn-refresh">
                        <i class="fas fa-redo"></i> عرض جميع المنتجات
                    </button>
                `;
                noResultsMsg.style.animation = 'fadeIn 0.5s ease';
                productsGrid.appendChild(noResultsMsg);
            } else if (!show && noResultsMsg) {
                noResultsMsg.style.animation = 'fadeOut 0.3s ease';
                setTimeout(() => {
                    if (noResultsMsg && noResultsMsg.parentNode) {
                        noResultsMsg.parentNode.removeChild(noResultsMsg);
                    }
                }, 300);
            }
        }

        function resetFilters() {
            const searchInput = document.getElementById('productSearch');
            const categoryFilter = document.getElementById('categoryFilter');
            const priceRange = document.getElementById('priceRange');
            const priceValue = document.getElementById('priceValue');
            
            if (searchInput) searchInput.value = '';
            if (categoryFilter) categoryFilter.value = '';
            if (priceRange) {
                priceRange.value = 2000;
                if (priceValue) priceValue.textContent = '2000 جنيه';
            }
            
            filterProducts();
        }

        // ========================
        // أحداث المنتجات
        // ========================
        function initProductEvents() {
            document.addEventListener('click', function(e) {
                // زر إضافة للسلة
                if (e.target.classList.contains('add-to-cart') || e.target.closest('.add-to-cart')) {
                    const button = e.target.classList.contains('add-to-cart') ? 
                                  e.target : e.target.closest('.add-to-cart');
                    const productCard = button.closest('.product-card');
                    
                    if (productCard) {
                        const productId = productCard.dataset.id;
                        const productName = productCard.querySelector('.product-title')?.textContent || 'منتج';
                        const productPrice = parseFloat(productCard.dataset.price) || 0;
                        const productImage = productCard.querySelector('img')?.src || '';
                        
                        const product = {
                            id: productId,
                            name: productName,
                            price: productPrice,
                            image: productImage
                        };
                        
                        addToCart(product);
                    }
                }
                
                // زر المفضلة
                if (e.target.classList.contains('favorite-btn') || e.target.closest('.favorite-btn')) {
                    const button = e.target.classList.contains('favorite-btn') ? 
                                  e.target : e.target.closest('.favorite-btn');
                    toggleFavorite(button);
                }
                
                // النقر على المنتج لفتح تفاصيل
                if (e.target.closest('.product-card') && !e.target.closest('.add-to-cart') && !e.target.closest('.favorite-btn')) {
                    const productCard = e.target.closest('.product-card');
                    const productId = productCard.dataset.id;
                    // يمكنك هنا إضافة فتح صفحة تفاصيل المنتج
                    // window.location.href = `product-details.php?id=${productId}`;
                }
            });
            
            // تأثيرات التمرير على المنتجات
            const productCards = document.querySelectorAll('.product-card');
            productCards.forEach(card => {
                card.addEventListener('touchstart', function() {
                    this.style.transform = 'scale(0.98)';
                });
                
                card.addEventListener('touchend', function() {
                    this.style.transform = 'scale(1)';
                });
            });
        }

        function toggleFavorite(button) {
            button.classList.toggle('active');
            
            const productId = button.dataset.id;
            const productName = button.closest('.product-card')?.querySelector('.product-title')?.textContent || 'المنتج';
            
            if (button.classList.contains('active')) {
                button.innerHTML = '<i class="fas fa-heart" style="color:#e74c3c"></i>';
                showNotification(`تم إضافة "${productName}" إلى المفضلة`);
                button.style.animation = 'heartBeat 0.5s ease';
            } else {
                button.innerHTML = '<i class="fas fa-heart"></i>';
                showNotification(`تم إزالة "${productName}" من المفضلة`);
            }
        }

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
            
            // تحديث زر المنتج
            const button = document.querySelector(`.add-to-cart[data-id="${product.id}"]`);
            if (button) {
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check"></i> مضاف';
                button.classList.add('added');
                button.style.animation = 'bounce 0.5s ease';
                
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.classList.remove('added');
                    button.style.animation = '';
                }, 2000);
            }
            
            // تأثير اهتزاز السلة
            const cartIcons = document.querySelectorAll('.cart-link, .mobile-cart');
            cartIcons.forEach(icon => {
                icon.style.animation = 'shake 0.5s ease';
                setTimeout(() => {
                    icon.style.animation = '';
                }, 500);
            });
        }

        function updateCartCount() {
            const cart = getCart();
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            
            document.querySelectorAll('.cart-count, #headerCartCount, #mobileCartCount, #bottomCartCount').forEach(counter => {
                if (counter) counter.textContent = totalItems;
            });
        }

        // ========================
        // تأثيرات التمرير
        // ========================
        function initScrollAnimations() {
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);
            
            // تطبيق التأثير على جميع المنتجات
            document.querySelectorAll('.product-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(card);
            });
        }

        // ========================
        // خدمات مساعدة
        // ========================
        function showNotification(message) {
            // إزالة أي إشعارات سابقة
            const oldNotifications = document.querySelectorAll('.notification');
            oldNotifications.forEach(notification => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            });
            
            // إنشاء إشعار جديد
            const notification = document.createElement('div');
            notification.className = 'notification';
            notification.textContent = message;
            
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(135deg, #666564 0%,  #1D1C1C 100%);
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
                font-family: 'Cairo', sans-serif;
                font-size: 0.95rem;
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
    
    <!-- أنيميشن CSS إضافية -->
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
        
        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        @keyframes heartBeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
    </style>
</body>
</html>