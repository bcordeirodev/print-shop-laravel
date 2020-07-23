<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Classe responsável por gravar as mudanças nos modelos usados no sistema.
 *
 * @author Bruno Cordeiro
 */
class Auditoria extends Model
{
    /**
     * Remoção da verificação do campo updated_ad e created_at.
     *
     * @var Bool
     */
    public $timestamps = false;

    /*
     * Deixa o campo de data explicito no objeto.
     */
    protected $dates = ['data'];

	/**
	 * Erro severo.
	 */
	const LEVEL_ERROR			= 1;

	/**
	 * Aviso (erro não severo).
	 */
	const LEVEL_WARNING			= 2;

	/**
	 * Informação geral.
	 */
	const LEVEL_INFO			= 3;

	/**
	 * Mensagem de depuração do sistema.
	 */
	const LEVEL_DEBUG			= 4;

	/**
	 * Representa a tabela de usuários.
	 */
	const TIPO_USUARIO			= 1;

	/**
	 * Grava uma mensagem de log no banco de dados.
	 * @param string $msg Mensagem que será gravada.
	 * @param int $nivel (opcional) Nível da mensagem. Pode ser uma das
	 * constantes da classe: LEVEL_ERROR, LEVEL_WARNING, LEVEL_INFO ou
	 * LEVEL_DEBUG. O padrão é LEVEL_INFO.
	 * @param Usuario $usuario (opcional) O usuário relacionada à mensagem. Se
	 * não for informado, o usuário atual será usado. Se for passado o valor
	 * false, nenhum usuário será relacionado à mensagem. O padrão é null.
	 * @param string $tipo (opcional) Tipo do registro. Deve ser uma das
	 * constantes <code>Auditoria::TIPO_*</code>. O padrão é
	 * <code>Auditoria::TIPO_SISTEMA</code>.
	 * @param string $registro (opcional) ID do registro de acordo com o tipo.
	 */
	public static function adicionar($msg, $nivel = self::LEVEL_INFO, $usuario = null, $obs = null, $tipo = self::TIPO_SISTEMA, $registro = null)
	{
		$log = new self;
		$log->mensagem = $msg;
		$log->data = date('Y-m-d');
		$log->nivel = $nivel;
//		$log->usuario_id = is_object($usuario) ? $usuario : ($usuario !== false ? Usuario::atual() : null);
		$log->user_id = $usuario;
		$log->ip = $_SERVER['REMOTE_ADDR'] != '127.0.0.1' ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
		$log->observacao = $obs;
		$log->tipo = $tipo;
		$log->registro_id = $registro;
		$log->save();
	}

	/**
	 * Retorna a data formatada de acordo com o tempo de existência da
	 * mensagem (hoje, ontem, etc, da mesma forma como as notificações das
	 * principais redes sociais).
	 * @return string Data formatada.
	 */
	public function getDataFormatada()
	{
		return Utils::getDateFormatted($this->getData());
	}
}
