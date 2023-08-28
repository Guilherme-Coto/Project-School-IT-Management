@extends('templates.main')
@section('titulo','Editar registo de computador')
@section('conteudo')
    <div class="m-4">
    <h3>Editar dados do registo do computador</h3>
        <div>
            <span><b>Hostname:</b> {{ $computer->hostname }}</span><br><br>
            <form action="/computadores/eliminar/{{ $computer->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger" type="submit">Apagar <ion-icon name="trash-outline"></ion-icon></button>
            </form>
        </div>
        <form action="/computadores/atualizar/{{ $computer->id }}" method="post">
        @csrf
        @method('PUT')
        <br>
        <div class="form-group">
        <label for="macadress">Mac Address:</label>
        <input type="text" aria-label="First name" class="form-control" name="macadress" id="macadress" value="{{$computer->macadress}}">
        </div>
        <br>
        <div class="form-group">
            <label for="comments">Descrição(Opcional):</label>
            <textarea class="form-control" id="comments" name="comments"  rows="2" >{{$computer->comments}}</textarea>
        </div>
        <br>
        <div class="form-group">
            <label for="state">Estado: </label>
            <select class="form-control" id="state" name="state">
                <option value="Sem Problemas">Sem Problemas</option>
                <option value="Com Problemas">Com Problemas</option>
            </select>
        </div>
        <br>
        <input type="submit" class="btn btn-outline-dark">
        </form>
        <br><br>
    </div>
@endsection