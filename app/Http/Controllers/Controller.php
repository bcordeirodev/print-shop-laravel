<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
	 * Cria um objeto usado para devolver uma resposta no formato JSON. O objeto
	 * contém as seguintes propriedades: status, headers, options,
     * message, type e result.
     *
	 * @return object
	 */
	protected function createResponse()
	{
		return (object)array(
            'status' => 200,
            'headers' => [],
            'options' => 0,
			'message' => null,
			'type' => '',
		);
	}

    /**
     * Método responsável por devolver a resposta a requisição efetuada ao
     * controller.
     *
     * @param Object $response Objeto com os valores e configurações que serão
     * devolvidos na requisição.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function JSONResponse($response)
    {
        $status = $response->status;
        $headers = $response->headers;
        $options = $response->options;

        unset($response->status);
        unset($response->headers);
        unset($response->options);

        return response()->json($response, $status, $headers, $options);
    }
}
