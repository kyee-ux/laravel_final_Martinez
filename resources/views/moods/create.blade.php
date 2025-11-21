@extends('layouts.app')
@section('content')
<h2>Add Mood</h2>
<form action="{{ route('moods.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>User</label>
        <select name="user_id" class="form-select">
            @foreach($users as $user)
            <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Date</label>
        <input type="date" name="date" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Mood Level (1-10)</label>
        <input type="number" name="mood_level" class="form-control" min="1" max="10" required>
    </div>
    <div class="mb-3">
        <label>Notes</label>
        <input type="text" name="notes" class="form-control">
    </div>
    <button class="btn btn-success">Add Mood</button>
</form>
@endsection
