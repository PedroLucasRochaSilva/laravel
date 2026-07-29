<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteContato extends Model
{
    use HasFactory;

    /**
     * Nome explícito da tabela — corresponde à migration criada em outro worktree
     */
    protected $table = 'sitecontatos';

    /**
     * Campos atribuíveis em massa
     */
    protected $fillable = ['nome', 'telefone', 'email', 'motivo', 'mensagem'];
}
