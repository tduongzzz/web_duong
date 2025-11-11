<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

include("../config.php"); // đường dẫn đến file config.php

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['tensp']) || !isset($data['giaban']) || !isset($data['madm']) || !isset($data['madv'])) {
    echo json_encode(["status" => "fail", "message" => "Thiếu dữ liệu cần thiết"]);
    exit;
}

$tensp  = $data['tensp'];
$giaban = $data['giaban'];
$madm   = $data['madm'];
$madv   = $data['madv'];

$sql = "INSERT INTO sanpham (tensp, giaban, madm, madv) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sdii", $tensp, $giaban, $madm, $madv);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Thêm sản phẩm thành công"]);
} else {
    echo json_encode(["status" => "fail", "message" => "Lỗi khi thêm sản phẩm: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
