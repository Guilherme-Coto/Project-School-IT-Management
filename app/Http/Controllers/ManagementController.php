<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Maintenance;

class ManagementController extends Controller
{
    //este controlador é o responsável por enviar as informações para as páginas e fazer a comunicação com os Models
    public function listMaintenances(){
        $maintenances = Maintenance::all();
        return view('managementMaintenance.maintenance', ['maintenances' => $maintenances]);
    }
    public function addMaintenance(){
        return view('managementMaintenance.addMaintenance');
    }
    //método que guarda o registo de manutenção na base de dados
    public function saveMaintenance(Request $request){
        $maintenance = new Maintenance();  //instancia um novo model deste tipo
        //atribuição dos campos
        $maintenance->equipment = $request->equipment;
        $maintenance->comments = $request->comments;
        $maintenance->receivedBy = $request->receivedBy;
        $maintenance->state = $request->state;
        $maintenance->arriveTime = $request->arriveTime;
        $maintenance->exitTime = $request->exitTime;
        //salva na base de dados
        $maintenance->save();
        //envia para a página de manutenções
        return redirect('/manutencao');
    }
    public function editMaintenance($id){
        $maintenance = Maintenance::findOrFail($id); //procura o id de registo da manutenção que foi pedida 
        return view('managementMaintenance.editMaintenance', ['maintenance' => $maintenance]);
    }
    //método que atualiza os dados de registo na base de dados
    public function updateMaintenance(Request $request){
        Maintenance::findOrFail($request->id)->update($request->all()); //atualiza os dados na base de dados
        return redirect('/manutencao');
    }
    //método que elimina o registo
    public function deleteMaintenance($id){
        Maintenance::findOrFail($id)->delete();
        return redirect('/manutencao');
    }
}
