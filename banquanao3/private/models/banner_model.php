<?php
require_once("private/modules/db_module.php");

class BannerModel
{
    /* ================= LOAD NHIỀU BANNER ================= */
    public function LoadBanners($trang, $vitri)
    {
        $link = "";
        taoKetNoi($link);

        $sql = "
            SELECT * FROM tbl_banner 
            WHERE trang = '$trang' AND vitri = '$vitri'
        ";

        $result = chayTruyVanTraVeDL($link, $sql);

        $banners = [];
        while ($rows = mysqli_fetch_assoc($result)) {
            $banners[] = $rows;
        }

        giaiPhongBoNho($link, $result);
        return $banners; // luôn trả về mảng
    }

    /* ================= LOAD 1 BANNER ================= */
    public function LoadBanner($trang, $vitri)
    {
        $link = "";
        taoKetNoi($link);

        $sql = "
            SELECT * FROM tbl_banner 
            WHERE trang = '$trang' AND vitri = '$vitri'
            LIMIT 1
        ";

        $result = chayTruyVanTraVeDL($link, $sql);
        $banner = mysqli_fetch_assoc($result); // lấy trực tiếp 1 dòng

        giaiPhongBoNho($link, $result);

        return $banner ?: null; // ❗ KHÔNG CÓ → NULL
    }

    /* ================= LOAD ALL ================= */
    public function LoadAllBanners()
    {
        $link = "";
        taoKetNoi($link);

        $result = chayTruyVanTraVeDL($link, "SELECT * FROM tbl_banner");

        $banners = [];
        while ($rows = mysqli_fetch_assoc($result)) {
            $banners[] = $rows;
        }

        giaiPhongBoNho($link, $result);
        return $banners;
    }

    /* ================= ADD ================= */
    public function AddBanner($ten, $diachianh, $mota, $trang, $vitri, $value)
    {
        $link = "";
        taoKetNoi($link);

        $sql = "
            INSERT INTO tbl_banner 
            VALUES (NULL, '$ten', '$diachianh', '$mota', '$trang', '$value', '$vitri', 'loai')
        ";

        chayTruyVanKhongTraVeDL($link, $sql);
    }

    /* ================= DELETE ================= */
    public function XoaBanner($idbanner)
    {
        $link = "";
        taoKetNoi($link);

        chayTruyVanKhongTraVeDL(
            $link,
            "DELETE FROM tbl_banner WHERE id_banner = $idbanner"
        );
    }

    /* ================= LOAD INFO ================= */
    public function LoadBannerInfo($idbanner)
    {
        $link = "";
        taoKetNoi($link);

        $result = chayTruyVanTraVeDL(
            $link,
            "SELECT * FROM tbl_banner WHERE id_banner = $idbanner"
        );

        $banner = mysqli_fetch_assoc($result); // chỉ cần 1 dòng
        giaiPhongBoNho($link, $result);

        return $banner ?: null;
    }

    /* ================= UPDATE ================= */
    public function CapNhatBanner($idbanner, $ten, $diachianh, $mota, $trang, $vitri, $value)
    {
        $link = "";
        taoKetNoi($link);

        $sql = "
            UPDATE tbl_banner 
            SET ten = '$ten',
                diachianh = '$diachianh',
                mota = '$mota',
                trang = '$trang',
                vitri = '$vitri',
                value = '$value'
            WHERE id_banner = $idbanner
        ";

        chayTruyVanKhongTraVeDL($link, $sql);
    }
}
