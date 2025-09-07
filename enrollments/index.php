<?php
require __DIR__ . '../../auth_secure.php';
include "../config/db.php";
include "../includes/header.php";

// join เพื่อดึงชื่อ student และ subject
$sql = "SELECT e.EnrollmentID, s.FullName, sub.SubjectName, e.EnrollDate
         FROM enrollments e
         JOIN students s ON e.StudentID = s.StudentID
         JOIN subjects sub ON e.SubjectID = sub.SubjectID";
$result = $conn->query($sql);
?>

<h2>รายการลงทะเบียน</h2>
<a href="add.php">+ เพิ่มการลงทะเบียน</a>
<table border="1" cellpadding="5">
   <tr>
      <th>ID</th>
      <th>นักเรียน</th>
      <th>วิชา</th>
      <th>วันที่ลงทะเบียน</th>
      <th>จัดการ</th>
   </tr>

   <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
         <td><?= $row['EnrollmentID'] ?></td>
         <td><?= $row['FullName'] ?></td>
         <td><?= $row['SubjectName'] ?></td>
         <td><?= $row['EnrollDate'] ?></td>
         <td>
            <a href="edit.php?id=<?= $row['EnrollmentID'] ?>">แก้ไข</a> |
            <a href="delete.php?id=<?= $row['EnrollmentID'] ?>" onclick="return confirm('ยืนยันการลบ?');">ลบ</a>
         </td>
      </tr>
   <?php endwhile; ?>
</table>

<?php include "../includes/footer.php"; ?>