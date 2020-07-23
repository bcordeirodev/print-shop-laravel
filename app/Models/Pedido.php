<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\HistoricosPedido;
use Illuminate\Support\Carbon;

class Pedido extends Model
{
    /**
     *
     * @var type
     */
    public $timestamps = false;

    /**
     *
     */
    protected $dates = ['data_solicitacao', 'ultimo_andamento'];

    /**
     * Pedidos do tipo transferência.
     */
    const TIPO_TRANSFERENCIA = 'T';

    /**
     * Pedidos do tipo material.
     */
    const TIPO_MATERIAL = 'M';

    /**
     * Função responsável por atualizar
     *
     * @param type $situation
     */
    public function updateSituation($situation, $description = null)
    {
        $history                = new HistoricosPedido;
        $history->usuario_id    = auth()->user()->id;
        $history->situacao_id   = $situation->id;
        $history->pedido_id     = $this->id;
        $history->data          = date('Y-m-d H:i:s');
        $history->descricao     = $description;
        $history->save();

        $this->situacao_id = $situation->id;
        $this->ultimo_andamento = date('Y-m-d H:i:s');
        $this->save();
    }

    /**
     * Verifica se o pedido se encontrada na situação informada via parametro.
     *
     * @param type $situation Situação que será verificada.
     *
     * @return bool
     */
    public function isSituation($situation)
    {
        $situacao = \DB::table('situacaos')->where('slug', $situation)->get()->first();
        return $this->situacao_id == $situacao->id;
    }
}
