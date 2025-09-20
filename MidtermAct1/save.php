<?php
$file = "students.txt";

if (isset($_POST['register'])) {
    $id = $_POST['student_id'];
    $name = $_POST['full_name'];
    $course = $_POST['course'];

    // Format: ID - Name - Course
    $data = "ID: $id | Name: $name | Course: $course\n";

    // Append new student to file
    file_put_contents($file, $data, FILE_APPEND);

    echo "Student registered successfully!<br>";
    echo "<a href='Registration-MidtermAct1.html'>Go Back</a>";
}

if (isset($_POST['clear'])) {
    // Clear the file contents
    file_put_contents($file, "");
    echo "All records cleared.<br>";
    echo "<a href='Registration-MidtermAct1.html'>Go Back</a>";
}
?>
