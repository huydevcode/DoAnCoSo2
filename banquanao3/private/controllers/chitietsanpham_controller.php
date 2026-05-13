<?php
require_once("private/models/sanpham_model.php");
require_once("private/models/danhgia_model.php");

class ChiTietSanPhamController
{
    private $sanPhamModel;
    private $danhGiaModel;

    public function __construct()
    {
        $this->sanPhamModel = new SanPhamModel();
        $this->danhGiaModel = new DanhGiaModel();
    }

    public function LoadChiTietSanPham()
    {
        $idsanpham = isset($_GET['id']) ? (int)$_GET['id'] : -1;

        if ($idsanpham <= 0) {
            echo "<div class='container mt-5 text-center'><h3>Sản phẩm không hợp lệ.</h3></div>";
            return;
        }

        $sanpham = $this->sanPhamModel->LoadSanPhamInFo($idsanpham);

        if (empty($sanpham)) {
            echo "<div class='container mt-5 text-center'><h3>Sản phẩm không tồn tại hoặc đã bị xóa.</h3></div>";
            return;
        }

        // Xử lý gửi đánh giá
        $this->xuLyGuiDanhGia($idsanpham);

        // Lấy dữ liệu đánh giá
        $thongke = $this->danhGiaModel->ThongKeDanhGia($idsanpham);
        $danhsach_danhgia = $this->danhGiaModel->LoadDanhGiaSanPham($idsanpham, 10);

        // Kiểm tra user đã đánh giá chưa
        $id_taikhoan = 0;
        $da_danhgia = true; // mặc định không cho viết nếu chưa login

        if (isset($_SESSION['taikhoan']) && is_array($_SESSION['taikhoan']) && isset($_SESSION['taikhoan']['id_taikhoan'])) {
            $id_taikhoan = (int)$_SESSION['taikhoan']['id_taikhoan'];
            $da_danhgia = $this->danhGiaModel->DaDanhGiaChua($idsanpham, $id_taikhoan);
        }
        // Header (chỉ include 1 lần)
        echo "<header>";
        include_once("public/templates/header.php");
        echo "</header>";

        // Breadcrumb
        $this->renderBreadcrumb($sanpham[0]);

        echo "<div class='container my-5'>";

        // Chi tiết sản phẩm
        $this->renderProductDetail($sanpham);

        // Phần đánh giá
        $this->renderDanhGiaSection($idsanpham, $thongke, $danhsach_danhgia, $da_danhgia, $id_taikhoan);

        // Sản phẩm liên quan
        $this->renderRelatedProducts($sanpham[0]['id_danhmuc']);

        echo "</div>"; // end container
    }

    private function xuLyGuiDanhGia($idsanpham)
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gui_danhgia'])) {
        $id_taikhoan = 0;
        if (isset($_SESSION['taikhoan']) && is_array($_SESSION['taikhoan']) && isset($_SESSION['taikhoan']['id_taikhoan'])) {
            $id_taikhoan = (int)$_SESSION['taikhoan']['id_taikhoan'];
        }

        if ($id_taikhoan <= 0) {
            $_SESSION['review_msg'] = '<div class="alert alert-warning">Vui lòng <a href="./?to=login">đăng nhập</a> để viết đánh giá.</div>';
            return;
        }

        $sao = (int)($_POST['sao'] ?? 0);
        $noidung = trim($_POST['noidung'] ?? '');

        if ($sao < 1 || $sao > 5) {
            $_SESSION['review_msg'] = '<div class="alert alert-danger">Vui lòng chọn số sao từ 1 đến 5.</div>';
            return;
        }

        if ($this->danhGiaModel->DaDanhGiaChua($idsanpham, $id_taikhoan)) {
            $_SESSION['review_msg'] = '<div class="alert alert-info">Bạn đã đánh giá sản phẩm này rồi.</div>';
            return;
        }

        $success = $this->danhGiaModel->ThemDanhGia($idsanpham, $id_taikhoan, $sao, $noidung);

        if ($success) {
            $_SESSION['review_msg'] = '<div class="alert alert-success">Cảm ơn bạn đã đánh giá sản phẩm!</div>';
        } else {
            $_SESSION['review_msg'] = '<div class="alert alert-danger">Gửi đánh giá thất bại. Vui lòng thử lại.</div>';
        }

        // KHÔNG DÙNG header() nữa → dùng JavaScript reload trang
        echo "<script>window.location.href = window.location.href;</script>";
        exit; // Dừng thực thi để reload ngay
    }
}

    private function renderBreadcrumb($sp)
    {
        $ten = htmlspecialchars($sp['ten']);
        $tendanhmuc = htmlspecialchars($sp['tendanhmuc']);
        $danhmuc = $sp['id_danhmuc'];

        echo "
        <nav style='background-color:#F8F8F8' aria-label='breadcrumb'>
            <div class='container py-2'>
                <ol class='breadcrumb mb-0'>
                    <li class='breadcrumb-item'><a href='./?to=home'>Trang chủ</a></li>
                    <li class='breadcrumb-item'><a href='/?to=search&from=another&name=loai&value=$danhmuc'>$tendanhmuc</a></li>
                    <li class='breadcrumb-item active' aria-current='page'>$ten</li>
                </ol>
            </div>
        </nav>";
    }

    private function renderProductDetail($sanpham)
    {
        $sp = $sanpham[0];
        $id = $sp['id_sanpham'];
        $ten = htmlspecialchars($sp['ten']);
        $gia = $sp['gia'];
        $danhmuc = $sp['id_danhmuc'];
        $anhchinh = htmlspecialchars($sp['anhchinh']);
        $anhphu1 = htmlspecialchars($sp['anhphu1'] ?? $anhchinh);
        $anhphu2 = htmlspecialchars($sp['anhphu2'] ?? $anhchinh);
        $anhphu3 = htmlspecialchars($sp['anhphu3'] ?? $anhchinh);
        $anhphu4 = htmlspecialchars($sp['anhphu4'] ?? $anhchinh);

        // Mô tả
        $parts = explode('|', $sp['gioithieu'], 3);
        $mota1 = nl2br(htmlspecialchars($parts[0] ?? ''));
        $mota2 = nl2br(htmlspecialchars($parts[1] ?? ''));
        $mota3 = nl2br(htmlspecialchars($parts[2] ?? ''));

        // Giảm giá
        $giamgia = isset($sp['giagiam']);
        $giagiam = $giamgia ? $sp['giagiam'] : $gia;
        $phantramgiam = $giamgia ? round(100 - ($giagiam / $gia) * 100) : 0;

        echo "
        <div class='row'>
            <!-- Hình ảnh -->
            <div class='col-lg-7 col-md-12 mb-4'>
                <div class='imgpro'>
                    <p class='img-icon mb-3'>
                        <img src='$anhchinh' alt='$ten' class='small-img border' onclick='set(0)'>
                        <img src='$anhphu1' alt='' class='small-img border' onclick='set(1)'>
                        <img src='$anhphu2' alt='' class='small-img border' onclick='set(2)'>
                        <img src='$anhphu3' alt='' class='small-img border' onclick='set(3)'>
                        <img src='$anhphu4' alt='' class='small-img border' onclick='set(4)'>
                    </p>
                    <div class='img-wrap border'>
                        <img src='$anhchinh' alt='$ten' id='ProductImg' class='img-fluid'>
                    </div>
                </div>

                <!-- Mô tả desktop -->
                <div class='introduction mt-4 d-none d-lg-block'>
                    <h3>Mô tả sản phẩm</h3>
                    <p>$mota1</p>
                    <p>$mota2</p>
                    <p>$mota3</p>
                    {$this->LoadSizeChart($danhmuc)}
                </div>
            </div>

            <!-- Thông tin mua -->
            <div class='col-lg-5 col-md-12'>
                <div class='buyform p-4 border rounded'>
                    <h3 class='pro-title mb-3'>$ten</h3>

                    <div class='detail-pro-price mb-4'>
                        " . ($giamgia ? "<span class='detail-pro-sale badge bg-danger fs-6'>-$phantramgiam%</span>" : "") . "
                        <span class='detail-pro-price fs-3 fw-bold text-danger'>" . number_format($giagiam, 0, ',', '.') . "₫</span>
                        " . ($giamgia ? "<del class='text-muted ms-2'>" . number_format($gia, 0, ',', '.') . "₫</del>" : "") . "
                    </div>

                    <form action='./' method='GET'>
                        <input type='hidden' name='to' value='cart'>
                        <input type='hidden' name='id_sanpham' value='$id'>
                        <input type='hidden' name='action' value='them'>

                        " . ($danhmuc != 6 ? "
                        <div class='size-select mb-4'>
                            {$this->LoadSize($id, 'XS')}
                            {$this->LoadSize($id, 'S')}
                            {$this->LoadSize($id, 'M')}
                            {$this->LoadSize($id, 'L')}
                            {$this->LoadSize($id, 'XL')}
                        </div>" : "") . "

                        <div class='selector-actions'>
                            <div class='quantity d-inline-flex align-items-center mb-3'>
                                <button type='button' onclick='this.parentNode.querySelector(\"input[type=number]\").stepDown()' class='btn btn-outline-secondary'>-</button>
                                <input type='number' name='soluong' min='1' value='1' class='form-control mx-2 text-center' style='width:80px;'>
                                <button type='button' onclick='this.parentNode.querySelector(\"input[type=number]\").stepUp()' class='btn btn-outline-secondary'>+</button>
                            </div>

                            <div class='d-grid gap-2 d-md-flex'>
                                <button type='submit' name='from' value='themvaogio' class='btn btn-outline-dark flex-fill'>Thêm vào giỏ</button>
                                <button type='submit' name='from' value='muangay' class='btn btn-danger flex-fill'>Mua ngay</button>
                            </div>
                        </div>
                    </form>

                    <div class='desc mt-4 small text-muted'>
                        <p><strong>✓ Giao hàng toàn quốc</strong></p>
                        <p><strong>✓ Cam kết chính hãng 100%</strong></p>
                        <p><strong>✓ Bảo hành trọn đời</strong></p>
                    </div>
                </div>
            </div>

            <!-- Mô tả mobile -->
            <div class='introduction mt-4 d-block d-lg-none'>
                <h3>Mô tả sản phẩm</h3>
                <p>$mota1</p>
                <p>$mota2</p>
                <p>$mota3</p>
                {$this->LoadSizeChart($danhmuc)}
            </div>
        </div>";
    }

    private function renderDanhGiaSection($idsanpham, $thongke, $danhsach_danhgia, $da_danhgia, $id_taikhoan)
{
    $trungbinh = number_format($thongke['trungbinh'], 1);
    $tong = (int)$thongke['tong'];
    $stars_full = str_repeat('★', floor($trungbinh));
    $half_star = ($trungbinh - floor($trungbinh) >= 0.5) ? '½' : '';
    $stars_empty = str_repeat('☆', 5 - ceil($trungbinh));

    $msg = $_SESSION['review_msg'] ?? '';
    unset($_SESSION['review_msg']);

    echo "
    <section class='my-5 py-4 bg-light rounded-4' id='reviews-section'>
        <div class='container'>
            <h3 class='mb-4 fw-bold'>Đánh giá của khách hàng</h3>

            <div class='row g-4'>
                <!-- Tóm tắt đánh giá -->
                <div class='col-lg-4 text-center'>
                    <div class='p-4 bg-white rounded-3 shadow-sm'>
                        <h2 class='display-4 fw-bold text-warning mb-1'>$trungbinh</h2>
                        <div class='fs-3 text-warning mb-2'>
                            $stars_full$half_star$stars_empty
                        </div>
                        <p class='text-muted mb-0'>Dựa trên <strong>$tong</strong> đánh giá</p>
                    </div>
                </div>

                <!-- Form + Danh sách đánh giá -->
                <div class='col-lg-8'>
                    $msg

                    <!-- Form viết đánh giá -->
                    ";

    if ($id_taikhoan > 0) {
        if ($da_danhgia) {
            echo "<div class='alert alert-success mb-4'>
                    <i class='bi bi-check-circle'></i> Bạn đã đánh giá sản phẩm này. Cảm ơn bạn!
                  </div>";
        } else {
            echo "
                    <div class='card border-0 shadow-sm mb-5'>
                        <div class='card-body p-4'>
                            <h5 class='card-title mb-4'>Viết đánh giá của bạn</h5>
                            <form method='post'>
                                <div class='mb-4'>
                                    <label class='form-label fw-semibold mb-3'>
                                        Chọn số sao <span class='text-danger'>*</span>
                                    </label>
                                    <div class='star-rating d-flex' style='font-size: 40px; gap: 10px;'>
                                        ";
            // Đổi thứ tự: từ 1 đến 5 (trái → phải)
            for ($i = 1; $i <= 5; $i++) {
                echo "
                                        <input type='radio' name='sao' value='$i' id='star$i' required style='display:none;'>
                                        <label for='star$i' class='star' data-value='$i'>☆</label>";
            }
            echo "
                                    </div>
                                    <div class='mt-2 text-muted fw-medium' id='rating-text'>Chưa chọn sao</div>
                                </div>

                                <div class='mb-4'>
                                    <label class='form-label fw-semibold'>Nhận xét của bạn (tùy chọn)</label>
                                    <textarea name='noidung' class='form-control' rows='4' placeholder='Chia sẻ trải nghiệm sử dụng sản phẩm...'></textarea>
                                </div>

                                <button type='submit' name='gui_danhgia' class='btn btn-primary px-5 py-2'>
                                    Gửi đánh giá
                                </button>
                            </form>
                        </div>
                    </div>";
        }
    } else {
        echo "<div class='alert alert-info mb-5 p-4 text-center'>
                <a href='./?to=login' class='btn btn-outline-primary px-4'>Đăng nhập</a> để viết đánh giá và giúp mọi người chọn mua tốt hơn.
              </div>";
    }

    // Danh sách đánh giá
    echo "
                    <h5 class='mb-4'>Tất cả đánh giá ($tong)</h5>
                    <hr class='mb-4'>";

    if (empty($danhsach_danhgia)) {
        echo "<p class='text-center text-muted py-5 fst-italic'>
                Chưa có đánh giá nào. Hãy là người đầu tiên chia sẻ trải nghiệm của bạn!
              </p>";
    } else {
        foreach ($danhsach_danhgia as $dg) {
            $ten_kh = trim(($dg['ho'] ?? '') . ' ' . ($dg['ten'] ?? ''));
            $ten_hienthi = $ten_kh ?: htmlspecialchars($dg['tendangnhap']);
            $ten_hienthi = htmlspecialchars($ten_hienthi);
            $sao_str = str_repeat('★', $dg['sao']);
            $noidung = $dg['noidung'] ? nl2br(htmlspecialchars($dg['noidung'])) : '<em class="text-muted">Không có nhận xét</em>';
            $ngay = date('d/m/Y lúc H:i', strtotime($dg['ngaydanhgia']));

            echo "
                    <div class='mb-4 pb-4 border-bottom'>
                        <div class='d-flex justify-content-between align-items-start mb-2'>
                            <div>
                                <strong class='me-3'>$ten_hienthi</strong>
                                <span class='text-warning fs-4'>$sao_str</span>
                            </div>
                            <small class='text-muted'>$ngay</small>
                        </div>
                        <p class='mb-0'>$noidung</p>
                    </div>";
        }
    }

    echo "
                </div>
            </div>
        </div>

        <!-- CSS & JS cho hệ thống sao (đã fix đúng chiều trái → phải) -->
        <style>
            .star-rating .star {
                cursor: pointer;
                color: #e9ecef;
                transition: color 0.2s ease;
            }
            .star-rating .star:hover,
            .star-rating .star.active {
                color: #ffc107 !important;
            }
            /* Khi hover, tô vàng tất cả sao từ trái đến sao đang hover */
            .star-rating:hover .star {
                color: #e9ecef;
            }
            .star-rating .star:hover ~ .star {
                color: #e9ecef;
            }
            .star-rating .star:hover,
            .star-rating .star:hover ~ .star:not(:hover) {
                color: #ffc107;
            }
        </style>

        <script>
            const stars = document.querySelectorAll('.star-rating .star');
            const ratingText = document.getElementById('rating-text');

            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const value = parseInt(this.getAttribute('data-value'));
                    ratingText.textContent = 'Bạn đã chọn ' + value + ' sao';

                    // Tô vàng tất cả sao từ 1 đến value (trái → phải)
                    stars.forEach(s => {
                        const val = parseInt(s.getAttribute('data-value'));
                        if (val <= value) {
                            s.classList.add('active');
                            s.textContent = '★';
                        } else {
                            s.classList.remove('active');
                            s.textContent = '☆';
                        }
                    });

                    document.getElementById('star' + value).checked = true;
                });

                // Hover preview: tô vàng từ trái đến sao đang hover
                star.addEventListener('mouseover', function() {
                    const value = parseInt(this.getAttribute('data-value'));
                    stars.forEach(s => {
                        const val = parseInt(s.getAttribute('data-value'));
                        s.textContent = (val <= value) ? '★' : '☆';
                        s.style.color = (val <= value) ? '#ffc107' : '#e9ecef';
                    });
                });
            });

            // Khi rời chuột khỏi khu vực sao → giữ trạng thái đã chọn
            document.querySelector('.star-rating').addEventListener('mouseleave', function() {
                const checked = document.querySelector('input[name=\"sao\"]:checked');
                if (checked) {
                    const value = parseInt(checked.value);
                    ratingText.textContent = 'Bạn đã chọn ' + value + ' sao';
                    stars.forEach(s => {
                        const val = parseInt(s.getAttribute('data-value'));
                        s.textContent = (val <= value) ? '★' : '☆';
                        s.style.color = (val <= value) ? '#ffc107' : '#e9ecef';
                    });
                } else {
                    ratingText.textContent = 'Chưa chọn sao';
                    stars.forEach(s => {
                        s.textContent = '☆';
                        s.style.color = '#e9ecef';
                    });
                }
            });
        </script>
    </section>";
}

    private function renderRelatedProducts($danhmuc)
    {
        echo "
        <div class='row mt-5'>
            <div class='col-12'>
                <div class='d-flex justify-content-between align-items-center mb-4'>
                    <h3>Có thể bạn cũng thích</h3>
                    <a href='./?to=search&from=another&name=loai&value=$danhmuc' class='text-decoration-none'>Xem thêm →</a>
                </div>
            </div>
        </div>

        <div class='row pro-list g-4'>";
        $this->LoadSanPhamLienQuan($danhmuc);
        echo "</div>";
    }

    private function LoadSanPhamLienQuan($danhmuc)
    {
        $sanpham = $this->sanPhamModel->LoadSanPhamTheoDanhMuc($danhmuc);

        foreach (array_slice($sanpham, 0, 4) as $sp) {
            $id_sp = $sp['id_sanpham'];
            $ten_sp = htmlspecialchars($sp['ten']);
            $anhchinh = htmlspecialchars($sp['anhchinh']);
            $anhphu1 = htmlspecialchars($sp['anhphu1'] ?? $anhchinh);

            if (isset($sp['giagiam'])) {
                $percent = round(100 - ($sp['giagiam'] / $sp['gia'] * 100));
                echo "
                <div class='col-lg-3 col-md-4 col-6'>
                    <div class='product-card position-relative'>
                        <div class='pro-sale badge bg-danger'>-$percent%</div>
                        <a href='./?to=detail&id=$id_sp'>
                            <img src='$anhphu1' class='img-fluid pro-img-1'>
                            <img src='$anhchinh' class='img-fluid pro-img'>
                        </a>
                        <h6 class='mt-3'><a href='./?to=detail&id=$id_sp'>$ten_sp</a></h6>
                        <p class='text-danger fw-bold'>" . number_format($sp['giagiam'], 0, ',', '.') . "₫
                            <del class='text-muted small'>" . number_format($sp['gia'], 0, ',', '.') . "₫</del>
                        </p>
                    </div>
                </div>";
            } else {
                echo "
                <div class='col-lg-3 col-md-4 col-6'>
                    <div class='product-card'>
                        <a href='./?to=detail&id=$id_sp'>
                            <img src='$anhphu1' class='img-fluid pro-img-1'>
                            <img src='$anhchinh' class='img-fluid pro-img'>
                        </a>
                        <h6 class='mt-3'><a href='./?to=detail&id=$id_sp'>$ten_sp</a></h6>
                        <p class='text-danger fw-bold'>" . number_format($sp['gia'], 0, ',', '.') . "₫</p>
                    </div>
                </div>";
            }
        }
    }

    private function LoadSize($idsanpham, $size)
    {
        $info = $this->sanPhamModel->LoadSanPhamInFo($idsanpham);
        if (empty($info) || $info[0]['id_danhmuc'] == 6) return '';

        $tonkho = $this->sanPhamModel->LoadTonKho($idsanpham, $size);
        $available = array_column($info, 'size');
        $disabled = (!in_array($size, $available) || $tonkho <= 0) ? 'disabled' : '';
        $checked = ($size === 'M' && !$disabled) ? 'checked' : '';

        return "
        <input type='radio' name='size' value='$size' id='size_$size' $checked $disabled>
        <label for='size_$size' class='size-btn'>$size</label>";
    }

    private function LoadSizeChart($iddanhmuc)
    {
        $charts = [
            0 => 'public/images/others/sc5.jpg',
            1 => 'public/images/others/sc0.jpg',
            2 => 'public/images/others/sc6.jpg',
            3 => 'public/images/others/sc2.webp',
            4 => 'public/images/others/sc3.webp',
            5 => 'public/images/others/sc4.webp',
        ];

        $src = $charts[$iddanhmuc] ?? '';
        return $src ? "<div class='text-center my-4'><img src='$src' alt='Bảng size' class='img-fluid rounded shadow-sm'></div>" : '';
    }
}