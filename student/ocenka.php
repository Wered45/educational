<?php
include '../temp/headr.php';

$sql_student = 'select * from student
where id_user = "'.$_SESSION['id_user'].'"';
$id_student = $conect->query($sql_student)->fetch_assoc()['id_student'];

$sql_ocen = 'select * from ocenka
join prepod on ocenka.id_prepod = prepod.id_prepod
join disceplina on ocenka.id_discp = disceplina.id_discp
join users on prepod.id_user = users.id_user
where ocenka.id_student = "'.$id_student.'"; 
';
$ocen = $conect->query($sql_ocen);
?>
<h2 class="text-center">Мои оченки</h2>

<table class="table">
  <thead>
    <tr>
      <th scope="col">Дисцеплина</th>
      <th scope="col">Преподователь</th>
      <th scope="col">Оченка</th>

    </tr>
  </thead>
  <tbody>
    <?php while($row = $ocen->fetch_assoc()){?>
    <tr>
      <th scope="row"><?=$row['name_discp']?></th>
      <th scope="row"><?=$row['fio']?></th>
      <th scope="row"><?=$row['ocenka']?></th>
    </tr>
    <?php }?>
  </tbody>
</table>
<?php
include '../temp/footer.php';
?>