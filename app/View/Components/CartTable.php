<?php

namespace App\View\Components;

use Illuminate\View\Component;

class CartTable extends Component
{
    public $items;
    public $total;
    public $isCart;

    public function __construct($items, $total, $isCart = true)
    {
        $this->items = $items;
        $this->total = $total;
        $this->isCart = $isCart;
    }

    public function render()
    {
        return view('components.cart-table');
    }
}
