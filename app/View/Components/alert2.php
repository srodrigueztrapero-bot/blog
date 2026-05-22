<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Alert2 extends Component
{
    public string $classes;

    public function __construct(public string $type = 'info')
    {
        switch ($type) {
            case 'info':
                $this->classes = 'text-blue-800 bg-blue-50 dark:bg-gray-800 dark:text-blue-400';
                break;
            case 'danger':
                $this->classes = 'text-red-800 bg-red-50 dark:bg-gray-800 dark:text-red-400';
                break;
            case 'success':
                $this->classes = 'text-green-800 bg-green-50 dark:bg-gray-800 dark:text-green-400';
                break;
            case 'warning':
                $this->classes = 'text-yellow-800 bg-yellow-50 dark:bg-gray-800 dark:text-yellow-400';
                break;
            case 'dark':
                $this->classes = 'text-gray-800 bg-gray-50 dark:bg-gray-800 dark:text-gray-400';
                break;
            default:
                $this->classes = 'text-blue-700 bg-blue-100';
        }
    }

    public function render(): View|Closure|string
    {
        return view('components.alert2');
    }
}
