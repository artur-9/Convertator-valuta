<?php

namespace App\Http\Controllers;

use App\Http\Requests\Requests\index;
use App\Models\Valuta;
use Illuminate\Http\Request;

class ConverController extends Controller
{
    public function index(Request $request)
    {
        $valuta = Valuta::all();
        
        $number = (float)$request->input('input_give_away');
        $form_give_away = $request->input('form_give_away');
        $form_receive = $request->input('form_get'); 
        
        $table_give_away = null;
        $table_receive = null;
        
        if ($form_give_away) {
            $table_give_away = Valuta::where('name', $form_give_away)->value('value');
        }
        
        if ($form_receive) {
            $table_receive = Valuta::where('name', $form_receive)->value('value');
        }
        
        $result = null;
       
        if ($number > 0 && $table_give_away !== null && $table_receive !== null) {
            $res = ($number * $table_give_away) / $table_receive;
            $result = round($res, 2);
        } elseif ($request->isMethod('post')) {
            $result = 'Данных нет';
        }
        
        return view('home', compact('valuta', 'result', 'form_give_away', 'form_receive', 'number'));
    }
}