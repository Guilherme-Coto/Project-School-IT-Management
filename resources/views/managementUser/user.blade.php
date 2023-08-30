@extends('templates.main')
@section('titulo','Utilizadores')
@section('conteudo')
    <h2 class="text-center mt-4">Utilizadores</h2>
    <br>
    <table class="table">
    <thead class="table-dark">
        <tr>
            <th class="col-4">Nome</th>
            <th class="col-4">Email</th>
            <th class="col-3">Nivel de Acesso</th>
            <th class="col-1"></th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr>
            <td>{{$user->name}}</td>
            <td>{{$user->email}}</td>
            <td>{{$user->user_level}}</td>
            <td><a href="gerirUsers/editar/{{$user->id}}"><ion-icon name="create-outline"></ion-icon></a></td>
        </tr>
        @endforeach
    </tbody>
    </table>
@endsection