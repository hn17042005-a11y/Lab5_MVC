<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ</title>
</head>
<body>
    <h1><?php echo $message; ?></h1>
    <p>Thông tin sinh viên:</p>
    <ul>
        <li>Tên: <?php echo $studentInfo['name']; ?></li>
        <li>Tuổi: <?php echo $studentInfo['age']; ?></li>
    </ul>
</body>
</html>
