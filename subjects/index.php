<?php include __DIR__ . '/../auth_secure.php'; ?>
<?php
include('../includes/header.php');
include('../includes/config.php');

$result = mysqli_query($conn, "SELECT * FROM subjects");
?>
<h2>รายวิชา</h2>
<a href="add.php">+ เพิ่มรายวิชา</a>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>รหัสวิชา</th>
        <th>ชื่อวิชา</th>
        <th>หน่วยกิต</th>
        <th>จัดการ</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= $row['SubjectID'] ?></td>
        <td><?= $row['SubjectName'] ?></td>
        <td><?= $row['Credits'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['SubjectID'] ?>">แก้ไข</a> | 
            <a href="delete.php?id=<?= $row['SubjectID'] ?>" onclick="return confirm('ยืนยันการลบ?')">ลบ</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<?php include('../includes/footer.php'); ?>
