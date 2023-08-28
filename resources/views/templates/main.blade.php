<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="/css/stylesheet.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <!--link para o bootstrap-->
</head>
<body>
<header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="/" style="padding-left: 15px;"><b>TGPSI</b></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                @auth <!--Verifica se o utilizador está logado-->                    
                <li class="nav-item">
                    <a class="nav-link" href="/manutencao">Manutenção</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/requisicao">Requisição</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/portateis">Portáteis</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/computadores">Computadores</a>
                </li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link">Logout <ion-icon name="log-out-outline"></ion-icon></button>
                </form>
                @endauth
                @guest                    
                <li class="nav-item">
                    <a class="nav-link" href="/login">Login <ion-icon name="log-in-outline"></ion-icon></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/register">Registrar <ion-icon name="people-circle-outline"></ion-icon></a>
                </li>
                @endguest
            </ul>
        </div>
    </nav>
    </header>
    <div class="conteudo">
        @yield('conteudo')
    </div>
    <footer>
        <span><i>&copy; Curso de Técnico de Gestão e Programação de Sistemas Informáticos 2022/2023</i></span>
    </footer> 
</body>
    <!--Área dos scripts-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</html>