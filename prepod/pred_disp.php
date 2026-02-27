<?php
include '../temp/headr.php';

$sql = 'select * from plenty_discep
join disceplina on plenty_discep.id_discp = disceplina.id_discp
join grup on plenty_discep.id_grup = grup.id_grup';
$tabl = $conect->query($sql);
?>
<h2 class="text-center">Просмотр дисцеплины</h2>

<table class="table">
  <thead>
    <tr>
      <th scope="col">Название дисцеплины</th>
      <th scope="col">Группа</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $tabl->fetch_assoc()){?>
    <tr>
      <th scope="row"><?=$row['name_discp']?></th>
      <th scope="row"><?=$row['name_grup']?></th>
    </tr>
    <?php }?>
  </tbody>
</table>
<?php
include '../temp/footer.php';
?>