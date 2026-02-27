<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\View\View;

class LeadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $leads = QueryBuilder::for(Lead::class)
            ->allowedSorts(['nome', 'email', 'empresa', 'whatsapp', 'interesse'])
            ->allowedFilters(['nome', 'email'])
            ->filter(request(['search']))
            ->paginate(request('row', 10))
            ->appends(request()->query());

        return view('leads.index', [
            'leads' => $leads,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('leads.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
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

         return redirect()->route('leads.index')->with('success', 'Lead criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lead $lead): View
    {
        return view('leads.show', ['lead' => $lead]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lead $lead): View
    {
        return view('leads.edit', ['lead' => $lead]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lead $lead)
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


        $lead->update($data);

        return redirect()->route('leads.index')->with('success', 'Lead atualizado com sucesso!');




    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lead $lead)
    {
        $lead->delete();

        return redirect()->route('leads.index')->with('success', 'Lead deletado com sucesso!');
    }
}
