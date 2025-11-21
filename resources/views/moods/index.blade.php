@extends('layouts.app')
@section('content')
<h2>Mood Tracker</h2>
<a href="{{ route('moods.create') }}" class="btn btn-primary mb-3">Add Mood</a>
<table class="table table-bordered">
    <tr>
        <th>User</th>
        <th>Date</th>
        <th>Mood Level</th>
        <th>Notes</th>
        <th>Action</th>
    </tr>
    @foreach($moods as $m)
    <tr>
        <td>{{ $m->user->name }}</td>
        <td>{{ $m->date }}</td>
        <td>{{ $m->mood_level }}</td>
        <td>{{ $m->notes }}</td>
        <td>
            <form action="{{ route('moods.destroy',$m->id) }}" method="POST">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

<style>
.btn-primary {
    background: linear-gradient(45deg, #FFD166, #FFE8A3);
    border: none;
    color: #2D6A4F;
    border-radius: 20px;
    padding: 10px 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-primary:hover {
    background: linear-gradient(45deg, #e5bc5c, #e5d193);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 209, 102, 0.4);
    color: #2D6A4F;
}
.table {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.table th {
    background: linear-gradient(45deg, #FFD166, #FFE8A3);
    color: #2D6A4F;
    border: none;
    padding: 15px;
    font-weight: 600;
}
.table td {
    border-color: #e9ecef;
    padding: 12px;
}
.table tbody tr:nth-child(even) {
    background-color: #fffdf6;
}
.table tbody tr:hover {
    background-color: #fff9e6;
    transition: all 0.3s ease;
}
.btn-danger {
    background: linear-gradient(45deg, #FF6B6B, #FF8E8E);
    border: none;
    border-radius: 15px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-danger:hover {
    background: linear-gradient(45deg, #e55a5a, #e57a7a);
    transform: translateY(-2px);
    box-shadow: 0 3px 10px rgba(255, 107, 107, 0.4);
}
h2 {
    color: #2D6A4F;
    font-weight: 700;
    text-align: center;
    margin-bottom: 20px;
}
</style>
@endsection