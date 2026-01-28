<?php
header('Content-Type: application/json; charset=utf-8');

// إعداد اتصال قاعدة البيانات
$host = 'localhost';
$username = 'u334145118_root'; // ضع اسم المستخدم الخاص بك
$password = 'tbpgd:>BI8;G'; // ضع كلمة المرور الخاصة بك
$database = 'u334145118_phonevalue';

// إنشاء الاتصال
$conn = new mysqli($host, $username, $password, $database);

// التحقق من الاتصال
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'فشل الاتصال بقاعدة البيانات: ' . $conn->connect_error]));
}

// تعيين ترميز الأحرف
$conn->set_charset("utf8mb4");

// الحصول على نوع الإجراء
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_index_products':
        getIndexProducts($conn);
        break;
        
    case 'get_products_products':
        getProductsProducts($conn);
        break;
        
    case 'get_product':
        getProduct($conn);
        break;
        
    case 'add_product':
        addProduct($conn);
        break;
        
    case 'update_product':
        updateProduct($conn);
        break;
        
    case 'delete_product':
        deleteProduct($conn);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'إجراء غير معروف']);
        break;
}

// دالة للحصول على منتجات الصفحة الرئيسية
function getIndexProducts($conn) {
    $sql = "SELECT * FROM products_index ORDER BY created_at DESC";
    $result = $conn->query($sql);
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    
    echo json_encode($products);
}

// دالة للحصول على منتجات صفحة المنتجات
function getProductsProducts($conn) {
    $sql = "SELECT * FROM products_products ORDER BY created_at DESC";
    $result = $conn->query($sql);
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    
    echo json_encode($products);
}

// دالة للحصول على منتج محدد
function getProduct($conn) {
    $id = $_GET['id'] ?? 0;
    $table = $_GET['table'] ?? '';
    
    if (!in_array($table, ['products_index', 'products_products'])) {
        echo json_encode(['success' => false, 'message' => 'جدول غير صالح']);
        return;
    }
    
    $sql = "SELECT * FROM $table WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        echo json_encode(['success' => true, 'product' => $row]);
    } else {
        echo json_encode(['success' => false, 'message' => 'المنتج غير موجود']);
    }
}

// دالة لإضافة منتج جديد
function addProduct($conn) {
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? 0;
    $description = $_POST['description'] ?? '';
    $image = $_POST['image'] ?? '';
    $page = $_POST['page'] ?? '';
    
    // تحديد الجدول المناسب بناءً على موقع العرض
    $table = ($page == 'index') ? 'products_index' : 'products_products';
    
    // التحقق من البيانات
    if (empty($name) || empty($price) || empty($page)) {
        echo json_encode(['success' => false, 'message' => 'يرجى ملء جميع الحقول المطلوبة']);
        return;
    }
    
    // إعداد الاستعلام
    $sql = "INSERT INTO $table (name, price, description, image, page) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdsss", $name, $price, $description, $image, $page);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'تم إضافة المنتج بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'فشل إضافة المنتج: ' . $stmt->error]);
    }
}

// دالة لتحديث منتج
function updateProduct($conn) {
    $id = $_POST['id'] ?? 0;
    $table = $_POST['table'] ?? '';
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? 0;
    $description = $_POST['description'] ?? '';
    $image = $_POST['image'] ?? '';
    
    // التحقق من البيانات
    if (!in_array($table, ['products_index', 'products_products'])) {
        echo json_encode(['success' => false, 'message' => 'جدول غير صالح']);
        return;
    }
    
    if (empty($name) || empty($price)) {
        echo json_encode(['success' => false, 'message' => 'يرجى ملء جميع الحقول المطلوبة']);
        return;
    }
    
    // إعداد الاستعلام
    $sql = "UPDATE $table SET name = ?, price = ?, description = ?, image = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdssi", $name, $price, $description, $image, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'تم تحديث المنتج بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'فشل تحديث المنتج: ' . $stmt->error]);
    }
}

// دالة لحذف منتج
function deleteProduct($conn) {
    $id = $_POST['id'] ?? 0;
    $table = $_POST['table'] ?? '';
    
    // التحقق من البيانات
    if (!in_array($table, ['products_index', 'products_products'])) {
        echo json_encode(['success' => false, 'message' => 'جدول غير صالح']);
        return;
    }
    
    // إعداد الاستعلام
    $sql = "DELETE FROM $table WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'تم حذف المنتج بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'فشل حذف المنتج: ' . $stmt->error]);
    }
}

// إغلاق الاتصال
$conn->close();
?>