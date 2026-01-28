<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>داشبورد إدارة المنتجات - Phone Pro 1</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
        }
        .sidebar {
            background-color: #343a40;
            min-height: 100vh;
            color: white;
            padding: 0;
        }
        .sidebar a {
            color: #ddd;
            text-decoration: none;
            padding: 15px;
            display: block;
            border-bottom: 1px solid #4a5056;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #495057;
            color: white;
        }
        .sidebar a i {
            margin-left: 10px;
        }
        .main-content {
            padding: 20px;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .btn-custom {
            background-color: #0d6efd;
            color: white;
            border-radius: 5px;
            padding: 8px 20px;
        }
        .btn-custom:hover {
            background-color: #0b5ed7;
            color: white;
        }
        .table th {
            background-color: #f1f1f1;
            font-weight: bold;
        }
        .badge-index {
            background-color: #17a2b8;
        }
        .badge-products {
            background-color: #28a745;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- الشريط الجانبي -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="p-3 text-center bg-dark">
                    <h4><i class="bi bi-phone"></i> Phone Pro 1</h4>
                    <p class="text-muted">داشبورد الإدارة</p>
                </div>
                <nav class="nav flex-column">
                    <a href="#index" class="nav-link active" onclick="showTab('index')">
                        <i class="bi bi-house-door"></i> منتجات الصفحة الرئيسية
                    </a>
                    <a href="#products" class="nav-link" onclick="showTab('products')">
                        <i class="bi bi-grid"></i> منتجات صفحة المنتجات
                    </a>
                    <a href="#add" class="nav-link" onclick="showTab('add')">
                        <i class="bi bi-plus-circle"></i> إضافة منتج جديد
                    </a>
                </nav>
            </div>

            <!-- المحتوى الرئيسي -->
            <div class="col-md-9 col-lg-10 main-content">
                <header class="d-flex justify-content-between align-items-center mb-4">
                    <h2 id="page-title">إدارة منتجات الصفحة الرئيسية</h2>
                    <div class="alert alert-success alert-dismissible fade show d-none" id="success-alert" role="alert">
                        تم حفظ المنتج بنجاح!
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </header>

                <!-- قسم عرض منتجات الصفحة الرئيسية -->
                <div id="index-section" class="tab-section">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-house-door"></i> المنتجات المعروضة في الصفحة الرئيسية
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>الصورة</th>
                                            <th>اسم المنتج</th>
                                            <th>السعر</th>
                                            <th>الوصف</th>
                                            <th>تاريخ الإضافة</th>
                                            <th>الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody id="index-products-table">
                                        <!-- سيتم ملء هذا القسم بالبيانات من قاعدة البيانات -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- قسم عرض منتجات صفحة المنتجات -->
                <div id="products-section" class="tab-section d-none">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-grid"></i> المنتجات المعروضة في صفحة المنتجات
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>الصورة</th>
                                            <th>اسم المنتج</th>
                                            <th>السعر</th>
                                            <th>الوصف</th>
                                            <th>تاريخ الإضافة</th>
                                            <th>الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody id="products-products-table">
                                        <!-- سيتم ملء هذا القسم بالبيانات من قاعدة البيانات -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- قسم إضافة منتج جديد -->
                <div id="add-section" class="tab-section d-none">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-plus-circle"></i> إضافة منتج جديد
                            </h5>
                        </div>
                        <div class="card-body">
                            <form id="add-product-form">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="product-name" class="form-label">اسم المنتج <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="product-name" name="name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="product-price" class="form-label">السعر <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="product-price" name="price" step="0.01" min="0" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="product-description" class="form-label">الوصف</label>
                                    <textarea class="form-control" id="product-description" name="description" rows="3"></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="product-image" class="form-label">رابط الصورة</label>
                                        <input type="text" class="form-control" id="product-image" name="image" placeholder="أدخل رابط الصورة">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="product-page" class="form-label">موقع العرض <span class="text-danger">*</span></label>
                                        <select class="form-select" id="product-page" name="page" required>
                                            <option value="">اختر موقع العرض</option>
                                            <option value="index">الصفحة الرئيسية</option>
                                            <option value="products">صفحة المنتجات</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="text-center">
                                    <button type="submit" class="btn btn-custom btn-lg">
                                        <i class="bi bi-save"></i> حفظ المنتج
                                    </button>
                                    <button type="reset" class="btn btn-outline-secondary btn-lg">
                                        <i class="bi bi-arrow-clockwise"></i> مسح النموذج
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- نموذج التعديل -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">تعديل المنتج</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="edit-product-form">
                        <input type="hidden" id="edit-id" name="id">
                        <input type="hidden" id="edit-table" name="table">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit-name" class="form-label">اسم المنتج <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit-name" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit-price" class="form-label">السعر <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="edit-price" name="price" step="0.01" min="0" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit-description" class="form-label">الوصف</label>
                            <textarea class="form-control" id="edit-description" name="description" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit-image" class="form-label">رابط الصورة</label>
                            <input type="text" class="form-control" id="edit-image" name="image" placeholder="أدخل رابط الصورة">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-custom" onclick="updateProduct()">حفظ التغييرات</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // دالة للتبديل بين الأقسام
        function showTab(tabName) {
            // إخفاء جميع الأقسام
            document.querySelectorAll('.tab-section').forEach(section => {
                section.classList.add('d-none');
            });
            
            // إزالة النشاط من جميع روابط الشريط الجانبي
            document.querySelectorAll('.sidebar a').forEach(link => {
                link.classList.remove('active');
            });
            
            // إظهار القسم المحدد
            document.getElementById(tabName + '-section').classList.remove('d-none');
            
            // إضافة النشاط للرابط المحدد
            document.querySelector(`a[href="#${tabName}"]`).classList.add('active');
            
            // تحديث عنوان الصفحة
            const titles = {
                'index': 'إدارة منتجات الصفحة الرئيسية',
                'products': 'إدارة منتجات صفحة المنتجات',
                'add': 'إضافة منتج جديد'
            };
            document.getElementById('page-title').textContent = titles[tabName];
            
            // تحميل البيانات عند عرض الجداول
            if (tabName === 'index') {
                loadIndexProducts();
            } else if (tabName === 'products') {
                loadProductsProducts();
            }
        }

        // دالة لتحميل منتجات الصفحة الرئيسية
        function loadIndexProducts() {
            fetch('dashboard_api.php?action=get_index_products')
                .then(response => response.json())
                .then(data => {
                    const tableBody = document.getElementById('index-products-table');
                    tableBody.innerHTML = '';
                    
                    data.forEach(product => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${product.id}</td>
                            <td>
                                ${product.image ? 
                                    `<img src="${product.image}" alt="${product.name}" style="width: 50px; height: 50px; object-fit: cover;">` : 
                                    '<span class="text-muted">لا توجد صورة</span>'}
                            </td>
                            <td>${product.name}</td>
                            <td>${product.price} جنيه</td>
                            <td>${product.description ? product.description.substring(0, 50) + '...' : 'لا يوجد وصف'}</td>
                            <td>${product.created_at}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="editProduct(${product.id}, 'products_index')">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteProduct(${product.id}, 'products_index')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        `;
                        tableBody.appendChild(row);
                    });
                })
                .catch(error => console.error('Error loading index products:', error));
        }

        // دالة لتحميل منتجات صفحة المنتجات
        function loadProductsProducts() {
            fetch('dashboard_api.php?action=get_products_products')
                .then(response => response.json())
                .then(data => {
                    const tableBody = document.getElementById('products-products-table');
                    tableBody.innerHTML = '';
                    
                    data.forEach(product => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${product.id}</td>
                            <td>
                                ${product.image ? 
                                    `<img src="${product.image}" alt="${product.name}" style="width: 50px; height: 50px; object-fit: cover;">` : 
                                    '<span class="text-muted">لا توجد صورة</span>'}
                            </td>
                            <td>${product.name}</td>
                            <td>${product.price} جنيه</td>
                            <td>${product.description ? product.description.substring(0, 50) + '...' : 'لا يوجد وصف'}</td>
                            <td>${product.created_at}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="editProduct(${product.id}, 'products_products')">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteProduct(${product.id}, 'products_products')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        `;
                        tableBody.appendChild(row);
                    });
                })
                .catch(error => console.error('Error loading products products:', error));
        }

        // دالة لإضافة منتج جديد
        document.getElementById('add-product-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('dashboard_api.php?action=add_product', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // إظهار رسالة النجاح
                    document.getElementById('success-alert').classList.remove('d-none');
                    
                    // إعادة تحميل الجدول المناسب
                    if (formData.get('page') === 'index') {
                        loadIndexProducts();
                        showTab('index');
                    } else {
                        loadProductsProducts();
                        showTab('products');
                    }
                    
                    // إعادة تعيين النموذج
                    this.reset();
                    
                    // إخفاء رسالة النجاح بعد 3 ثوان
                    setTimeout(() => {
                        document.getElementById('success-alert').classList.add('d-none');
                    }, 3000);
                } else {
                    alert('حدث خطأ أثناء حفظ المنتج: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ أثناء حفظ المنتج');
            });
        });

        // دالة لتعديل منتج
        function editProduct(id, table) {
            fetch(`dashboard_api.php?action=get_product&id=${id}&table=${table}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('edit-id').value = data.product.id;
                        document.getElementById('edit-table').value = table;
                        document.getElementById('edit-name').value = data.product.name;
                        document.getElementById('edit-price').value = data.product.price;
                        document.getElementById('edit-description').value = data.product.description || '';
                        document.getElementById('edit-image').value = data.product.image || '';
                        
                        // إظهار النموذج
                        const editModal = new bootstrap.Modal(document.getElementById('editModal'));
                        editModal.show();
                    } else {
                        alert('حدث خطأ أثناء تحميل بيانات المنتج');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('حدث خطأ أثناء تحميل بيانات المنتج');
                });
        }

        // دالة لتحديث المنتج
        function updateProduct() {
            const id = document.getElementById('edit-id').value;
            const table = document.getElementById('edit-table').value;
            const form = document.getElementById('edit-product-form');
            const formData = new FormData(form);
            
            fetch('dashboard_api.php?action=update_product', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // إغلاق النموذج
                    const editModal = bootstrap.Modal.getInstance(document.getElementById('editModal'));
                    editModal.hide();
                    
                    // إعادة تحميل الجداول
                    if (table === 'products_index') {
                        loadIndexProducts();
                    } else {
                        loadProductsProducts();
                    }
                    
                    // إظهار رسالة النجاح
                    document.getElementById('success-alert').classList.remove('d-none');
                    setTimeout(() => {
                        document.getElementById('success-alert').classList.add('d-none');
                    }, 3000);
                } else {
                    alert('حدث خطأ أثناء تحديث المنتج: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ أثناء تحديث المنتج');
            });
        }

        // دالة لحذف منتج
        function deleteProduct(id, table) {
            if (confirm('هل أنت متأكد من حذف هذا المنتج؟')) {
                fetch('dashboard_api.php?action=delete_product', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `id=${id}&table=${table}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // إعادة تحميل الجداول
                        if (table === 'products_index') {
                            loadIndexProducts();
                        } else {
                            loadProductsProducts();
                        }
                        
                        // إظهار رسالة النجاح
                        document.getElementById('success-alert').classList.remove('d-none');
                        setTimeout(() => {
                            document.getElementById('success-alert').classList.add('d-none');
                        }, 3000);
                    } else {
                        alert('حدث خطأ أثناء حذف المنتج: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('حدث خطأ أثناء حذف المنتج');
                });
            }
        }

        // تحميل البيانات عند فتح الصفحة
        document.addEventListener('DOMContentLoaded', function() {
            loadIndexProducts();
        });
    </script>
</body>
</html>