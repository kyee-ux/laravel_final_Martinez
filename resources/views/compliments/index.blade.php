@extends('layouts.app')
@section('content')
<h2>Compliments</h2>
<a href="{{ route('compliments.create') }}" class="btn btn-primary mb-3">Send Compliment</a>
<table class="table table-bordered">
    <tr>
        <th>Sender</th>
        <th>Receiver</th>
        <th>Message</th>
        <th>Mood</th>
        <th>Action</th>
    </tr>
    @foreach($compliments as $c)
    <tr>
        <td>{{ $c->sender->name }}</td>
        <td>{{ $c->receiver->name }}</td>
        <td>{{ $c->message }}</td>
        <td>{{ $c->mood_tag }}</td>
        <td>
            <form action="{{ route('compliments.destroy',$c->id) }}" method="POST">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

<style>
.btn-primary {
    background: linear-gradient(45deg, #4ECDC4, #6AFFEF);
    border: none;
    border-radius: 20px;
    padding: 10px 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-primary:hover {
    background: linear-gradient(45deg, #3db8af, #5ae0d8);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(78, 205, 196, 0.4);
}
.table {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.table th {
    background: linear-gradient(45deg, #4ECDC4, #6AFFEF);
    color: white;
    border: none;
    padding: 15px;
    font-weight: 600;
}
.table td {
    border-color: #e9ecef;
    padding: 12px;
}
.table tbody tr:nth-child(even) {
    background-color: #f8fdff;
}
.table tbody tr:hover {
    background-color: #e6f7ff;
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
    color: #2A6F97;
    font-weight: 700;
    text-align: center;
    margin-bottom: 20px;
}
</style>
@endsection