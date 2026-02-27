<nav class="navbar navbar-expand-lg bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand text-warning" href="#">Образование</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php if (!isset($_SESSION['id_user'])) {?>
        <li class="nav-item">
          <a class="nav-link active text-warning" aria-current="page" href="index.php">Главная</a>
        </li>
        <?php }?>
        <?php
        if (isset($_SESSION['id_user']) && $_SESSION['id_role'] == 1) {
          echo '<li class="nav-item">
          <a class="nav-link active text-warning" aria-current="page" href="/admin/new_pos.php">Управление пользователя</a>
        </li>';
        echo '<li class="nav-item">
          <a class="nav-link active text-warning" aria-current="page" href="/admin/disp.php">Назначения дисциплины</a>
        </li>';
        echo '<li class="nav-item">
          <a class="nav-link active text-warning" aria-current="page" href="/admin/sost_grup.php">Составление группы</a>
        </li>';
        }
        if (isset($_SESSION['id_user']) && $_SESSION['id_role'] == 2) {
          echo '<li class="nav-item">
          <a class="nav-link active text-warning" aria-current="page" href="/prepod/posite.php">Добавление оченок</a>
        </li>';
        echo '<li class="nav-item">
          <a class="nav-link active text-warning" aria-current="page" href="/prepod/pred_disp.php">Просмотр дисцеплины</a>
        </li>';
        echo '<li class="nav-item">
          <a class="nav-link active text-warning" aria-current="page" href="/prepod/ocenka_student.php">Просмотр оценок студентов</a>
        </li>';
        echo '<li class="nav-item">
          <a class="nav-link active text-warning" aria-current="page" href="/prepod/grafik.php">Успеваемость студентов</a>
        </li>';
        }
        if (isset($_SESSION['id_user']) && $_SESSION['id_role'] == 3) {
          echo '<li class="nav-item">
          <a class="nav-link active text-warning" aria-current="page" href="/student/ocenka.php">Мои оченки</a>
        </li>';
        }
        ?>
      </ul>
      <?php if (isset($_SESSION['id_user'])) {
        echo '<div>
        <a href="/logout.php" class="btn btn-outline-warning">Выйти</a>
      </div>';
      }else{
        echo '<div>
        <a href="/auto.php" class="btn btn-outline-warning">Войти</a>
      </div>';
      }?>
    </div>
  </div>
</nav>