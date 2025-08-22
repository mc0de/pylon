@props(['color' => '', 'dot' => false])

<span {{ $attributes
    ->merge(['class' => 'inline-flex items-center gap-x-1.5 rounded px-1.5 py-[1px] text-sm !leading-4 font-medium align-middle '])
    ->class([
        match($color) {
            'green' => 'text-sail-green-600 bg-sail-green-100',
            'primary' => 'text-indigo-700 bg-indigo-100',
            'red' => 'text-red-700 bg-red-100',
            'yellow' => 'text-sail-yellow-600 bg-sail-yellow-100',
            default => 'text-sail-gray-600 bg-sail-gray-100'
        },
    ])
}}>
    @if($dot)
        <svg @class([
            'w-1.5 h-1.5',
            match($color) {
                'primary' => 'fill-indigo-500',
                'green' => 'fill-green-500',
                'red' => 'fill-red-500',
                'yellow' => 'fill-yellow-500',
                default => 'fill-gray-400'
            }
        ]) viewBox="0 0 6 6" aria-hidden="true"><circle cx="3" cy="3" r="3"></circle></svg>
    @endif
    {{ $slot }}
</span>
