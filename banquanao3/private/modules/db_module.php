<?php
require_once __DIR__ . "/config.php";

function taoKetNoi(&$link)
{
    $link = mysqli_connect(HOST, USER, PASSWORD, DB, PORT);

    if (!$link) {
        die("❌ Lỗi kết nối MySQL: " . mysqli_connect_error());
    }

    mysqli_set_charset($link, "utf8mb4");
}

function chayTruyVanTraVeDL($link, $q)
{
    return mysqli_query($link, $q);
}

function chayTruyVanKhongTraVeDL($link, $q)
{
    return mysqli_query($link, $q);
}

function giaiPhongBoNho($link, $result = null)
{
    if ($result !== null) {
        mysqli_free_result($result);
    }
    mysqli_close($link);
}
