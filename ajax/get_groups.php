<?php 
session_start();
include '../conect.php';
$id_subject = $_POST['id_subject'];
$id_user = $_SESSION['id_user'];

$s = 'select * from prepod where id_user = '.$id_user;
$id_prepod = $conect->query($s)->fetch_assoc()['id_prepod'];

$sql_pr = 'select * from plenty_discep
join grup on plenty_discep.id_grup  = grup.id_grup
where plenty_discep.id_discp = '.$id_subject.' and plenty_discep.id_prepod = '.$id_prepod.';
';

$groups = $conect->query($sql_pr);
$res = ' <select class="form-select" name="id_group" id="change_group" aria-label="Default select example"><option selected>Выбрать группу</option>';
while($row = $groups->fetch_assoc()){
     $res .= '
        <option value="'.$row['id_grup'].'">'.$row['name_grup'].'</option>';
}
$res .= '</select>';


       
    

echo $res;