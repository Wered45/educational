<?php
include '../temp/headr.php';

$sql_grup = 'select * from grup';
$grup = $conect->query($sql_grup);

$sql_student = 'select users.fio, student.id_student from student
join users on student.id_user = users.id_user
left join plenty_grup on student.id_student = plenty_grup.id_student
where plenty_grup.id_student is NULL
';
$student = $conect->query($sql_student);

if (isset($_POST['sosdat'])) {
    $id_grup = $_POST['id_grup'];
    $id_student = $_POST['id_student'];
    //$colle_grup = $_POST['colle_grup'];

    $sql = 'insert into plenty_grup (id_grup, id_student) values ("'.$id_grup.'", "'.$id_student.'")';
  
    $conect->query($sql);
    header('Location: sost_grup.php');
    exit;
}

$sql_grups = 'select * from plenty_grup
join student on plenty_grup.id_student = student.id_student
join users on student.id_user = users.id_user
join grup on plenty_grup.id_grup = grup.id_grup';
$grups = $conect->query($sql_grups);
?>
<h2 class="text-center">Составление группы</h2>

<form method="post">
    <select name="id_grup" class="form-select mt-3" aria-label="Default select example">
        <option selected>Выбрать группу</option>
        <?php while($row = $grup->fetch_assoc()){?>
        <option value="<?=$row['id_grup']?>"><?=$row['name_grup']?></option>
        <?php }?>
    </select>
    <select name="id_student" class="form-select mt-3" aria-label="Default select example">
        <option selected>Выбрать студента</option>
        <?php while($row = $student->fetch_assoc()){?>
        <option value="<?=$row['id_student']?>"><?=$row['fio']?></option>
        <?php }?>
    </select>   
  <button type="submit" name="sosdat" class="btn btn-warning mt-3">Создать</button>
</form>

<table class="table">
  <thead>
    <tr>
      <th scope="col">Название группы</th>
      <th scope="col">Студент</th>
      <th scope="col">Количество группы</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $grups->fetch_assoc()){?>
    <tr>
      <th scope="row"><?=$row['name_grup']?></th>
      <th scope="row"><?=$row['fio']?></th>
      <th scope="row"><?=$row['colle_grup']?></th>
    </tr>
    <?php }?>
  </tbody>
</table>
<?php
include '../temp/footer.php';
?>