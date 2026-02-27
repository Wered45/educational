<?php
include 'temp/headr.php';

if (isset($_POST['auto'])) {
  $login = $_POST['login'];
  $password = $_POST['password'];

  $sql = 'select * from users where login = "'.$login.'" and password = "'.$password.'"';
  $user = $conect->query($sql)->fetch_assoc();

  if ($user) {
    $_SESSION['id_user'] = $user['id_user'];
    $_SESSION['id_role'] = $user['id_role'];

    if ($user['id_role'] == 1) {
      header('Location: /admin/new_pos.php');
      exit;
    }if ($user['id_role'] == 2) {
      header('Location: /prepod/posite.php');
      exit;
    } else {
      header('Location: /student/ocenka.php');
      exit;
    }
    
  }
}
?>
<h2 class="text-center">Авторизация</h2>

<p class="text-center">Если не зарегистрированы то <a href="reg.php">нажмите сюда!</a></p>

<form method="post">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Введите логин</label>
    <input require type="text" name="login" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Введите пароль</label>
    <input require type="password" name="password" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <button type="submit" name="auto" class="btn btn-warning">Войти</button>
</form>
<?php
include 'temp/footer.php';
?>