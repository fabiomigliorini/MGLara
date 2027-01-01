<?php

namespace MGLara\Models;

/**
 * Campos
 * @property  bigint                         $codnbs                             NOT NULL DEFAULT nextval('tblnbs_codnbs_seq'::regclass)
 * @property  varchar(9)                     $codigo                             NOT NULL
 * @property  text                           $descricao                          NOT NULL
 * @property  timestamp                      $inativo
 * @property  timestamp                      $criacao
 * @property  bigint                         $codusuariocriacao
 * @property  timestamp                      $alteracao
 * @property  bigint                         $codusuarioalteracao
 *
 * Tabelas Filhas
 * @property  Produto[]                      $ProdutoS
 */

class Nbs extends MGModel
{
    protected $table = 'tblnbs';
    protected $primaryKey = 'codnbs';
    protected $fillable = [
        'codigo',
        'descricao',
        'inativo',
    ];
    protected $dates = [
        'inativo',
        'alteracao',
        'criacao',
    ];

    // Tabelas Filhas
    public function ProdutoS()
    {
        return $this->hasMany(Produto::class, 'codnbs', 'codnbs');
    }

    public function itemSelect2()
    {
        return [
            'id' => $this->codnbs,
            'codigo' => formataNbs($this->codigo),
            'descricao' => $this->descricao,
        ];
    }

    // Busca pelo codigo (com ou sem pontos) ou por todas as palavras da descricao
    public static function select2($q)
    {
        $query = Nbs::whereNull('inativo')->orderBy('codigo', 'ASC');

        $q = trim($q);
        if (preg_match('/^[0-9.]+$/', $q)) {
            $query->where('codigo', 'LIKE', numeroLimpo($q) . '%');
        } else {
            foreach (array_filter(explode(' ', $q), 'strlen') as $palavra) {
                $query->where('descricao', 'ILIKE', "%$palavra%");
            }
        }

        $pagina = $query->paginate(20);
        $itens = [];
        foreach ($pagina as $nbs) {
            $itens[] = $nbs->itemSelect2();
        }

        return response()->json(['data' => $itens, 'more' => $pagina->hasMorePages()]);
    }
}
