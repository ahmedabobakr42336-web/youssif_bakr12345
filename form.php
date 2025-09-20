<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إضافة طالب</title>
</head>
<body>
    <h2>إضافة طالب جديد</h2>
    <form action="save.php" method="post">
        <label>الاسم:</label>
        <input type="text" name="name" required><br><br>

        <label>العنوان:</label>
        <input type="text" name="address" required><br><br>

        <label>رقم الهاتف:</label>
        <input type="text" name="phone" required><br><br>

        <button type="submit" name="save">حفظ</button>
    </form>

    <h3>قائمة الطلاب</h3>
    <ul>
        <?php
        $result = $conn->query("SELECT * FROM students");
        while($row = $result->fetch_assoc()) {
            echo "<li>" . $row['name'] . " - " . $row['phone'] .
                 " <a href='edit.php?id=" . $row['id'] . "'>تعديل</a></li>";
        }
        ?>
    </ul>
</body>
</html>
