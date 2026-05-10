@props([
  'limit' => 4,
  'title' => __('blocks.collections.no_title'),
  'description' => __('blocks.collections.no_description'),
  'collections' => []
])

<section class="py-20 bg-gray-100">
  <div class="container mx-auto px-4">
    <div class="text-center mb-16">
      <h2 class="text-3xl md:text-4xl font-bold mb-4">{{ $title }}</h2>
      <p class="text-lg text-gray-600 max-w-2xl mx-auto">{!! $description !!}</p>
    </div>

    {{-- Large standalone collections --}}
    @foreach ($collections as $collection)
      @if ($collection['is_large'])
        <x-filament-fabricator.components.collection-card.large :collection="$collection" />
      @endif
    @endforeach

    {{-- Small grid collections --}}
    <div class="grid md:grid-cols-2 gap-8">
      @foreach ($collections as $collection)
        @if (! $collection['is_large'])
          <x-filament-fabricator.components.collection-card.small :collection="$collection" />
        @endif
      @endforeach
    </div>


  </div>
</section>
