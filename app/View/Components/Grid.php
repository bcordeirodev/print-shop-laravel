<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Grid extends Component
{
    /**
     * Titulo adicionado a grid.
     * @var string.
     */
    public $title;

    /**
     * Indica se a grid será clicavel ou não.
     * @var string.
     */
    public $clickable;

    /**
     * Responsável por recuperar os valores informados no blade.
     *
     * @param string $title Título da grid
     * @param bool (opcional) $clickable Boleando informando se a mesma será
     * clicavel.
     */
    public function __construct($title, $clickable = null)
    {
        $this->title = $title;

        if($clickable)
            $this->clickable = $clickable;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return view('components.grid');
    }
}
