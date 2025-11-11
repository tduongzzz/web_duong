<?php
header("Content-Type: application/json; charset=UTF-8");
include("../config.php");

$sql = "SELECT sanpham.masp, sanpham.tensp, sanpham.giaban, danhmuc.tendm, donvitinh.tendv
        FROM sanpham
        LEFT JOIN danhmuc ON sanpham.madm = danhmuc.madm
        LEFT JOIN donvitinh ON sanpham.madv = donvitinh.madv";

$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
