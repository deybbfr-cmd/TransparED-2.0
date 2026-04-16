<?php
include 'db_connect.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);


$course_code   = $_POST['course_id'];   
$section_name  = $_POST['section_name'];
$student_name  = $_POST['student_name'];
$subject_name  = $_POST['subject_name']; 
$attendance = $_POST['attendance'];
$quizzes    = $_POST['quizzes'];
$recitation = $_POST['recitation'];
$projects   = $_POST['projects'];
$prelim     = $_POST['prelim'];
$midterm    = $_POST['midterm'];
$semifinal  = $_POST['semifinal'];
$final      = $_POST['final'];


$sql_course = "SELECT course_id FROM course WHERE course_code='$course_code'";
$result_course = $conn->query($sql_course);

if ($result_course->num_rows > 0) {
    $row = $result_course->fetch_assoc();
    $course_id = $row['course_id'];
} else {
    $conn->query("INSERT INTO course (course_code) VALUES ('$course_code')");
    $course_id = $conn->insert_id;
}


$sql_section = "SELECT section_id FROM section WHERE section_name='$section_name' AND course_id='$course_id'";
$result_section = $conn->query($sql_section);

if ($result_section->num_rows > 0) {
    $row = $result_section->fetch_assoc();
    $section_id = $row['section_id'];
} else {
    $conn->query("INSERT INTO section (section_name, course_id) VALUES ('$section_name', '$course_id')");
    $section_id = $conn->insert_id;
}


$sql_subject = "SELECT subject_id FROM subject WHERE subject_name='$subject_name'";
$result_subject = $conn->query($sql_subject);

if ($result_subject->num_rows > 0) {
    $row = $result_subject->fetch_assoc();
    $subject_id = $row['subject_id'];
} else {
    $conn->query("INSERT INTO subject (subject_name) VALUES ('$subject_name')");
    $subject_id = $conn->insert_id;
}


$conn->query("INSERT INTO student (student_name, course_id, section_id) VALUES ('$student_name', '$course_id', '$section_id')");
$student_id = $conn->insert_id;


$sql_grades = "INSERT INTO grades 
(student_id, subject_id, attendance, quizzes, recitation, projects, prelim, midterm, semifinal, final, average, numerical, remark)
VALUES ('$student_id', '$subject_id', '$attendance', '$quizzes', '$recitation', '$projects', '$prelim', '$midterm', '$semifinal', '$final', 0, 0, 'None')";

$conn->query($sql_grades);

echo "<script>alert('Course, section, subject, student, and grades saved successfully!'); window.location.href='gradingsystem.html';</script>";
?>
