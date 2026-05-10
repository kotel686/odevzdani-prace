@props(['collection'])

@php
  $imageUrl = $collection['image']
    ? asset('storage/' . $collection['image'])
    : asset('images/placeholder.jpg');
@endphp

<div class="group cursor-pointer bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl overflow-hidden hover:shadow-xl transition-all duration-500 ease-out transform hover:-translate-y-1 flex flex-col h-full">
  <div class="relative h-64 overflow-hidden">
    <img src="{{ $imageUrl }}" alt="{{ $collection['name'] ?? '' }}"
      class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
    @if(!empty($collection['overlay_color']))
      <div class="absolute inset-0 opacity-40 mix-blend-multiply transition-opacity duration-500 group-hover:opacity-60" style="background-color: {{ $collection['overlay_color'] }}"></div>
    @else
      <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-60 transition-opacity duration-500 group-hover:opacity-80"></div>
    @endif
  </div>

  <div class="p-6 md:p-8 flex flex-col flex-grow">
    <h3 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white tracking-tight">{{ $collection['name'] ?? '' }}</h3>
    <p class="text-gray-600 dark:text-gray-400 leading-relaxed mb-6 flex-grow line-clamp-3">{{ $collection['description'] ?? '' }}</p>
    
    <div class="mt-auto">
      <a href="{{ route('collection.view', ['slug' => $collection['url'] ?? '#']) }}"
        class="inline-flex items-center text-sm font-semibold text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300 transition-colors group/link">
        {{ __('blocks.collections.view_collection') }}
        <svg class="ml-1 w-4 h-4 transform group-hover/link:translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
          <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
        </svg>
      </a>
    </div>
  </div>
</div>