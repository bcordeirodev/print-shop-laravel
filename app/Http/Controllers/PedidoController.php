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

class PedidoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
//        $filterFields = User::$filterColumns;
//        return view('usuarios.index', compact(['filterFields']));
        return view('demand.pendingCallCenter');
    }

    /**
     * Tela de aprovação do pedido do callcenter
     *
     * @return \Illuminate\Http\Response
     */
    public function approveCallCenter($id)
    {
        $demand = Pedido::find($id);

        if(!$demand->isSituation('aguardando-aprovacao'))
            return redirect(route('pedidos.pendentes'));

        $historiesDemand    = \DB::table('historicos_pedidos')->where('pedido_id', $demand->id)->orderBy('data', 'desc')->get();
        $demandsMaterials   = \DB::table('pedidos_materials')->where('pedido_id', $demand->id)->get();
        $situation          = \DB::table('situacaos')->where('id', $demand->situacao_id)->get();
        $uf                 = \DB::table('ufs')->where('id', $demand->uf_id)->get()->first();
        $userCreator        = \DB::table('users')->where('id', $demand->usuario_id)->get()->first();

        $materialsRequested = array();
        $histories          = array();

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
         * Select da gráfica (criação dos options).
         */
        $graficas = \DB::table('graficas')->get();
        $options = '';

        if(!$graficas->isEmpty())
        {
            foreach($graficas as $grafica)
                $options .= "<option value='{$grafica->id}'>{$grafica->nome}</option>";
        }

        /*
         * Pedidos
         */
        if(!$demandsMaterials->isEmpty())
        {
            foreach($demandsMaterials as $demandMaterial)
            {
                $material = \DB::table('materials')->where('id', $demandMaterial->material_id)->get()->first();
                $file = File::find($demandMaterial->file_material_id);

                $materialsRequested[] = array(
                    'id' => $demandMaterial->id,
                    'nome' => $material->nome,
                    'quantidade' => Utils::formatNumber($demandMaterial->quantidade, 0),
                    'url' => $file ? $file->getUrl() : null,
                    'select' => "<select name='material-{$demandMaterial->id}' class='m-l-5 js-change-graphc' data-material-pedido-id='{$demandMaterial->id}'>{$options}</select>"
                );
            }
        }

        return view('demand.pendingCallCenter', compact(
            [
                'userCreator',
                'materialsRequested',
                'histories',
                'situation',
                'uf',
                'demand'
        ]));
    }

    /**
     * Apresenta a tela com os materiais diponiveis para impressão.
     *
     * @return \Illuminate\Http\Response
     */
    public function printMateriais()
    {
        return view('demand.printMaterials');
    }

    /**
     * Apresenta a tela com os materiais que estão para chegar na expedição.
     * Quando o material é listado nesta página, significa que o mesmo foi
     * finalizado na gráfica e que o processo de envio/corte do material para
     * expedição está sendo efetuado.
     *
     * @return \Illuminate\Http\Response
     */
    public function receiveExpedition()
    {
        return view('demand.receiveExpedition');
    }

    /**
     * Apresenta a tela com os pedidos que estão pendentes para a aprovação
     * do callcenter.
     *
     * @return \Illuminate\Http\Response
     */
    public function pendings()
    {
        return view('demand.pendings');
    }

    /**
     * Apresenta a tela com os pedidos que foram impressos e que estão disponiveis
     * para ser entregue.
     *
     * @return \Illuminate\Http\Response
     */
    public function finalizeDemand()
    {
        return view('demand.finalizeDemand');
    }

    /**
     * Tela de acompanhamento publica do pedido.
     *
     * @return \Illuminate\Http\Response
     */
    public function follow($id)
    {
        $demand             = \DB::table('pedidos')->where('id', $id)->get()->first();
        $demand             = Pedido::find($id);
        $historiesDemand    = \DB::table('historicos_pedidos')->where('pedido_id', $demand->id)->orderBy('data', 'desc')->get();
        $demandsMaterials   = \DB::table('pedidos_materials')->where('pedido_id', $demand->id)->get();
        $situation          = \DB::table('situacaos')->where('id', $demand->situacao_id)->get();
        $uf                 = \DB::table('ufs')->where('id', $demand->uf_id)->get()->first();
        $userCreator        = \DB::table('users')->where('id', $demand->usuario_id)->get()->first();

        $materialsRequested = array();
        $histories          = array();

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
         * Pedidos
         */
        if(!$demandsMaterials->isEmpty())
        {
            foreach($demandsMaterials as $demandMaterial)
            {
                $material = \DB::table('materials')->where('id', $demandMaterial->material_id)->get()->first();

                $materialsRequested[] = array(
                    'nome' => $material->nome,
                    'quantidade' => Utils::formatNumber($demandMaterial->quantidade, 0),
                    'status' => $demandMaterial->aprovado ? 'Aprovado' : 'Reprovado',
                    'observacao' => $demandMaterial->observacao,
                );
            }
        }

        return view('demand.follow', compact(
            [
                'userCreator',
                'materialsRequested',
                'histories',
                'situation',
                'uf',
                'demand'
        ]));
    }

    /**
     * Tela de solicitação de um novo pedido
     *
     * @return \Illuminate\Http\Response
     */
    public function new()
    {
        $histories = array();

        $materiais = \DB::table('materials')->get();
        $demands = \DB::table('pedidos')
//            ->where('usuario_id', auth()->user()->id)
            ->get();

        if(!$demands->isEmpty())
        {
            foreach($demands as $demand)
            {
                $user               = User::find($demand->usuario_id);
                $uf                 = \DB::table('ufs')->where('id', $demand->uf_id)->get()->first();
                $situation          = \DB::table('situacaos')->where('id', $demand->situacao_id)->get()->first();
                $materialsPedido    = \DB::table('pedidos_materials')->where('pedido_id', $demand->id)->get();
                $materials          = array();

                if(!$materialsPedido->isEmpty())
                {
                    foreach($materialsPedido as $materialPedido)
                    {
                        $material = \DB::table('materials')
                            ->where('id', $materialPedido->material_id)
                            ->get()
                            ->first();

                        $materials[] = array(
                            'nome' => $material->nome,
                            'quantidade' => $materialPedido->quantidade
                        );
                    }
                }

                $histories[] = array(
//                    'nome' => $user->nome,
                    'uf' => $uf->nome,
                    'situacao' => $situation->nome,
                    'data-solicitacao' => Utils::formatDate($demand->data_solicitacao),
                    'ultimo-andamento' => Utils::formatDate($demand->ultimo_andamento),
                    'obervacao' => $demand->observacao,
                    'materials' => $materials,
                    'url' => route('pedido.acompanhar', $demand->id)
                );
            }
        }

        return view('demand.new', compact(['histories', 'materiais']));
    }

    /**
     * Cadastra um novo pedido dentro do sistema.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function save(Request $request)
    {
        $response = $this->createResponse();
        $currentUser = auth()->user();

        $material           = $request->input('material');
        $observacao         = $request->input('observacao');
        $quantidade         = $request->input('quantidade');
        $arquivoMaterial    = $request->input('arquivo-material');
        $arquivoRecibo      = $request->input('arquivo-recibo');

        if($currentUser->canSendDemand($material, $quantidade))
        {
            $demand                     = new Pedido;
            $demand->usuario_id         = $currentUser->id;
            $demand->situacao_id        = Situacao::getBySlug('aguardando-aprovacao')->id;
            $demand->uf_id              = $currentUser->uf_id;
            $demand->data_solicitacao   = date('Y-m-d H:i:s');
            $demand->ultimo_andamento   = date('Y-m-d H:i:s');
            $demand->valor_total        = Utils::calculateMaterials($material, $quantidade);
            $demand->tipo               = Pedido::TIPO_MATERIAL;
            $demand->save();

            if(count($material) > 0)
            {
                foreach($material as $i => $materia)
                {
                    $material = Material::find($materia);

                    $materialDemand                     = new PedidosMaterial();
                    $materialDemand->file_material_id   = $arquivoMaterial[$i];
                    $materialDemand->file_recibo_id     = $arquivoRecibo[$i];
                    $materialDemand->material_id        = $material->id;
                    $materialDemand->pedido_id          = $demand->id;
                    $materialDemand->grafica_id         = 1;
                    $materialDemand->aprovado           = true;
                    $materialDemand->observacao         = $observacao[$i];
                    $materialDemand->quantidade         = $quantidade[$i];
                    $materialDemand->valor_total        = $quantidade[$i] * $material->valor_unitario;
                    $materialDemand->save();
                }
            }

            /*
             * Redução da cota do usuário após a solicitação do pedido.
             */
            $currentUser->cota_disponivel_grafica = $currentUser->cota_disponivel_grafica - $demand->valor_total;
            $currentUser->save();

            $demand->updateSituation(Situacao::getBySlug('aguardando-aprovacao'), 'Pedido enviado e aguardando aprovação');
            Auditoria::adicionar('Solicitação de pedido', Auditoria::LEVEL_INFO, $currentUser->id, "O saldo R$ {$demand->valor_total} foi reduzido da conta do usuário", Auditoria::TIPO_USUARIO, $currentUser->id);

            $response->message      = 'O pedido foi solicitado com sucesso';
            $response->type         = 'success';
        }
        else
        {
            $response->status = 405;
            $response->message = 'Você não possui saldo disponível para a quantidade de material solicitada';
            $response->type = 'error';
        }


        return $this->JSONResponse($response);
    }

    /**
     * Cadastra um novo pedido do tipo transferencia dentro do
     * sistema.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function saveTransfer(Request $request)
    {
        $response       = $this->createResponse();
        $currentUser    = auth()->user();

        $value          = $request->input('valor');
        $observacao     = $request->input('observacao');
        $recibo         = $request->input('recibo');

        $formatedValue  = Utils::textToDouble($value);
        $cotaDisponivel = $currentUser->cota_disponivel_grafica;

        if($cotaDisponivel > $formatedValue)
        {
            $demand                     = new Pedido;
            $demand->usuario_id         = $currentUser->id;
            $demand->situacao_id        = Situacao::getBySlug('aguardando-aprovacao')->id;
            $demand->uf_id              = $currentUser->uf_id;
            $demand->data_solicitacao   = date('Y-m-d H:i:s');
            $demand->ultimo_andamento   = date('Y-m-d H:i:s');
            $demand->valor_total        = $formatedValue;
            $demand->tipo               = Pedido::TIPO_TRANSFERENCIA;
            $demand->observacao         = $observacao;
            $demand->save();

            $demandTransfer                                 = new PedidosTransferencia();
            $demandTransfer->file_recibo_nao_assinado_id    = $recibo;
            $demandTransfer->pedido_id                      = $demand->id;
            $demandTransfer->valor                          = $formatedValue;
            $demandTransfer->aprovado                       = false;
            $demandTransfer->observacao                     = $observacao;
            $demandTransfer->save();

            /*
             * Redução da cota do usuário após a solicitação do pedido.
             */
            $currentUser->cota_disponivel_transferencia = $currentUser->cota_disponivel_transferencia - $demand->valor_total;
            $currentUser->save();

            $demand->updateSituation(Situacao::getBySlug('aguardando-aprovacao'), 'Solicitação de transferência enviada ao financeiro');
            Auditoria::adicionar('Solicitação de transferencia', Auditoria::LEVEL_INFO, $currentUser->id, "O saldo R$ {$demand->valor_total} foi reduzido da conta do usuário", Auditoria::TIPO_USUARIO, $currentUser->id);

            $response->message      = 'Solicitação de transferência efetuada com sucesso';
            $response->type         = 'success';
        }
        else
        {
            $response->status = 405;
            $response->message = 'Você não possui saldo disponível para solicitar o valor informado';
            $response->type = 'error';
        }


        return $this->JSONResponse($response);
    }

    /**
     * Método responsável por carregar o histórico do usuário
     *
     * @param type $id Id do usuário que terá o histórico recuperado.
     * @return View
     */
    public function history($id)
    {
//        $user       = User::find($id);
//        $title      = $user->nome;
//        $userId     = $user->id;
//        $records    = array();
//
//        $auditories = \DB::table('auditorias')
//            ->where('registro_id', $id)
//            ->where('tipo', Auditoria::TIPO_USUARIO)
//            ->get();
//
//        if(!$auditories->isEmpty())
//        {
//            $today = Carbon::today();
//
//            foreach($auditories as $auditorie)
//            {
//                $data      = new Carbon($auditorie->data);
//                $userImage = 'https://sgj.pros.org.br/resource/default/img/usuario/0/perfil.jpg';
//
//                $day = null;
//
//                if($data->diffInDays($today) < 1)
//                    $day = $data->diffInDays($today) == date('d') ? 'Hoje' : 'Ontem';
//                elseif($data->diffInDays($today) < 2)
//                    $day = 'Ontem';
//                else
//                    $day = $data->format('d/m/Y');
//
//                $records[] = array(
//                    'nome'              => $user->nome,
//                    'email'             => $user->email,
//                    'imagem'            => $userImage,
//                    'mensagem'          => $auditorie->mensagem,
//                    'observacao'        => $auditorie->observacao,
//                    'time-description'  => $day,
//                    'date'              => $data->format('d/m/Y'),
//                    'time'              => $data->format('H:i:s'),
//                    'title-date'        => $data->format('H:i:s \d\e d/m/Y'),
//
//                );
//            }
//        }
//
//        return View('usuarios.history', compact(['title', 'records', 'id']));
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
	 * Metodo responsável por gerenciar a validação da produtora. A resposta é
	 * devolvida via AJAX.
	 */
	public function updateCallcenter(Request $request)
	{
		$response = $this->createResponse();

        $validatorFields = array(
            'id' => ['max:10', 'required'],
            'status' => ['required', 'max:10'],
            'motivo' => ['max:255', 'required'],
        );

        $data           = $request->validate($validatorFields);
        $demand         = Pedido::find($data['id']);
        $isApproved     = $data['status'] == 1;
        $situation      = $isApproved ? Situacao::getBySlug('aguardando-impressao') : Situacao::getBySlug('nao-aprovado');

        $demand->updateSituation($situation, $data['motivo']);

        /*
         * Caso o pedido não seja aprovado, o valor reduzido na cota do usuário
         * é devolvida ao mesmo.
         */
        if($situation->slug == 'nao-aprovado')
        {
            $user = User::find($demand->usuario_id);
            $user->cota_disponivel = $user->cota_disponivel + $demand->valor_total;
            $user->save();

            $msg = "O valor de R$ {$demand->valor_total} foi devolvido devido a recusa do pedido :" . route('pedido.acompanhar', $demand->id);
            Auditoria::adicionar('Devolução de cota', Auditoria::LEVEL_INFO, auth()->user()->id, $msg, Auditoria::TIPO_USUARIO, $user->id);
        }

        $response->centerScreen     = true;
        $response->url              = route('pedido.pendentes');
        $response->message          = $isApproved ? 'Pedido aprovado com sucesso' : 'Pedido reprovado com sucesso';
        $response->type             = 'success';

        return $this->JSONResponse($response);
	}

    /**
     * Função responsável por listar os usuários cadastrados.
     *
     * @param Request $request
     */
    public function listarMateriais(Request $request)
    {
        $response = $this->createResponse();

        $start              = $request->input('start');
        $length             = $request->input('length');
        $draw               = $request->input('draw');
        $page               = $start > 0 ? intval($start / $length) + 1 : 1;
        $search             = $request->input('search');
        $filterField        = $request->input('campo');
        $filterCondition    = $request->input('condicao');
        $filterValue		= $request->input('valor');
        $filterOperator     = $request->input('operador');
        $export             = $request->input('exportar');
        $exportFileType     = $request->input('tipo');

        $materials = auth()->user()->getMaterialsEnabled();
        $situation = Situacao::getBySlug('aguardando-impressao');

        $table = \DB::table('pedidos as p')
            ->leftJoin('pedidos_materials as pm', 'pm.pedido_id', '=', 'p.id')
            ->leftJoin('materials as m', 'm.id', '=', 'pm.material_id')
            ->leftJoin('users as u', 'u.id', '=', 'p.usuario_id')
            ->leftJoin('ufs as uf', 'uf.id', '=', 'p.uf_id')
            ->select(
                'u.nome as solicitante',
                'uf.nome as estado',
                'p.id as pedido_id',
                'm.id as material_id',
                'p.data_solicitacao as data_solicitacao',
                'pm.id as pedido_material_id',
                'pm.file_material_id as arquivo_id',
                'm.nome as material',
                'pm.imprimindo as imprimindo',
                'pm.quantidade as quantidade',
                'pm.observacao as observacao'
            )
            ->where('p.situacao_id', $situation->id)
            ->where('pm.finalizador_id', null)
            ->whereIn('m.id', $materials);

        if(isset($search['value']) && !empty($search['value']))
        {
            $table->where('m.nome', 'like', "%{$search['value']}%");
            $table->orWhere('u.nome', 'like', "%{$search['value']}%");
        }

        $response->recordsFiltered = $table->count();
        $table->orderBy('pm.id', 'desc');
        $table->skip(($length * $page) - $length);
        $table->take($length);
        $records = $table->get();
        $response->success			= true;
        $response->data				= array();
        $response->recordsTotal		= $records->count();
        $response->draw				= $draw;

        if(!$records->isEmpty())
        {
            foreach($records as $record)
            {
                $file   = File::find($record->arquivo_id);
                $link   = $file->getUrl();
                $status = '<span class="semi-bold bg-warning text-white p-r-10 p-l-10 p-t-5 p-b-5 b-r-5">Disponível</span>';

                $hide               = null;

                if($record->imprimindo) // Verifica se esta imprimindo
                {
                    $status	= '<span class="semi-bold bg-danger text-white p-r-10 p-l-10 p-t-5 p-b-5 b-r-5">Imprimindo...</span>';
                    $hide = 'disabled';
                }

                $btns = "	<a href='javascript:;' data-material-id='{$record->pedido_material_id}' class='btn btn-small btn-success pull-right js-finalize'>Finalizar<a>
                            <a href='javascript:;' data-material-id='{$record->pedido_material_id}' class='btn btn-small btn-primary pull-right m-l-10 m-r-10 js-send-print {$hide}'>Trabalho Iniciado<a>
                            <a href='{$link}' target'_blank' class='tip btn btn-small btn-white pull-right' title='Clique no botão para fazer o download da arte'>Download</a>";

                $response->data[] = array(
                    $record->material,
                    $record->quantidade,
                    $record->data_solicitacao,
                    $record->solicitante,
                    $record->estado,
                    $record->observacao != '' ? $record->observacao : 'Não adicionado',
                    $status,
                    $btns
                );
            }
        }

        $response->success = true;

        return $this->JSONResponse($response);
    }

    /**
     * Função responsável por listar os materiais disponiveis para entrarem
     * na expedição.
     *
     * @param Request $request
     */
    public function listarMateriaisExpedicao(Request $request)
    {
        $response = $this->createResponse();

        $start  = $request->input('start');
        $length = $request->input('length');
        $draw   = $request->input('draw');
        $page   = $start > 0 ? intval($start / $length) + 1 : 1;
        $search = $request->input('search');

        $materials = auth()->user()->getMaterialsEnabled();

        $situation      = Situacao::getBySlug('aguardando-impressao');
        $situation2     = Situacao::getBySlug('encaminhado-expedicao');
        $arSituation    = array($situation->id, $situation2->id);

        $table = \DB::table('pedidos as p')
            ->leftJoin('pedidos_materials as pm', 'pm.pedido_id', '=', 'p.id')
            ->leftJoin('materials as m', 'm.id', '=', 'pm.material_id')
            ->leftJoin('users as u', 'u.id', '=', 'p.usuario_id')
            ->leftJoin('ufs as uf', 'uf.id', '=', 'p.uf_id')
            ->select(
                'u.nome as solicitante',
                'uf.nome as estado',
                'p.id as pedido_id',
                'm.id as material_id',
                'p.data_solicitacao as data_solicitacao',
                'pm.id as pedido_material_id',
                'm.nome as material',
                'pm.file_id as arquivo_id',
                'pm.imprimindo as imprimindo',
                'pm.quantidade as quantidade',
                'pm.observacao as observacao'
            )
            ->whereIn('p.situacao_id', $arSituation)
            ->where('pm.finalizador_id', '<>', null)
            ->where('pm.recebido_expedicao', false)
            ->whereIn('m.id', $materials);

        if(isset($search['value']) && !empty($search['value']))
        {
            $table->where('m.nome', 'like', "%{$search['value']}%");
            $table->orWhere('u.nome', 'like', "%{$search['value']}%");
        }

        $response->recordsFiltered = $table->count();
        $table->orderBy('pm.id', 'desc');
        $table->skip(($length * $page) - $length);
        $table->take($length);
        $records = $table->get();
        $response->success			= true;
        $response->data				= array();
        $response->recordsTotal		= $records->count();
        $response->draw				= $draw;

        if(!$records->isEmpty())
        {
            foreach($records as $record)
            {
                $file   = File::find($record->arquivo_id);
                $link   = $file->getUrl();

                $btns = "<a href='javascript:;' data-material-id='{$record->pedido_material_id}' class='btn btn-small btn-primary pull-right m-l-10 m-r-10 js-receive-expedition '>Informar entrada na expedição<a>
                        <a href='{$link}' target='_blank' class='tip btn btn-small btn-white pull-right' title='Clique no botão para fazer o download da arte'>Download</a>";

                $response->data[] = array(
                    $record->material,
                    $record->quantidade,
                    $record->data_solicitacao,
                    $record->solicitante,
                    $record->estado,
                    $record->observacao != '' ? $record->observacao : 'Não adicionado',
                    $btns
                );
            }
        }

        $response->success = true;

        return $this->JSONResponse($response);
    }

    /**
     * Função responsável por listar os cujo os materiais foram finalizados e o
     * mesmo está disponivel para a entrega.
     *
     * @param Request $request
     */
    public function listarPedidosExpedicao(Request $request)
    {
        $response = $this->createResponse();

        $start  = $request->input('start');
        $length = $request->input('length');
        $draw   = $request->input('draw');
        $page   = $start > 0 ? intval($start / $length) + 1 : 1;
        $search = $request->input('search');

        $situation = Situacao::getBySlug('aguardando-retirada');

        $table = \DB::table('pedidos as p')
            ->leftJoin('users as u', 'u.id', '=', 'p.usuario_id')
            ->leftJoin('ufs as uf', 'uf.id', '=', 'p.uf_id')
            ->select(
                'p.observacao as observacao',
                'u.nome as solicitante',
                'uf.nome as estado',
                'p.id as pedido_id',
                'p.data_solicitacao as data_solicitacao'
            )
            ->where('p.situacao_id', $situation->id);

        if(isset($search['value']) && !empty($search['value']))
        {
            $table->where('m.nome', 'like', "%{$search['value']}%");
            $table->orWhere('u.nome', 'like', "%{$search['value']}%");
        }

        $response->recordsFiltered = $table->count();
        $table->orderBy('p.id', 'desc');
        $table->skip(($length * $page) - $length);
        $table->take($length);
        $records = $table->get();
        $response->success			= true;
        $response->data				= array();
        $response->recordsTotal		= $records->count();
        $response->draw				= $draw;

        if(!$records->isEmpty())
        {
            foreach($records as $record)
            {

                $htmlMaterials  = '';
                $btns           = "<a href='javascript:;' data-pedido-id='{$record->pedido_id}' class='btn btn-small btn-primary pull-right m-l-10 m-r-10 js-finalize-demand'>Finalizar pedido<a>";

                $demandMaterials = PedidosMaterial::where('pedido_id', $record->pedido_id)->get();

                if(!$demandMaterials->isEmpty())
                {
                    foreach($demandMaterials as $demandMateiral)
                    {
                        $link = File::find($demandMateiral->file_id)->getUrl();

                        $material = \DB::table('materials')
                            ->where('id', $demandMateiral->material_id)
                            ->get()
                            ->first();

                        $htmlMaterials .= "<a target='_blank' href='{$link}'>{$material->nome} - {$demandMateiral->quantidade}</a><br>";
                    }
                }

                $response->data[] = array(
                    $record->solicitante,
                    $record->estado,
                    Utils::formatDate($record->data_solicitacao),
                    $htmlMaterials,
                    $record->observacao != '' ? $record->observacao : 'Não adicionado',
                    $btns
                );
            }
        }

        $response->success = true;

        return $this->JSONResponse($response);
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

        $start  = $request->input('start');
        $length = $request->input('length');
        $draw   = $request->input('draw');
        $page   = $start > 0 ? intval($start / $length) + 1 : 1;
        $search = $request->input('search');

        $situation = Situacao::getBySlug('aguardando-aprovacao');

        $table = \DB::table('pedidos as p')
            ->leftJoin('users as u', 'u.id', '=', 'p.usuario_id')
            ->leftJoin('ufs as uf', 'uf.id', '=', 'p.uf_id')
            ->select(
                'p.observacao as observacao',
                'u.nome as solicitante',
                'uf.nome as estado',
                'p.id as pedido_id',
                'p.data_solicitacao as data_solicitacao'
            )
            ->where('p.situacao_id', $situation->id);

        if(isset($search['value']) && !empty($search['value']))
        {
            $table->where('m.nome', 'like', "%{$search['value']}%");
            $table->orWhere('u.nome', 'like', "%{$search['value']}%");
        }

        $response->recordsFiltered = $table->count();
        $table->orderBy('p.id', 'desc');
        $table->skip(($length * $page) - $length);
        $table->take($length);
        $records = $table->get();
        $response->success			= true;
        $response->data				= array();
        $response->recordsTotal		= $records->count();
        $response->draw				= $draw;

        if(!$records->isEmpty())
        {
            foreach($records as $record)
            {

                $htmlMaterials  = '';
                $btns = '<a href="' . route('pedido.aprovacaoCallcenter', $record->pedido_id) . '" class="btn btn-small btn-white pull-right">Visualizar<a>';

                $demandMaterials = PedidosMaterial::where('pedido_id', $record->pedido_id)->get();

                if(!$demandMaterials->isEmpty())
                {
                    foreach($demandMaterials as $demandMateiral)
                    {
                        if($demandMateiral->file_recibo_id) // Remover verificação depois
                        {
                            $file = File::find($demandMateiral->file_recibo_id);

                            $material = \DB::table('materials')
                                ->where('id', $demandMateiral->material_id)
                                ->get()
                                ->first();

                            $quantidade = Utils::formatNumber($demandMateiral->quantidade, 0);
                            $htmlMaterials .= "<a href='{$file->getUrl()}'>{$material->nome} - {$quantidade}</a><br>";
                        }
                    }
                }

                $response->data[] = array(
                    $record->solicitante,
                    $record->estado,
                    Utils::formatDate($record->data_solicitacao),
                    $htmlMaterials,
                    $record->observacao != '' ? $record->observacao : 'Não adicionado',
                    $btns
                );
            }
        }

        $response->success = true;

        return $this->JSONResponse($response);
    }

	/**
	 * Altera o status do material passado via paramêtro para imprimindo.
	 *
	 * @param Int $id Id do pedido_material que terá o status alterado.
	 */
	public function enviarImpressao($id)
	{
		$response = $this->createResponse();

        $pedidoMaterial = PedidosMaterial::find($id);
        $pedidoMaterial->imprimindo = true;
        $pedidoMaterial->save();

        $response->success      = true;
        $response->message      = 'Pedido enviado para impressão com sucesso';
        $response->type         = 'success';
		return $this->JSONResponse($response);
	}

	/**
	 * Método responsável por finalizar a impressão de um material.
	 *
	 * @param Int $id Id do pedido_material que terá o status alterado.
	 */
	public function finalizarMaterial($id)
	{
		$response = $this->createResponse();

        $pedidoMaterial                     = PedidosMaterial::find($id);
        $pedidoMaterial->imprimindo         = false;
        $pedidoMaterial->finalizador_id     = auth()->user()->id;
        $pedidoMaterial->data_finalizacao   = date('Y-m-d H:i:s');
        $pedidoMaterial->save();

        $hasFinalized = PedidosMaterial::where('finalizador_id', '=', null)
            ->where('pedido_id', $pedidoMaterial->pedido_id)
            ->get()
            ->count() == 0;

        if($hasFinalized)
        {
            $demand = Pedido::find($pedidoMaterial->pedido_id);

            if($demand->isSituation('aguardando-impressao'))
                $demand->updateSituation(Situacao::getBySlug('encaminhado-expedicao'), 'Materiais finalizados e pedidos encaminhados para expedição');
        }

        $response->success      = true;
        $response->message      = 'O material foi finalizado com sucesso';
        $response->type         = 'success';

		return $this->JSONResponse($response);
	}

	/**
	 * Método por informar que o material foi impresso e que chegou na
     * expedição.
	 *
	 * @param Int $id Id do pedido_material que terá o status alterado.
	 */
	public function disponibilizarMaterial($id)
	{
		$response = $this->createResponse();
        $pedidoMaterial = PedidosMaterial::find($id);
        $pedidoMaterial->recebido_expedicao = true;
        $pedidoMaterial->save();

        $hasFinalized = PedidosMaterial::where('recebido_expedicao', false)
            ->where('pedido_id', $pedidoMaterial->pedido_id)
            ->get()
            ->count() == 0;

        /*
         * Significar que todos os materiais do pedido foram recebidos na
         * expedição e agora o pedido está disponivel para a entregra.
         */
        if($hasFinalized)
        {
            $demand = Pedido::find($pedidoMaterial->pedido_id);

            if($demand->isSituation('aguardando-impressao') || $demand->isSituation('encaminhado-expedicao'))
                $demand->updateSituation(Situacao::getBySlug('aguardando-retirada'), 'Os materiais chegegaram na expedição e agora estão disponiveis para retirada.');
        }

        $response->success      = true;
        $response->message      = 'O material foi recebido com sucesso';
        $response->type         = 'success';

		return $this->JSONResponse($response);
	}

	/**
	 * Método por finalizar o pedido que já teve seus materiais impressos.
	 *
	 * @param Int $id Id do pedido_material que terá o status alterado.
	 */
	public function finalizarPedido($id)
	{
		$response = $this->createResponse();
        $demand = Pedido::find($id);

        if($demand->isSituation('encaminhado-expedicao') || $demand->isSituation('aguardando-retirada'))
        {
            $demand->updateSituation(Situacao::getBySlug('entregue'), 'Pedido entregue ao destinatário');

            $response->success      = true;
            $response->message      = 'O pedido foi finalizado com sucesso';
            $response->type         = 'success';
        }
        else
        {
            $response->message = 'Ocorreu um erro ao finalizar o pedido, verifique o status do mesmo.';
            $response->type = 'error';
        }

		return $this->JSONResponse($response);
	}

	/**
	 * Método responsável por reprovar o material do pedido.
	 *
	 * @param Request $request
	 */
	public function reproveMaterial(Request $request)
	{
		$response       = $this->createResponse();
        $currentUser    = auth()->user();
        $id             = $request->input('id');
        $motive         = $request->input('motivo');

        if($currentUser->getPerfil() == '' || true)
        {
            /**
             * @todo CREDITAR O VALOR DO MATERIAL NA CONTA DO CANDIDATO QUANDO
             * O MATEIAL FOR REPROVADO.
             */

            $materialDemand = PedidosMaterial::find($id);
            $materialDemand->aprovado = 0;
            $materialDemand->observacao = $motive;
            $materialDemand->finalizador_id = $currentUser->id;
            $materialDemand->save();

            $response->success  = true;
            $response->message  = 'O material foi reprovado com sucesso';
            $response->type     = 'success';
        }
        else
        {
            $response->message = 'Você não possui permissão para alterar o status do material.';
            $response->type = 'error';
        }

		return $this->JSONResponse($response);
	}

	/**
	 * Método responsável por alterar o arquivo adicionado ao pedido.
	 *
	 * @param Request $request
	 */
	public function changeFile(Request $request)
	{
		$response       = $this->createResponse();
        $currentUser    = auth()->user();
        $id             = $request->input('id');
        $fileId         = $request->input('arquivo-id');

        if($currentUser->getPerfil() == '' || true)
        {
            $materialDemand = PedidosMaterial::find($id);
            $materialDemand->file_material_id = $fileId;
            $materialDemand->save();

            $response->success  = true;
            $response->message  = 'O arquivo foi substituido com sucesso';
            $response->type     = 'success';
        }
        else
        {
            $response->message = 'Você não possui permissão para alterar o arquivo do material.';
            $response->type = 'error';
        }

		return $this->JSONResponse($response);
	}


    /**
     * Função responsável por fazer o upload dos arquivos dentro do sistema.
     * @param Request $request
     * @return type
     */
    public function uploadFile(Request $request)
    {
        $response   = $this->createResponse();

        $file               = File::create($request);
        $response->success  = true;
        $response->id       = $file->id;

        return $this->JSONResponse($response);
    }

	/**
	 * Método por finalizar o pedido que já teve seus materiais impressos.
	 *
	 * @param Int $id Id do pedido_material que terá o status alterado.
	 */
	public function alterarGrafica($demandMaterialId, $graficaId)
	{
		$response           = $this->createResponse();
        $pedidoMaterial     = PedidosMaterial::find($demandMaterialId);
        $grafica            = \DB::table('graficas')->where('id', $graficaId)->get()->first();

        if($pedidoMaterial && $grafica)
        {
            $pedidoMaterial->grafica_id = $grafica->id;
            $pedidoMaterial->save();

            $response->success  = true;
            $response->message  = 'Gráfica foi alterada conforme solicitado.';
            $response->type     = 'success';
        }
        else
        {
            $response->status   = 404;
            $response->message  = 'O pedido informado ou a gráfica não foi lacalizado';
            $response->type     = 'error';
        }

		return $this->JSONResponse($response);
	}
}
