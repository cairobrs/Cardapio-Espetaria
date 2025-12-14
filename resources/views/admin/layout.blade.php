<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Painel Admin') - Espetaria do Bairro</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    
    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    
    <!-- Cabeçalho -->
    <header class="bg-gray-800 text-white shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold">Espetaria do Bairro</h1>
                    <p class="text-sm text-gray-300">Painel Administrativo</p>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-300">
                        {{ Auth::user()->name }}
                    </span>
                    <a href="{{ url('/') }}" 
                       class="text-gray-300 hover:text-white text-sm">
                        Ver Cardápio →
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" 
                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm transition-colors">
                            Sair
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Menu de Navegação -->
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-4">
            <div class="flex gap-4">
                <a href="{{ route('admin.dashboard') }}" 
                   class="px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-orange-600 border-b-2 border-transparent hover:border-orange-600 transition-colors">
                    Dashboard
                </a>
                <a href="{{ route('admin.categories.index') }}" 
                   class="px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-orange-600 border-b-2 border-transparent hover:border-orange-600 transition-colors">
                    Categorias
                </a>
                <a href="{{ route('admin.menu-items.index') }}" 
                   class="px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-orange-600 border-b-2 border-transparent hover:border-orange-600 transition-colors">
                    Itens do Cardápio
                </a>
                <a href="{{ route('admin.settings.edit') }}" 
                   class="px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-orange-600 border-b-2 border-transparent hover:border-orange-600 transition-colors">
                    Configurações
                </a>
            </div>
        </div>
    </nav>

    <!-- Mensagens de Sucesso/Erro -->
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mx-auto container mt-4">
            <p class="font-bold">Sucesso!</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mx-auto container mt-4">
            <p class="font-bold">Erro!</p>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <!-- Conteúdo Principal -->
    <main class="container mx-auto px-4 py-8">
        @yield('content')
    </main>

    <!-- Rodapé -->
    <footer class="bg-gray-800 text-white text-center py-4 mt-12">
        <p class="text-sm text-gray-400">Painel Administrativo - Espetaria do Bairro</p>
    </footer>

</body>
</html>

