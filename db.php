<?php
// 数据库连接信息
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "food_ordering_system";

// 创建连接
$conn = new mysqli($servername, $username, $password, $dbname,3306);
$conn -> set_charset("utf8");
// 检查连接是否成功
if ($conn->connect_error) {
    die("连接失败: " . $conn->connect_error);
}

?>