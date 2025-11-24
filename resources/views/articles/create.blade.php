<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Créer un Nouvel Article') }}
        </h2>
    </x-slot>
 
    <div class="max-w-2xl mx-auto p-4">
        <form method="POST" action="{{ route('articles.store') }}" enctype="multipart/form-data">
            @csrf
 
            <div class="mb-4">
                <x-input-label for="title" class="block text-gray-700 font-bold mb-2">Titre de l'Article:</x-input-label>
                <x-text-input type="text" name="title" id="title" class="w-full border rounded px-3 py-2" autofocus required />
            </div>
 
            {{-- imaage --}}
            <div class="mb-4">
                <x-input-label for="image" class="block text-gray-700 font-bold mb-2">Image de l'Article:</x-input-label>
                <x-text-input type="file" name="image" id="image" class="w-full border rounded px-3 py-2" />
            </div>
 
            <div class="mb-4">
                <x-input-label for="content" class="block text-gray-700 font-bold mb-2">Contenu de l'Article:</x-input-label>
                <textarea name="content" id="content" rows="6" class="w-full border rounded px-3 py-2" required></textarea>
            </div>
 
            <div class="flex justify-end">
                <x-primary-button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded hover:bg-blue-600">
                    Publier l'Article
                </x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
 