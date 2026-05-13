<?php
require_once("private/models/sanpham_model.php");
require_once("private/models/banner_model.php");
require_once("private/modules/config.php");

// Fix: Define the constant if not defined in config.php
if (!defined('SO_SP_TREN_TRANG')) {
    define('SO_SP_TREN_TRANG', 12); // Assume 12 products per page; adjust if needed
}

class TimKiemController {
    public function TimKiem() {
        // Kiểm tra đến từ trang nào
        if (isset($_GET["from"])) {
            $from = $_GET["from"];
            switch ($from) {
                // Đến từ bản thân
                case 'self':
                    $this->TimKiemTuFilter();
                    break;
                // đến từ trang khác
                case 'another':
                    $this->TimKiemTuTrangKhac();
                    break;
                case 'searchbar':
                    $this->TimKiemTuSearchBar();
                    break;
                default:
                    // header("Location: ./?to=home");
                    break;
            }
        } else {
            // header("Location: ./?to=home");
        }
    }

    private function TimKiemTuFilter() {
        // Lấy tham số tìm kiếm: danh mục, giá, size
        $danhmuc = isset($_GET["danhmuc"]) ? $_GET["danhmuc"] : -1;
        $gia = isset($_GET["gia"]) ? $_GET["gia"] : -1;
        $size = isset($_GET["size"]) ? $_GET["size"] : -1;

        // Truy vấn danh sách sản phẩm
        $sanPhamModel = new SanPhamModel();
        $sanphams = $sanPhamModel->LoadSanPhamTheoFilter($danhmuc, $gia, $size);

        // Kiểm tra phân trang
        $page = isset($_GET["page"]) ? $_GET["page"] : 1;
        $this->LoadSanPham($sanphams, $page);

        // Lưu danh sách sản phẩm vào session
        $_SESSION['sanphams'] = $sanphams;
    }

    private function TimKiemTuTrangKhac() {
        if (isset($_GET["name"])) {
            $name = $_GET["name"];
            switch ($name) {
                case 'loai':
                    $this->LoadLoaiSP();
                    break;
                case 'xemthem':
                    $this->LoadXemThem();
                    break;
                default:
                    header("Location: ./?to=home");
                    break;
            }
        } else {
            header("Location: ./?to=home");
        }
    }

    private function TimKiemTuSearchBar() {
        $key = $_GET["key"];

        // Truy vấn danh sách sản phẩm theo tên hoặc loại
        $sanPhamModel = new SanPhamModel();
        $sanphams = $sanPhamModel->LoadSanPhamTheoTenHoacLoai($key);

        // Kiểm tra phân trang
        $page = isset($_GET["page"]) ? $_GET["page"] : 1;
        $this->LoadSanPham($sanphams, $page);

        // Lưu danh sách sản phẩm vào session
        $_SESSION['sanphams'] = $sanphams;
    }

    private function LoadLoaiSP() {
        if (isset($_GET["value"])) {
            // Truy vấn danh sách sản phẩm theo danh mục
            $sanPhamModel = new SanPhamModel();
            $sanphams = $sanPhamModel->LoadSanPhamTheoDanhMuc($_GET["value"]);

            // Kiểm tra phân trang
            $page = isset($_GET["page"]) ? $_GET["page"] : 1;
            $this->LoadSanPham($sanphams, $page);

            // Lưu danh sách sản phẩm vào session
            $_SESSION['sanphams'] = $sanphams;
        } else {
            header("Location: ./?to=home");
        }
    }

    private function LoadXemThem() {
        if (isset($_GET["value"])) {
            switch ($_GET["value"]) {
                case 'moi':
                    $this->LoadSPMoi();
                    break;
                case 'hotsale':
                    $this->LoadSPGiamGia();
                    break;
                default:
                    header("Location: ./?to=home");
                    break;
            }
        } else {
            header("Location: ./?to=home");
        }
    }

    private function LoadSPMoi() {
        // Truy vấn danh sách sản phẩm mới
        $sanPhamModel = new SanPhamModel();
        $sanphams = $sanPhamModel->LoadNewArrivals(getdate()['year'] . "-" . getdate()['mon']);

        // Kiểm tra phân trang
        $page = isset($_GET["page"]) ? $_GET["page"] : 1;
        $this->LoadSanPham($sanphams, $page);

        // Lưu danh sách sản phẩm vào session
        $_SESSION['sanphams'] = $sanphams;
    }

    private function LoadSPGiamGia() {
        $sanPhamModel = new SanPhamModel();
        $sanphams = $sanPhamModel->LoadHotSale();

        // Kiểm tra phân trang
        $page = isset($_GET["page"]) ? $_GET["page"] : 1;
        $this->LoadSanPham($sanphams, $page);

        $_SESSION['sanphams'] = $sanphams;
    }

    public function LoadThanhPhanTrang() {
        if (isset($_SESSION["sanphams"])) {
            $sanphams = $_SESSION["sanphams"];
            $soluongsanpham = count($sanphams);
            $total = ceil($soluongsanpham / SO_SP_TREN_TRANG);

            $page = isset($_GET["page"]) ? $_GET["page"] : 1;

            echo '<div class="pagination d-flex justify-content-center mt-5">';
            echo '<a href="' . $this->getPaginationHref($page - 1) . '" class="direction me-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-left" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                    </svg>
                  </a>';

            for ($i = 1; $i <= $total; $i++) {
                if ($i == $page) {
                    echo '<span class="to-num current mx-1">' . $i . '</span>';
                } else {
                    echo '<a class="to-num mx-1" href="' . $this->getPaginationHref($i) . '">' . $i . '</a>';
                }
            }

            echo '<a href="' . $this->getPaginationHref($page + 1) . '" class="direction ms-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                    </svg>
                  </a>';
            echo '</div>';
        }
    }

    private function getPaginationHref($page) {
        $from = $_GET["from"] ?? '';
        $base_url = "./?to=search&from=" . $from;

        switch ($from) {
            case 'self':
                $danhmuc = isset($_GET["danhmuc"]) ? $_GET["danhmuc"] : [];
                $gia = isset($_GET["gia"]) ? $_GET["gia"] : [];
                $size = isset($_GET["size"]) ? $_GET["size"] : [];
                foreach ($danhmuc as $dm) $base_url .= "&danhmuc[]=$dm";
                foreach ($gia as $g) $base_url .= "&gia[]=$g";
                foreach ($size as $s) $base_url .= "&size[]=$s";
                break;
            case 'another':
                $name = $_GET["name"] ?? '';
                $value = $_GET["value"] ?? '';
                $base_url .= "&name=$name&value=$value";
                break;
            case 'searchbar':
                $key = $_GET["key"] ?? '';
                $base_url .= "&key=$key";
                break;
        }

        return $base_url . "&page=$page";
    }

    private function LoadSanPham($sanpham, $page) {
        $from = ($page - 1) * SO_SP_TREN_TRANG;
        $dem = 0;
        for ($i = $from; $i < count($sanpham) && $dem < SO_SP_TREN_TRANG; $i++, $dem++) {
            $sp = $sanpham[$i];
            $id_sp = $sp["id_sanpham"];
            $ten_sp = htmlspecialchars($sp["ten"]);
            $anhchinh = htmlspecialchars($sp["anhchinh"]);
            $anhphu1 = htmlspecialchars($sp["anhphu1"] ?? $anhchinh);

            if (isset($sp["giagiam"])) {
                $phantramgiam = round(100 - ($sp['giagiam'] / $sp['gia']) * 100);
                echo "
                <div class='col-lg-3 col-md-6 col-6 products'>
                    <div class='pro-img'>
                        <div class='pro-sale'><span>-$phantramgiam%</span></div>
                        <a href='./?to=detail&id=$id_sp'>
                            <img class='pro-img pro-img-1' src='$anhphu1'>
                            <img class='pro-img' src='$anhchinh'>
                        </a>
                        <div class='pro-btn d-flex'>
                            <a href='./?to=detail&id=$id_sp' class='hidden-btn'>
                                <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-eye' viewBox='0 0 16 16'>
                                    <path d='M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z'/>
                                    <path d='M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z'/>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class='pro-detail'>
                        <h3 class='pro-name'><a href='./?to=detail&id=$id_sp'>$ten_sp</a></h3>
                        <div class='pro-price'>
                            <p class='pro-price sale'>" . number_format($sp['giagiam'], 0, ',', ',') . "đ 
                                <span class='pro-price-retail'><del>" . number_format($sp["gia"], 0, ',', ',') . "₫</del></span>
                            </p>
                        </div>
                    </div>
                </div>";
            } else {
                echo "
                <div class='col-lg-3 col-md-6 col-6 products'>
                    <div class='pro-img'>
                        <a href='./?to=detail&id=$id_sp'>
                            <img class='pro-img pro-img-1' src='$anhphu1'>
                            <img class='pro-img' src='$anhchinh'>
                        </a>
                        <div class='pro-btn d-flex'>
                            <a href='./?to=detail&id=$id_sp' class='hidden-btn'>
                                <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-eye' viewBox='0 0 16 16'>
                                    <path d='M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z'/>
                                    <path d='M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z'/>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class='pro-detail'>
                        <h3 class='pro-name'><a href='./?to=detail&id=$id_sp'>$ten_sp</a></h3>
                        <div class='pro-price'>
                            <p class='pro-price'>
                                <span>" . number_format($sp["gia"], 0, ',', ',') . "₫</span>
                            </p>
                        </div>
                    </div>
                </div>";
            }
        }
    }

    public function LoadBottomBanner() {
        $bannerModel = new BannerModel();
        $banners = $bannerModel->LoadBanners("tim kiem", "bot");

        echo "
        <div id='carouselExampleSlidesOnly' class='carousel slide' data-bs-ride='carousel'>
            <div class='carousel-inner'>";

        foreach ($banners as $i => $banner) {
            $active = ($i == 0) ? 'active' : '';
            echo "
            <div class='carousel-item $active'>
                <a href='?to=search&from=another&name=loai&value={$banner["value"]}'>
                    <img src='{$banner["diachianh"]}' class='d-block w-100' alt=''>
                </a>
            </div>";
        }

        echo "</div></div>";
    }
}
?>