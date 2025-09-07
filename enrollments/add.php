<?php
require __DIR__ . '../../auth_secure.php';
include "../config/db.php";
include "../includes/header.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   $studentID = $_POST['studentID'];
   $subjectID = $_POST['subjectID'];
   $enrollDate = $_POST['enrollDate'];

   $sql = "INSERT INTO enrollments (StudentID, SubjectID, EnrollDate)
            VALUES ('$studentID','$subjectID','$enrollDate')";

   if ($conn->query($sql) === TRUE) {
      echo "บันทึกข้อมูลเรียบร้อย <a href='index.php'>กลับ</a>";
   } else {
      echo "เกิดข้อผิดพลาด: " . $conn->error;
   }
}

$students = $conn->query("SELECT StudentID, FullName FROM students");
$subjects = $conn->query("SELECT SubjectID, SubjectName FROM subjects");
?>

<h2>เพิ่มการลงทะเบียน</h2>
<form method="POST" action="">
   นักเรียน:
   <select name="studentID" required>
      <?php while ($row = $students->fetch_assoc()): ?>
         <option value="<?= $row['StudentID'] ?>"><?= $row['FullName'] ?></option>
      <?php endwhile; ?>
   </select><br>

   วิชา:
   <select name="subjectID" required>
      <?php while ($row = $subjects->fetch_assoc()): ?>
         <option value="<?= $row['SubjectID'] ?>"><?= $row['SubjectName'] ?></option>
      <?php endwhile; ?>
   </select><br>

   วันที่ลงทะเบียน: <input type="date" name="enrollDate" required><br>

   <button type="submit">บันทึก</button>
</form>

<?php include "../includes/footer.php"; ?>