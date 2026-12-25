@extends('layouts.app')
@section('title', 'Add Teacher')

@section('content')
    <h1>Add Teacher</h1>
    <form method="POST" action="{{ route('teachers.store') }}">
        @csrf
        @include('teachers.form')
        <div class="actions">
            <button class="btn">Save</button>
            <a class="btn gray" href="{{ route('teachers.index') }}">Cancel</a>
        </div>
    </form>
@endsection
