<?php
include '../temp/headr.php';

$sql_role = 'select * from role';
$role = $conect->query($sql_role);

$sql_user = 'select id_user, fio from users where id_role is NULL and login is NULL and password is NULL';
$user = $conect->query($sql_user);

if (isset($_POST['new'])) {
    $id_user = $_POST['id_user'];
    $id_role = $_POST['id_role'];
    $login = $_POST['login'];
    $password = $_POST['password'];

   

    if ($id_role == 3) {
        $sql_student = 'insert into student (id_user) values ("'.$id_user.'")';

        $conect->query($sql_student);
        $sql_users = 'update users set login = "'.$login.'", password = "'.$password.'", id_role = "'.$id_role.'" where id_user = "'.$id_user.'"';
        $conect->query($sql_users);
        header('Location: new_pos.php');
        exit;
    }else{
        $sql_prepod = 'insert into prepod (id_user) values ("'.$id_user.'")';
        $conect->query($sql_prepod);
        $sql_users = 'update users set login = "'.$login.'", password = "'.$password.'", id_role = "'.$id_role.'" where id_user = "'.$id_user.'"';
        $conect->query($sql_users);
        header('Location: new_pos.php');
        exit;
    }
}

$sql_pos = 'select * from users
join role on users.id_role = role.id_role
where users.id_role = 2 or users.id_role = 3';
$pos = $conect->query($sql_pos);
?>
<h2 class="text-center">Управление пользователями</h2>

<form method="post">
    <select name="id_user" class="form-select mt-3" aria-label="Default select example">
        <option selected>Выбрать пользователя</option>
        <?php while($row = $user->fetch_assoc()){?>
        <option value="<?=$row['id_user']?>"><?=$row['fio']?></option>
        <?php }?>
    </select>
    <select name="id_role" class="form-select mt-3" aria-label="Default select example">
        <option selected>Выбрать роль</option>
        <?php while($row = $role->fetch_assoc()){?>
        <option value="<?=$row['id_role']?>"><?=$row['name_role']?></option>
        <?php }?>
    </select>   
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label mt-3">Введите логин</label>
    <input type="text" name="login" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label mt-3">Введите пароль</label>
    <input type="password" name="password" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <button type="submit" name="new" class="btn btn-warning">Добавить</button>
</form>

<table class="table">
  <thead>
    <tr>
      <th scope="col">ФИО</th>
      <th scope="col">Логиин</th>
      <th scope="col">Пароль</th>
      <th scope="col">Название роли</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $pos->fetch_assoc()){?>
    <tr>
      <th scope="row"><?=$row['fio']?></th>
      <th scope="row"><?=$row['login']?></th>
      <th scope="row"><?=$row['password']?></th>
      <th scope="row"><?=$row['name_role']?></th>
    </tr>
    <?php }?>
  </tbody>
</table>
<?php
include '../temp/footer.php';
?>