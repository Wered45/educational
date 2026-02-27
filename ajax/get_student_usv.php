<?php 
session_start();
include '../conect.php';
$id_student = $_POST['id_student'];


$sql_pr = 'select * from ocenka
join student on ocenka.id_student = student.id_student
join disceplina on ocenka.id_discp  = disceplina.id_discp
where ocenka.id_student = '.$id_student.'
';
$students = $conect->query($sql_pr);

$subjects = [];
$marks = [];
while($row = $students->fetch_assoc()){
    $subjects[] = $row['name_discp'];
    $marks[] = $row['ocenka'];
}
$data = [
    'subjects' => $subjects,
    'marks' => $marks
];
echo json_encode($data);