<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Helpers\Utils;

use App\Models\User;
use App\Models\Auditoria;
use App\Models\Pedido;
use App\Models\Situacao;
use App\Models\File;
use App\Models\PedidosMaterial;
use App\Models\PedidosTransferencia;
use App\Models\Material;

class ContabilidadeController extends Controller
{
    /**
     * Lista todos os pedidos do tipo transferência penddntes para aprovação.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('accounting.index');
    }

    /**
     * Cadastra um novo pedido dentro do sistema.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function declarar(Request $request)
    {
        $response = $this->createResponse();
        $currentUser = auth()->user();

        $ids = $request->input('pedidos');

        if(count($ids) > 0)
        {
            foreach($ids as $id)
            {
                $demand = Pedido::find($id);
                $demand->data_declaracao_tse = date('Y-m-d H:i:s');
                $demand->save();
            }
        }

        $response->message = 'Os pedidos foram declarados com sucesso';
        $response->type = 'success';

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
        $situation1 = Situacao::getBySlug('nao-aprovado');

        $table = \DB::table('pedidos as p')
            ->leftJoin('users as u', 'u.id', '=', 'p.usuario_id')
            ->leftJoin('ufs as uf', 'uf.id', '=', 'p.uf_id')
            ->select(
                'p.id as id',
                'p.observacao as observacao',
                'u.nome as solicitante',
                'uf.nome as estado',
                'p.id as pedido_id',
                'p.data_solicitacao as data_solicitacao',
                'p.ultimo_andamento as ultimo_andamento',
                'p.valor_total as valor_pedido',
                'p.situacao_id as situacao_id'
            )
            ->whereNotIn('p.situacao_id', array($situation->id, $situation1->id))
            ->where('p.tipo', Pedido::TIPO_MATERIAL)
            ->where('p.data_declaracao_tse', '<>', null);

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
                $html = '';
                $demandMaterials = PedidosMaterial::where('pedido_id', $record->id)->get();
                $situacao = Situacao::find($record->situacao_id);

                if(!$demandMaterials->isEmpty())
                {
                    foreach($demandMaterials as $demandMateiral)
                    {
                        $link = !empty($demandMateiral->file_material_id) ? File::find($demandMateiral->file_material_id)->getUrl() : '';

                        $material = \DB::table('materials')
                            ->where('id', $demandMateiral->material_id)
                            ->get()
                            ->first();

                        $html .= "<a target='_blank' href='{$link}'>{$material->nome} - {$demandMateiral->quantidade}</a><br>";
                    }
                }

                $response->data[] = array(
                    "<input type='checkbox' class='js-declare-demand' name='declarar-pedido[]' value='{$record->id}' data-total='{$record->valor_pedido}'>",
                    $record->solicitante,
                    $record->estado,
                    $situacao->nome,
                    Utils::formatDate($record->data_solicitacao),
                    Utils::formatDate($record->ultimo_andamento),
                    $record->observacao != '' ? $record->observacao : 'Não adicionado',
                    'R$ ' . Utils::formatNumber($record->valor_pedido),
                    $html
                );
            }
        }

        $response->success = true;

        return $this->JSONResponse($response);
    }
}
