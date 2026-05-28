@extends('layouts.app')
@section('titulo', 'Nueva Nota')

@section('content')

<div class="bg-white rounded-xl shadow p-6 max-w-2xl mx-auto">

    <h1 class="text-2xl font-bold text-gray-800 mb-6">Nueva Nota</h1>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700
                    rounded-lg px-4 py-3 mb-6">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('notas.store') }}">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Título
            </label>
            <input type="text" name="titulo"
                   value="{{ old('titulo') }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2
                          focus:outline-none focus:ring-2 focus:ring-green-500
                          @error('titulo') border-red-500 @enderror">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Contenido
            </label>
            <textarea name="contenido" rows="5"
                      class="w-full border border-gray-300 rounded-lg px-3 py-2
                             focus:outline-none focus:ring-2 focus:ring-green-500
                             @error('contenido') border-red-500 @enderror">{{ old('contenido') }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Categoría
            </label>
            <select name="categoria"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2
                           focus:outline-none focus:ring-2 focus:ring-green-500
                           @error('categoria') border-red-500 @enderror">
                <option value="">-- Selecciona --</option>
                @foreach(['Personal','Trabajo','Estudio','Ideas'] as $cat)
                    <option value="{{ $cat }}"
                        {{ old('categoria') == $cat ? 'selected' : '' }}>
                        {{ $cat }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-6 flex items-center gap-2">
            <input type="checkbox" name="fijada" value="1" id="fijada"
                   {{ old('fijada') ? 'checked' : '' }}
                   class="w-4 h-4 accent-green-600">
            <label for="fijada" class="text-sm text-gray-700">
                Fijar nota
            </label>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                    class="bg-green-600 text-white px-5 py-2 rounded-lg
                           hover:bg-green-700 font-medium">
                Guardar
            </button>
            <a href="{{ route('notas.index') }}"
               class="text-gray-600 px-5 py-2 rounded-lg border
                      hover:bg-gray-100">
                Cancelar
            </a>
        </div>

    </form>
</div>

@endsection