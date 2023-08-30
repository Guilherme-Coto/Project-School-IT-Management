@extends('templates.main')
@section('titulo','Editar permissões de utilizador')
@section('conteudo')
    <div class="m-4">
    <h3>Editar dados do registo do computador</h3>
        <div>
            <span><b>Utilizador:</b> {{ $user->name }}</span><br><br>
            <form action="/gerirUsers/eliminar/{{ $user->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger" type="submit">Apagar <ion-icon name="trash-outline"></ion-icon></button>
            </form>
        </div>
        <form action="/gerirUsers/atualizar/{{ $user->id }}" method="post">
        @csrf
        @method('PUT')
        <br>
        <div class="form-group">
            <label for="level">Nivel de Acesso: </label>
            <select class="form-control" id="level" name="level">
                <option value="registado">Registado</option>
                <option value="normal">Normal</option>
                <option value="hard">Hard</option>
            </select>
        </div>
        <br>
        <input type="submit" class="btn btn-outline-dark">
        </form>
        <br><br>
    </div>
@endsection