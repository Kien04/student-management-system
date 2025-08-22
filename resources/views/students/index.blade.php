{{-- resources/views/home.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="container pt-lg-5" >
        <div class="d-flex justify-content-between pb-lg-5">
            <h1>Student Details</h1>
            <button type="button" class="btn btn-primary mb-3" id="addStudentBtn" data-bs-toggle="modal" data-bs-target="#studentModal">
                Add New Student
            </button>
        </div>


        <table id="myTable" class="table table-hover table-striped display">
            <thead>
            <tr>
                <th>Student Code</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Age</th>
                <th>Score</th>
                <th>Grade</th>
                <th>Class</th>
                <th>Teacher</th>
                <th></th>
                <th></th>

            </tr>
            </thead>
            <tbody>
            @foreach($students as $student)
                <tr>
                    <td>{{ $student->student_code }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->gender }}</td>
                    <td>{{ $student->age }}</td>
                    <td>{{ $student->score }}</td>
                    <td>{{ $student->grade }}</td>
                    <td>{{ $student->class }}</td>
                    <td>{{ $student->classTeacher->name ?? '无' }}</td>
                    <td>
                        <button class="btn btn-warning btn-sm edit-btn"
                                data-id="{{ $student->id }}"
                                data-studentcode="{{ $student->student_code }}"
                                data-name="{{ $student->name }}"
                                data-gender="{{ $student->gender }}"
                                data-age="{{ $student->age }}"
                                data-score="{{ $student->score }}"
                                data-grade="{{ $student->grade }}"
                                data-class="{{ $student->class }}"
                                data-teacher="{{ $student->class_teacher_id }}"
                                data-bs-toggle="modal"
                                data-bs-target="#studentModal">
                            Edit
                        </button>
                    </td>
                    <td>
                        <form action="{{route('students.destroy',$student->id )}}" method="post"
                              class="delete-form d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm delete-btn">Delete</button>
                        </form>
                    </td>

                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

{{--    @include('students.partials.add_modal')--}}
{{--    @include('students.partials.edit_modal')--}}
    @include('students.partials.modal', ['student_code' => $student_code])


    <x-alert/>
    <script src="{{asset('js/students.js')}}"></script>


@endsection
