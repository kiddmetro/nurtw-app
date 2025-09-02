<?php

namespace App\View\Components;

use Illuminate\View\Component;

class DeleteButton extends Component
{
    public string $url;   // <-- must be public

    public function __construct(string $url)
    {
        $this->url = $url;
    }

    public function render()
    {
        return view('components.delete-button');
    }
}
