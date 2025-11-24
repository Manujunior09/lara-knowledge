<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        {{ $article->title }}
    </h2>
</x-slot>

<div>
    <p>Par {{ $article->user->name }} . {{ $article->created_at->format('d/m/Y') }}</p>
    <!-- Image de couverture -->
    @if ($article->image_path)
        <img src="{{ asset('storage/' . $article->image_path) }}" alt="Image de l'Article" class="mb-4 max-w-full h-auto">
    @endif
    <div class="prose">{!! nl2br(e($article->content)) !!}</div>
</div>
</x-app-layout>