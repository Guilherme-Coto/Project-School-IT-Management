@extends('templates.main')
@section('titulo','Requesição')
@section('conteudo')
    <h2 class="text-center mt-4">Requisições</h2>
    <a href="/requisicao/adicionar" class="btn btn-outline-dark m-3">Adicionar <ion-icon name="add-circle-outline"></ion-icon></a>
    <table class="table">
    <thead class="table-dark">
        <tr>
            <th class="col-2">Equipamento</th>
            <th class="col-4">Observações</th>
            <th class="col-1">Requesitador</th>
            <th class="col-1">Responsável</th>
            <th class="col-1">Estado</th>
            <th class="col-1">Horário Pedido</th>
            <th class="col-1">Horário Devolvido</th>
            <th class="col-1"></th>
        </tr>
    </thead>
    <tbody>
        @foreach($requisitions as $requisition)
        <tr>
            <td>{{$requisition->equipment}}</td>
            <td>{{$requisition->comments}}</td>
            <td>{{$requisition->requestBy}}</td>
            <td>{{$requisition->receivedBy}}</td>
            <td>{{$requisition->state}}</td>
            <td>{{$requisition->exitTime}}</td>
            <td>{{$requisition->arriveTime}}</td>
            <td><a href="requisicao/editar/{{$requisition->id}}"><ion-icon name="create-outline"></ion-icon></a></td>
        </tr>
        @endforeach
    </tbody>
    </table>
@endsection