<?php
require_once("private/modules/db_module.php");

class DanhGiaModel
{
    // Thêm đánh giá mới
    public function ThemDanhGia($id_sanpham, $id_taikhoan, $sao, $noidung = '')
    {
        $link = "";
        taoKetNoi($link);
        
        // Escape để tránh SQL Injection (nên chuyển sang prepared statements sau)
        $noidung = mysqli_real_escape_string($link, $noidung);
        
        $result = chayTruyVanKhongTraVeDL($link, "INSERT INTO tbl_danhgia 
                (id_sanpham, id_taikhoan, sao, noidung) 
                VALUES ($id_sanpham, $id_taikhoan, $sao, '$noidung')");
        
        giaiPhongBoNho($link, null);
        return $result;
    }

    // Lấy tất cả đánh giá của một sản phẩm (đã hiển thị)
    public function LoadDanhGiaSanPham($id_sanpham, $limit = 0)
    {
        $link = "";
        taoKetNoi($link);
        
        $query = "SELECT dg.*, tk.tendangnhap, kh.ho, kh.ten 
                  FROM tbl_danhgia dg
                  INNER JOIN tbl_taikhoan tk ON dg.id_taikhoan = tk.id_taikhoan
                  LEFT JOIN tbl_taikhoankh tkkh ON tk.id_taikhoan = tkkh.id_taikhoan
                  LEFT JOIN tbl_thongtinkhachhang kh ON tkkh.id_khachhang = kh.id_khachhang
                  WHERE dg.id_sanpham = $id_sanpham AND dg.trangthai = 'hienthi'
                  ORDER BY dg.ngaydanhgia DESC";
        
        if ($limit > 0) {
            $query .= " LIMIT $limit";
        }
        
        $result = chayTruyVanTraVeDL($link, $query);
        $danhgias = array();
        while ($row = mysqli_fetch_assoc($result)) {
            array_push($danhgias, $row);
        }
        giaiPhongBoNho($link, $result);
        return $danhgias;
    }

    // Tính trung bình sao và tổng số đánh giá
    public function ThongKeDanhGia($id_sanpham)
    {
        $link = "";
        taoKetNoi($link);
        
        $result = chayTruyVanTraVeDL($link, "SELECT 
                    COUNT(*) AS tong,
                    AVG(sao) AS trungbinh,
                    SUM(CASE WHEN sao = 5 THEN 1 ELSE 0 END) AS sao5,
                    SUM(CASE WHEN sao = 4 THEN 1 ELSE 0 END) AS sao4,
                    SUM(CASE WHEN sao = 3 THEN 1 ELSE 0 END) AS sao3,
                    SUM(CASE WHEN sao = 2 THEN 1 ELSE 0 END) AS sao2,
                    SUM(CASE WHEN sao = 1 THEN 1 ELSE 0 END) AS sao1
                    FROM tbl_danhgia 
                    WHERE id_sanpham = $id_sanpham AND trangthai = 'hienthi'");
        
        $row = mysqli_fetch_assoc($result);
        giaiPhongBoNho($link, $result);
        
        return $row ?: [
            'tong' => 0,
            'trungbinh' => 0,
            'sao5' => 0, 'sao4' => 0, 'sao3' => 0, 'sao2' => 0, 'sao1' => 0
        ];
    }

    // Kiểm tra người dùng đã đánh giá sản phẩm này chưa (tránh đánh giá nhiều lần)
    public function DaDanhGiaChua($id_sanpham, $id_taikhoan)
    {
        $link = "";
        taoKetNoi($link);
        $result = chayTruyVanTraVeDL($link, "SELECT COUNT(*) FROM tbl_danhgia 
                                            WHERE id_sanpham = $id_sanpham 
                                            AND id_taikhoan = $id_taikhoan");
        $count = mysqli_fetch_array($result)[0];
        giaiPhongBoNho($link, $result);
        return $count > 0;
    }

    // === Dành cho Admin ===
    public function LoadTatCaDanhGia($id_sanpham = null)
    {
        $link = "";
        taoKetNoi($link);
        $query = "SELECT dg.*, sp.ten AS tensanpham, tk.tendangnhap 
                  FROM tbl_danhgia dg
                  INNER JOIN tbl_sanpham sp ON dg.id_sanpham = sp.id_sanpham
                  INNER JOIN tbl_taikhoan tk ON dg.id_taikhoan = tk.id_taikhoan";
        if ($id_sanpham) {
            $query .= " WHERE dg.id_sanpham = $id_sanpham";
        }
        $query .= " ORDER BY dg.ngaydanhgia DESC";
        
        $result = chayTruyVanTraVeDL($link, $query);
        $list = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $list[] = $row;
        }
        giaiPhongBoNho($link, $result);
        return $list;
    }

    public function AnHienDanhGia($id_danhgia, $trangthai)
    {
        $link = "";
        taoKetNoi($link);
        $result = chayTruyVanKhongTraVeDL($link, "UPDATE tbl_danhgia 
                SET trangthai = '$trangthai' WHERE id_danhgia = $id_danhgia");
        return $result;
    }

    public function XoaDanhGia($id_danhgia)
    {
        $link = "";
        taoKetNoi($link);
        $result = chayTruyVanKhongTraVeDL($link, "DELETE FROM tbl_danhgia WHERE id_danhgia = $id_danhgia");
        return $result;
    }
}
?>