@extends('templates.main')
@section('titulo','Editar registo de manutenção')
@section('conteudo')
    <div class="m-4">
    <h3>Editar dados do registo de manutenção</h3>
        <div>
            <span><b>Tipo de equipamento:</b> {{ $maintenance->equipment }}</span><br>
            <span><b>Descrição:</b> {{ $maintenance->comments }}</span><br>
            <span><b>Recebido por:</b> {{ $maintenance->receivedBy }}</span><br><br>
            <form action="/manutencao/eliminar/{{ $maintenance->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger" type="submit">Apagar <ion-icon name="trash-outline"></ion-icon></button>
            </form>
        </div>
        <form action="/manutencao/atualizar/{{ $maintenance->id }}" method="post">
        @csrf
        @method('PUT')
        <br>
        <div class="form-group">
            <label for="state">Estado: </label>
            <select class="form-control" id="state" name="state">
                <option value="Em avaliação">Em avaliação</option>
                <option value="Em resolução">Em resolução</option>
                <option value="Resolvido">Resolvido</option>
            </select>
        </div>
        <br>
        <div class="form-group">
            <label for="exitTime">Data da saída:</label>
            <input type="date" id="exitTime" name="exitTime" value="{{$maintenance->exitTime}}">
        </div>
        <br>
        <input type="submit" class="btn btn-outline-dark">
        </form>
        <br><br>
    </div>
@endsection