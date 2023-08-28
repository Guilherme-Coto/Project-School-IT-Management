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
deste código. Para uma explicação consulte a documentação oficial do laravel ou um manual que este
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

//estas são as rotas por detrás do funcionamento da página "Requisições"
Route::get('/requisicao', [ManagementController::class, 'listRequisitions']);
Route::get('/requisicao/adicionar', [ManagementController::class, 'addRequisition']);
Route::put('/requisicao/guardar', [ManagementController::class, 'saveRequisition']);
Route::get('/requisicao/editar/{id}', [ManagementController::class, 'editRequisition']);
Route::put('/requisicao/atualizar/{id}', [ManagementController::class, 'updateRequisition']);
Route::delete('/requisicao/eliminar/{id}', [ManagementController::class, 'deleteRequisition']);

//estas são as rotas por detrás do funcionamento da página "Portáteis"
Route::get('/portateis', [ManagementController::class, 'listLaptops']);
Route::get('/portateis/adicionar', [ManagementController::class, 'addLaptop']);
Route::put('/portateis/guardar', [ManagementController::class, 'saveLaptop']);
Route::get('/portateis/editar/{id}', [ManagementController::class, 'editLaptop']);
Route::put('/portateis/atualizar/{id}', [ManagementController::class, 'updateLaptop']);
Route::delete('/portateis/eliminar/{id}', [ManagementController::class, 'deleteLaptop']);

//estas são as rotas por detrás do funcionamento da página "Computadores"
Route::get('/computadores', [ManagementController::class, 'listComputers']);
Route::get('/computadores/adicionar', [ManagementController::class, 'addComputer']);
Route::put('/computadores/guardar', [ManagementController::class, 'saveComputer']);
Route::get('/computadores/editar/{id}', [ManagementController::class, 'editComputer']);
Route::put('/computadores/atualizar/{id}', [ManagementController::class, 'updateComputer']);
Route::delete('/computadores/eliminar/{id}', [ManagementController::class, 'deleteComputer']);

//rotas de autenticação
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('home');
    })->name('dashboard');
});
