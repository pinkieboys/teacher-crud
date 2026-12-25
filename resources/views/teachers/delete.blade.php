@extends('layouts.app')
@section('title', 'Delete Teacher')

@section('content')
    <h1>Delete Teacher</h1>
    <p>Are you sure you want to delete <strong>{{ $teacher->full_name }}</strong> ({{ $teacher->tel }})?</p>
    <form method="POST" action="{{ route('teachers.destroy', $teacher) }}">
        @csrf
        @method('DELETE')
        <button class="btn danger">Yes, delete</button>
        <a class="btn gray" href="{{ route('teachers.index') }}">Cancel</a>
    </form>
@endsection
