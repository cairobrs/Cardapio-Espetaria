@extends('admin.layout')

@section('title', 'Configurações')

@section('content')
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-800 mb-2">Configurações da Espetaria</h2>
        <p class="text-gray-600">Atualize as informações gerais do seu cardápio</p>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Seção: Informações Básicas -->
            <div class="mb-8">
                <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200">Informações Básicas</h3>
                
                <!-- Nome da Espetaria -->
                <div class="mb-4">
                    <label for="business_name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nome da Espetaria <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="business_name" 
                           name="business_name" 
                           value="{{ old('business_name', $setting->business_name) }}"
                           required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('business_name') border-red-500 @enderror">
                    @error('business_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Subtítulo -->
                <div class="mb-4">
                    <label for="subtitle" class="block text-sm font-medium text-gray-700 mb-2">
                        Subtítulo
                    </label>
                    <input type="text" 
                           id="subtitle" 
                           name="subtitle" 
                           value="{{ old('subtitle', $setting->subtitle) }}"
                           placeholder="Ex: Cardápio online"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('subtitle') border-red-500 @enderror">
                    @error('subtitle')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" 
                               name="is_open" 
                               value="1"
                               {{ old('is_open', $setting->is_open) ? 'checked' : '' }}
                               class="w-4 h-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500">
                        <span class="ml-2 text-sm text-gray-700">
                            <span class="font-semibold">Aceitando pedidos agora</span> 
                            <span class="text-gray-500">(se desmarcado, aparece aviso de "fechado" no cardápio)</span>
                        </span>
                    </label>
                </div>
            </div>

            <!-- Seção: Contato -->
            <div class="mb-8">
                <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200">Contato</h3>
                
                <!-- WhatsApp -->
                <div class="mb-4">
                    <label for="whatsapp_number" class="block text-sm font-medium text-gray-700 mb-2">
                        Número do WhatsApp
                    </label>
                    <input type="text" 
                           id="whatsapp_number" 
                           name="whatsapp_number" 
                           value="{{ old('whatsapp_number', $setting->whatsapp_number) }}"
                           placeholder="5534999999999 (com DDI e DDD, sem espaços)"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('whatsapp_number') border-red-500 @enderror">
                    @error('whatsapp_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Usado nos botões de WhatsApp do cardápio</p>
                </div>

                <!-- Mensagem WhatsApp -->
                <div class="mb-4">
                    <label for="whatsapp_message" class="block text-sm font-medium text-gray-700 mb-2">
                        Mensagem Padrão do WhatsApp
                    </label>
                    <textarea id="whatsapp_message" 
                              name="whatsapp_message" 
                              rows="2"
                              placeholder="Ex: Olá, gostaria de fazer um pedido 🙂"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('whatsapp_message') border-red-500 @enderror">{{ old('whatsapp_message', $setting->whatsapp_message) }}</textarea>
                    @error('whatsapp_message')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Mensagem que aparece ao abrir o WhatsApp</p>
                </div>

                <!-- Instagram -->
                <div class="mb-4">
                    <label for="instagram" class="block text-sm font-medium text-gray-700 mb-2">
                        Instagram
                    </label>
                    <input type="text" 
                           id="instagram" 
                           name="instagram" 
                           value="{{ old('instagram', $setting->instagram) }}"
                           placeholder="@espetariadobairro"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('instagram') border-red-500 @enderror">
                    @error('instagram')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Seção: Localização -->
            <div class="mb-8">
                <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200">Localização e Horário</h3>
                
                <!-- Endereço -->
                <div class="mb-4">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                        Endereço
                    </label>
                    <input type="text" 
                           id="address" 
                           name="address" 
                           value="{{ old('address', $setting->address) }}"
                           placeholder="Ex: Rua Exemplo, 123 – Bairro Tal"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('address') border-red-500 @enderror">
                    @error('address')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Horário -->
                <div class="mb-4">
                    <label for="opening_hours" class="block text-sm font-medium text-gray-700 mb-2">
                        Horário de Funcionamento
                    </label>
                    <textarea id="opening_hours" 
                              name="opening_hours" 
                              rows="2"
                              placeholder="Ex: Terça a domingo, 18h às 23h"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('opening_hours') border-red-500 @enderror">{{ old('opening_hours', $setting->opening_hours) }}</textarea>
                    @error('opening_hours')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Seção: Personalização Visual -->
            <div class="mb-8">
                <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200">Personalização Visual</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Cor Primária -->
                    <div class="mb-4">
                        <label for="primary_color" class="block text-sm font-medium text-gray-700 mb-2">
                            Cor Primária
                        </label>
                        <div class="flex gap-2">
                            <input type="color" 
                                   id="primary_color" 
                                   name="primary_color" 
                                   value="{{ old('primary_color', $setting->primary_color ?? '#ea580c') }}"
                                   class="h-10 w-20 border border-gray-300 rounded cursor-pointer">
                            <input type="text" 
                                   value="{{ old('primary_color', $setting->primary_color ?? '#ea580c') }}"
                                   onchange="document.getElementById('primary_color').value = this.value"
                                   placeholder="#ea580c"
                                   class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('primary_color') border-red-500 @enderror">
                        </div>
                        @error('primary_color')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Usada no gradiente do cabeçalho de destaque</p>
                    </div>

                    <!-- Cor Secundária -->
                    <div class="mb-4">
                        <label for="secondary_color" class="block text-sm font-medium text-gray-700 mb-2">
                            Cor Secundária
                        </label>
                        <div class="flex gap-2">
                            <input type="color" 
                                   id="secondary_color" 
                                   name="secondary_color" 
                                   value="{{ old('secondary_color', $setting->secondary_color ?? '#dc2626') }}"
                                   class="h-10 w-20 border border-gray-300 rounded cursor-pointer">
                            <input type="text" 
                                   value="{{ old('secondary_color', $setting->secondary_color ?? '#dc2626') }}"
                                   onchange="document.getElementById('secondary_color').value = this.value"
                                   placeholder="#dc2626"
                                   class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('secondary_color') border-red-500 @enderror">
                        </div>
                        @error('secondary_color')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Usada no gradiente do cabeçalho de destaque</p>
                    </div>
                </div>
            </div>

            <!-- Botões -->
            <div class="flex gap-4 pt-4 border-t border-gray-200">
                <button type="submit" 
                        class="bg-orange-600 hover:bg-orange-700 text-white font-semibold px-6 py-3 rounded-lg transition-colors">
                    💾 Salvar Configurações
                </button>
                <a href="{{ route('admin.dashboard') }}" 
                   class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold px-6 py-3 rounded-lg transition-colors">
                    Voltar ao Dashboard
                </a>
            </div>
        </form>
    </div>
@endsection

