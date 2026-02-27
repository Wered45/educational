<footer class="py-2 my-2 bg-dark">
    <ul class="nav justify-content-between align-items-center">
        <li class="nav-item"><a href="#" class="nav-link text-warning">ул. г.Краснодар, ул. Красная, 234</a></li>
        <li class="nav-item"><a href="tel:88005553535" class="nav-link text-warning">тел. 8 (345) 567 - 65 - 24</a></li>
        </li>
    </ul>
</footer>

<!-- Modal изменения оценок-->
<div class="modal fade" id="editOchenka" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Изменение оценки</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="post" >
      <input type="hidden" name="id_ocenka_modal" id='id_ocenka_modal'>
          <select class="form-select" name="mark"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select>

      <button type="submit" name="update" class="btn btn-danger">Изменить</button>
    </form>
      </div>
    </div>
  </div>
</div>
<script src="/js/bootstrap.bundle.min.js"></script>
<script src="/js/jquery-4.0.0.min.js"></script>
<script src="/js/jquery.inputmask.min.js"></script>
<script src="/js/chart.js"></script>
<script src="/js/index.js"></script>
<script>
  $('#group_grafic').on('change', function(){    
    let id_grouo = this.value;
     $.ajax({
        url: '/ajax/get_students_grafic.php',
        type: 'POST',
        data: {
            id_group: id_grouo
        },
        success: function(response) {
            $('#block_students_grafic').html(response);
        },
        error: function(xhr, status, error) {
            console.error('Ошибка:', error);
            alert('Произошла ошибка при запросе');
        }
    });
});

$('#search').on('click', function(){
    let id_student = $('#change_student').val();
    $.ajax({
        url: '/ajax/get_student_usv.php',
        type: 'POST',
        data: {
            id_student: id_student
        },
        success: function(response) {
            console.log(response);    
            let data = JSON.parse(response);
            

            const canvasContainer = document.getElementById('grafics_canvas').parentNode;
            
            const oldCanvas = document.getElementById('grafics_canvas');
            
            if (window.myChart) {
                window.myChart.destroy();
                window.myChart = null;
            }
            
            oldCanvas.remove();
            
            const newCanvas = document.createElement('canvas');
            newCanvas.id = 'grafics_canvas';
            canvasContainer.appendChild(newCanvas);
            
            const ctx = newCanvas.getContext('2d');

            window.myChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.subjects,
                    datasets: [{
                        label: 'Оценки',
                        data: data.marks,
                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        },
        error: function(xhr, status, error) {
            console.error('Ошибка:', error);
            alert('Произошла ошибка при запросе');
        }
    });
});

</script>
</body>
</html>