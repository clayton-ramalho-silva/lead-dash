<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index()
    {        
        return view('site.index');
    }

    public function equity()
    {
        return view('site.equity');
    }

    public function leadStore(Request $request)
    {   
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'cargo' => 'required|string|max:255',
            'email' => 'required|email',
            'whatsapp' => 'required|string|max:255',
            'empresa' => 'required|string|max:255',
            'segmento' => 'required|string|max:255',
            'faturamento' => 'required|string|max:255',
            'interesse' => 'required|string|max:255',
            'objetivo' => 'nullable|string|max:1000'
        ]);
        

        $lead = Lead::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Lead cadastrado com sucesso.'
        ], 201);
    }
}
