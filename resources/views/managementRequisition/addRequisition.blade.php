@extends('templates.main')
@section('titulo','Adicionar registo de requisições')
@section('conteudo')
    <h3 class="m-4">Adicionar registo de requisição</h3>
    <form action="/requisicao/guardar" method="post" class="m-4">
    @csrf
    @method('PUT')
    <br>
    <div class="form-group">
        <label for="equipment">Equipamento</label>
        <select class="form-control" id="equipment" name="equipment">
            <option value="Rato">Rato</option>
            <option value="Teclado">Teclado</option>
            <option value="Cabo">Cabo</option>
            <option value="Colunas">Colunas</option>
            <option value="Outro">Outro(Adicionar detalhes na descrição)</option>
        </select>
    </div>
    <br>
    <div class="form-group">
        <label for="comments">Descrição:</label>
        <textarea class="form-control" id="comments" name="comments"  rows="2"></textarea>
    </div>
    <br>
    <div class="form-group">
        <label for="state">Estado:</label>
        <select class="form-control" id="state" name="state">
            <option value="Por devolver">Por devolver</option>
            <option value="Devolvido">Devolvido</option>
        </select>
    </div>
    <br>
    <div class="form-group">
        <label for="requestBy">Requesitado por:</label>
        <input type="text" aria-label="First name" class="form-control" name="requestBy" id="requestBy">
    </div>
    <br>
    <div class="form-group">
        <label for="receivedBy">Responsável</label>
        <input type="text" aria-label="First name" class="form-control" name="receivedBy" id="receivedBy">
    </div>
    <br>
    <div class="form-group">
        <label for="exitTime">Data da requisição:</label>
        <input type="date" id="exitTime" name="exitTime">
    </div>
    <br>
    <input type="submit" class="btn btn-outline-dark">
    </form>
    <br><br>
@endsection