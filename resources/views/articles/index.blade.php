<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('My Articles') }}
        </h2>
        <a href="{{ route('articles.create') }}">+ Nouvel Article</a>
    </x-slot>

    <div>
        @if ($articles->isEmpty())
            <p>Vous n'avez pas encore d'articles. <a href="{{ route('articles.create') }}">Créez-en un maintenant!</a>
            </p>
        @else
            <div>
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 p-4 rounded mb-4 rounded-lg ">
                        {{ session('success') }}
                    </div>
                @endif
                    @foreach ($articles as $article)
                        <div class="mb-6 p-4 border border-gray-300 rounded-lg">
                            <h3 class="text-2xl font-bold mb-2"><a href="{{ route('articles.show', $article) }}" class="text-blue-500 hover:underline">{{ $article->title }}</a></h3>
                            <p>Par {{ $article->user->name }} . {{ $article->created_at->format('d/m/Y') }}</p>
                            {{-- @if ($article->image)
                <img src="{{ asset('storage/' . $article->image) }}" alt="Image de l'Article" class="mb-4 max-w-full h-auto">
            @endif --}}
                            <p class="text-gray-700 mb-4">{{ Str::limit($article->content, 100) }}</p>
                            {{-- <a href="{{ route('articles.show', $article) }}" class="text-blue-500 hover:underline">Lire la
                                suite</a> --}}
                        </div>
                    @endforeach
            </div>
        @endif
    </div>

</x-app-layout>
