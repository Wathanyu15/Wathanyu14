<?php
require __DIR__ . '../../auth_secure.php';
include "../config/db.php";
include "../includes/header.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   $fullName = $_POST['fullName'];
   $gender = $_POST['gender'];
   $birthdate = $_POST['birthdate'];
   $gpa = $_POST['gpa'];

   $sql = "INSERT INTO students (FullName, Gender, BirthDate, GPA)
   VALUES ('$fullName','$gender','$birthdate', '$gpa')";
   if ($conn->query($sql) === TRUE) {
      echo "บันทึกข้อมูลเรียบร้อย <a href='index.php'>กลับ</a>";
   } else {
      echo "เกิดข้อผิดพลาด: " . $conn->error;
   }
}
?>


<h2>เพิ่มนักเรียน</h2>
<form method="POST" action="">
   ชื่อ-นามสกุล: <input type="text" name="fullName" required><br>
   เพศ:
   <select name="gender">
      <option value="M">ชาย</option>
      <option value="F">หญิง</option>
   </select><br>
   วันเกิด: <input type="date" name="birthdate" required><br>
   GPA: <input type="text" name="gpa" required><br>
   <button type="submit">บันทึก</button>
</form>

<?php include "../includes/footer.php"; ?>