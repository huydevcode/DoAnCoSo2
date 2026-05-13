<!-- public/templates/dashboard.php -->
<div class="col-lg-3 col-md-12 mb-4 mb-lg-0">
    <!-- Tiêu đề Admin -->
    <div class="d-flex align-items-center mb-4 p-3 bg-white rounded-3 shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" class="bi bi-person-lock text-primary me-3" viewBox="0 0 16 16">
            <path d="M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM8 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm0 5.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5Z"/>
            <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3Zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
            <path fill-rule="evenodd" d="M8 8a4 4 0 0 0-4 4v1h8v-1a4 4 0 0 0-4-4Z"/>
        </svg>
        <div>
            <h5 class="mb-0 fw-bold">Quản trị viên</h5>
            <small class="text-muted"><?= htmlspecialchars($_SESSION['taikhoan']['tendangnhap'] ?? 'Admin') ?></small>
        </div>
    </div>

    <!-- Menu điều hướng -->
    <div class="list-group shadow-sm rounded-3 overflow-hidden">
        <!-- Quản lý sản phẩm -->
        <a href="?to=admin" 
           class="list-group-item list-group-item-action d-flex align-items-center py-3 <?= (!isset($_GET['action']) || $_GET['action'] === '' || $_GET['action'] === 'qlysanpham') ? 'active bg-primary text-white' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-box-seam me-3 flex-shrink-0" viewBox="0 0 16 16">
                <path d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5l2.404 1.042L10.404 2.1l-2.218-.987zm3.564 1.426L5.596 5.01 8 5.997 14.154 3.5l-2.404-1.042z"/>
                <path d="M13.5 5.5v5.586l-1.646-1.646a.5.5 0 0 0-.708 0l-6 6a.5.5 0 0 0 0 .708l1.646 1.646H1.5A1.5 1.5 0 0 1 0 16.5v-13A1.5 1.5 0 0 1 1.5 2h13A1.5 1.5 0 0 1 16 3.5v13a1.5 1.5 0 0 1-1.5 1.5h-5.293l1.646-1.646a.5.5 0 0 0 0-.708l-6-6a.5.5 0 0 0-.708 0L2.5 11.086V5.5l4-1.732 4 1.732z"/>
            </svg>
            <span class="fw-medium">Quản lý sản phẩm</span>
        </a>

        <!-- Quản lý đánh giá -->
        <a href="?to=admin&action=qlydanhgia" 
           class="list-group-item list-group-item-action d-flex align-items-center py-3 <?= ($_GET['action'] ?? '') === 'qlydanhgia' ? 'active bg-primary text-white' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-star-fill me-3 flex-shrink-0 text-warning" viewBox="0 0 16 16">
                <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/>
            </svg>
            <span class="fw-medium">Quản lý đánh giá</span>
        </a>

        <!-- Quản lý banner -->
        <a href="?to=admin&action=qlybanner" 
           class="list-group-item list-group-item-action d-flex align-items-center py-3 <?= ($_GET['action'] ?? '') === 'qlybanner' ? 'active bg-primary text-white' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-images me-3 flex-shrink-0" viewBox="0 0 16 16">
                <path d="M4.502.5a.5.5 0 0 0-1 0v1h-1a.5.5 0 0 0 0 1h1v1a.5.5 0 0 0 1 0v-1h1a.5.5 0 0 0 0-1h-1v-1z"/>
                <path d="M12.5 0a.5.5 0 0 1 .5.5v1h1a.5.5 0 0 1 0 1h-1v1a.5.5 0 0 1-1 0v-1h-1a.5.5 0 0 1 0-1h1v-1a.5.5 0 0 1 .5-.5z"/>
                <path d="M4 4.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-.5.5h-7a.5.5 0 0 1-.5-.5v-7zM1.5 2A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-13zm13 1a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h13z"/>
            </svg>
            <span class="fw-medium">Quản lý banner</span>
        </a>

        <!-- Quản lý đơn hàng -->
        <a href="?to=admin&action=qlydonhang" 
           class="list-group-item list-group-item-action d-flex align-items-center py-3 <?= ($_GET['action'] ?? '') === 'qlydonhang' ? 'active bg-primary text-white' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-cart-check me-3 flex-shrink-0" viewBox="0 0 16 16">
                <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1H.5zm3.915 10L3.102 4h10.796l-1.313 7h-8.17zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                <path d="M11.354 6.354a.5.5 0 0 0-.708-.708L8 8.293 6.854 7.146a.5.5 0 1 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0l3-3z"/>
            </svg>
            <span class="fw-medium">Quản lý đơn hàng</span>
        </a>

        <!-- Đăng xuất -->
        <a href="?to=admin&action=dangxuat" 
           class="list-group-item list-group-item-action d-flex align-items-center py-3 text-danger mt-2 border-top">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-box-arrow-right me-3 flex-shrink-0" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"/>
                <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/>
            </svg>
            <span class="fw-medium">Đăng xuất</span>
        </a>
    </div>
</div>