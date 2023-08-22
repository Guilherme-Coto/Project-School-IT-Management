@extends('templates.main')
@section('titulo','Manutenções')
@section('conteudo')
    <h3 class="m-4">Adicionar registo de manutenção</h3>
    <form action="/manutencao/guardar" method="post" class="m-4">
    @csrf
    @method('PUT')
    <br>
    <div class="form-group">
        <label for="equipment">Equipamento</label>
        <select class="form-control" id="equipment" name="equipment">
            <option value="Computador">Computador</option>
            <option value="Monitor">Monitor</option>
            <option value="Rato">Rato</option>
            <option value="Teclado">Teclado</option>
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
            <option value="Em avaliação">Em avaliação</option>
            <option value="Em resolução">Em resolução</option>
            <option value="Resolvido">Resolvido</option>
        </select>
    </div>
    <br>
    <div class="form-group">
        <label for="receivedBy">Recebido por:</label>
        <input type="text" aria-label="First name" class="form-control" name="receivedBy" id="receivedBy">
    </div>
    <br>
    <div class="form-group">
        <label for="arriveTime">Data da chegada:</label>
        <input type="date" id="arriveTime" name="arriveTime">
    </div>
    <br>
    <div class="form-group">
        <label for="exitTime">Data da saída:</label>
        <input type="date" id="exitTime" name="exitTime">
    </div>
    <br>
    <input type="submit" class="btn btn-outline-dark">
    </form>
    <br><br>
@endsection