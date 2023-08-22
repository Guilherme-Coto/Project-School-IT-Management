<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ManagementController;
use App\Models\Maintenance;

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

//rota para a página de home
Route::get('/', function () {
    return view('home');
});

//estas são as rotas por detrás do funcionamento da página "Manutenções"
Route::get('/manutencao', [ManagementController::class, 'listMaintenances']);
Route::get('/manutencao/adicionar', [ManagementController::class, 'addMaintenance']);
Route::put('/manutencao/guardar', [ManagementController::class, 'saveMaintenance']);
Route::get('/manutencao/editar/{id}', [ManagementController::class, 'editMaintenance']);
Route::put('/manutencao/atualizar/{id}', [ManagementController::class, 'updateMaintenance']);
Route::delete('/manutencao/eliminar/{id}', [ManagementController::class, 'deleteMaintenance']);
