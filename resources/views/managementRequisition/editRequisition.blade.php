@extends('templates.main')
@section('titulo','Editar registo de requisição')
@section('conteudo')
    <div class="m-4">
    <h3>Editar dados do registo de requisição</h3>
        <div>
            <span><b>Tipo de equipamento requisitado:</b> {{ $requisition->equipment }}</span><br>
            <span><b>Descrição:</b> {{ $requisition->comments }}</span><br>
            <span><b>Requisitador:</b> {{ $requisition->requestBy }}</span><br>
            <span><b>Responsável:</b> {{ $requisition->receivedBy }}</span><br><br>
            <form action="/requisicao/eliminar/{{ $requisition->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger" type="submit">Apagar <ion-icon name="trash-outline"></ion-icon></button>
            </form>
        </div>
        <form action="/requisicao/atualizar/{{ $requisition->id }}" method="post">
        @csrf
        @method('PUT')
        <br>
        <div class="form-group">
            <label for="state">Estado: </label>
            <select class="form-control" id="state" name="state">
                <option value="Por devolver">Por devolver</option>
                <option value="Devolvido">Devolvido</option>
            </select>
        </div>
        <br>
        <div class="form-group">
            <label for="arriveTime">Data da devolução:</label>
            <input type="date" id="arriveTime" name="arriveTime">
        </div>
        <br>
        <input type="submit" class="btn btn-outline-dark">
        </form>
        <br><br>
    </div>
@endsection