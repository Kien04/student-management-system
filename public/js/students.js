$(document).ready(function(){
    $("#addStudentBtn").click(function(){

        $("#studentModalTitle").text('Add Student');
        $("#studentSubmitBtn").text('Add');
        $("#studentForm").attr("action","/students");
        $("#studentForm").find('input[name="_method"]').remove();
    });

    $(".edit-btn").click(function(){
        let id = $(this).data('id');
        $("#studentModalTitle").text('Edit Student');
        $("#studentSubmitBtn").text('Update');
        $("#studentForm").attr('action','/students/' + id);
        if ($("#studentForm").find('input[name="_method"]').length === 0){
            $("#studentForm").append('<input type="hidden" name="_method" value="PUT">')
        }
        $("#student_code").val($(this).data('studentcode'));
        $("#student_name").val($(this).data('name'));
        $("#student_gender").val($(this).data('gender'));
        $("#student_age").val($(this).data('age'));
        $("#student_score").val($(this).data('score'));
        $("#student_grade").val($(this).data('grade'));
        $("#student_class").val($(this).data('class'));
        $("#student_teacher").val($(this).data('teacher'));

    });

    $(".delete-btn").click(function(){
        let form = $(this).closest('form');
        Swal.fire({
            title: 'Are you sure?',
            text: 'This student will be permanently deleted!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3086d6',
            confirmButtonText: 'Yes, I want delete it!',
            cancelButtonText: 'Cancel'
        }).then((result)=>{
            if (result.isConfirmed){
                form.submit();
            }
        })
    });


    $('#myTable').DataTable({
        order: [[8, 'asc']], // 按老师列排序
        rowGroup: {
            dataSrc: 8 // 第7列（老师）作为分组依据
        },
        pageLength: 10
    });

    $("#student_score").on('input',function(){
        let score = parseFloat($(this).val());

        let grade = '';

        if (score <= 39){
            grade = "F";
        }
        else if(score > 39 && score < 50)
        {
            grade = "E";
        }
        else if(score > 49 && score < 60)
        {
            grade = "D";
        }
        else if(score > 59 && score < 70)
        {
            grade = "C";
        }
        else if(score > 69 && score < 80)
        {
            grade = "B";
        }
        else if(score > 79 && score <= 100)
        {
            grade = "A";
        }

        $("#student_grade").val(grade);
    })
})
