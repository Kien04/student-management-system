@if(session('success'))
    <script>
        Swal.fire({
            title:'Success',
            text:"{{session('success')}}",
            icon:'success',
            confirmButtonText:"Yes"
        });
    </script>
@endif

@if(session('error'))
    <script>
        Swal.fire({
            title:'Failed',
            text: "{{session('error')}}",
            confirmButtonText:'Ok'
        });
    </script>
@endif

