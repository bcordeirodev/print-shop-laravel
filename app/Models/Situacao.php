<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Situacao extends Model
{
	/*-------------------------------------------------------------------------|
	|	CONSTANTES RELACIONADAS AOS STATUS DO PEDIDO						   |
	|-------------------------------------------------------------------------*/

	const AGUARDANDO_APROVACAO          = 'aguardando-aprovacao';

	const AGUARDANDO_IMPRESSAO          = 'aguardando-impressao';

	const ENCAMINHADO_EXPEDICAO         = 'encaminhado-expedicao';

	const AGUARDANDO_RETIRADA           = 'aguardando-retirada';

	const ENTREGUE                      = 'entregue';

	const NAO_APROVADO                  = 'nao-aprovado';

    /**
     * Retorna uma situação com base no slug informado.
     *
     * @param type $slug
     *
     * @return type
     */
    public static function getBySlug($slug)
    {
        return self::where('slug', $slug)->get()->first();
    }
}
