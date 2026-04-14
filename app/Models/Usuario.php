<?php

namespace App\Models;

// Precisamos usar essa classe "Authenticatable" para o login do Laravel funcionar
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    
    protected $table = 'usuario';

    
    protected $fillable = ['nome', 'login', 'senha'];
}