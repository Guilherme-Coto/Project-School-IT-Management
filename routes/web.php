<?php

use Illuminate\Support\Facades\Route;

/*
-------------------------------------------------------------------
                EXPLICAÇÃO DAS ROTAS
-------------------------------------------------------------------
Como no momento da escrita desta explicação encontro-me inspirado enquanto as estrelas brilham
sobre mim, irei dar uma breve explicação sobre este ficheiro que é o responsável pelo funcionamento
das rotas. As rotas são basicamente uma maneira de navegar pelo website. O exemplo mais básico é, caso
o utilizador dê o endereço do site e uma '/' a seguir, este será enviado para a página home. 
Por boas regras de organização recomendo estritamente no caso de adicionarem novas páginas a seguir o mesmo
padrão de boas regras de programação e organização para pessoas futuras fazerem também a manutençãp
deste site. Para uma explicação consulte a documentação oficial do laravel ou um manual que este
site pode ter feito dependendo da boa vontade do criador desta Web Application.
*/

Route::get('/', function () {
    return view('home');
});
