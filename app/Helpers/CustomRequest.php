<?php
namespace App\Helpers;

/**
 * Classe de requisições criada para futuras customizações.
 *
 * @author Bruno Cordeiro
 */
class CustomRequest extends Request
{
    /**
     * Função responsável por carregar as mensagens de validação do modelo.
     * Quando este método é chamado, por padrão espera-se que todo modelo tenha
     * os atribulos basicos usados na validação da requisição.
     *
     * @param type $obect Objeto que será usado para carregar as validações.
     */
    public function loadValidate($obect)
    {
        $this->validate($obect::$validatorFields, $obect::$validatorMessages);
    }
}