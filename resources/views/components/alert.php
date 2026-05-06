<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Alert extends Component
{
    public string $styles;
    public string $icons;
    public string $type;
    public string $message;

    public function __construct(string $type = 'info', string $message = '')
    {
        $this->type    = $type;
        $this->message = $message;

        $this->styles = match($type) {
            'success' => 'bg-green-50 border-green-400 text-green-800',
            'error'   => 'bg-red-50 border-red-400 text-red-800',
            'warning' => 'bg-yellow-50 border-yellow-400 text-yellow-800',
            'info'    => 'bg-blue-50 border-blue-400 text-blue-800',
            default   => 'bg-gray-50 border-gray-400 text-gray-800',
        };

        $this->icons = match($type) {
            'success' => '✅',
            'error'   => '❌',
            'warning' => '⚠️',
            'info'    => 'ℹ️',
            default   => '💬',
        };
    }

    public function render(): View|Closure|string
    {
        return view('components.alert');
    }
}