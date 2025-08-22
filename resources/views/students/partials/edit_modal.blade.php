<div class="modal fade" id="editStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editStudentForm" method="post">
            <div class="modal-content">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Student</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{--                        //Student Code--}}
                    <div class="col-md-12">
                        <label for="" class="form-label">Student Code</label>
                        <input type="text" name="student_code" id="edit_id" value="{{ $student_code }}"
                               class="form-control" readonly>
                    </div>

                    {{--                        //Name--}}
                    <div class="col-md-12">
                        <label for="" class="form-label">Name</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>

                    {{--                        //Gender--}}
                    <div class="col-md-12">
                        <label for="" class="form-label">Gender</label>
                        <select name="gender" id="edit_gender" class="form-select" required>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                    {{--                        //Age--}}
                    <div class="col-md-12">
                        <label for="" class="form-label">Age</label>
                        <input type="number" min="1" max="100" name="age" id="edit_age" class="form-control" required>
                    </div>

                    {{--                        //Score--}}
                    <div class="col-md-12">
                        <label for="" class="form-label">Score</label>
                        <input type="number" min="0" max="100" name="score" id="edit_score" class="form-control" required>
                    </div>

                    {{--                        //Grade--}}
                    <div class="col-md-12">
                        <label for="" class="form-label">Grade</label>
                        <input type="text" name="grade" class="form-control" id="edit_grade" required>
                    </div>

                    {{--                        //Class--}}
                    <div class="col-md-12">
                        <label for='' class="form-label">Class</label>
                        <input type="text" name="class" class="form-control" id="edit_class" required>
                    </div>

                    {{--                        //Teacher--}}
                    <div class="col-md-12">
                        <label for="" class="form-label">Teacher</label>
                        <select name="class_teacher_id" id="edit_teacher" class="form-select">
                            @foreach($teachers as $item)
                                <option value="{{$item->id}}">{{$item->name}}</option>

                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
