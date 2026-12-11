@props(['items' => []])

<nav aria-label="breadcrumb" class="mb-6">
    <ol class="flex items-center space-x-2 text-sm text-gray-500">
        @foreach($items as $item)
        @if(!$loop->last)
        <li>
            <a href="{{ $item['url'] }}" class="hover:text-indigo-600 transition">
                {{ $item['label'] }}
            </a>
        </li>
        <li class="text-gray-300">/</li>
        @else
        <li class="text-gray-800 font-medium" aria-current="page">
            {{ $item['label'] }}
        </li>
        @endif
        @endforeach
    </ol>
</nav>