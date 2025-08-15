@extends('dashboard.app')
@section('content')
<div class="px-8 ">
    <h2 class="text-2xl font-medium mb-4">Crear Usuario</h2>
    <form action="{{ route('profile.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-medium mb-2">Nombre Completo</label>
            <input type="text" id="name" name="name" class="border border-gray-400 p-2 w-full rounded-lg focus:outline-none focus:border-blue-400" autocomplete="off">
            @error('name')
                <span class="invalid-feedback text-red-400 text-sm" role="alert">
                    <b>{{ $message }}</b>
                </span>
            @enderror
        </div>
        <div class="mb-4">
            <label for="email" class="block text-gray-700 font-medium mb-2">Correo Electrónico</label>
            <input type="email" id="email" name="email" class="border border-gray-400 p-2 w-full rounded-lg focus:outline-none focus:border-blue-400" autocomplete="off">
            @error('email')
                <span class="invalid-feedback text-red-400 text-sm" role="alert">
                    <b>{{ $message }}</b>
                </span>
            @enderror
        </div>
        <div class="mb-4">
            <label for="password" class="block text-gray-700 font-medium mb-2">Contraseña</label>
            <input type="password" id="password" name="password" class="border border-gray-400 p-2 w-full rounded-lg focus:outline-none focus:border-blue-400" autocomplete="off">
            @error('password')
                <span class="invalid-feedback text-red-400 text-sm" role="alert">
                    <b>{{ $message }}</b>
                </span>
            @enderror
        </div>
        <div class="mb-4">
            <label for="password-confirm" class="block text-gray-700 font-medium mb-2">Confirmar Contraseña</label>
            <input type="password" id="password-confirm" name="password_confirmation" class="border border-gray-400 p-2 w-full rounded-lg focus:outline-none focus:border-blue-400" autocomplete="off">
            @error('password-confirmation')
                <span class="invalid-feedback text-red-400 text-sm" role="alert">
                    <b>{{ $message }}</b>
                </span>
            @enderror
        </div>
        <div class="mb-4">
            <label for="avatar" class="block text-gray-700 font-medium mb-2">Foto de Perfil</label>
            <img src="#" class="rounded" id="imagePreview" alt="Previsualización" style="display:none; max-width: 150px; max-height: 150px;">
            <input id="avatar" type="file" name="avatar" class="mt-2 block w-full text-sm file:mr-4 file:rounded-md file:border-0 file:bg-teal-500 file:py-2 file:px-4 file:text-sm file:font-semibold file:text-white hover:file:bg-teal-600 focus:outline-none disabled:pointer-events-none disabled:opacity-60" />
            @error('avatar')
                <span class="invalid-feedback text-red-400 text-sm" role="alert">
                    <b>{{ $message }}</b>
                </span>
            @enderror
        </div>
        <div class="mb-4">
            <label for="role" class="block text-gray-700 font-medium mb-2">Rol</label>
            <select id="role" name="role" class="border border-gray-400 p-2 w-full rounded-lg focus:outline-none focus:border-blue-400">
                <option>Elegir rol</option>
                <option value="Administrador">Administrador</option>
                <option value="Editor">Editor</option>
            </select>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('post.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Volver</a>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Crear Usuario</button>
        </div>
    </form>
</div>
@endsection