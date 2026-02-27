<?php
include 'temp/headr.php';

if (isset($_POST['reg'])) {
  $fio = $_POST['fio'];
  $phone = $_POST['phone'];
  $email = $_POST['email'];

  $sql = 'insert into users (fio, phone, email) values ("'.$fio.'", "'.$phone.'", "'.$email.'")';
  $conect->query($sql);
  header('Location: auto.php');
  exit;
}
?>
<h2 class="text-center">Зарегистрироваться</h2>

<form method="post">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Введите ФИО</label>
    <input require type="text" name="fio" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Введите телефон</label>
    <input require type="text" name="phone" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Введите email</label>
    <input require type="text" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <button type="submit" name="reg" class="btn btn-warning">Зарегистрироваться</button>
</form>
<?php
include 'temp/footer.php';
?>