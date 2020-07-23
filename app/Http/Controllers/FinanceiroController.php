<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;

use App\View\Components\Filter;
use App\Helpers\Utils;
use App\Exceptions\Handler;

use App\Models\User;
use App\Models\Auditoria;
use App\Models\Pedido;
use App\Models\Situacao;
use App\Models\File;
use App\Models\PedidosMaterial;
use App\Models\PedidosTransferencia;
use App\Models\Material;

class FinanceiroController extends Controller
{
    /**
     * Lista todos os pedidos do tipo transferência penddntes para aprovação.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('financial.index');
    }

    /**
     * Tela de aprovação do pedido do financeiro
     *
     * @return \Illuminate\Http\Response
     */
    public function approve($id)
    {
        $demand = Pedido::find($id);

        if(!$demand->isSituation('aguardando-aprovacao'))
            return redirect(route('financeiro.index'));

        $historiesDemand    = \DB::table('historicos_pedidos')->where('pedido_id', $demand->id)->orderBy('data', 'desc')->get();
        $demandsMaterials   = \DB::table('pedidos_materials')->where('pedido_id', $demand->id)->get();
        $situation          = \DB::table('situacaos')->where('id', $demand->situacao_id)->get();
        $uf                 = \DB::table('ufs')->where('id', $demand->uf_id)->get()->first();
        $userCreator        = \DB::table('users')->where('id', $demand->usuario_id)->get()->first();

        $histories          = array();
        $recibo             = null;

        /*
         * Histórico de alterações
         */
        if(!$historiesDemand->isEmpty())
        {
            foreach($historiesDemand as $demandMaterial)
            {
                $situation  = \DB::table('situacaos')->where('id', $demandMaterial->situacao_id)->get()->first();
                $user       = \DB::table('users')->where('id', $demandMaterial->usuario_id)->get()->first();

                $histories[] = array(
                    'situacao' => $situation->nome,
                    'responsavel' => $user->nome,
                    'data' => Utils::formatDate($demandMaterial->data),
                    'descricao' => $demandMaterial->descricao,
                );
            }
        }

        /*
         * Recibo
         */
        $materialTransfer = PedidosTransferencia::where('pedido_id', $demand->id)->get()->first();

        if(isset($materialTransfer->file_recibo_nao_assinado_id) && !empty($materialTransfer->file_recibo_nao_assinado_id))
        {
            $file = File::find($materialTransfer->file_recibo_nao_assinado_id);
            $recibo = $file->getUrl();
        }

        /*
         * Select da gráfica (criação dos options).
         */
        $graficas = \DB::table('graficas')->get();
        $options = '';

        if(!$graficas->isEmpty())
        {
            foreach($graficas as $grafica)
                $options .= "<option value='{$grafica->id}'>{$grafica->nome}</option>";
        }

        return view('financial.pending', compact([
            'userCreator',
            'histories',
            'situation',
            'uf',
            'demand',
            'recibo'
        ]));
    }

    /**
     * Cadastra um novo pedido dentro do sistema.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function aprovar(Request $request)
    {
        $response = $this->createResponse();
        $currentUser = auth()->user();

        $id                 = $request->input('id');
        $aprovado           = $request->input('aprovado');
        $motivo             = $request->input('motivo');
        $motivo             = $motivo =! '' ? " ($motivo)" : '';
        $reciboAssinado     = $request->input('recibo-assinado');
        $demand             = Pedido::find($id);

        $demandTransfer                    = PedidosTransferencia::where('pedido_id', $demand->id)->get()->first();
        $demandTransfer->aprovado          = $aprovado;
        $demandTransfer->data_finalizacao  = date('Y-m-d H:i:s');
        $demandTransfer->finalizador_id    = $currentUser->id;

        if($aprovado)
        {
            $demandTransfer->file_recibo_assinado_id = $reciboAssinado;

            $demand->updateSituation(Situacao::getBySlug('entregue'), 'Pedido aprovado, a transferência foi efetuada com sucesso' . $motivo);
            Auditoria::adicionar('Transferência aprovada', Auditoria::LEVEL_INFO, $demand->usuario_id, "O saldo R$ {$demand->valor_total} foi aprovado e transferido para o candidato", Auditoria::TIPO_USUARIO, $currentUser->id);
        }
        else
        {
            $user = User::find($demand->usuario_id);
            $user->cota_disponivel_transferencia = $user->cota_disponivel_transferencia + $demand->valor_total;
            $user->save();

            $demand->updateSituation(Situacao::getBySlug('nao-aprovado'), "Pedido não aprovado, o valor da transferência ({$demand->valor_total}) foi devolvido ao candidato" . $motivo);
            Auditoria::adicionar('Transferência reprovada', Auditoria::LEVEL_INFO, $user->id, "O saldo R$ {$demand->valor_total} foi devolvido para sua conta", Auditoria::TIPO_USUARIO, $currentUser->id);
        }

        $demandTransfer->save();

        $response->message = 'Transferência avaliada com sucesso';
        $response->type = 'success';
        $response->url = route('financeiro.index');

        return $this->JSONResponse($response);
    }

	/**
	 * Lista os registros salvos no banco de dados. A tabela é indicada na
     * com base nos paramêtros informados na url.
     *
	 * @param Request Request
	 */
	public function filterTables(Request $request)
	{
		$result = $this->createResponse();

        $column = $request->input('column');
        $second = $request->input('second');
        $search = $request->input('q');

        switch($column)
        {
            case 'cidades':
                $table = \DB::table('cidades');
                $table->where('uf_id', $second);
            break;
            default:
                $table = false;
            break;
        }

        if($table)
        {
            $table->where('nome', 'like', "%{$search}%");
            $datas = $table->limit(10)->get();

            if(!$datas->isEmpty())
            {
                foreach($datas as $data)
                {
                    $result->items[] = array(
                        'id' => $data->id,
                        'text' => $data->nome
                    );
                }
            }
        }

        return $this->JSONResponse($result);
    }

    /**
     * Função responsável por listar os pedidos pendentes para a aprovação no
     * callcenter,
     *
     * @param Request $request
     * @return JSON
     */
    public function listarPendentes(Request $request)
    {
        $response = $this->createResponse();

        $start      = $request->input('start');
        $length     = $request->input('length');
        $draw       = $request->input('draw');
        $page       = $start > 0 ? intval($start / $length) + 1 : 1;
        $search     = $request->input('search');

        $situation = Situacao::getBySlug('aguardando-aprovacao');

        $table = \DB::table('pedidos as p')
            ->leftJoin('users as u', 'u.id', '=', 'p.usuario_id')
            ->leftJoin('ufs as uf', 'uf.id', '=', 'p.uf_id')
            ->select(
                'p.observacao as observacao',
                'u.nome as solicitante',
                'uf.nome as estado',
                'p.id as pedido_id',
                'p.data_solicitacao as data_solicitacao',
                'p.valor_total as valor_pedido'
            )
            ->where('p.situacao_id', $situation->id)
            ->where('p.tipo', Pedido::TIPO_TRANSFERENCIA);

        if(isset($search['value']) && !empty($search['value']))
        {
            $table->where('m.nome', 'like', "%{$search['value']}%");
            $table->orWhere('u.nome', 'like', "%{$search['value']}%");
        }

        $response->recordsFiltered = $table->count();
        $table->orderBy('p.id', 'desc');
        $table->skip(($length * $page) - $length);
        $table->take($length);

        $records                    = $table->get();
        $response->success			= true;
        $response->data				= array();
        $response->recordsTotal		= $records->count();
        $response->draw				= $draw;

        if(!$records->isEmpty())
        {
            foreach($records as $record)
            {
                $btns = '<a href="' . route('financeiro.avaliar', $record->pedido_id) . '" class="btn btn-small btn-white pull-right">Visualizar<a>';

                $response->data[] = array(
                    $record->solicitante,
                    $record->estado,
                    Utils::formatDate($record->data_solicitacao),
                    $record->observacao != '' ? $record->observacao : 'Não adicionado',
                    'R$ ' . Utils::formatNumber($record->valor_pedido),
                    $btns
                );
            }
        }

        $response->success = true;

        return $this->JSONResponse($response);
    }
}
