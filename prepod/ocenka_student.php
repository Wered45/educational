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


if (isset($_GET['id_dis'])) {
    $id_dis = $_GET['id_dis'];
    $sql_ocen .= ' where ocenka.id_discp  = "'.$id_dis.'" ';  
}
if (isset($_GET['id_grup'])) {
    $id_grup = $_GET['id_grup'];
    $sql_ocen .= ' and  plenty_discep.id_grup  = "'.$id_grup.'"';  
}


$ocen = $conect->query($sql_ocen);

$sql_dis = 'select * from plenty_discep
join disceplina on plenty_discep.id_discp = disceplina.id_discp';
$diss = $conect->query($sql_dis)->fetch_all();

$sql_grup = 'select * from plenty_discep
join grup on plenty_discep.id_grup = grup.id_grup
where plenty_discep.id_prepod = "'.$id_prepod.'"';
$grup = $conect->query($sql_grup)->fetch_all();
?>
<h2 class="text-center">Оченки студентов</h2>

<form method="get">
  <label>Выбрать дисциплину</label>
    <select name="id_dis" class="form-select" aria-label="Default select example">
        <?php foreach($diss as $row){?>
        <option value="<?=$row[1]?>"><?=$row[5]?></option>
        <?php }?>
    </select>
    <label>Выбрать группу</label>
    <select name="id_grup" class="form-select" aria-label="Default select example">
        <?php foreach($grup as $row){?>
        <option value="<?=$row[2]?>"><?=$row[5]?></option>
        <?php }?>
    </select>
  <button type="submit" name="filter" class="btn btn-primary">Найти</button>
</form>

<table class="table">
  <thead>
    <tr>
      <th scope="col">Дисцеплина</th>
      <th scope="col">Студент</th>
      <th scope="col">Оченка</th>
      <th scope="col">Группа</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $ocen->fetch_assoc()){?>
    <tr>
      <th scope="row"><?=$row['name_discp']?></th>
      <th scope="row"><?=$row['fio']?></th>
      <th scope="row"><?=$row['ocenka']?></th>
      <th scope="row"><?=$row['ocenka']?></th>
    </tr>
    <?php }?>
  </tbody>
</table>
<?php
include '../temp/footer.php';
?>