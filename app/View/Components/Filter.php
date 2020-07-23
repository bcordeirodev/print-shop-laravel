<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Filter extends Component
{
    /**
     * Valores disponibilizados na consulta do filtro.
     *
     * @var type
     */
    public $filterFields = null;

    /**
     * Create a new component instance.
     *
     * @param $filterFields Valores disponibilizados na consulta do filtro.
     * @return void
     */
    public function __construct($filterFields)
    {
        $this->filterFields = $filterFields;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return view('components.filter');
    }

    /**
	 * Retorna o operador correto para a condição passada.
	 * @param int $index Índice da condição. Os valores válidos são:
	 * <ul>
	 * <li>1 - Igual</li>
	 * <li>2 - Diferente</li>
	 * <li>3 - Contém</li>
	 * <li>4 - Não contém</li>
	 * <li>5 - Começa com</li>
	 * <li>6 - Termina com</li>
	 * <li>7 - Maior que</li>
	 * <li>8 - Maior ou igual que</li>
	 * <li>9 - Menor que</li>
	 * <li>10 - Menor ou igual que</li>
	 * </ul>
	 * @return string Operador SQL.
	 * @static
	 */
	public static function getCondition($index)
	{
		switch($index)
		{
            case 1: // EQUAL
				$condition = "=";
				break;
            case 2: // NOT_QUEAL
				$condition = "<>";
				break;
			case 3:
			case 5:
            case 6: // LIKE
				$condition = "like";
				break;
            case 4: // NOT LIKE
				$condition = "not like";
				break;
            case 7: // GREATER THAN
				$condition = ">";
				break;
            case 8: // GREATHER EQUAL
				$condition = ">=";
				break;
            case 9: // LESS THAN
				$condition = "<";
				break;
            case 10: // LESS EQUAL
				$condition = "<=";
				break;
		}

		return $condition;
	}

	/**
	 * Retorna o operador correto para a condição passada.
	 * @param int $index Índice da condição. Os valores válidos são:
	 * <ul>
	 * <li>1 - Igual</li>
 * <li>2 - Diferente</li>
	 * <li>3 - Contém</li>
	 * <li>4 - Não contém</li>
	 * <li>5 - Começa com</li>
	 * <li>6 - Termina com</li>
	 * <li>7 - Maior que</li>
	 * <li>8 - Maior ou igual que</li>
	 * <li>9 - Menor que</li>
	 * <li>10 - Menor ou igual que</li>
	 * </ul>
	 * @param array $conditions Lista das condições possíveis.
	 * @param array $values Lista dos valores passados para o filtro.
	 * @return string Valor preparado para a consulta SQL.
	 * @static
	 */
	public static function getValueForCondition($index, array $conditions, array $values)
	{
		$value = '';

		switch($conditions[$index])
		{
			case 3:
			case 4:
				$value = "%{$values[$index]}%";
				break;
			case 5:
				$value = "{$values[$index]}%";
				break;
			case 6:
				$value = "%{$values[$index]}";
				break;
			default:
				$value = $values[$index];
				break;
		}

		return $value;
	}

	/**
	 * Retorna um array com os filtros que estão disponíveis para exibição.
	 * Estes filtros serão exibidos no componente para o usuário selecionar.
	 * @param array $filtersList Lista contendo todos os filtros, visíveis ou
	 * não.
	 * @param string $fieldName Nome da propriedade do filtro que se deseja
	 * retornar.
	 * @return array Lista de filtros disponíveis para seleção do usuário.
	 * @static
	 */
	public static function getAvailableFilters(array $filtersList, $fieldName)
	{
		$availableFilters = array();

		foreach($filtersList as $i => $filter)
		{
			if($filter['show'])
				$availableFilters[$i] = $filter[$fieldName];
		}

		return $availableFilters;
	}
}
