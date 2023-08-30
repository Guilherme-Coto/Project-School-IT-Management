<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ManagementController;
use App\Http\Controllers\UserController;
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
Route::get('/manutencao', [ManagementController::class, 'listMaintenances'])->middleware('registado');
Route::get('/manutencao/adicionar', [ManagementController::class, 'addMaintenance'])->middleware('normal');
Route::put('/manutencao/guardar', [ManagementController::class, 'saveMaintenance'])->middleware('normal');
Route::get('/manutencao/editar/{id}', [ManagementController::class, 'editMaintenance'])->middleware('hard');
Route::put('/manutencao/atualizar/{id}', [ManagementController::class, 'updateMaintenance'])->middleware('hard');
Route::delete('/manutencao/eliminar/{id}', [ManagementController::class, 'deleteMaintenance'])->middleware('hard');

//estas são as rotas por detrás do funcionamento da página "Requisições"
Route::get('/requisicao', [ManagementController::class, 'listRequisitions'])->middleware('registado');
Route::get('/requisicao/adicionar', [ManagementController::class, 'addRequisition'])->middleware('normal');
Route::put('/requisicao/guardar', [ManagementController::class, 'saveRequisition'])->middleware('normal');
Route::get('/requisicao/editar/{id}', [ManagementController::class, 'editRequisition'])->middleware('hard');
Route::put('/requisicao/atualizar/{id}', [ManagementController::class, 'updateRequisition'])->middleware('hard');
Route::delete('/requisicao/eliminar/{id}', [ManagementController::class, 'deleteRequisition'])->middleware('hard');

//estas são as rotas por detrás do funcionamento da página "Portáteis"
Route::get('/portateis', [ManagementController::class, 'listLaptops'])->middleware('registado');
Route::get('/portateis/adicionar', [ManagementController::class, 'addLaptop'])->middleware('normal');
Route::put('/portateis/guardar', [ManagementController::class, 'saveLaptop'])->middleware('normal');
Route::get('/portateis/editar/{id}', [ManagementController::class, 'editLaptop'])->middleware('hard');
Route::put('/portateis/atualizar/{id}', [ManagementController::class, 'updateLaptop'])->middleware('hard');
Route::delete('/portateis/eliminar/{id}', [ManagementController::class, 'deleteLaptop'])->middleware('hard');

//estas são as rotas por detrás do funcionamento da página "Computadores"
Route::get('/computadores', [ManagementController::class, 'listComputers'])->middleware('normal');
Route::get('/computadores/adicionar', [ManagementController::class, 'addComputer'])->middleware('hard');
Route::put('/computadores/guardar', [ManagementController::class, 'saveComputer'])->middleware('hard');
Route::get('/computadores/editar/{id}', [ManagementController::class, 'editComputer'])->middleware('hard');
Route::put('/computadores/atualizar/{id}', [ManagementController::class, 'updateComputer'])->middleware('hard');
Route::delete('/computadores/eliminar/{id}', [ManagementController::class, 'deleteComputer'])->middleware('hard'); 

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

//rotas da página da gestão de utilizadores
Route::get('/gerirUsers', [UserController::class, 'listUsers'])->middleware('superuser');
Route::get('/gerirUsers/editar/{id}', [UserController::class, 'editUser'])->middleware('superuser');
Route::put('/gerirUsers/atualizar/{id}', [UserController::class, 'updateUser'])->middleware('superuser');
Route::delete('/gerirUsers/eliminar/{id}', [UserController::class, 'deleteUser'])->middleware('superuser'); 