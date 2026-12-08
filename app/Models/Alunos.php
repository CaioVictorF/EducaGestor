<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Alunos extends Model
{
    protected $fillable = [
        'nome',
        'matricula',
        'endereco',
        'transtornos',
        'nome_responsavel',
        'numero_responsavel',
        'mensalidade',
        'turma_id'  
    ];

    protected $casts = [
        'matricula' => 'date',
        'proxima_cobranca' => 'date', 
        // cast transforma direto em objeto Carbon
    ];

    public function turma(){
        return $this->belongsTo(Turmas::class, 'turma_id');
        // cada aluno pertence a uma turma
    }

    protected static function booted(): void
    {
        static::saving(function (Alunos $aluno) {
            // Sempre que a matrícula for criada ou alterada, recalcula a primeira cobrança.
            if ($aluno->isDirty('matricula')) {
                $aluno->proxima_cobranca = $aluno->matricula->copy()->addMonth();
            }
        });
    }

    public function isPendente(): bool{
        return $this->proxima_cobranca->lte(Carbon::today());
        /* retorna a data da próxima cobrança do aluno.
        lte é uma função do carbon, onde ele vai comparar 
        a data da próxima cobrança com a de hoje(Carbon::today())
        */
    }

    
    public function pagarMensalidade(): void
    {
        $this->proxima_cobranca = $this->proxima_cobranca->copy()->addMonth();
        $this->save();
        // Marca a mensalidade como paga (soma +1 mês à próxima cobrança)
    }
}

