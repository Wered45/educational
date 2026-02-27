$(document).ready(function(){
    $('#validationCustomPhone').inputmask({"mask": "+7(999)999-99-99"});
});


$('#change_subject').on('change', function(){
    let id_subject = this.value;
     $.ajax({
        url: '/ajax/get_groups.php',
        type: 'POST',
        data: {
            id_subject: id_subject
        },
        success: function(response) {
            $('#block_groups').html(response);
        },
        error: function(xhr, status, error) {
            console.error('Ошибка:', error);
            alert('Произошла ошибка при запросе');
        }
    });
});

 
$(document).on('change', '#change_group', function(){
    let id_group = this.value;
    
    $.ajax({
        url: '/ajax/get_students.php',
        type: 'POST',
        data: {
            id_group: id_group
        },
        success: function(response) {
            $('#block_students').html(response);
        },
        error: function(xhr, status, error) {
            console.error('Ошибка:', error);
            alert('Произошла ошибка при запросе');
        }
    });
});


$(document).on('change', '#change_student', function(){
    let res = '<select class="form-select" name="mark"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select>';
    $('#block_mark').html(res);
    
   
});

function editOchenka(id_ochenka){
    
    $('#id_ocenka_modal').val(id_ochenka);
}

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