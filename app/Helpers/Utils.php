<?php
namespace App\Helpers;
use Illuminate\Support\Str;
use App\Models\Material;


/**
 * Controle auxiliar usado para realizar tarefas comuns.
 *
 * @author Bruno Cordeiro
 */
class Utils
{
	/**
	 * Retorna uma versão criptografada da string original.
	 * @param string $string String original.
	 * @return string String criptografada.
	 * @static
	 */
	public static function encrypt($string)
	{
		$md5 = md5($string);
		$salt = '7$+arzVvTBiauxijwmugdaaFPcbMp3333546250_';
		$hash = hash('sha512', $salt . $md5 . strrev($salt));
		return $hash;
	}

	/**
	 * Gera uma senha de 12 digitos
	 * @return String
	 * @author Bruno Cordeiro
	 */
	public static function generatePassword()
	{
		return substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#+$%*"), 0, 12);
	}

	/**
	 * Retorna o número formatado.
	 * @param mixed $number Número original que será formatado.
	 * @param int $decimals Número de casas decimais. O padrão são 2.
	 * @return string Número já formatado.
	 * @static
	 */
	public static function formatNumber($number, $decimals = 2)
	{
		$numberFormated = null;

		if(!empty($number))
			$numberFormated = number_format($number, $decimals, ',', '.');

		return $numberFormated;
	}

	/**
	 * Converte uma data passada no formato YYYY-MM-DD para DD/MM/YYYY.
	 * @param string $date Data no formato YYYY-MM-DD. Qualquer caracter não
	 * numérico pode ser usado como separador.
	 * @return string Data no formato DD/MM/YYYY.
	 */
	public static function formatDate($date)
	{
        return preg_replace('#(\d{4})\D(\d{2})\D(\d{2})#', '$3/$2/$1', $date, PHP_INT_MAX);
	}

	/**
	 * Converte uma data passada no formato DD/MM/YYYY para YYYY-MM-DD.
	 * @param string $date Data no formato YYYY-MM-DD. Qualquer caracter não
	 * numérico pode ser usado como separador.
	 * @return string Data no formato DD/MM/YYYY
	 */
	public static function formatDateDb($date)
	{
		return Text::replace('#(\d{2})\D(\d{2})\D(\d{4})#', '$3-$2-$1', $date);
	}


	/**
	 * Converte um número formatado monetariamente para double.
	 * @param string $number Número formatado (ex. 1.000,00).
	 * @return double Retorna um double.
	 * @static
	 */
	public static function textToDouble($number)
	{
		if(is_string($number) && !empty($number))
		{
            $number = str_replace('.', null, $number);
            $number = str_replace(',', '.', $number);
		}

		return $number;
	}

	/**
	 * Retorna os registros da coleção em um formato aceito pelo plugin Select2
	 * do jQuery, quando usado em um input hidden.
	 * @param PropelCollection $records Coleção de objetos oriundos do banco de
	 * dados.
	 * @return array
	 * @static
	 */
	public static function toSelect2(PropelCollection $records)
	{
		$data = array();

		foreach($records as $record)
			$data[] = array('id' => $record->getId(), 'text' => $record->getNome());

		return $data;
	}

	/**
	 * Verifica se a string passada está vazia e se estiver retorna um valor
	 * padrão.
	 * @param string $string String original.
	 * @param string $default String padrão que será devolvida caso a string
	 * original esteja vazia.
	 * @return string String original ou valor padrão se necessário.
	 * @static
	 */
	public static function defaultValue($string, $default = '--')
	{
		return empty($string) ? $default : $string;
	}

	/**
	 * Retorna uma string com a diferença entre os valores dos dois arrays. Este
	 * método é usado para construir os detalhes dos registros da tabela de
	 * auditoria. Ele descobre quais campos foram modificados e registra suas
	 * alterações de valores.
	 * @param array $array1 Lista de campos de uma tabela com seus respectivos
	 * valores.
	 * @param array $array2 Lista de campos de uma tabela com seus valores
	 * atuais.
	 * @param mixed $object (opcional) Objeto de onde os valores foram extraídos
	 * para os arrays.
	 * @param array $keysMap (opcional) Array contendo as traduções para os
	 * nomes das chaves e seus respectivos labels.
	 * @param array $valuesMap (opcional) Array contendo as traduções para os
	 * valores dos campos e seus respectivos labels.
	 * @return string
	 * @static
	 * @todo Aprimorar este método para lidar com chaves estrangeiras.
	 */
	public static function getDifferenceDetais(array $array1, array $array2, $object = null, array $keysMap = null, array $valuesMap = null)
	{
		foreach($array1 as $key => $value)
		{
			if(is_array($value))
				$array1[$key] = implode(', ', $value);
			elseif(isset($valuesMap[$value]))
				$array1[$key] = $valuesMap[$value];
		}

		foreach($array2 as $key => $value)
		{
			if(is_array($value))
				$array2[$key] = implode(', ', $value);
			elseif(isset($valuesMap[$value]))
				$array2[$key] = $valuesMap[$value];
		}

		$obs = '';
		$diffColumns = array_diff_assoc($array1, $array2);

		if(!empty($diffColumns))
		{
			$obs = '<p>Os seguintes campos foram modificados:</p><ul>';

			foreach($diffColumns as $key => $value)
			{
				$oldValue = $array2[$key];

				if(!is_null($value) && ($value !== ''))
				{
					$isForeignKey = Text::substring($key, -2) == 'Id';

					if($isForeignKey)
					{
						$method = 'get' . Text::remove('#Id$#', $key);

						if(Object::hasMethod($object, $method))
							$value = $object->$method()->getNome();
					}

					if(!is_null($oldValue) && ($oldValue !== ''))
					{
						if($isForeignKey)
						{
							$class = Text::remove('#Id$#', $key) . 'Query';

							if(class_exists($class, false))
							{
								$instance = new $class;
								$oldValue = $instance->findPk($oldValue)->getNome();
							}
						}

						$oldValue = "de <strong>{$oldValue}</strong> para";
					}
					else
					{
						$oldValue = "novo valor";
					}

					$value = "<strong>{$value}</strong>";
				}
				else
				{
					$oldValue = '';
					$value = "valor removido";
				}

				$key = Text::remove('# Id$#', Text::replace('#([A-Z])#', ' $1', $key));

				if(isset($keysMap[$key]))
					$key = $keysMap[$key];

				$obs .= "<li>{$key}: {$oldValue} {$value}</li>";
			}

			$obs .= '</ul>';
		}
		else
		{
			$obs = '<p>Nenhum campo modificado.</p>';
		}

		return $obs;
	}

	/**
	 * Verfica se a chave existe na coleção e retorna seu valor associado. Se a
	 * chave não existir, retorna null ou outro valor específico.
	 * @param mixed $collection A coleção pode ser um array ou um objeto. Se for
	 * um objeto, a chave deve ser uma propriedade pública.
	 * @param mixed $key A chave usada para retornar o valor desejado da
	 * coleção. Pode ser qualquer valor aceito como chave de um array ou objeto.
	 * @param mixed $emptyValue (opcional) Valor que será retornado caso a chave
	 * não exista na coleção. O padrão é null.
	 * @return mixed Retorna o valor correspondente à chave na coleção. Se a
	 * chave não existir, retorna null ou o valor indicado em
	 * <code>$emptyValue</code>.
	 * @static
	 */
	public static function getValueOrNull($collection, $key, $emptyValue = null)
	{
		return is_array($collection) ? (isset($collection[$key]) && !empty($collection[$key]) ? $collection[$key] : $emptyValue) : (is_object($collection) && property_exists($collection, $key) && !empty($collection[$key]) ? $collection->{$key} : $emptyValue);
	}

	/**
	 * Adiciona uma mascára a qualquer campo informado.
	 * @param string $val Valor que irá receber a mascara.
	 * @param string $mask Descrição da mascára a ser adicionada, o campo aceita
	 * apenas o número '9' como exemplo de mascára ex. 99/99/9999.
	 * @return string Retorna a string formatada de acordo com o informado na
	 * variável $mask.
	 * @static.
	 */
	public static function mask($val, $mask)
	{
		$maskared = '';

		if(!($val == '' || empty($val)))
		{
			$k = 0;

			for($i = 0; $i<=strlen($mask)-1; $i++)
			{
				if($mask[$i] == '9')
				{
					if(isset($val[$k]))
					$maskared .= $val[$k++];
				}
				else
				{
					if(isset($mask[$i]))
					$maskared .= $mask[$i];
				}
			}
		}

		return $maskared;
	}

	/**
	 * Remove tudo que não seja numero da string.
	 * @param String $string
	 * @author Bruno Cordeiro
	 */
	public static function getJustNumber($string)
	{
		return preg_replace("/[^0-9]/", "", $string);
	}

	/**
	 * Remove todos os acentos da string
	 *
	 * @param String $string String que será usada para remover os acentos.
	 * @param String $slug (opcional) Trocará tudo que não for letra pelo
	 * caractere informado no pamâmetro.
	 * @author Bruno Cordeiro
	 * @return Strig
	 */
	public static function removeAccent($string , $slug = null)
	{
		$string = strtolower($string);

		if(mb_detect_encoding($string.'x', 'UTF-8, ISO-8859-1') == 'UTF-8')
			$string = utf8_decode(strtolower($string));

		// Código ASCII das vogais
		$ascii['a'] = range(224, 230);
		$ascii['e'] = range(232, 235);
		$ascii['i'] = range(236, 239);
		$ascii['o'] = array_merge(range(242, 246), array(240, 248));
		$ascii['u'] = range(249, 252);

		// Código ASCII dos outros caracteres
		$ascii['b'] = array(223);
		$ascii['c'] = array(231);
		$ascii['d'] = array(208);
		$ascii['n'] = array(241);
		$ascii['y'] = array(253, 255);

		foreach($ascii as $key => $item)
		{
			$acentos = '';

			foreach($item AS $codigo)
				$acentos .= chr($codigo);
			$troca[$key] = '/[' . $acentos . ']/i';
		}

		$string = preg_replace(array_values($troca), array_keys($troca), $string);

		// Slug?
		if($slug)
		{
			/*
			 *  Troca tudo que não for letra ou número por um caractere ($slug)
			 */
			$string = preg_replace('/[^a-z0-9]/i', $slug, $string);

			/*
			 *  Tira os caracteres ($slug) repetidos
			 */
			$string = preg_replace('/' . $slug . '{2,}/i', $slug, $string);
			$string = trim($string, $slug);
		}

		return $string;
	}

	/**
	 * Função responsável por calcular os dias úteis dispóniveis entre os dois
	 * periodos informados.
	 *
	 * @param string $startDate Inicio da data que será calculada.
	 * @param string $endDate Final da data usado no cálculo.
	 * @return int
	 */
	public static function getWorkingDays($startDate, $endDate)
	{
		$begin = strtotime($startDate);
		$end = strtotime($endDate);

		if($begin > $end)
		{
			return 0;
		}
		else
		{
			$noDays = 0;
			$weekends = 0;

			while($begin <= $end)
			{
				/*
				 * no of days in the given interval
				 */
				$noDays++;

				$what_day = date("N", $begin);

				if($what_day > 5)
				{
					/*
					 * Finais de semanada.
					 */
					$weekends++;
				}

				$begin += 86400; // +1 day
			}

			$workingDays = $noDays - $weekends;

			return $workingDays;
		}
	}

    /**
     * Evento responsável por calcular o valor total dos materiais informados
     * de acordo com a quantidade passada.
     *
     * @param array $materials
     * @param array $quantities
     * @return type
     */
    public static function calculateMaterials($materials, $quantities)
    {
        $value = 0;

        foreach($materials as $i => $id)
        {
            $material = Material::find($id);
            $value += $material->valor_unitario * $quantities[$i];
        }

        return $value;
    }
}
