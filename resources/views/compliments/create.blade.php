@extends('layouts.app')
@section('content')
<h2>Send Compliment</h2>
<form action="{{ route('compliments.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Sender</label>
        <select name="sender_id" class="form-select">
            @foreach($users as $user)
            <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Receiver</label>
        <select name="receiver_id" class="form-select">
            @foreach($users as $user)
            <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Message</label>
        <input type="text" name="message" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Mood Tag</label>
        <input type="text" name="mood_tag" class="form-control" required>
    </div>
    <button class="btn btn-success">Send</button>
</form>
@endsection
