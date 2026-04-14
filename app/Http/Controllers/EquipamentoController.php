<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipamento;
use App\Models\Emprestimo; 

class EquipamentoController extends Controller
{
    public function index()
    {
        $equipamentos = Equipamento::all();
        return view('equipamentos.index', compact('equipamentos'));
    }

    public function store(Request $request)
    {
        Equipamento::create([
            'nome' => $request->nome,
            'descricao' => $request->descricao,
            'status' => 'Disponível' 
        ]);

        return back();
    }

    public function update (Request $request, $id)
    {
        $equipamento = Equipamento::findOrFail($id);
        $equipamento->update([
            'nome' => $request->nome,
            'descricao' => $request->descricao
        ]);

        return back();
    }

    public function destroy($id)
    {
        $equipamento = Equipamento::findOrFail($id);

        if($equipamento->status == 'Disponível'){ // CORREÇÃO 3: Colocado o acento
            $equipamento->delete();
        }

        return back();
    }

    public function emprestar (Request $request, $id)
    {
        $equipamento = Equipamento::findOrFail($id);

        Emprestimo::create([
            'equipamento_id' => $equipamento->id,
            'nome_requerente' => $request->nome_requerente,
            'data_emprestimo' => now()
        ]);

        $equipamento->update(['status' => 'Emprestado']);

        return back();
    }

    public function devolver($id)
    {
        // CORREÇÃO 2: Arrumado de 'finfOrFail' para 'findOrFail'
        $equipamento = Equipamento::findOrFail($id); 

        $equipamento->update(['status' => 'Disponível']); 

        return back();
    }
}