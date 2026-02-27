<?php
include '../temp/headr.php';

$sql_disp = 'select * from disceplina';
$discp = $conect->query($sql_disp);

$sql_prepod = 'select * from prepod
join users on prepod.id_user = users.id_user';
$prepod = $conect->query($sql_prepod);

$sql_grup = 'select * from grup';
$grup = $conect->query($sql_grup);

if (isset($_POST['nas'])) {
    $id_prepod = $_POST['id_prepod'];
    $id_discp = $_POST['id_discp'];
    $id_grup = $_POST['id_grup'];

    $sql = 'insert into plenty_discep (id_prepod, id_discp, id_grup) values("'.$id_prepod.'", "'.$id_discp.'", "'.$id_grup.'")';
    $conect->query($sql);
    header('Location: disp.php');
    exit;
}

$sql_tabl = 'select * from plenty_discep
join prepod on plenty_discep.id_prepod = prepod.id_prepod
join disceplina on plenty_discep.id_discp = disceplina.id_discp
join grup on plenty_discep.id_grup = grup.id_grup
join users on prepod.id_user = users.id_user';
$tabl = $conect->query($sql_tabl);
?>
<h2 class="text-center">Назначениея дисциплины</h2>

<form method="post">
    <select name="id_prepod" class="form-select mt-3" aria-label="Default select example">
        <option selected>Выбрать преподователя</option>
        <?php while($row = $prepod->fetch_assoc()){?>
        <option value="<?=$row['id_prepod']?>"><?=$row['fio']?></option>
        <?php }?>
    </select>
    <select name="id_discp" class="form-select mt-3" aria-label="Default select example">
        <option selected>Выбрать дисцеплину</option>
        <?php while($row = $discp->fetch_assoc()){?>
        <option value="<?=$row['id_discp']?>"><?=$row['name_discp']?></option>
        <?php }?>
    </select>   
  <select name="id_grup" class="form-select mt-3" aria-label="Default select example">
        <option selected>Выбрать группу</option>
        <?php while($row = $grup->fetch_assoc()){?>
        <option value="<?=$row['id_grup']?>"><?=$row['name_grup']?></option>
        <?php }?>
    </select>
  <button type="submit" name="nas" class="btn btn-warning mt-3">Назначить</button>
</form>

<table class="table">
  <thead>
    <tr>
      <th scope="col">ФИО преподователя</th>
      <th scope="col">Дисцеплина</th>
      <th scope="col">Группа</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $tabl->fetch_assoc()){?>
    <tr>
      <th scope="row"><?=$row['fio']?></th>
      <th scope="row"><?=$row['name_discp']?></th>
      <th scope="row"><?=$row['name_grup']?></th>
    </tr>
    <?php }?>
  </tbody>
</table>
<?php
include '../temp/footer.php';
?>