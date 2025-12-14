<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $settings->business_name }} - Cardápio Digital</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900" rel="stylesheet" />
    
    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        html {
            scroll-behavior: smooth;
        }
        
        /* Categoria ativa na barra */
        .category-btn {
            position: relative;
            transition: all 0.2s ease;
        }
        
        .category-btn.active {
            color: #000;
        }
        
        .category-btn.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background-color: #000;
        }
        
        /* Accordion */
        .accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .accordion-content.active {
            max-height: 10000px;
        }
        
        .rotate-icon {
            transition: transform 0.3s ease;
        }
        
        .rotate-icon.rotated {
            transform: rotate(180deg);
        }
        
        /* Esconder scrollbar mas manter funcionalidade */
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        
        /* Posicionamento do logo responsivo */
        .hero-logo {
            top: calc(56px + 420px + 0px);
        }
        
        @media (min-width: 768px) {
            .hero-logo {
                top: calc(56px + 480px + 0px);
            }
        }
        
        @media (min-width: 1024px) {
            .hero-logo {
                top: calc(56px + 520px + 0px);
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    
    <!-- Barra de Navegação Superior -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-200">
        <div class="flex items-center justify-between px-4 py-3">
            <!-- Logo + Nome -->
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center border-2 border-gray-200 overflow-hidden shadow-sm">
                    @if(file_exists(public_path('images/logo.png')))
                        <img src="{{ asset('images/logo.png') }}" alt="{{ $settings->business_name }}" class="w-full h-full object-contain p-1">
                    @else
                        <span class="text-lg font-black text-transparent bg-clip-text bg-gradient-to-br from-orange-600 to-red-600">
                            {{ substr($settings->business_name, 0, 1) }}
                        </span>
                    @endif
                </div>
                <span class="font-bold text-gray-800 text-sm md:text-base uppercase">{{ $settings->business_name }}</span>
            </div>
            
            <!-- Ícone de Busca -->
            <button onclick="toggleSearch()" class="w-10 h-10 flex items-center justify-center text-gray-700 hover:text-gray-900 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </button>
        </div>
        
        <!-- Campo de Pesquisa (oculto por padrão) -->
        <div id="searchBar" class="hidden px-4 pb-3 border-t border-gray-200">
            <form onsubmit="searchItems(event)" class="flex gap-2">
                <input type="text" id="searchInput" placeholder="Pesquisar itens do cardápio..." 
                       class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors">
                    Buscar
                </button>
            </form>
        </div>
    </header>
    
    <!-- Hero com Imagem de Fundo -->
    <section class="relative w-full pt-[56px] bg-white">
        <!-- Container principal do hero com imagem -->
        <div class="relative w-full h-[420px] md:h-[480px] lg:h-[520px] overflow-hidden">
            <!-- Imagem de fundo cobrindo toda a área -->
            @if(file_exists(public_path('images/hero-bg.png')) || file_exists(public_path('images/hero-bg.jpg')))
                <img src="{{ file_exists(public_path('images/hero-bg.png')) ? asset('images/hero-bg.png') : asset('images/hero-bg.jpg') }}" alt="Background" class="absolute inset-0 w-full h-full object-cover">
            @else
                <!-- Fallback: Gradiente -->
                <div class="absolute inset-0 w-full h-full bg-gradient-to-br from-amber-500 via-orange-600 to-red-600"></div>
            @endif
            
            <!-- Overlay semi-transparente (opcional) -->
            <div class="absolute inset-0 bg-gradient-to-b from-black/10 to-black/20"></div>
        </div>
        
        <!-- Logo redondo - posicionado absolutamente FORA do container com overflow -->
        <div class="hero-logo absolute left-1/2 -translate-x-1/2 -translate-y-1/2 w-28 h-28 md:w-32 md:h-32 bg-white rounded-full shadow-2xl flex items-center justify-center p-4 border-4 border-white z-20">
            @if(file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}" alt="{{ $settings->business_name }}" class="w-full h-full object-contain">
            @else
                <span class="text-4xl md:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-br from-orange-600 to-red-600">
                    {{ substr($settings->business_name, 0, 1) }}
                </span>
            @endif
        </div>
        
        <!-- Conteúdo abaixo do banner - SEM background azul -->
        <div class="relative bg-white">
            <div class="flex flex-col items-center px-4 pt-20 md:pt-24 pb-8">
                <!-- Nome -->
                <h1 class="text-2xl md:text-3xl font-black text-gray-900 text-center mb-4 tracking-tight uppercase">
                    {{ $settings->business_name }}
                </h1>
                
                <!-- Badge Status -->
                @if($settings->is_open)
                    <div class="inline-flex items-center gap-2 bg-green-50 text-green-700 px-4 py-2 rounded-full text-sm font-semibold mb-4 border border-green-200">
                        <svg class="w-3 h-3 fill-current" viewBox="0 0 20 20">
                            <circle cx="10" cy="10" r="8"/>
                        </svg>
                        Aberto
                    </div>
                @else
                    <div class="inline-flex items-center gap-2 bg-red-50 text-red-700 px-4 py-2 rounded-full text-sm font-semibold mb-4 border border-red-200">
                        <svg class="w-3 h-3 fill-current" viewBox="0 0 20 20">
                            <circle cx="10" cy="10" r="8"/>
                        </svg>
                        Fechado
                    </div>
                @endif
                
                <!-- Horário -->
                @if($settings->opening_hours)
                    <div class="flex items-center gap-2 text-sm text-gray-600 mb-6">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ $settings->opening_hours }}</span>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Barra de Categorias Fixa -->
    <nav class="sticky top-[56px] z-40 bg-white border-b border-gray-200 shadow-sm" id="categories-nav">
        <div class="overflow-x-auto scrollbar-hide">
            <div class="flex gap-0 px-2 py-0 min-w-max">
                @foreach($categories as $category)
                    <button onclick="scrollToCategory('{{ $category->slug }}')" 
                            class="category-btn flex-shrink-0 text-gray-600 hover:text-gray-900 px-4 py-4 text-sm font-semibold transition-colors whitespace-nowrap"
                            data-category="{{ $category->slug }}">
                        {{ strtoupper($category->name) }}
                    </button>
                @endforeach
            </div>
        </div>
    </nav>

    <!-- Conteúdo Principal -->
    <main class="bg-gray-50 pb-24">
        
        @foreach($categories as $category)
            @if($category->menuItems->count() > 0)
                <!-- Categoria -->
                <div class="bg-white mb-2" id="category-{{ $category->slug }}">
                    <!-- Header da Categoria -->
                    <button onclick="toggleAccordion('{{ $category->slug }}')" 
                            class="category-header w-full flex items-center justify-between px-4 py-4 hover:bg-gray-50 transition-colors border-b border-gray-100">
                        <h2 class="text-lg md:text-xl font-bold text-gray-900">
                            {{ strtoupper($category->name) }}
                        </h2>
                        <svg class="w-5 h-5 text-gray-500 rotate-icon" id="icon-{{ $category->slug }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    
                    <!-- Conteúdo da Categoria -->
                    <div class="accordion-content" id="content-{{ $category->slug }}">
                        <div class="divide-y divide-gray-100">
                            @foreach($category->menuItems as $item)
                                <!-- Item -->
                                <div class="menu-item flex items-start gap-4 px-4 py-4 hover:bg-gray-50 transition-colors">
                                    <!-- Foto do Item -->
                                    @if($item->image_path)
                                        <div class="flex-shrink-0 w-24 h-24 md:w-28 md:h-28 rounded-lg overflow-hidden border border-gray-200">
                                            <img src="{{ asset('storage/' . $item->image_path) }}" 
                                                 alt="{{ $item->name }}" 
                                                 class="w-full h-full object-cover">
                                        </div>
                                    @else
                                        <div class="flex-shrink-0 w-24 h-24 md:w-28 md:h-28 rounded-lg overflow-hidden border border-gray-200 bg-gray-100 flex items-center justify-center">
                                            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    
                                    <div class="flex-1 min-w-0">
                                        <!-- Nome e Tag -->
                                        <div class="flex items-start gap-2 mb-1.5">
                                            <h3 class="text-base font-semibold text-gray-900">
                                                {{ $item->name }}
                                            </h3>
                                            @if($item->tag)
                                                @php
                                                    $tagColors = [
                                                        'Carne' => 'bg-red-50 text-red-700',
                                                        'Frango' => 'bg-amber-50 text-amber-700',
                                                        'Suíno' => 'bg-pink-50 text-pink-700',
                                                        'Combo' => 'bg-purple-50 text-purple-700',
                                                        'Veggie' => 'bg-green-50 text-green-700',
                                                    ];
                                                    $tagColor = $tagColors[$item->tag] ?? 'bg-gray-50 text-gray-700';
                                                @endphp
                                                <span class="flex-shrink-0 {{ $tagColor }} text-xs px-2 py-0.5 rounded font-medium">
                                                    {{ $item->tag }}
                                                </span>
                                            @endif
                                        </div>
                                        
                                        @if($item->description)
                                            <p class="text-sm text-gray-600 leading-relaxed">
                                                {{ $item->description }}
                                            </p>
                                        @endif
                                    </div>
                                    
                                    <!-- Preço -->
                                    <div class="flex-shrink-0">
                                        <div class="text-lg md:text-xl font-bold text-gray-900">
                                            R$ {{ number_format($item->price, 2, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        @endforeach

    </main>

    <!-- Botão WhatsApp Flutuante -->
    <a href="{{ $settings->whatsapp_link }}" target="_blank" 
       class="fixed bottom-6 right-6 z-50 bg-green-500 hover:bg-green-600 text-white w-14 h-14 md:w-16 md:h-16 rounded-full flex items-center justify-center shadow-2xl transition-all hover:scale-110">
        <svg class="w-7 h-7 md:w-8 md:h-8" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
        </svg>
    </a>

    <!-- Rodapé -->
    @if($settings->address || $settings->instagram)
        <footer class="bg-white border-t border-gray-200 py-8 mt-2">
            <div class="max-w-5xl mx-auto px-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-center">
                    @if($settings->address)
                        <div>
                            <div class="flex items-center justify-center gap-2 mb-2">
                                <svg class="w-5 h-5 text-gray-700" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                </svg>
                                <h3 class="font-bold text-gray-900">Endereço</h3>
                            </div>
                            <p class="text-sm text-gray-600">{{ $settings->address }}</p>
                        </div>
                    @endif
                    
                    @if($settings->instagram)
                        <div>
                            <div class="flex items-center justify-center gap-2 mb-2">
                                <svg class="w-5 h-5 text-gray-700" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                                <h3 class="font-bold text-gray-900">Instagram</h3>
                            </div>
                            <a href="https://instagram.com/{{ ltrim($settings->instagram, '@') }}" 
                               target="_blank"
                               class="text-sm text-gray-700 hover:text-gray-900 font-medium">
                                {{ $settings->instagram }}
                            </a>
                        </div>
                    @endif
                </div>
                
                <div class="text-center mt-8 pt-6 border-t border-gray-100">
                    <p class="text-xs text-gray-500">
                        {{ $settings->business_name }} © {{ date('Y') }}
                    </p>
                </div>
            </div>
        </footer>
    @endif

    <script>
        // Abrir primeira categoria automaticamente
        document.addEventListener('DOMContentLoaded', function() {
            const firstCategory = document.querySelector('[id^="content-"]');
            if (firstCategory) {
                const slug = firstCategory.id.replace('content-', '');
                toggleAccordion(slug, true);
                
                // Marcar primeiro botão como ativo
                const firstBtn = document.querySelector(`[data-category="${slug}"]`);
                if (firstBtn) firstBtn.classList.add('active');
            }
        });

        // Toggle accordion
        function toggleAccordion(slug, forceOpen = false) {
            const content = document.getElementById('content-' + slug);
            const icon = document.getElementById('icon-' + slug);
            
            if (!content) return;
            
            const isOpen = content.classList.contains('active');
            
            if (forceOpen && !isOpen) {
                content.classList.add('active');
                icon.classList.add('rotated');
                return;
            }
            
            if (isOpen) {
                content.classList.remove('active');
                icon.classList.remove('rotated');
            } else {
                content.classList.add('active');
                icon.classList.add('rotated');
            }
        }

        // Scroll para categoria
        function scrollToCategory(slug) {
            const category = document.getElementById('category-' + slug);
            const nav = document.getElementById('categories-nav');
            
            if (category && nav) {
                const navHeight = nav.offsetHeight;
                const elementPosition = category.getBoundingClientRect().top + window.pageYOffset;
                const offsetPosition = elementPosition - navHeight - 1;
                
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
                
                // Abrir categoria
                toggleAccordion(slug, true);
                
                // Atualizar botão ativo
                document.querySelectorAll('.category-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                
                const activeBtn = document.querySelector(`[data-category="${slug}"]`);
                if (activeBtn) activeBtn.classList.add('active');
            }
        }

        // Observador para destacar categoria visível
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && entry.intersectionRatio > 0.5) {
                    const slug = entry.target.id.replace('category-', '');
                    
                    document.querySelectorAll('.category-btn').forEach(btn => {
                        btn.classList.remove('active');
                    });
                    
                    const btn = document.querySelector(`[data-category="${slug}"]`);
                    if (btn) btn.classList.add('active');
                }
            });
        }, { threshold: 0.5 });

        document.querySelectorAll('[id^="category-"]').forEach(el => {
            observer.observe(el);
        });

        // Função para mostrar/ocultar barra de pesquisa
        function toggleSearch() {
            const searchBar = document.getElementById('searchBar');
            searchBar.classList.toggle('hidden');
            
            if (!searchBar.classList.contains('hidden')) {
                document.getElementById('searchInput').focus();
            }
        }

        // Função de pesquisa
        function searchItems(event) {
            event.preventDefault();
            const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
            
            if (!searchTerm) {
                // Se vazio, mostrar todos os itens
                document.querySelectorAll('.menu-item').forEach(item => {
                    item.style.display = '';
                });
                return;
            }
            
            // Fechar todas as categorias primeiro
            document.querySelectorAll('.accordion-content').forEach(content => {
                content.classList.add('active');
            });
            
            // Buscar em todos os itens
            let foundAny = false;
            document.querySelectorAll('.menu-item').forEach(item => {
                const itemName = item.querySelector('h3')?.textContent.toLowerCase() || '';
                const itemDesc = item.querySelector('p')?.textContent.toLowerCase() || '';
                
                if (itemName.includes(searchTerm) || itemDesc.includes(searchTerm)) {
                    item.style.display = '';
                    foundAny = true;
                    // Abrir a categoria pai
                    const category = item.closest('[id^="category-"]');
                    if (category) {
                        const slug = category.id.replace('category-', '');
                        toggleAccordion(slug, true);
                    }
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Scroll para o primeiro resultado
            if (foundAny) {
                const firstVisible = document.querySelector('.menu-item[style=""]');
                if (firstVisible) {
                    firstVisible.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        }
    </script>

</body>
</html>
