@extends('templates.main')
@section('titulo','Adicionar registo de portátil')
@section('conteudo')
    <h3 class="m-4">Adicionar registo de portáteis</h3>
    <form action="/portateis/guardar" method="post" class="m-4">
    @csrf
    @method('PUT')
    <br>
    <div class="form-group">
        <label for="equipment">Equipamento</label>
        <select class="form-control" id="equipment" name="equipment">
            <option value="Portátil">Portátil</option>
            <option value="Hotspot">Hotspot</option>
            <option value="Cartão SIM">Cartão SIM</option>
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
            <option value="Por Resolver">Por Resolver</option>
            <option value="Resolvido">Resolvido</option>
            <option value="Entregue">Entregue</option>
        </select>
    </div>
    <br>
    <div class="form-group">
        <label for="owner">Proprietário:</label>
        <input type="text" aria-label="First name" class="form-control" name="owner" id="owner">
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
    <input type="submit" class="btn btn-outline-dark">
    </form>
    <br><br>
@endsection