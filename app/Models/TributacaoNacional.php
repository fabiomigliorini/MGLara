<?php

namespace MGLara\Models;

use Illuminate\Support\Facades\DB;

/**
 * Campos
 * @property  bigint                         $codtributacaonacional              NOT NULL DEFAULT nextval('tbltributacaonacional_codtributacaonacional_seq'::regclass)
 * @property  varchar(6)                     $codigo                             NOT NULL
 * @property  varchar(5)                     $item                               NOT NULL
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

class TributacaoNacional extends MGModel
{
    protected $table = 'tbltributacaonacional';
    protected $primaryKey = 'codtributacaonacional';
    protected $fillable = [
        'codigo',
        'item',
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
        return $this->hasMany(Produto::class, 'codtributacaonacional', 'codtributacaonacional');
    }

    public function itemSelect2()
    {
        return [
            'id' => $this->codtributacaonacional,
            'codigo' => formataTributacaoNacional($this->codigo),
            'descricao' => $this->descricao,
        ];
    }

    // Ligado ao NBS pela correlacao oficial (tblnbsitem.item = tbltributacaonacional.item)
    public static function ligadoAoNbs($codtributacaonacional, $codnbs)
    {
        $sql = '
            select 1 as ok
            from tblnbsitem ni
            inner join tbltributacaonacional t on (t.item = ni.item)
            where ni.codnbs = :codnbs
            and t.codtributacaonacional = :codtributacaonacional
            limit 1
        ';
        return !empty(DB::select($sql, [
            'codnbs' => $codnbs,
            'codtributacaonacional' => $codtributacaonacional,
        ]));
    }

    // Busca pelo codigo (com ou sem pontos) ou por todas as palavras da descricao.
    // Com codnbs, so os codigos ligados a ele (no maximo 18)
    public static function select2($q, $codnbs = null)
    {
        $query = TributacaoNacional::whereNull('inativo')->orderBy('codigo', 'ASC');

        if (!empty($codnbs)) {
            $query->whereRaw('item in (select ni.item from tblnbsitem ni where ni.codnbs = ?)', [(int) $codnbs]);
        }

        $q = trim($q);
        if (preg_match('/^[0-9.]+$/', $q)) {
            $query->where('codigo', 'LIKE', numeroLimpo($q) . '%');
        } else {
            foreach (array_filter(explode(' ', $q), 'strlen') as $palavra) {
                $query->where('descricao', 'ILIKE', "%$palavra%");
            }
        }

        $pagina = $query->paginate(50);
        $itens = [];
        foreach ($pagina as $tributacao) {
            $itens[] = $tributacao->itemSelect2();
        }

        return response()->json(['data' => $itens, 'more' => $pagina->hasMorePages()]);
    }
}
