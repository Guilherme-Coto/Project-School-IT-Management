@extends('templates.main')
@section('titulo','Home')
@section('conteudo')
    <div class="home mb-5">
        <h1 class="display-1"><b>Home</b></h1>
    </div> 
    <div class="card-group divcenter">
    <div class="card text-white bg-dark m-3" style="max-width: 18rem;">
        <div class="card-header">Manutenção</div>
            <div class="card-body">
                <p class="card-text">Na secção da Manutenção deve-se fazer um registo dos equipamentos que entram na sala
                    para serem reparados. Em situações especiais deve ser feito um registo mais detalhado nas observações.
                </p>
            </div>
        </div>
        <div class="card text-white bg-dark m-3" style="max-width: 18rem;">
        <div class="card-header">Requisição</div>
            <div class="card-body">
                <p class="card-text">Na secção de Requisições deve ser registado alguma saída de equipamento da sala
                    e quando este for devolvido deve-se mudar o estado de registo.
                </p>
            </div>
        </div>
        <div class="card text-white bg-dark m-3" style="max-width: 18rem;">
        <div class="card-header">Portáteis</div>
            <div class="card-body">
                <p class="card-text">A secção dos Portáteis é semelhante à da Manutenção, mas na secção Portáteis, deve-se realizar
                    apenas registadas manutenções derivadas dos Kits Digitais. 
                </p>
            </div>
        </div>
        <div class="card text-white bg-dark m-3" style="max-width: 18rem;">
        <div class="card-header">Computadores</div>
            <div class="card-body">
                <p class="card-text">Esta página possui um registo de todos os computadores das salas de aula, e deve-se manter atualizadas 
                    informações como hostname, Mac Adress e a rede em que está inserido.
                </p>
            </div>
        </div>
    </div>
@endsection