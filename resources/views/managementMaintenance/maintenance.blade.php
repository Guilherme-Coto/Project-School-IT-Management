@extends('templates.main')
@section('titulo','Adicionar registo de manutenção')
@section('conteudo')
    <h2 class="text-center mt-4">Manutenções</h2>
    <a href="/manutencao/adicionar" class="btn btn-outline-dark m-3">Adicionar <ion-icon name="add-circle-outline"></ion-icon></a>
    <table class="table">
    <thead class="table-dark">
        <tr>
            <th class="col-2">Equipamento</th>
            <th class="col-4">Observações</th>
            <th class="col-2">Recebido Por</th>
            <th class="col-2">Estado</th>
            <th class="col-1">Horário Recebido</th>
            <th class="col-1">Horário Saída</th>
            <th class="col-1"></th>
        </tr>
    </thead>
    <tbody>
        @foreach($maintenances as $maintenance)
        <tr>
            <td>{{$maintenance->equipment}}</td>
            <td>{{$maintenance->comments}}</td>
            <td>{{$maintenance->receivedBy}}</td>
            <td>{{$maintenance->state}}</td>
            <td>{{$maintenance->arriveTime}}</td>
            <td>{{$maintenance->exitTime}}</td>
            <td><a href="manutencao/editar/{{$maintenance->id}}"><ion-icon name="create-outline"></ion-icon></a></td>
        </tr>
        @endforeach
    </tbody>
    </table>
@endsection