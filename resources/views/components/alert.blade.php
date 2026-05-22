@props(['type' => 'info'])

@php
    switch ($type) {
        case 'info':
            $classes = 'text-blue-800 bg-blue-50 dark:bg-gray-800 dark:text-blue-400';
            break;
        case 'danger':
            $classes = 'text-red-800 bg-red-50 dark:bg-gray-800 dark:text-red-400';
            break;
        case 'success':
            $classes = 'text-green-800 bg-green-50 dark:bg-gray-800 dark:text-green-400';
            break;
        case 'warning':
            $classes = 'text-yellow-800 bg-yellow-50 dark:bg-gray-800 dark:text-yellow-400';
            break;
        case 'dark':
            $classes = 'text-gray-800 bg-gray-50 dark:bg-gray-800 dark:text-gray-400';
            break;
        default:
            $classes = 'text-blue-700 bg-blue-100';
    }   
@endphp

<div {{ $attributes->merge(['class' => "$classes p-4 text-sm rounded-lg"]) }} role="alert">
    <span class="font-medium">{{ $title ?? 'Info alert!' }}</span> {{ $slot }}
</div>