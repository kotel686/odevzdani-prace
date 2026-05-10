@props(['collection'])

@php
  $imageUrl = $collection['image']
    ? asset('storage/' . $collection['image'])
    : asset('images/placeholder.jpg');
@endphp

<div class="mb-12 group cursor-pointer relative rounded-2xl overflow-hidden bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 shadow-sm hover:shadow-2xl transition-all duration-500 ease-out transform hover:-translate-y-1">
  <div class="grid lg:grid-cols-2 h-full">
    <div class="relative overflow-hidden lg:order-2">
      <div class="relative h-72 md:h-96 w-full">
        <img src="{{ $imageUrl }}" alt="{{ $collection['name'] ?? '' }}"
          class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
        @if(!empty($collection['overlay_color']))
          <div class="absolute inset-0 opacity-40 mix-blend-multiply transition-opacity duration-500 group-hover:opacity-60" style="background-color: {{ $collection['overlay_color'] }}"></div>
        @else
          <!-- Default subtle gradient overlay if no color specificed -->
          <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-60 transition-opacity duration-500 group-hover:opacity-80"></div>
        @endif
      </div>
    </div>

    <div class="p-8 md:p-12 flex flex-col justify-center lg:order-1 relative z-10">
      <div class="inline-flex items-center gap-2 mb-4">
        <span class="w-8 h-px bg-primary-500"></span>
        <span class="text-sm font-medium tracking-widest text-primary-500 uppercase">{{ __('blocks.collections.collection_label') ?? 'Kolekce' }}</span>
      </div>
      <h3 class="text-3xl md:text-4xl font-bold mb-4 text-gray-900 dark:text-white tracking-tight">{{ $collection['name'] ?? '' }}</h3>
      <p class="text-gray-600 dark:text-gray-400 leading-relaxed mb-8 text-lg">{{ $collection['description'] ?? '' }}</p>
      
      <div class="mt-auto">
        <a href="{{ route('collection.view', ['slug' => $collection['url'] ?? '#']) }}"
          class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-full text-white bg-gray-900 dark:bg-white dark:text-gray-900 hover:bg-primary-600 dark:hover:bg-primary-500 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
          {{ __('blocks.collections.view_collection') }}
          <svg class="ml-2 -mr-1 w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
          </svg>
        </a>
      </div>
    </div>
  </div>
</div>