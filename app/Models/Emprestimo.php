<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emprestimo extends Model
{
    protected $fillable = ['equipamento_id', 'nome_requerente', 'data_emprestimo', 'data_devolucao'];
    
    public $timestamps = true; 
}
