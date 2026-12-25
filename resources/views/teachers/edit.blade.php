@extends('layouts.app')
@section('title', 'Edit Teacher')

@section('content')
    <h1>Edit Teacher</h1>
    <form method="POST" action="{{ route('teachers.update', $teacher) }}">
        @csrf
        @method('PUT')
        @include('teachers.form')
        <div class="actions">
            <button class="btn">Update</button>
            <a class="btn gray" href="{{ route('teachers.index') }}">Cancel</a>
        </div>
    </form>
@endsection
