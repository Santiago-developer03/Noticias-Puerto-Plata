@extends('dashboard.app')
@section('content')
<div class="px-8 ">
    <h2 class="text-2xl font-medium mb-4">Crear Noticia</h2>
    <form action="{{ route('post.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
            <label for="title" class="block text-gray-700 font-medium mb-2">Título</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" class="border border-gray-400 p-2 w-full rounded-lg focus:outline-none focus:border-blue-400" autocomplete="off">
            @error('title')
                <span class="invalid-feedback text-red-400 text-sm" role="alert">
                    <b>{{ $message }}</b>
                </span>
            @enderror
        </div>
        <div class="mb-4">
            <label for="image" class="block text-gray-700 font-medium mb-2">Imagen</label>
            <img src="#" class="rounded" id="imagePreview" alt="Previsualización" style="display:none; max-width: 300px; max-height: 300px;">
            <input id="image" type="file" name="image" value="{{ old('image') }}" class="mt-2 block w-full text-sm file:mr-4 file:rounded-md file:border-0 file:bg-teal-500 file:py-2 file:px-4 file:text-sm file:font-semibold file:text-white hover:file:bg-teal-600 focus:outline-none disabled:pointer-events-none disabled:opacity-60" />
            @error('image')
                <span class="invalid-feedback text-red-400 text-sm" role="alert">
                    <b>{{ $message }}</b>
                </span>
            @enderror
        </div>
        <div class="mb-4">
            <label for="category" class="block text-gray-700 font-medium mb-2">Categoría</label>
            <select id="category" name="category" class="border border-gray-400 p-2 w-full rounded-lg focus:outline-none focus:border-blue-400">
                <option>Elegir categoría</option>
                <option value="Nacional">Nacional</option>
                <option value="Internacional">Internacional</option>
            </select>
        </div>
        <div class="mb-4">
            <label for="body" class="block text-gray-700 font-medium mb-2">Cuerpo de la noticia</label>
            <textarea id="body" name="body" class="border border-gray-400 p-2 w-full rounded-lg focus:outline-none focus:border-blue-400" rows="5">{{ old('body') }}</textarea>
            @error('body')
                <span class="invalid-feedback text-red-400 text-sm" role="alert">
                    <b>{{ $message }}</b>
                </span>
            @enderror
        </div>
        <div class="flex gap-3">
            <a href="{{ route('post.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Volver</a>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Subir noticia</button>
        </div>
    </form>
</div>
@endsection