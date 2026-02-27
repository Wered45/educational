<?php
include '../temp/headr.php';

$s = 'select * from prepod where id_user = '.$_SESSION['id_user'];
    $id_prepod = $conect->query($s)->fetch_assoc()['id_prepod'];

$sql_ocen = 'select * from ocenka
join student on ocenka.id_student = student.id_student
join disceplina on ocenka.id_discp = disceplina.id_discp
join users on student.id_user = users.id_user
join plenty_discep on plenty_discep.id_discp  = ocenka.id_discp 
';


$ocen = $conect->query($sql_ocen);

 
$sql_grup = 'select * from plenty_discep
join grup on plenty_discep.id_grup = grup.id_grup
where plenty_discep.id_prepod = "'.$id_prepod.'"
group by grup.name_grup
';
$grup = $conect->query($sql_grup)->fetch_all();
?>
<h2 class="text-center">Успеваемость студентов</h2>

    <select name="id_grup" id='group_grafic' class="form-select" aria-label="Default select example">
        <option selected>Выбрать группу</option>
        <?php foreach($grup as $row){?>
        <option value="<?=$row[2]?>"><?=$row[5]?></option>
        <?php }?>
    </select>
  <div id='block_students_grafic'>

  </div>
    <button name="filter" id='search' class="btn btn-primary">Найти</button>

    <div>
        <canvas id='grafics_canvas' width="400" height="200"></canvas>
    </div>
<?php
include '../temp/footer.php';
?>