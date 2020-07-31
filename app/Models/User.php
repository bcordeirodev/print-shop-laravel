<?php

namespace App\Models;

use App\Models\Material;
//use App\Models\Perfil;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Helpers\Utils;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * Tabela usada no banco de dados.
     * @var string
     */
    protected $table = 'users';

	/**
	 * Lista de colunas usadas para filtro e exportação.
	 * @var array
     * @static
	 */
	public static $filterColumns = array(
		'id' => array(
			'label' => 'Id',
			'name' => 'id',
			'show' => false,
		),
		'nome' => array(
			'label' => 'Nome',
			'name' => 'name',
			'show' => true,
		),
		'email' => array(
			'label' => 'E-mail',
			'name' => 'email',
			'show' => true,
		),
		'email' => array(
			'label' => 'UF',
			'name' => 'uf_id',
			'show' => true,
		),
		'cpf' => array(
			'label' => 'CPF',
			'name' => 'cpf',
			'show' => true,
		),
		'email' => array(
			'label' => 'Título de Eleitor',
			'name' => 'titulo_eleitor',
			'show' => true,
		),
		'created_at' => array(
			'label' => 'Data Cadastro',
			'name' => 'created_at',
			'show' => true,
            'type' => 'date'
		)
	);

    /**
     * Lista de regras usadas no envio do formuário do usuário.
     * @var array
     * @static
     */
    public static $validatorFields = array(
        'id' => ['max:10'],
        'uf' => ['required', 'max:10'],
        'cidade' => ['max:10'],
        'perfil' => ['max:10'],
        'nome' => ['required', 'max:255'],
        'email' => ['required', 'max:255'],
        'cpf' => ['required', 'max:14'],
        'titulo-eleitor' => ['required', 'max:14'],
        'telefone' => ['required', 'max:15'],
        'nivel-acesso' => ['required', 'max:1'],
        'cota-disponibilizada-grafica' => ['required', 'max:15'],
        'cota-disponibilizada-transferencia' => ['required', 'max:15'],
        'senha' => ['required', 'max:50'],
    );

    /**
     * Lista de mensagens customizadas que serão apresentadas ao usuário caso
     * o mesmo nao preencha os requisitos para o envio do formulário do usuário.
     *
     * @var array
     * @static
     */
    public static $validatorMessages = array(
        'nome.required' => 'O nome é obrigatório',
        'email.required'  => 'O e-mail é obrigatório',
        'data-cadastro.required'  => 'A data de cadastro é obrigatório'
    );

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nome', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function posts(){
        return $this->hasMany(Post::class);
    }

    /**
     * Método responsável por retornar a url com a imgem de perfil do usuário.
     *
     * @return string
     */
    public function getProfileImage(){
        return 'https://sgj.pros.org.br/resource/default/img/usuario/0/perfil.jpg';
    }

    /**
     * Retorna os materiais habilitados para o usuário informado.
     *
     * @return array
     */
    public function getMaterialsEnabled()
    {
        $return = array();

        $materials = \DB::table('usuarios_materials')
            ->select('material_id')
            ->where('usuario_id', $this->id)
            ->get();

        if(!$materials->isEmpty())
        {
            foreach($materials as $material)
                $return[] = $material->material_id;
        }
        else
        {
            $materials = \DB::table('usuarios_materials')->get();
        }

        return $return;
    }

    /**
     * Verifica se a cota disponivel do usuário logado é maior do que o valor
     * total do pedido efetuado.
     *
     * @param array $materials
     * @param array $quantities
     */
    public function canSendDemand($materials, $quantities)
    {
        $value = 0;

        foreach($materials as $i => $id)
        {
            $material = Material::find($id);
            $value += $material->valor_unitario * $quantities[$i];
        }

        return $this->cota_disponivel_grafica > $value;
    }

    /**
     * Verifica se o usuário candidato possui a cota necessária para cadastrar
     * um novo usuário.
     *
     * @param float $graphcValue
     * @param float $transfValue
     */
    public function canCreateUser($graphcValue, $transfValue)
    {
        return $this->cota_disponivel_grafica > $graphcValue || $this->cota_disponivel_transferencia > $transfValue;
    }

    /**
     * Retorna o slug do perfil do usuário.
     *
     * @return string
     */
    public function getPerfil(){

        $return = null;

        $profile = \DB::table('perfils')
            ->where('id', $this->perfil_id)
            ->get();

        if(!$profile->isEmpty())
            $return = $profile->first()->slug;

        return $return;
    }

    /**
     * Função responsável por encontrar a url padrão do usuário.
     *
     * @return string.
     */
    public function getDefaultUrl()
    {
        $url = null;
        $profile = $this->getPerfil();

        switch($profile)
        {
            case "admin" :
                $url = route('usuario.index');
                break;
            case "candidato" :
                $url = route('pedido.novo');
                break;
            case "grafica" :
                $url = route('pedido.imprimirMateriais');
                break;
            case "saida-expedicao" :
                $url = route('pedido.finalizar');
                break;
            case "entrada-expedicao" :
                $url = route('pedido.entradaExpedicao');
                break;
            case "contabilidade" :
                $url = route('contabilidade.index');
                break;
            case "callcenter" :
                $url = route('pedido.pendentes');
                break;
            case "financeiro" :
                $url = route('financeiro.index');
                break;
            default :
                break;
        }

        return $url;
    }

    /**
     * Retorna a cota dispónivel para o uso na gráfica.
     *
     * @return string
     */
    public function getCotaGrafica()
    {
        return Utils::formatNumber($this->cota_disponivel_grafica);
    }

    /**
     * Retorna a cota dispónivel para transferência.
     *
     * @return string
     */
    public function getCotaTransferencia()
    {
        return Utils::formatNumber($this->cota_disponivel_transferencia);
    }
}
