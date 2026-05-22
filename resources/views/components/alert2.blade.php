<div {{ $attributes->merge(['class' => "$classes p-4 text-sm rounded-lg"]) }} role="alert">
    <span class="font-medium">{{ $title ?? 'Info alert!' }}</span> {{ $slot }}
</div>