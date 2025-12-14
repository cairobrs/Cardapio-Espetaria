@extends('admin.layout')

@section('title', 'Editar Item')

@section('content')
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-800 mb-2">Editar Item do Cardápio</h2>
        <p class="text-gray-600">Atualize os dados do item</p>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('admin.menu-items.update', $item->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Categoria -->
            <div class="mb-4">
                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                    Categoria <span class="text-red-500">*</span>
                </label>
                <select id="category_id" 
                        name="category_id" 
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('category_id') border-red-500 @enderror">
                    <option value="">Selecione uma categoria</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nome -->
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Nome <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name', $item->name) }}"
                       required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Descrição -->
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                    Descrição
                </label>
                <textarea id="description" 
                          name="description" 
                          rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('description') border-red-500 @enderror">{{ old('description', $item->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Preço -->
            <div class="mb-4">
                <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                    Preço (R$) <span class="text-red-500">*</span>
                </label>
                <input type="number" 
                       id="price" 
                       name="price" 
                       value="{{ old('price', $item->price) }}"
                       step="0.01"
                       min="0"
                       required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('price') border-red-500 @enderror">
                @error('price')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tag -->
            <div class="mb-4">
                <label for="tag" class="block text-sm font-medium text-gray-700 mb-2">
                    Tag (opcional)
                </label>
                <input type="text" 
                       id="tag" 
                       name="tag" 
                       value="{{ old('tag', $item->tag) }}"
                       placeholder="Ex: Carne, Frango, Combo, Veggie"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('tag') border-red-500 @enderror">
                @error('tag')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Usado para exibir uma etiqueta colorida no cardápio</p>
            </div>

            <!-- Imagem Atual -->
            @if($item->image_path)
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Foto Atual
                    </label>
                    <div class="w-32 h-32 rounded-lg overflow-hidden border-2 border-gray-300">
                        <img src="{{ asset('storage/' . $item->image_path) }}" 
                             alt="{{ $item->name }}" 
                             class="w-full h-full object-cover">
                    </div>
                </div>
            @endif

            <!-- Nova Imagem -->
            <div class="mb-4">
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ $item->image_path ? 'Alterar Foto' : 'Adicionar Foto' }}
                </label>
                <input type="file" 
                       id="image" 
                       name="image" 
                       accept="image/*"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('image') border-red-500 @enderror">
                @error('image')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">
                    @if($item->image_path)
                        Deixe em branco para manter a foto atual.
                    @endif
                    Formatos aceitos: JPG, PNG, GIF, WebP. Tamanho máximo: 4MB
                </p>
            </div>

            <!-- Sort Order -->
            <div class="mb-4">
                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">
                    Ordem de Exibição
                </label>
                <input type="number" 
                       id="sort_order" 
                       name="sort_order" 
                       value="{{ old('sort_order', $item->sort_order) }}"
                       min="0"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('sort_order') border-red-500 @enderror">
                @error('sort_order')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Número menor aparece primeiro dentro da categoria</p>
            </div>

            <!-- Is Active -->
            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" 
                           name="is_active" 
                           value="1"
                           {{ old('is_active', $item->is_active) ? 'checked' : '' }}
                           class="w-4 h-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500">
                    <span class="ml-2 text-sm text-gray-700">Item ativo (aparece no cardápio público)</span>
                </label>
            </div>

            <!-- Botões -->
            <div class="flex gap-4">
                <button type="submit" 
                        class="bg-orange-600 hover:bg-orange-700 text-white font-semibold px-6 py-3 rounded-lg transition-colors">
                    Atualizar Item
                </button>
                <a href="{{ route('admin.menu-items.index') }}" 
                   class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold px-6 py-3 rounded-lg transition-colors">
                    Voltar
                </a>
            </div>
        </form>
    </div>
@endsection

