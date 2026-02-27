<?php
include '../temp/headr.php';
$s = 'select * from prepod where id_user = '.$_SESSION['id_user'];
    $id_prepod = $conect->query($s)->fetch_assoc()['id_prepod'];
$sql_pr = 'select * from plenty_discep
join disceplina on plenty_discep.id_discp = disceplina.id_discp';


if(isset($_POST['update'])){
  $id_ochenka = $_POST['id_ocenka_modal'];
  $mark = $_POST['mark'];
  $sql = 'update ocenka set  ocenka = '.$mark.' where id_ocenka  = '.$id_ochenka;
  $conect->query($sql);
  header('Location: posite.php');
    exit;
}



$subjects = $conect->query($sql_pr);
$sql_student = 'select * from student
join users on student.id_user = users.id_user';
$student = $conect->query($sql_student);

if(isset($_POST['add_ochenku'])){
    $id_subject = $_POST['id_subject'];
    $id_group = $_POST['id_group'];
    $id_student = $_POST['id_student'];
    $mark = $_POST['mark'];

    
    
    $sql_ocenk = 'insert into ocenka (ocenka, id_student, id_prepod, id_discp) values ("'.$mark.'", "'.$id_student.'", "'.$id_prepod.'", "'.$id_subject.'")';
    $conect->query($sql_ocenk);
    header('Location: posite.php');
    exit;
}


$sql_tabl = 'select * from ocenka
join student on ocenka.id_student = student.id_student
join disceplina on ocenka.id_discp = disceplina.id_discp
join users on student.id_user = users.id_user
where ocenka.id_prepod  = "'.$id_prepod.'"';
$tabl = $conect->query($sql_tabl);
if(isset($_POST['delet'])){
  $id_ochenka = $_POST['id_ocenka'];
  $row = $conect->query('select * from ocenka where id_ocenka = '.$id_ochenka)->fetch_assoc();

  $conect->query('insert into delet_ocenka (ocenka,id_student ,id_prepod ,id_discp) values ("'.$row['ocenka'].'","'.$row['id_student'].'","'.$row['id_prepod'].'","'.$row['id_discp'].'")');
  $sql_delet = 'delete from ocenka where id_ocenka = '.$id_ochenka;
  $conect->query($sql_delet);
  header('Location: /prepod/posite.php');
  exit;
}

?>
<h2 class="text-center">Добавление оченок</h2>

<form method="post">
    <div>
     <select class="form-select" name="id_subject" id='change_subject' aria-label="Default select example">
        <option selected>Выбрать предмет</option>
        <?php while($row = $subjects->fetch_assoc()){?>
        <option value="<?=$row['id_discp']?>"><?=$row['name_discp']?></option>
        <?php }?>
    </select>
   </div>
   <div id='block_groups'>
    
    </div>
    <div id='block_students'>
    
    </div>
    <div id='block_mark'>

    </div>
    
  <button type="submit" name="add_ochenku" class="btn btn-warning">Поставить оценку</button>
</form>

<table class="table">
  <thead>
    <tr>
      <th scope="col">Дисчеплина</th>
      <th scope="col">Студент ФИО</th>
      <th scope="col">Оченко</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $tabl->fetch_assoc()){?>
    <tr>
      <th scope="row"><?=$row['name_discp']?></th>
      <th scope="row"><?=$row['fio']?></th>
      <th scope="row"><?=$row['ocenka']?></th>
      <th scope="row">
      <button type="submit" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editOchenka" onclick="editOchenka(<?= $row['id_ocenka'] ?>)">Изменить</button>
    </th>
    <th scope="row"><form method="post">
      <input type="hidden" name="id_ocenka" value="<?=$row['id_ocenka']?>">
      <button type="submit" name="delet" class="btn btn-danger">Удалить</button>
    </form></th>
    </tr>
    <?php }?>
  </tbody>
</table>


<?php
include '../temp/footer.php';
?>