@extends('layouts.app')
@section('title', 'Teacher List')

@section('content')
    <h1>Teacher List</h1>
    <a class="btn" href="{{ route('teachers.create') }}">+ Add Teacher</a>

    <table>
        <tr><th>ID</th><th>Full Name</th><th>Gender</th><th>Tel</th><th>Action</th></tr>
        @forelse ($teachers as $teacher)
            <tr>
                <td>{{ $teacher->id }}</td>
                <td>{{ $teacher->full_name }}</td>
                <td>{{ $teacher->gender }}</td>
                <td>{{ $teacher->tel }}</td>
                <td>
                    <a class="btn edit" href="{{ route('teachers.edit', $teacher) }}">Edit</a>
                    <a class="btn danger" href="{{ route('teachers.delete', $teacher) }}">Delete</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No teachers yet.</td></tr>
        @endforelse
    </table>
@endsection
