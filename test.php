<?php
try {
    // 1. Tạo hoặc kết nối tới file CSDL SQLite tên là 'database.db'
    $db = new PDO('sqlite:' . __DIR__ . '/database.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Viết câu lệnh SQL tạo bảng 'hoc_sinh'
    $sql = "
        CREATE TABLE IF NOT EXISTS hoc_sinh (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            ho_ten VARCHAR(100) NOT NULL,
            email VARCHAR(100),
            diem_tb FLOAT DEFAULT 0
        );
    ";

    // 3. Thực thi câu lệnh SQL
    $db->exec($sql);

    echo "<h2 style='color: green;'>Chạy thành công! Đã tạo bảng 'hoc_sinh' trong Cơ sở dữ liệu SQLite.</h2>";

} catch (PDOException $e) {
    echo "<h2 style='color: red;'>Lỗi: " . $e->getMessage() . "</h2>";
}
?>

