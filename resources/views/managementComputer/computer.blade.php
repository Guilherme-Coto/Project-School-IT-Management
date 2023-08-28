@extends('templates.main')
@section('titulo','Computadores')
@section('conteudo')
    <h2 class="text-center mt-4">Computadores</h2>
    <a href="/computadores/adicionar" class="btn btn-outline-dark m-3">Adicionar Computador <ion-icon name="add-circle-outline"></ion-icon></a>
    <table class="table">
    <thead class="table-dark">
        <tr>
            <th class="col-2">Hostname</th>
            <th class="col-4">Mac Address</th>
            <th class="col-4">Observações</th>
            <th class="col-1">Estado</th>
            <th class="col-1"></th>
        </tr>
    </thead>
    <tbody>
        @foreach($computers as $computer)
        <tr>
            <td>{{$computer->hostname}}</td>
            <td>{{$computer->macadress}}</td>
            <td>{{$computer->comments}}</td>
            <td>{{$computer->state}}</td>
            <td><a href="computadores/editar/{{$computer->id}}"><ion-icon name="create-outline"></ion-icon></a></td>
        </tr>
        @endforeach
    </tbody>
    </table>
@endsection