<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Maintenance; //modelo da base de dados manutenção
use App\Models\Requisition;//modelo da base de dados requisição
use App\Models\Laptop; //modelo da base de dados dos portáteis
use App\Models\Computer; //modelo da base de dados dos computadores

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

    //estes métodos agora são da página de requisição
    public function listRequisitions(){
        $requisitions = Requisition::all();
        return view('managementRequisition.requisition', ['requisitions' => $requisitions]);
    }
    public function addRequisition(){
        return view('managementRequisition.addRequisition');
    }
    public function saveRequisition(Request $request){
        $requisition = new Requisition();  

        $requisition->equipment = $request->equipment;
        $requisition->comments = $request->comments;
        $requisition->requestBy = $request->requestBy;
        $requisition->receivedBy = $request->receivedBy;
        $requisition->state = $request->state;
        $requisition->exitTime = $request->exitTime;

        $requisition->save();
        return redirect('/requisicao');
    }
    public function editRequisition($id){
        $requisition = Requisition::findOrFail($id); 
        return view('managementRequisition.editRequisition', ['requisition' => $requisition]);
    }
    public function updateRequisition(Request $request){
        Requisition::findOrFail($request->id)->update($request->all());
        return redirect('/requisicao');
    }
    public function deleteRequisition($id){
        Requisition::findOrFail($id)->delete();
        return redirect('/requisicao');
    }

    //estes métodos são referentes à página dos portáteis
    public function listLaptops(){
        $laptops = Laptop::all();
        return view('managementLaptop.laptop' , ['laptops' => $laptops]);
    }
    public function addLaptop(){
        return view('managementLaptop.addLaptop');
    }
    public function saveLaptop(Request $request){
        $laptop = new Laptop();

        $laptop->equipment = $request->equipment;
        $laptop->comments = $request->comments;
        $laptop->owner = $request->owner;
        $laptop->receivedBy = $request->receivedBy;
        $laptop->state = $request->state;
        $laptop->arriveTime = $request->arriveTime;

        $laptop->save();
        return redirect('/portateis');
    }
    public function editLaptop($id){
        $laptop = Laptop::findOrFail($id);
        return view('managementLaptop.editLaptop', ['laptop' => $laptop]);
    }
    public function updateLaptop(Request $request){
        $laptop = Laptop::findOrFail($request->id)->update($request->all());
        return redirect('/portateis');
    }
    public function deleteLaptop($id){
        $laptop = Laptop::findOrFail($id)->delete();
        return redirect('/portateis');
    }

    //estes são os métodos da página Computadores
    public function listComputers(){
        $computers = Computer::orderBy('hostname')->get(); //ordena por hostname
        return view('managementComputer.computer', ['computers' => $computers]);
    }
    public function addComputer(){
        return view('managementComputer.addComputer');
    }
    public function saveComputer(Request $request){
        $computer = new Computer();

        $computer->hostname = $request->hostname;
        $computer->macadress = $request->macadress;
        $computer->comments = $request->comments;
        $computer->state = "Sem Problemas";

        $computer->save();
        return redirect('/computadores');
    }
    public function editComputer($id){
        $computer = Computer::findOrFail($id);
        return view('managementComputer.editComputer', ['computer' => $computer]);
    }
    public function updateComputer(Request $request){
        $computer = Computer::findOrFail($request->id)->update($request->all());
        return redirect('/computadores');
    }
    public function deleteComputer($id){
        $computer = Computer::findOrFail($id)->delete();
        return redirect('/computadores');
    }
}
