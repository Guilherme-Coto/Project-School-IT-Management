@extends('templates.main')
@section('titulo','Editar registo de portáteis')
@section('conteudo')
    <div class="m-4">
    <h3>Editar dados do registo de portáteiso</h3>
        <div>
            <span><b>Tipo de equipamento requisitado:</b> {{ $laptop->equipment }}</span><br>
            <span><b>Descrição:</b> {{ $laptop->comments }}</span><br>
            <span><b>Proprietário:</b> {{ $laptop->owner }}</span><br>
            <span><b>Responsável:</b> {{ $laptop->receivedBy }}</span><br><br>
            <form action="/portateis/eliminar/{{ $laptop->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger" type="submit">Apagar <ion-icon name="trash-outline"></ion-icon></button>
            </form>
        </div>
        <form action="/portateis/atualizar/{{ $laptop->id }}" method="post">
        @csrf
        @method('PUT')
        <br>
        <div class="form-group">
            <label for="state">Estado: </label>
            <select class="form-control" id="state" name="state">
                <option value="Por Resolver">Por Resolver</option>
                <option value="Resolvido">Resolvido</option>
                <option value="Entregue">Entregue</option>
            </select>
        </div>
        <br>
        <div class="form-group">
            <label for="arriveTime">Data da devolução:</label>
            <input type="date" id="exitTime" name="exitTime">
        </div>
        <br>
        <input type="submit" class="btn btn-outline-dark">
        </form>
        <br><br>
    </div>
@endsection