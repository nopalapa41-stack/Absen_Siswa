<?php

namespace App\View\Components\Layouts;

use Illuminate\View\Component;
use Illuminate\View\View;

class Kiosk extends Component
{
    public function render(): View
    {
        return view('layouts.kiosk');
    }
}