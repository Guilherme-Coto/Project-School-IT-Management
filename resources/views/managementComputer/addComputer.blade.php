@extends('templates.main')
@section('titulo','Adicionar registo de computador')
@section('conteudo')
    <h3 class="m-4">Adicionar registo de computador</h3>
    <form action="/computadores/guardar" method="post" class="m-4">
    @csrf
    @method('PUT')
    <br>
    <div class="form-group">
        <label for="hostname">Hostname:</label>
        <input type="text" aria-label="First name" class="form-control" name="hostname" id="hostname">
    </div>
    <br>
    <div class="form-group">
        <label for="macadress">Mac Address:</label>
        <input type="text" aria-label="First name" class="form-control" name="macadress" id="macadress">
    </div>
    <br>
    <div class="form-group">
        <label for="comments">Descrição(Opcional):</label>
        <textarea class="form-control" id="comments" name="comments"  rows="2"></textarea>
    </div>
    <br>
    <input type="submit" class="btn btn-outline-dark">
    </form>
    <br><br>
@endsection