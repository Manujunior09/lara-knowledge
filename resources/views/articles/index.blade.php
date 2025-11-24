<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        {{ __('My Articles') }}
    </h2>
    <a href="{{ route('articles.create') }}">+ Nouvel Article</a>
</x-slot>

<div>
   @if ($articles->isEmpty())
         <p>Vous n'avez pas encore d'articles. <a href="{{ route('articles.create') }}">Créez-en un maintenant!</a></p>
    @else
    <p>Vous avez des articles </p>
   
   @endif
</div>

</x-app-layout>

