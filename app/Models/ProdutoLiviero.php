<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdutoLiviero extends Model
{
    use HasFactory;

    protected $table = 'produtos_liviero';

    protected $fillable = [
        'nome',
        'marca',
        'tamanho',
        'cor',
        'preco',
        'quantidade'
    ];
}
