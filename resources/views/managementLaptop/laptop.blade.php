@extends('templates.main')
@section('titulo','Portáteis')
@section('conteudo')
    <h2 class="text-center mt-4">Portáteis</h2>
    <a href="/portateis/adicionar" class="btn btn-outline-dark m-3">Adicionar <ion-icon name="add-circle-outline"></ion-icon></a>
    <table class="table">
    <thead class="table-dark">
        <tr>
            <th class="col-2">Equipamento</th>
            <th class="col-4">Observações</th>
            <th class="col-1">Proprietário</th>
            <th class="col-1">Responsável</th>
            <th class="col-1">Estado</th>
            <th class="col-1">Horário Chegada</th>
            <th class="col-1">Horário Saída</th>
            <th class="col-1"></th>
        </tr>
    </thead>
    <tbody>
        @foreach($laptops as $laptop)
        <tr>
            <td>{{$laptop->equipment}}</td>
            <td>{{$laptop->comments}}</td>
            <td>{{$laptop->owner}}</td>
            <td>{{$laptop->receivedBy}}</td>
            <td>{{$laptop->state}}</td>
            <td>{{$laptop->arriveTime}}</td>
            <td>{{$laptop->exitTime}}</td>
            <td><a href="portateis/editar/{{$laptop->id}}"><ion-icon name="create-outline"></ion-icon></a></td>
        </tr>
        @endforeach
    </tbody>
    </table>
@endsection