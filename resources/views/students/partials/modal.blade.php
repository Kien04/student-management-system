<div class="modal fade" id="studentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="studentForm" method="POST">
            <div class="modal-content">
                @csrf

                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="studentModalTitle">Add Student</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <inpu hidden id="student_id"></inpu>
                    {{--                        //Student Code--}}
                    <div class="col-md-12">
                        <label for="" class="form-label">Student Code</label>
                        <input type="text" name="student_code" id="student_code" value="{{ \App\Models\Student::generateStudentCode() }}" class="form-control" readonly>
                    </div>

                    {{--                        //Name--}}
                    <div class="col-md-12">
                        <label for="" class="form-label">Name</label>
                        <input type="text" name="name" id="student_name" class="form-control" required >
                    </div>

                    {{--                        //Gender--}}
                    <div class="col-md-12">
                        <label for="" class="form-label">Gender</label>
                        <select name="gender" id="student_gender" class="form-select" required>
                            <option value="">Choose...</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                    {{--                        //Age--}}
                    <div class="col-md-12">
                        <label for="" class="form-label">Age</label>
                        <input type="number" min="1" max="100" id="student_age" name="age" class="form-control" required >
                    </div>

                    {{--                        //Score--}}
                    <div class="col-md-12">
                        <label for="" class="form-label">Score</label>
                        <input type="number" min="0" max="100" id="student_score" name="score" class="form-control" required >
                    </div>

                    {{--                        //Grade--}}
                    <div class="col-md-12">
                        <label for="" class="form-label">Grade</label>
                        <input type="text" name="grade" id="student_grade" class="form-control" required >
                    </div>

                    {{--                        //Class--}}
                    <div class="col-md-12">
                        <label for='' class="form-label">Class</label>
                        <input type="text" name="class" id="student_class" class="form-control" required >
                    </div>

                    {{--                        //Teacher--}}
                    <div class="col-md-12">
                        <label for="" class="form-label">Teacher</label>
                        <select name="class_teacher_id" id="student_teacher" class="form-select">
                            <option value="">None</option>
                            @foreach($teachers as $item)
                                <option value="{{$item->id}}">{{$item->name}}</option>

                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="studentSubmitBtn">Add Student</button>
                </div>
            </div>
        </form>
    </div>
</div>
