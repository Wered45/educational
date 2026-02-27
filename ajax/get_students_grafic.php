<?php 
session_start();
include '../conect.php';
$id_group = $_POST['id_group'];


$sql_pr = 'select * from plenty_grup
join student on plenty_grup.id_student = student.id_student
join users on student.id_user = users.id_user
where plenty_grup.id_grup = '.$id_group.'
';

$students = $conect->query($sql_pr);
$res = ' <select class="form-select" name="id_student" id="change_student" aria-label="Default select example"><option selected>Выбрать студента</option>';
while($row = $students->fetch_assoc()){
     $res .= '
        <option value="'.$row['id_student'].'">'.$row['fio'].'</option>';
}
$res .= '</select>';


    
echo $res;