<?php

namespace App\Http\Controllers;
use App\Models\Equipe;
use App\Services\EquipeService;
use Exception;
use Illuminate\Http\Request;

class EquipeController extends Controller
{
    public function listEquip()
    {
        try {
            $service = new EquipeService();
            $equipe = $service->getListEquip();
            return view('listEquip', compact('equipe'));
        }
        catch (Exception $exception){
            return view('error', compact('exception'));
        }
    }

    public function addEquip()
    {
        $equipe=new Equipe();
        return view('formEquip', compact('equipe'));
    }

    public function validEquip(Request $request){
        $numEqu=$request->input('numEqu');
        if($numEqu){
            $service=new EquipeService();
            $equipe=$service->getEquip($numEqu);
        }else{
            $equipe=new Equipe();
        }
        $equipe->code=$request->input('code');
        $equipe->libelle=$request->input('libelle');
        $equipe->secteur=$request->input('secteur');


        $service=new EquipeService();
        $service->saveEquip($equipe);

        return view('home');
    }

    public function editEquipe($numEqu)
    {
        $service=new EquipeService();
        $equipe = $service->getEquip($numEqu);
        return view('formEquip', compact('equipe'));
    }
}
