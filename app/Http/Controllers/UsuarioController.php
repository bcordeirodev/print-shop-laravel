<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;

use App\View\Components\Filter;
use App\Helpers\Utils;
use App\Exceptions\Handler;

use App\Models\User;
use App\Models\Auditoria;


class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $filterFields = User::$filterColumns;
        return view('usuarios.index', compact(['filterFields']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $ufs = \DB::table('ufs')->select('id', 'nome')->get();
        return View('usuarios.create', compact(['ufs']));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id = null)
    {
        return View('usuarios.create');
    }

    /**
     * Apresenta o formulário do usuário para edição.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $ufs = \DB::table('ufs')->select('id', 'nome')->get();
        $user = User::find($id);
        $city = \DB::table('cidades')->where('id', $user->cidade_id)->get()->first();
        return View('usuarios.edit', compact(['ufs', 'user', 'city']));
    }

    /**
     * Cadastra um novo usuário dentro do sistema.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function save(Request $request)
    {
        $response               = $this->createResponse();
        $data                   = $request->validate(User::$validatorFields, User::$validatorMessages);
        $currentUser            = User::find(auth()->user()->id);
        $password               = $data['senha'];
        $cotaGraficaUser        = isset($data['cota-disponibilizada-grafica']) ? Utils::textToDouble($data['cota-disponibilizada-grafica']) : 0;
        $cotaTranfUser          = isset($data['cota-disponibilizada-transferencia']) ? Utils::textToDouble($data['cota-disponibilizada-transferencia']) : 0;

        if($currentUser->canCreateUser($cotaGraficaUser, $cotaTranfUser))
        {
            $saldoReduzidoGraphc = $currentUser->cota_disponivel_grafica - $cotaGraficaUser;
            $saldoReduzidoTransf = $currentUser->cota_disponivel_transferencia - $cotaTranfUser;

            $user                                   = new User;
            $user->perfil_id                        = 1;
            $user->nome                             = $data['nome'];
            $user->email                            = $data['email'];
            $user->cpf                              = Utils::getJustNumber($data['cpf']);
            $user->titulo_eleitor                   = Utils::getJustNumber($data['titulo-eleitor']);
            $user->telefone                         = Utils::getJustNumber($data['telefone']);
            $user->nivel_acesso                     = $data['nivel-acesso'];
            $user->cota_disponivel_grafica          = $cotaGraficaUser;
            $user->cota_disponivel_transferencia    = $cotaTranfUser;
            $user->password                         = Hash::make($password);

            if($currentUser->nivel_acesso == 'n')
                $user->uf_id = $data['uf'];

            if($currentUser->nivel_acesso == 'e')
                $user->cidade_id = $data['cidade'];

            $user->save();

            $currentUser->cota_disponivel_grafica = $saldoReduzidoGraphc;
            $currentUser->cota_disponivel_transferencia = $saldoReduzidoTransf;
            $currentUser->save();

            Auditoria::adicionar('Usuario cadastrado', Auditoria::LEVEL_INFO, $user->id, "O usuario foi cadastrado por {$currentUser->nome}", Auditoria::TIPO_USUARIO, $user->id);
            Auditoria::adicionar('Doação efetuada', Auditoria::LEVEL_INFO, $currentUser->id, "O usuario {$user->nome} recebeu uma doação", Auditoria::TIPO_USUARIO, $user->id);

            /*
             * Informativo de cadastro.
             */
            Mail::send('mail.default', ['user' => $user, 'senha' => $password], function($mail)
            {
                $mail->subject('Gráfica PROS - Novo usuário');
                $mail->from('bcordeiro.dev@gmail.com', 'Partido Repulblicano da Ordem Social');
                $mail->to('bcordeiro.001@gmail.com');
            });

            $response->message   = 'O usuário foi cadastrado com sucesso.';
            $response->type      = 'success';
            $response->time      = 3000;
            $response->callback  = 'redirect';
            $response->url       = route('usuario.index');
        }
        else
        {
            $response->status       = 405;
            $response->message      = 'Você não possui saldo suficiente, verifique o saldo informado para o novo usuário';
            $response->type         = 'info';
        }

        return $this->JSONResponse($response);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $response = $this->createResponse();

        /*
         * Substituição da das validações usadas na criação do usuário.
         */
        $validator = User::$validatorFields;
        $validator['senha'] = ['max:100'];
        $validator['nivel-acesso'] = ['max:1'];
        unset($validator['cota-disponibilizada-grafica']);
        unset($validator['cota-disponibilizada-transferencia']);

        $data           = $request->validate($validator, User::$validatorMessages);
        $currentUser    = User::find(auth()->user()->id);

        $user                   = User::find($data['id']);
        $user->nome             = $data['nome'];
        $user->email            = $data['email'];
        $user->cpf              = Utils::getJustNumber($data['cpf']);
        $user->titulo_eleitor   = Utils::getJustNumber($data['titulo-eleitor']);
        $user->telefone         = Utils::getJustNumber($data['telefone']);

        // @todo Enviar um e-mail pro usuario com a nova senha
        if($data['senha'] != '')
            $user->password = Hash::make($data['senha']);

        if($currentUser->nivel_acesso == 'n')
            $user->uf_id = $data['uf'];

        if($currentUser->nivel_acesso == 'n' || $currentUser->nivel_acesso == 'e')
            $user->cidade_id = $data['cidade'];

        $user->save();

        Auditoria::adicionar('Cadastro atualizado', Auditoria::LEVEL_INFO, $currentUser->id, "O usuário foi atualizado por {$currentUser->nome}", Auditoria::TIPO_USUARIO, $user->id);

        $response->message   = 'O usuário foi atualizado com sucesso.';
        $response->type      = 'success';
        $response->time      = 3000;
        $response->callback  = 'redirect';
        $response->url       = route('usuario.editar', $user->id);

        return $this->JSONResponse($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**
     * Método responsável por carregar o histórico do usuário
     *
     * @param type $id Id do usuário que terá o histórico recuperado.
     * @return View
     */
    public function history($id)
    {
        $user       = User::find($id);
        $title      = $user->nome;
        $userId     = $user->id;
        $records    = array();

        $auditories = \DB::table('auditorias')
            ->where('registro_id', $id)
            ->where('tipo', Auditoria::TIPO_USUARIO)
            ->get();

        if(!$auditories->isEmpty())
        {
            $today = Carbon::today();

            foreach($auditories as $auditorie)
            {
                $data      = new Carbon($auditorie->data);
                $userImage = 'https://sgj.pros.org.br/resource/default/img/usuario/0/perfil.jpg';

                $day = null;

                if($data->diffInDays($today) < 1)
                    $day = $data->diffInDays($today) == date('d') ? 'Hoje' : 'Ontem';
                elseif($data->diffInDays($today) < 2)
                    $day = 'Ontem';
                else
                    $day = $data->format('d/m/Y');

                $records[] = array(
                    'nome'              => $user->nome,
                    'email'             => $user->email,
                    'imagem'            => $userImage,
                    'mensagem'          => $auditorie->mensagem,
                    'observacao'        => $auditorie->observacao,
                    'time-description'  => $day,
                    'date'              => $data->format('d/m/Y'),
                    'time'              => $data->format('H:i:s'),
                    'title-date'        => $data->format('H:i:s \d\e d/m/Y'),

                );
            }
        }

        return View('usuarios.history', compact(['title', 'records', 'id']));
    }

    /**
     * Função responsável por listar os usuários cadastrados.
     *
     * @param Request $request
     */
    public function listar(Request $request)
    {
        $response = $this->createResponse();
        $currentUser = User::find(auth()->user()->id);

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

        $table = \DB::table('users');

        if($currentUser->nivel_acesso != 'n' && $currentUser->nivel_acesso != 'N')
            $table->where('name', 'like', "%{$search['value']}%");

        if(isset($search['value']) && !empty($search['value']))
        {
            $table->where('name', 'like', "%{$search['value']}%");
            $table->orWhere('email', 'like', "%{$search['value']}%");
        }

        /*
         * Informações recuperadas do filter component.
         */
        if(!empty($filterField))
        {
            $fields = Filter::getAvailableFilters(User::$filterColumns, 'name');

            foreach($filterField as $i => $fieldIndex)
            {
                if(isset($fields[$fieldIndex]))
                {
                    $currentFilter		= User::$filterColumns[$fieldIndex];
                    $fieldName			= $currentFilter['name'];
                    $condition			= Filter::getCondition($filterCondition[$i]);
                    $fieldValue			= Filter::getValueForCondition($i, $filterCondition, $filterValue);

//                  if(!preg_match('#^\w+\.#', $fieldName))
//                      $fieldName = "u.{$fieldName}";

                    if($fieldName)
                    {
                        if($condition == 'like')
                            $fieldValue = '%' . $fieldValue  . '%';

                        if($i > 0 && $filterOperator[$i - 1] == 2)
                            $table->orWhere($fieldName, $condition, $fieldValue);
                        else
                            $table->where($fieldName, $condition, $fieldValue);
                    }
                }
            }
        }

        $response->recordsFiltered = $table->count();
        $table->orderBy('id', 'desc');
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
                    $firstLink = "<a href='" . route('usuario.editar', $record->id) . "' class='btn btn-white '>Editar</a>";

                    $links = array();
                    $links[] = "<a href='" . route('usuario.historico', $record->id) . "' class='dropdown-item'>Histórico</a>";

//                    if($user->getAtivo())
    //                    $links[] = "<a href='" . route('usuario.historico') . "' class='dropdown-item js-remove'>Remover</a>";
//
//                    if(!$user->getAtivo())
//                        $links[] = "<a href='{$baseUrl}usuario/ativar/{$user->getId()}' class='dropdown-item js-activate-user'>Ativar</a>";

                    $html = "<div class='btn-group pull-right'>
                                {$firstLink}
                                <button class='btn btn-default dropdown-toggle dropdown-toggle-split' data-toggle='dropdown'><span class='caret'></span></button>
                                <div class='dropdown-menu dropdown-menu-right'>
                                    " . implode('', $links) . "
                                </div>
                            </div>";

                $response->data[] = array(
                    $record->id,
                    $record->nome,
                    $record->uf_id,
                    $record->cpf,
                    $record->titulo_eleitor,
                    $record->email,
                    $record->created_at,
                    $html
                );
            }
        }

        $response->success = true;
        return $this->JSONResponse($response);
    }

   	/**
	 * Retorna o HTML de um campo de filtro. O campo é indicado pelo
	 * primeiro índice do ArrayList $params. A resposta é devolvida
	 * via Ajax apenas, no formato JSON.
	 * @param ArrayList $params Lista de parâmetros recebidos. O primeiro indica
	 * o campo que sera retornado.
	 */
	public function carregarFiltro(Request $request)
	{
		$result = $this->createResponse();
        $column = $request->input('column');

		$result->input = array(
			'html' => '',
			'mask' => ''
		);

        try
        {
            if(isset(User::$filterColumns[$column]))
            {
                $isSelect = false;

                switch($column)
                {
                    /*case 4:
                        $isSelect = true;
                        $result->input['html'] .= "<option value='0'>Nenhuma</option>";

                        foreach(ContaQuery::create()->orderByNome()->find() as $record)
                            $result->input['html'] .= "<option value='{$record->getId()}'>{$record->getNome()}</option>";
                        break;*/
                    default:
                        break;
                }

                if($isSelect)
                    $result->input['html'] = '<select name="valor[]" class="col-md-12 no-padding" data-search="true" required>' . $result->input['html'] . '</select>';
                elseif(isset(User::$filterColumns[$column]['type']) && (User::$filterColumns[$column]['type'] == 'date'))
                    $result->input['mask'] = '99/99/9999';

                $result->success = true;
            }
            else
            {
                $result->message = 'Filtro inválido';
                $result->type = 'error';
            }
        }
        catch(Error $error)
        {
            Report::sendError($error);
        }

        $result->success = true;
        return response()->json($result);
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

}
