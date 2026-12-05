@extends('layouts.app')
@section('content')
    <h1>Кабінет адміністратора</h1>
    <p>Записів блогу: {{ $total }}</p>
    <p>Авторів: {{ $authors }}</p>
@endsection
