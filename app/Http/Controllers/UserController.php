<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User; //inclui o model dos users
use Illuminate\Support\Facades\Redis;

/*-------------------------------------------------
        Explicação das camadas de acesso
---------------------------------------------------
Pelo menos na altura da fabricação desta aplicação existem quatro camadas de acesso: Registrado, Normal, Hard, e claro o superuser.
Estas camadas são maneiras diferentes de aceder ao site, sendo que o SuperUser é que vai gerir os restantes utilizadores e este deve ser defenido
diretamente na base de dados, ou seja no servidor que este site pode estar hospedado. Através dele é possivel editar e eliminar utilizadores, e esta
aplicação vai utilizar as camadas de diferentes maneiras. 
*/

class UserController extends Controller
{
    //este controlador é destinado ao controlo de utilizadores
    public function listUsers(){
        $users = User::orderBy('name')->get();
        return view('managementUser.user', ['users' => $users]);
    }
    public function editUser($id){
        $user = User::findOrFail($id);
        return view('managementUser.editUser', ['user' => $user]);
    }
    public function updateUser(Request $request){
        $user = User::findOrFail($request->id)->update(['user_level' => $request->level]); //possivelmente poderia haver aqui um if is superuser não mudar
        return redirect('/gerirUsers');
    }
    public function deleteUser($id){
        $user = User::findOrFail($id)->delete();
        return redirect('/gerirUsers');
    }
}
