<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    public function __construct(public string $title = 'Sales Order & Kalkulasi Ekspedisi') {}

    public function render(): View
    {
        return view('layouts.app');
    }
}
