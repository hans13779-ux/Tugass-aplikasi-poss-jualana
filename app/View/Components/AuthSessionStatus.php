<?php

namespace App\View\Components;

use Illuminate\View\Component;

class AuthSessionStatus extends Component
{
    public function render()
    {
        return view('components.auth-session-status');
    }
}
