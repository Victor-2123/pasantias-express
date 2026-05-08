<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Alumno · Pasantías Express</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
        .gradient-blue { background: linear-gradient(135deg, #2563EB 0%, #1E40AF 100%); }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen text-slate-800 flex" x-data="dashboardData()">

    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-slate-200 min-h-screen flex flex-col shadow-sm fixed z-10">
        <div class="p-6 border-b border-slate-100 flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-md">
                <i data-lucide="rocket" class="w-6 h-6"></i>
            </div>
            <span class="font-extrabold text-lg text-slate-900 tracking-tight">Pasantías<span class="text-blue-600">Express</span></span>
        </div>

        <nav class="flex-1 p-4 space-y-2">
            <template x-for="item in navItems" :key="item.id">
                <button @click="activeTab = item.id" 
                        :class="activeTab === item.id ? 'bg-blue-50 text-blue-700 border-r-4 border-blue-600 font-bold' : 'text-slate-600 hover:bg-slate-50 border-r-4 border-transparent'"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-l-xl font-medium text-sm transition-all duration-200">
                    <i :data-lucide="item.icon" class="w-5 h-5" :class="activeTab === item.id ? 'text-blue-600' : 'text-slate-400'"></i>
                    <span x-text="item.label"></span>
                </button>
            </template>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 ml-64 flex flex-col min-h-screen">
        <!-- Top Bar -->
        <header class="bg-white border-b border-slate-200 h-20 px-8 flex items-center justify-between sticky top-0 z-20 shadow-sm">
            <div class="flex items-center gap-4">
                <h1 class="text-2xl font-bold text-slate-900 capitalize" x-text="activeTab === 'perfil' ? 'Configuración de Perfil' : activeTab"></h1>
            </div>
            
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-2 bg-blue-50 px-3 py-1.5 rounded-full border border-blue-100 hidden sm:flex">
                    <div class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></div>
                    <span class="text-xs font-semibold text-blue-700 uppercase tracking-wide">Alumno</span>
                </div>
                
                <!-- Notificaciones -->
                <div class="relative" @click.outside="notificationsOpen = false">
                    <button @click="notificationsOpen = !notificationsOpen" class="relative p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-full transition-colors focus:outline-none">
                        <i data-lucide="bell" class="w-5 h-5"></i>
                        <span x-show="notificaciones.length > 0" class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white animate-pulse"></span>
                    </button>

                    <div x-show="notificationsOpen" x-cloak
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-slate-100 py-3 z-50 overflow-hidden">
                        <div class="px-4 pb-2 border-b border-slate-100 flex justify-between items-center mb-2">
                            <h3 class="font-bold text-slate-900">Notificaciones</h3>
                            <span class="text-[10px] font-bold bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full"><span x-text="notificaciones.length"></span> Nuevas</span>
                        </div>
                        <div class="max-h-64 overflow-y-auto">
                            <template x-for="notif in notificaciones" :key="notif.id">
                                <div class="px-4 py-3 hover:bg-slate-50 cursor-pointer transition-colors border-l-4 relative group" 
                                     :class="{
                                        'border-orange-500 bg-orange-50/30': notif.color === 'naranja',
                                        'border-purple-500 bg-purple-50/30': notif.color === 'morado',
                                        'border-blue-500 bg-blue-50/30': notif.color === 'azul'
                                     }">
                                    <button @click.stop="dismissNotificacion(notif.id)" class="absolute right-3 top-3 opacity-0 group-hover:opacity-100 transition-opacity text-slate-400 hover:text-slate-600 focus:outline-none">
                                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                    </button>
                                    <p class="text-sm font-bold text-slate-900 mb-0.5 flex items-center gap-2 pr-6">
                                        <span class="w-2 h-2 rounded-full shrink-0" :class="{
                                            'bg-orange-500': notif.color === 'naranja',
                                            'bg-purple-500': notif.color === 'morado',
                                            'bg-blue-500': notif.color === 'azul'
                                        }"></span>
                                        <span x-text="notif.tipo.toUpperCase()"></span>
                                    </p>
                                    <p class="text-xs text-slate-500" x-text="notif.mensaje"></p>
                                </div>
                            </template>
                            <template x-if="notificaciones.length === 0">
                                <div class="px-4 py-8 text-center text-slate-500">
                                    <i data-lucide="check-circle-2" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                                    <p class="text-sm font-semibold">Estás al día.</p>
                                    <p class="text-xs">No hay notificaciones pendientes</p>
                                </div>
                            </template>
                        </div>
                        <template x-if="notificaciones.length > 0">
                            <div class="px-4 pt-3 pb-1 border-t border-slate-100 mt-1 bg-white">
                                <button @click="dismissNotificacion()" class="w-full text-center text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors py-1">Marcar todo como leído</button>
                            </div>
                        </template>
                    </div>
                </div>
                
                <div class="w-px h-6 bg-slate-200"></div>

                <!-- Profile Dropdown -->
                <div class="relative" @click.outside="profileMenuOpen = false">
                    <button @click="profileMenuOpen = !profileMenuOpen" class="flex items-center gap-3 hover:bg-slate-50 p-1.5 rounded-full transition-colors focus:outline-none">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-600 to-blue-500 flex items-center justify-center text-white font-bold shadow-md border-2 border-white ring-2 ring-blue-100 overflow-hidden">
                            <template x-if="profilePhotoUrl">
                                <img :src="profilePhotoUrl" class="w-full h-full object-cover" alt="Profile">
                            </template>
                            <template x-if="!profilePhotoUrl">
                                <span x-text="name.charAt(0).toUpperCase()"></span>
                            </template>
                        </div>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400"></i>
                    </button>
                    
                    <div x-show="profileMenuOpen" x-cloak
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-72 bg-white rounded-xl shadow-xl border border-slate-100 py-2 z-50 overflow-hidden">
                        
                        <!-- Tarjeta de presentación -->
                        <div class="p-5 bg-gradient-to-br from-slate-50 to-blue-50 border-b border-slate-100 mb-2 relative">
                            <div class="absolute right-2 top-2 opacity-10"><i data-lucide="award" class="w-16 h-16"></i></div>
                            <div class="relative z-10 flex items-center gap-4 mb-3">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-600 to-blue-500 flex shrink-0 items-center justify-center text-white font-bold shadow-md border-2 border-white overflow-hidden">
                                    <template x-if="profilePhotoUrl">
                                        <img :src="profilePhotoUrl" class="w-full h-full object-cover" alt="Profile">
                                    </template>
                                    <template x-if="!profilePhotoUrl">
                                        <span x-text="name.charAt(0).toUpperCase()"></span>
                                    </template>
                                </div>
                                <div>
                                    <p class="text-base font-bold text-slate-900 mb-0.5" x-text="name"></p>
                                    <p class="text-xs font-medium text-slate-500" x-text="email"></p>
                                </div>
                            </div>
                            <div class="relative z-10">
                                
                                <div class="bg-white/60 p-2 rounded-lg border border-white/80 shadow-sm backdrop-blur-sm mb-3">
                                    <div class="flex items-center justify-between text-xs font-bold mb-1.5">
                                        <span class="flex items-center gap-1.5 text-yellow-600">
                                            <i data-lucide="award" class="w-3.5 h-3.5"></i> Nivel de Talento: Oro
                                        </span>
                                        <span class="text-blue-600" x-text="progress + '%'"></span>
                                    </div>
                                    <div class="w-full bg-slate-200 h-1.5 rounded-full overflow-hidden">
                                        <div class="bg-gradient-to-r from-yellow-400 to-yellow-500 h-full rounded-full transition-all duration-1000" :style="`width: ${progress}%`"></div>
                                    </div>
                                </div>

                                <div class="flex items-center text-xs font-semibold">
                                    <span class="text-blue-700 bg-blue-100 px-2.5 py-1 rounded-md border border-blue-200 flex items-center gap-1.5 w-full justify-center">
                                        <i data-lucide="compass" class="w-3.5 h-3.5"></i> Interés: Por definir
                                    </span>
                                </div>
                            </div>
                        </div>

                        <button @click="activeTab = 'perfil'; profileMenuOpen = false" class="w-full text-left px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-600 flex items-center gap-3 transition-colors">
                            <i data-lucide="settings" class="w-4 h-4"></i> Configurar Perfil
                        </button>
                        <button @click="openEvolutionModal(); profileMenuOpen = false" class="w-full text-left px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-600 flex items-center gap-3 transition-colors">
                            <i data-lucide="line-chart" class="w-4 h-4"></i> 📊 Ver Evolución Vocacional
                        </button>
                        <div class="border-t border-slate-100 my-2"></div>
                        <form action="{{ route('auth.logout') }}" method="POST" class="block w-full">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center gap-2 font-medium">
                                <i data-lucide="log-out" class="w-4 h-4"></i> Cerrar Sesión
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <div class="p-8">
            <!-- TAB INICIO -->
            <div x-show="activeTab === 'inicio'" x-cloak class="space-y-6">
                <!-- Hero -->
                <div class="bg-gradient-to-br from-slate-900 to-blue-900 rounded-3xl p-10 text-white shadow-xl shadow-blue-900/10 relative overflow-hidden">
                    <div class="absolute -right-20 -top-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                    <div class="absolute right-10 bottom-0 w-40 h-40 bg-blue-400/20 rounded-full blur-2xl"></div>
                    
                    <!-- Ilustración minimalista (Outline/Geométrica) -->
                    <div class="absolute right-0 bottom-0 h-full w-1/3 hidden lg:flex items-center justify-center opacity-40 pointer-events-none">
                        <svg class="w-full h-full text-white/50" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="100" cy="100" r="80" stroke="currentColor" stroke-width="2" stroke-dasharray="8 8"/>
                            <rect x="50" y="50" width="100" height="100" stroke="currentColor" stroke-width="2" transform="rotate(45 100 100)"/>
                            <path d="M100 20 L100 180 M20 100 L180 100" stroke="currentColor" stroke-width="1" stroke-opacity="0.5"/>
                            <circle cx="100" cy="100" r="40" stroke="currentColor" stroke-width="2"/>
                            <circle cx="100" cy="100" r="10" fill="currentColor"/>
                        </svg>
                    </div>

                    <div class="relative z-10">
                        <span class="inline-block px-3 py-1 bg-white/20 rounded-full text-sm font-semibold tracking-wide backdrop-blur-sm mb-4">
                            Alumno
                        </span>
                        <h2 class="text-4xl font-bold mb-3 tracking-tight">¡Hola, {{ $user->name ?? 'Víctor Mandujano Bautista' }}!</h2>
                        <p class="text-white/80 text-lg max-w-2xl">Bienvenido a tu portal de desarrollo profesional. Explora carreras, conéctate con las mejores empresas locales y pon a prueba tus habilidades.</p>
                        
                        @if($testCompleted)
                        <a href="{{ route('dashboard.alumno') }}#retos" 
                           @click.prevent="activeTab = 'retos'; window.scrollTo({top: 0, behavior: 'smooth'})"
                           class="inline-block mt-6 bg-white text-slate-900 px-8 py-3 rounded-2xl font-bold shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                            Empezar Retos 🚀
                        </a>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Action Card dinámico -->
                    @if(!$testCompleted)
                    <div class="lg:col-span-2 bg-white border-2 border-blue-100 rounded-3xl p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group h-full">
                        <div class="absolute left-0 top-0 bottom-0 w-2 bg-blue-500"></div>
                        <div class="flex items-center gap-6 relative z-10">
                            <div class="w-16 h-16 bg-blue-50 rounded-full flex shrink-0 items-center justify-center text-blue-600 group-hover:scale-110 transition-transform">
                                <i data-lucide="compass" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-slate-900 mb-1">Aún no has completado el test vocacional</h3>
                                <p class="text-slate-500">¡Descubre qué área va contigo! Recibirás retos y recomendaciones personalizadas.</p>
                            </div>
                        </div>
                        <a href="{{ route('test.show') }}" class="bg-blue-600 shrink-0 text-white px-6 py-3 rounded-xl font-semibold shadow-lg shadow-blue-600/30 transition-all flex items-center gap-2 hover:bg-blue-500 hover:-translate-y-1 hover:shadow-xl relative z-10">
                            <i data-lucide="play-circle" class="w-5 h-5"></i> Hacer Test Vocacional
                        </a>
                    </div>
                    @else
                    @php
                        $areaConfig = [
                            'Ingeniería'      => [
                                'bg' => 'from-blue-600 to-blue-800',    
                                'text' => 'text-blue-100',  
                                'badge' => 'bg-blue-500/30', 
                                'icon' => 'cpu',
                                'msg' => 'Diseña el futuro mediante soluciones innovadoras. ¡Tus retos técnicos ya están listos para ser resueltos!',
                                'top_carreras' => ['Ing. en Sistemas', 'Ing. Industrial', 'Desarrollo de Software'],
                                'score' => 88
                            ],
                            'Salud'           => [
                                'bg' => 'from-emerald-500 to-green-700',
                                'text' => 'text-green-100', 
                                'badge' => 'bg-green-500/30',
                                'icon' => 'heart-pulse',
                                'msg' => 'Tu vocación es preservar la vida y el bienestar. Descubre retos médicos y de cuidado diseñados especialmente para ti.',
                                'top_carreras' => ['Médico Cirujano', 'Enfermería', 'Psicología'],
                                'score' => 92
                            ],
                            'Negocios'        => [
                                'bg' => 'from-amber-500 to-yellow-600', 
                                'text' => 'text-yellow-100',
                                'badge' => 'bg-yellow-500/30',
                                'icon' => 'trending-up',
                                'msg' => 'Liderazgo, estrategia y visión empresarial. Tienes madera para los negocios, enfrenta tus primeros desafíos.',
                                'top_carreras' => ['Admin. de Empresas', 'Contaduría', 'Negocios Internacionales'],
                                'score' => 85
                            ],
                            'Artes/Educación' => [
                                'bg' => 'from-purple-600 to-violet-800',
                                'text' => 'text-purple-100',
                                'badge' => 'bg-purple-500/30',
                                'icon' => 'palette',
                                'msg' => 'La creatividad y la enseñanza son tu fuerte. Inspira al mundo con tus ideas resolviendo estos retos creativos.',
                                'top_carreras' => ['Diseño Gráfico', 'Arquitectura', 'Educación'],
                                'score' => 90
                            ],
                        ];
                        $cfg = $areaConfig[$vocationalArea] ?? $areaConfig['Ingeniería'];
                    @endphp
                    <div class="lg:col-span-2 bg-gradient-to-br {{ $cfg['bg'] }} rounded-3xl p-8 text-white relative overflow-hidden shadow-xl flex flex-col justify-center h-full">
                        <div class="absolute -right-8 -top-8 w-40 h-40 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
                        <div class="absolute -right-10 -bottom-10 opacity-[0.07] pointer-events-none transform -rotate-12">
                            <i data-lucide="{{ $cfg['icon'] }}" class="w-80 h-80"></i>
                        </div>
                        
                        <div class="relative z-10 grid grid-cols-1 md:grid-cols-2 gap-8 items-center h-full">
                            <!-- Columna Izquierda -->
                            <div class="flex flex-col justify-center h-full">
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="w-14 h-14 {{ $cfg['badge'] }} rounded-full flex shrink-0 items-center justify-center backdrop-blur-sm border border-white/20 shadow-inner">
                                        <i data-lucide="{{ $cfg['icon'] }}" class="w-7 h-7"></i>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] font-bold uppercase tracking-widest opacity-80 mb-0.5">Tu Perfil Vocacional</span>
                                        <h3 class="text-3xl font-black leading-none">{{ $vocationalArea }}</h3>
                                    </div>
                                </div>
                                <p class="{{ $cfg['text'] }} text-sm leading-relaxed mb-6">{{ $cfg['msg'] }}</p>
                                
                                <div class="mt-auto">
                                    <a href="{{ route('test.show') }}" class="inline-flex items-center gap-2 text-white/80 hover:text-white text-sm font-bold transition-colors group bg-white/10 hover:bg-white/20 px-4 py-2 rounded-xl backdrop-blur-sm border border-white/10">
                                        <i data-lucide="eye" class="w-4 h-4"></i> Ver test completo
                                    </a>
                                </div>
                            </div>

                            <!-- Columna Derecha -->
                            <div class="flex flex-col justify-center h-full border-t md:border-t-0 md:border-l border-white/10 pt-6 md:pt-0 md:pl-8">
                                <div class="mb-6">
                                    <h4 class="text-[11px] font-bold uppercase tracking-wider text-white/80 mb-3 flex items-center gap-2">
                                        <i data-lucide="award" class="w-4 h-4 text-yellow-300"></i> Top Carreras para ti
                                    </h4>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($cfg['top_carreras'] as $carrera)
                                            <span class="px-3 py-1.5 rounded-lg {{ $cfg['badge'] }} border border-white/20 text-xs font-semibold backdrop-blur-sm shadow-sm hover:scale-105 transition-transform cursor-default">{{ $carrera }}</span>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="bg-black/10 rounded-2xl p-4 border border-white/10 backdrop-blur-sm">
                                    <div class="flex justify-between items-end mb-2">
                                        <span class="text-[10px] font-bold text-white/70 uppercase tracking-widest">Puntaje de Afinidad</span>
                                        <span class="text-xl font-black text-white leading-none">{{ $cfg['score'] }}%</span>
                                    </div>
                                    <div class="w-full bg-black/20 h-2 rounded-full overflow-hidden shadow-inner">
                                        <div class="bg-white h-full rounded-full relative overflow-hidden transition-all duration-1000" style="width: {{ $cfg['score'] }}%">
                                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/50 to-transparent w-full animate-pulse"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Status Cards (1 columna) -->
                    @if($hasCompletedTest)
                    <div class="lg:col-span-1 flex flex-col gap-4">
                        <div class="bg-white border border-slate-200 rounded-2xl p-4 flex items-center gap-4 hover:border-blue-300 transition-colors cursor-pointer group shadow-sm" @click="activeTab = 'retos'">
                            <div class="w-11 h-11 shrink-0 rounded-xl bg-slate-50 text-slate-400 group-hover:bg-blue-50 group-hover:text-blue-600 flex items-center justify-center transition-colors">
                                <i data-lucide="target" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Retos completados</p>
                                <p class="text-xl font-black text-slate-900 leading-none"><span x-text="retosEnviados"></span><span class="text-xs font-bold text-slate-400">/<span x-text="retos.length"></span></span></p>
                            </div>
                        </div>
                        <div class="bg-white border border-slate-200 rounded-2xl p-4 flex items-center gap-4 hover:border-green-300 transition-colors cursor-pointer group shadow-sm" @click="activeTab = 'retos'">
                            <div class="w-11 h-11 shrink-0 rounded-xl bg-slate-50 text-slate-400 group-hover:bg-green-50 group-hover:text-green-600 flex items-center justify-center transition-colors">
                                <i data-lucide="shield-check" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Retos Revisados</p>
                                <p class="text-xl font-black text-slate-900 leading-none"><span x-text="retosRevisados"></span></p>
                            </div>
                        </div>
                        <div class="bg-white border border-slate-200 rounded-2xl p-4 flex items-center gap-4 hover:border-amber-300 transition-colors cursor-pointer group shadow-sm" @click="activeTab = 'retos'">
                            <div class="w-11 h-11 shrink-0 rounded-xl bg-slate-50 text-slate-400 group-hover:bg-amber-50 group-hover:text-amber-600 flex items-center justify-center transition-colors">
                                <i data-lucide="timer" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Retos en Progreso</p>
                                <p class="text-xl font-black text-slate-900 leading-none">
                                    <span x-text="retosActivos.filter(r => r.status === 'progreso').length"></span><span class="text-xs font-bold text-slate-400">/3</span>
                                </p>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="lg:col-span-1 flex flex-col items-center justify-center p-8 text-center bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200 text-slate-500 h-full shadow-inner">
                        <div class="w-14 h-14 bg-slate-100 rounded-full flex items-center justify-center mb-4">
                            <i data-lucide="lock" class="w-7 h-7 text-slate-400"></i>
                        </div>
                        <p class="font-bold text-sm text-slate-600">Completa tu test para desbloquear tus métricas de progreso</p>
                    </div>
                    @endif
                </div>

                <!-- Visto recientemente (dinámico) -->
                <div class="pt-4">
                    <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <i data-lucide="clock-4" class="w-5 h-5 text-blue-600"></i> Visto recientemente
                    </h3>

                    <!-- Dynamic career views -->
                    <div class="flex overflow-x-auto gap-4 pb-4 snap-x hide-scrollbar">
                        <template x-if="recentActivities.length === 0">
                            <div class="min-w-[280px] bg-white border border-dashed border-slate-200 rounded-2xl p-5 snap-start flex flex-col items-center justify-center text-center text-slate-400">
                                <i data-lucide="eye-off" class="w-8 h-8 mb-2 text-slate-300"></i>
                                <p class="text-sm font-medium">Aún no has visto ninguna carrera.<br>¡Explora el catálogo!</p>
                            </div>
                        </template>
                        <template x-for="act in recentActivities.slice(0, 3)" :key="act.nombre + act.viewed_at">
                            <div @click="
                                     if(act.type === 'empresa') {
                                         openEmpresaModal(empresas.find(e => e.nombre === act.nombre) || { nombre: act.nombre, area: act.area, logo: '🏢' })
                                     } else if (act.type === 'reto') {
                                         openRetoModal(retos.find(r => r.titulo === act.nombre) || { titulo: act.nombre, carrera: act.area, dif: 'Media', cat: 'General' })
                                     } else {
                                         openCarreraModal(carreras.find(c => c.nombre === act.nombre) || { nombre: act.nombre, area: act.area, unis: act.unis ? act.unis.split(', ') : [] })
                                     }
                                 "
                                 class="min-w-[280px] bg-white border border-slate-200 rounded-2xl p-5 snap-start hover:shadow-md transition-all cursor-pointer border-l-4 active:scale-[0.98]"
                                 :class="act.type === 'empresa' ? 'border-l-purple-500' : (act.type === 'reto' ? 'border-l-orange-500' : 'border-l-blue-500')">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="p-2 rounded-lg"
                                         :class="act.type === 'empresa' ? 'bg-purple-50 text-purple-600' : (act.type === 'reto' ? 'bg-orange-50 text-orange-600' : 'bg-blue-50 text-blue-600')">
                                        <template x-if="act.type === 'empresa'">
                                            <i data-lucide="building-2" class="w-4 h-4"></i>
                                        </template>
                                        <template x-if="act.type === 'reto'">
                                            <i data-lucide="trophy" class="w-4 h-4"></i>
                                        </template>
                                        <template x-if="act.type === 'carrera'">
                                            <i data-lucide="book-open" class="w-4 h-4"></i>
                                        </template>
                                    </div>
                                    <span class="text-xs font-bold text-slate-400 uppercase" x-text="act.type"></span>
                                </div>
                                <p class="font-bold text-slate-900 mb-1 truncate" x-text="act.nombre"></p>
                                <p class="text-sm text-slate-500" x-text="act.unis || act.area"></p>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- TAB CARRERAS -->
            <div x-show="activeTab === 'carreras'" x-cloak class="space-y-6">
                <div class="flex flex-col md:flex-row justify-between gap-4 mb-6">
                    <div class="relative w-full md:w-96">
                        <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>
                        <input type="text" x-model="carrerasSearch" placeholder="Buscar por carrera o universidad..." class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all shadow-sm">
                    </div>
                </div>

                <!-- Tabs Area -->
                <div class="flex flex-wrap gap-2 mb-6 border-b border-slate-200 pb-2">
                    <template x-for="area in areas">
                        <button @click="carrerasArea = area" 
                                :class="carrerasArea === area ? 'bg-blue-600 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                                class="px-5 py-2 rounded-full text-sm font-semibold transition-all">
                            <span x-text="area"></span>
                        </button>
                    </template>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 transition-all duration-500">
                    <template x-for="carrera in filteredCarreras" :key="carrera.nombre">
                        <div @click="openCarreraModal(carrera)"
                             class="bg-white border rounded-2xl p-6 flex flex-col h-full transition-all duration-500 hover:-translate-y-1.5 animate-fade-in-up group cursor-pointer active:scale-[0.98]"
                             :class="carrerasArea === 'Todas' && carrera.area === vocationalArea ? 'border-yellow-400 shadow-yellow-100 shadow-lg ring-1 ring-yellow-50' : 'border-slate-200 hover:border-blue-200 hover:shadow-xl'">
                            <div class="flex justify-between items-start mb-4">
                                <div class="w-12 h-12 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform"
                                     :class="areaColors[carrera.area]?.iconBg || 'bg-blue-50 text-blue-600'">
                                    <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                                </div>
                                <div class="flex flex-col items-end gap-2">
                                    <span class="text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider"
                                          :class="areaColors[carrera.area]?.badge || 'bg-slate-100 text-slate-600'"
                                          x-text="carrera.area"></span>
                                    <!-- Badge de Sugerencia -->
                                    <template x-if="carrerasArea === 'Todas' && carrera.area === vocationalArea">
                                        <span class="text-[10px] font-black bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full flex items-center gap-1 shadow-sm">
                                            ⭐ Sugerencia para ti
                                        </span>
                                    </template>
                                </div>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-6 flex-1 group-hover:text-blue-600 transition-colors" x-text="carrera.nombre"></h3>
                            <div class="mt-auto">
                                <p class="text-[10px] text-slate-400 mb-2 font-bold uppercase tracking-wider">Disponible en:</p>
                                <div class="flex flex-wrap gap-1.5">
                                    <template x-for="uni in carrera.unis">
                                        <span class="text-xs font-semibold px-2 py-1 bg-slate-50 border border-slate-200 text-slate-700 rounded-md" x-text="uni"></span>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
                <div x-show="filteredCarreras.length === 0" class="text-center py-12 text-slate-500 bg-white rounded-2xl border border-slate-200 border-dashed">
                    <i data-lucide="inbox" class="w-12 h-12 mx-auto mb-3 text-slate-300"></i>
                    <p>No se encontraron carreras con esa búsqueda.</p>
                </div>
            </div>

            <!-- TAB EMPRESAS -->
            <div x-show="activeTab === 'empresas'" x-cloak class="space-y-6">
                <p class="text-slate-500 text-lg mb-6">Conecta con empresas globales y locales que ofrecen pasantías.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <template x-for="empresa in empresas" :key="empresa.nombre">
                        <div @click="openEmpresaModal(empresa)"
                             class="bg-white rounded-2xl p-6 border-l-4 border border-slate-100 hover:shadow-xl transition-all group flex flex-row gap-5 items-start cursor-pointer active:scale-[0.99] relative overflow-hidden"
                             :class="empresa.borderL || 'border-l-blue-500'">

                            <!-- Subtle bg glow -->
                            <div class="absolute -right-8 -top-8 w-32 h-32 rounded-full opacity-5 pointer-events-none"
                                 :class="empresa.glowBg || 'bg-blue-500'"></div>

                            <!-- Logo -->
                            <div class="w-16 h-16 shrink-0 rounded-2xl flex items-center justify-center text-2xl font-black text-white shadow-md group-hover:scale-105 transition-transform"
                                 :class="empresa.logoBg || 'bg-blue-600'"
                                 x-text="empresa.logo"></div>

                            <div class="flex-1 min-w-0">
                                <!-- Name + badges row -->
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <h3 class="text-lg font-bold text-slate-900 truncate" x-text="empresa.nombre"></h3>
                                    <template x-if="empresa.premium">
                                        <span class="inline-flex items-center gap-1 bg-gradient-to-r from-amber-400 to-yellow-500 text-yellow-900 text-[10px] font-black px-2 py-0.5 rounded-full shadow-sm shrink-0">
                                            <i data-lucide="star" class="w-3 h-3 fill-current"></i> Partner Premium
                                        </span>
                                    </template>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider shrink-0"
                                          :class="empresa.areaBadge || 'bg-slate-100 text-slate-600'"
                                          x-text="empresa.area"></span>
                                </div>

                                <p class="text-slate-500 text-sm leading-relaxed mb-3 line-clamp-2" x-text="empresa.desc"></p>

                                <button class="text-sm font-semibold flex items-center gap-1.5 transition-colors"
                                        :class="empresa.linkColor || 'text-blue-600 hover:text-blue-800'">
                                    Mostrar Información <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div x-show="activeTab === 'retos'" x-cloak class="space-y-6">
                <p class="text-slate-500 text-lg mb-6"><span x-text="retos.length">30</span> desafíos vinculados a carreras reales. Gana experiencia y badges.</p>

                <div class="flex flex-col md:flex-row justify-between gap-4 mb-6">
                    <div class="relative w-full md:w-96">
                        <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>
                        <input type="text" x-model="retosSearch" placeholder="Buscar por nombre o carrera..." class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all shadow-sm">
                    </div>
                    <select x-model="retosCategoria" class="pl-4 pr-10 py-3 rounded-xl border border-slate-200 bg-white focus:border-blue-500 outline-none font-medium text-slate-700 shadow-sm cursor-pointer">
                        <template x-for="area in areas">
                            <option :value="area" x-text="area"></option>
                        </template>
                    </select>
                </div>

                <div class="space-y-8" x-transition>
                    <template x-for="group in filteredGroupedRetos" :key="group.category">
                        <div class="animate-fade-in">
                            <div class="flex flex-wrap items-center gap-3 mb-4 px-2">
                                <h3 class="text-xl font-extrabold text-slate-900 flex items-center gap-2">
                                    <span x-text="group.category === vocationalArea ? 'Retos recomendados para tu perfil: ' + group.category : group.category"></span>
                                    <span class="text-sm font-semibold text-slate-400" x-text="`(${group.retos.length} desafíos)`"></span>
                                </h3>
                                <template x-if="group.category === vocationalArea">
                                    <span class="inline-flex items-center gap-1.5 bg-yellow-400 text-yellow-900 text-xs font-black px-3 py-1.5 rounded-full shadow-sm ml-2">
                                        ⭐ Recomendado para ti
                                    </span>
                                </template>
                            </div>
                            
                            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                                <div class="grid grid-cols-1 divide-y divide-slate-100">
                                    <template x-for="(reto, idx) in group.retos" :key="reto.titulo">
                                        <div @click="openRetoModal(reto)" class="p-5 hover:bg-slate-50 transition-colors group cursor-pointer flex flex-col md:flex-row md:items-center justify-between gap-4">
                                            <div class="flex items-start md:items-center gap-4">
                                                <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 flex shrink-0 items-center justify-center font-bold text-sm group-hover:bg-blue-100 group-hover:text-blue-600 transition-colors" x-text="idx + 1"></div>
                                                <div>
                                                    <p class="font-bold text-slate-900 text-lg mb-1" x-text="reto.titulo"></p>
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[11px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600">
                                                            <i data-lucide="book" class="w-3 h-3"></i>
                                                            <span x-text="reto.carrera"></span>
                                                        </span>
                                                        <span :class="{
                                                            'bg-green-100 text-green-700': reto.dif === 'Fácil',
                                                            'bg-blue-100 text-blue-700': reto.dif === 'Media' || reto.dif === 'Medio',
                                                            'bg-red-100 text-red-700': reto.dif === 'Difícil',
                                                            'bg-purple-100 text-purple-700': reto.dif === 'Avanzada' || reto.dif === 'Avanzado'
                                                        }" class="px-2 py-0.5 rounded text-[11px] font-bold uppercase tracking-wider" x-text="reto.dif"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <button class="shrink-0 hidden md:flex items-center gap-2 text-sm font-semibold transition-colors group-hover:text-blue-600"
                                                    :class="isRetoInProgress(reto.titulo) ? 'text-orange-600' : 'text-slate-400'">
                                                <template x-if="isRetoEnviado(reto.titulo)">
                                                    <span class="text-emerald-600 font-bold flex items-center gap-1">Entregado <i data-lucide="check" class="w-4 h-4 inline"></i></span>
                                                </template>
                                                <template x-if="!isRetoEnviado(reto.titulo) && isRetoInProgress(reto.titulo)">
                                                    <span class="flex items-center gap-1.5 bg-orange-50 text-orange-600 font-bold px-3 py-1 rounded-full border border-orange-200 shadow-sm">
                                                        En Proceso <i data-lucide="clock" class="w-4 h-4 inline"></i>
                                                    </span>
                                                </template>
                                                <template x-if="!isRetoEnviado(reto.titulo) && !isRetoInProgress(reto.titulo)">
                                                    <span>Ver Detalle <i data-lucide="chevron-right" class="w-4 h-4 inline"></i></span>
                                                </template>
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>
                    <div x-show="filteredGroupedRetos.length === 0" class="text-center py-12 text-slate-500 bg-white rounded-2xl border border-slate-200 shadow-sm">
                        <i data-lucide="inbox" class="w-12 h-12 mx-auto mb-3 text-slate-300"></i>
                        <p>No se encontraron retos con estos filtros.</p>
                    </div>
                </div>
            </div>

            <!-- TAB PERFIL (CONFIGURACIÓN) -->
            <div x-show="activeTab === 'perfil'" x-cloak class="space-y-6 max-w-4xl">
                <!-- Gamificación -->
                <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm relative overflow-hidden">
                    <div class="absolute right-0 top-0 w-48 h-48 bg-yellow-400 rounded-bl-full opacity-10"></div>
                    <div class="relative z-10">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-14 h-14 bg-yellow-100 text-yellow-600 rounded-2xl flex items-center justify-center">
                                <i data-lucide="star" class="w-7 h-7 fill-current"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-slate-900">Candidato Estrella</h3>
                                <p class="text-slate-500">Completa tu perfil para destacar ante los reclutadores.</p>
                            </div>
                            <span class="ml-auto text-3xl font-black text-blue-600" x-text="progress + '%'"></span>
                        </div>
                        <div class="w-full bg-slate-100 h-4 rounded-full overflow-hidden shadow-inner">
                            <div class="bg-blue-600 h-full rounded-full transition-all duration-1000 relative" :style="`width: ${progress}%`">
                                <div class="absolute top-0 right-0 bottom-0 left-0 bg-white/20 w-full animate-pulse"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detalles y Skills -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
                        <h4 class="text-lg font-bold mb-6 flex items-center gap-2 text-slate-900 pb-4 border-b border-slate-100">
                            <i data-lucide="user" class="w-5 h-5 text-blue-600"></i> Datos Personales
                        </h4>
                        <div class="space-y-5">
                            <div class="flex items-center gap-4">
                                <div class="w-20 h-20 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 border border-slate-200 overflow-hidden relative group cursor-pointer" @click="$refs.photoInput.click()">
                                    <template x-if="profilePhotoUrl">
                                        <img :src="profilePhotoUrl" class="w-full h-full object-cover" alt="Profile">
                                    </template>
                                    <template x-if="!profilePhotoUrl">
                                        <i data-lucide="camera" class="w-8 h-8"></i>
                                    </template>
                                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                        <i data-lucide="upload" class="w-6 h-6 text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="font-bold text-slate-900 text-sm">Foto de Perfil</h5>
                                    <p class="text-xs text-slate-500 mb-2">Sube una imagen profesional en JPG o PNG.</p>
                                    <button @click="$refs.photoInput.click()" class="text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors">Cambiar foto</button>
                                    <input type="file" x-ref="photoInput" class="hidden" accept="image/*" @change="handlePhotoUpload">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Nombre Completo</label>
                                <input type="text" x-model="name" class="w-full p-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Correo Electrónico</label>
                                <input type="email" x-model="email" class="w-full p-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all">
                            </div>
                            <button @click="saveProfile" class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-md shadow-blue-600/20 transition-all mt-4 flex justify-center items-center gap-2" :disabled="saving">
                                <template x-if="saving"><i data-lucide="loader-2" class="w-5 h-5 animate-spin"></i></template>
                                <span x-text="saving ? 'Guardando...' : 'Guardar Cambios'"></span>
                            </button>
                            
                            <!-- Toast Notification -->
                            <div x-show="showToast" x-cloak
                                 x-transition:enter="transition ease-out duration-300"
                                 x-transition:enter-start="opacity-0 transform translate-y-2"
                                 x-transition:enter-end="opacity-100 transform translate-y-0"
                                 x-transition:leave="transition ease-in duration-300"
                                 x-transition:leave-start="opacity-100 transform translate-y-0"
                                 x-transition:leave-end="opacity-0 transform translate-y-2"
                                 class="fixed bottom-6 right-6 bg-slate-900 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3 z-50 border border-slate-700">
                                <div class="w-8 h-8 rounded-full bg-green-500/20 flex items-center justify-center text-green-400">
                                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-sm">¡Excelente!</p>
                                    <p class="text-xs text-slate-300">¡Perfil actualizado con éxito!</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm flex flex-col">
                        <h4 class="text-lg font-bold mb-2 flex items-center gap-2 text-slate-900">
                            <i data-lucide="zap" class="w-5 h-5 text-blue-600"></i> Habilidades Técnicas
                        </h4>
                        <p class="text-sm text-slate-500 mb-6">Añade etiquetas para que las empresas te encuentren fácilmente.</p>
                        
                        <div class="flex flex-wrap gap-2 mb-6 min-h-[120px] p-5 bg-slate-50 border border-slate-200 border-dashed rounded-xl content-start">
                            <template x-for="(skill, index) in skills" :key="index">
                                <div class="bg-blue-600 text-white px-3 py-1.5 rounded-lg text-sm font-bold flex items-center gap-2 shadow-sm cursor-move hover:bg-blue-700 transition-colors animate-fade-in">
                                    <span x-text="skill"></span>
                                    <button @click="skills.splice(index, 1)" class="hover:text-red-300 transition-colors p-0.5">
                                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>
                            </template>
                            <div x-show="skills.length === 0" class="w-full h-full flex items-center justify-center text-slate-400 text-sm font-medium">
                                No tienes habilidades agregadas.
                            </div>
                        </div>
                        
                        <div class="flex gap-2 mt-auto">
                            <input type="text" id="newSkill" placeholder="Ej. Laravel, React, SQL..." class="flex-1 p-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-medium" @keydown.enter.prevent="addSkill($event.target.value); $event.target.value='';">
                            <button @click="addSkill(document.getElementById('newSkill').value); document.getElementById('newSkill').value='';" class="px-6 bg-slate-900 text-white font-bold rounded-xl hover:bg-black transition-colors shadow-md">
                                Añadir
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Skills Validadas -->
                <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm mt-8">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 border-b border-slate-100 pb-4 gap-4">
                        <div>
                            <h4 class="text-lg font-bold flex items-center gap-2 text-slate-900">
                                <i data-lucide="shield-check" class="w-5 h-5 text-green-600"></i> Skills Validadas
                            </h4>
                            <p class="text-sm text-slate-500 mt-1">Habilidades comprobadas mediante los retos que has completado.</p>
                        </div>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider flex items-center gap-1">
                            <i data-lucide="check-circle" class="w-3.5 h-3.5"></i> Verificadas
                        </span>
                    </div>
                    
                    <div class="flex flex-wrap gap-4">
                        <div class="flex flex-col items-center justify-center p-4 bg-slate-50 border border-slate-200 rounded-2xl w-24 hover:bg-white hover:shadow-md transition-all group cursor-default">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/9/9a/Laravel.svg" alt="Laravel" class="w-8 h-8 mb-2 group-hover:scale-110 transition-transform">
                            <span class="text-xs font-bold text-slate-700">Laravel</span>
                        </div>
                        <div class="flex flex-col items-center justify-center p-4 bg-slate-50 border border-slate-200 rounded-2xl w-24 hover:bg-white hover:shadow-md transition-all group cursor-default">
                            <img src="https://upload.wikimedia.org/wikipedia/en/3/30/Java_programming_language_logo.svg" alt="Java" class="w-8 h-8 mb-2 group-hover:scale-110 transition-transform">
                            <span class="text-xs font-bold text-slate-700">Java</span>
                        </div>
                        <div class="flex flex-col items-center justify-center p-4 bg-slate-50 border border-slate-200 rounded-2xl w-24 hover:bg-white hover:shadow-md transition-all group cursor-default">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/8/87/Sql_data_base_with_logo.png" alt="SQL" class="w-8 h-8 mb-2 object-contain group-hover:scale-110 transition-transform">
                            <span class="text-xs font-bold text-slate-700">SQL</span>
                        </div>
                        <div class="flex flex-col items-center justify-center p-4 bg-slate-50 border border-slate-200 rounded-2xl w-24 hover:bg-white hover:shadow-md transition-all group cursor-default">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/a/a7/React-icon.svg" alt="React" class="w-8 h-8 mb-2 group-hover:scale-110 transition-transform">
                            <span class="text-xs font-bold text-slate-700">React</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- ===== EVOLUTION MODAL ===== -->
    <div x-show="evolutionModal.open" x-cloak
         @keydown.escape.window="evolutionModal.open = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        <!-- Backdrop -->
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="evolutionModal.open = false"></div>

        <!-- Panel -->
        <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-y-auto z-10 flex flex-col"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4">

            <!-- Header -->
            <div class="relative p-6 pb-6 rounded-t-3xl overflow-hidden bg-gradient-to-r from-slate-900 to-blue-900 flex justify-between items-center text-white">
                <div class="absolute -right-10 -top-10 w-48 h-48 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
                <h3 class="text-xl font-bold relative z-10 flex items-center gap-2">
                    <i data-lucide="line-chart" class="w-6 h-6 text-blue-400"></i> Tu Evolución Profesional en Pasantías Express
                </h3>
                <button @click="evolutionModal.open = false" class="relative z-10 text-white/70 hover:text-white bg-white/10 hover:bg-white/20 p-2 rounded-full transition-colors focus:outline-none">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Body -->
            <div class="p-8 flex-1">
                <template x-if="evolutionModal.loading">
                    <div class="flex flex-col items-center justify-center py-12">
                        <i data-lucide="loader-2" class="w-10 h-10 animate-spin text-blue-600 mb-4"></i>
                        <p class="text-slate-500 font-medium">Cargando tu historial...</p>
                    </div>
                </template>

                <template x-if="!evolutionModal.loading && evolutionModal.history.length === 0">
                    <div class="flex flex-col items-center justify-center py-12 text-center bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200 text-slate-500 shadow-inner">
                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-sm">
                            <i data-lucide="line-chart" class="w-8 h-8 text-slate-400"></i>
                        </div>
                        <h4 class="text-lg font-bold text-slate-700 mb-2">Aún no tienes un historial</h4>
                        <p class="font-medium text-sm text-slate-500 max-w-md">Realiza tu primer test para empezar a ver cómo evoluciona tu perfil profesional.</p>
                    </div>
                </template>

                <template x-if="!evolutionModal.loading && evolutionModal.history.length > 0">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Left Side: Radar Chart -->
                        <div class="relative bg-gradient-to-br from-white to-slate-50 p-6 rounded-3xl border border-blue-100 shadow-[0_0_40px_-10px_rgba(37,99,235,0.15)] flex flex-col items-center justify-center overflow-hidden">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none"></div>
                            <div class="absolute bottom-0 left-0 w-32 h-32 bg-emerald-500/10 rounded-full blur-3xl -ml-10 -mb-10 pointer-events-none"></div>
                            
                            <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-4 flex items-center gap-2 relative z-10">
                                <i data-lucide="radar" class="w-4 h-4 text-blue-600"></i> Comparativa
                            </h4>
                            <div class="w-full max-w-[300px] aspect-square relative z-10">
                                <canvas id="evolutionRadarChart"></canvas>
                            </div>
                        </div>

                        <!-- Right Side: Timeline -->
                        <div class="flex flex-col">
                            <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-6 flex items-center gap-2">
                                <i data-lucide="history" class="w-4 h-4 text-blue-600"></i> Historial de Intentos
                            </h4>
                            <div class="space-y-4 flex-1 overflow-y-auto max-h-[400px] pr-2">
                                <template x-for="(item, index) in evolutionModal.history" :key="item.id">
                                    <div class="bg-white border border-slate-100 rounded-2xl p-4 shadow-sm hover:shadow-md transition-all relative overflow-hidden">
                                        <!-- Borde lateral de color dinámico -->
                                        <div class="absolute left-0 top-0 bottom-0 w-1.5" :class="{
                                            'bg-blue-500': item.profile === 'Ingeniería',
                                            'bg-emerald-500': item.profile === 'Salud',
                                            'bg-amber-500': item.profile === 'Negocios',
                                            'bg-purple-500': item.profile === 'Artes/Educación'
                                        }"></div>
                                        
                                        <div class="pl-2">
                                            <div class="flex justify-between items-center mb-2">
                                                <span class="text-xs font-bold text-slate-400 uppercase flex items-center gap-1">
                                                    <i data-lucide="calendar" class="w-3 h-3"></i> <span x-text="item.date"></span>
                                                </span>
                                                <template x-if="index === evolutionModal.history.length - 1">
                                                    <span class="text-[10px] font-bold bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">Actual</span>
                                                </template>
                                            </div>
                                            <p class="font-bold text-slate-900 text-base">
                                                Perfil: <span x-text="item.profile"></span>
                                            </p>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            
                            <!-- PDF Button -->
                            <div class="mt-6 pt-6 border-t border-slate-100" x-data="{ isDownloadingPdf: false }">
                                <button @click="isDownloadingPdf = true; $nextTick(() => lucide.createIcons()); window.location.href = '{{ route('test.report') }}'; setTimeout(() => { isDownloadingPdf = false; showToastMsg('✅ Reporte descargado exitosamente.'); $nextTick(() => lucide.createIcons()); }, 4000)" 
                                        :disabled="isDownloadingPdf"
                                        class="w-full py-3 bg-slate-900 hover:bg-black text-white rounded-xl font-bold shadow-md transition-all flex justify-center items-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed">
                                    <template x-if="isDownloadingPdf">
                                        <div class="flex items-center gap-2">
                                            <i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i> Generando documento...
                                        </div>
                                    </template>
                                    <template x-if="!isDownloadingPdf">
                                        <div class="flex items-center gap-2">
                                            <i data-lucide="download" class="w-4 h-4"></i> Descargar Reporte en PDF
                                        </div>
                                    </template>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- ===== CAREER MODAL ===== -->
    <div x-show="carreraModal.open" x-cloak
         @keydown.escape.window="carreraModal.open = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        <!-- Backdrop -->
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="carreraModal.open = false"></div>

        <!-- Panel -->
        <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto z-10"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4">

            <!-- Header -->
            <div class="relative p-8 pb-6 rounded-t-3xl overflow-hidden"
                 :class="areaColors[carreraModal.data?.area]?.headerBg || 'bg-gradient-to-br from-blue-600 to-blue-800'">
                <div class="absolute -right-10 -top-10 w-48 h-48 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
                <!-- Close btn -->
                <button @click="carreraModal.open = false"
                        class="absolute top-4 right-4 w-9 h-9 bg-white/20 hover:bg-white/30 text-white rounded-full flex items-center justify-center transition-colors backdrop-blur-sm border border-white/20">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>

                <div class="relative z-10">
                    <!-- Match Ideal badge -->
                    <template x-if="isMatchIdeal(carreraModal.data?.area)">
                        <span class="inline-flex items-center gap-1.5 bg-yellow-400 text-yellow-900 text-xs font-black px-3 py-1 rounded-full mb-3 shadow-md">
                            ⭐ Match Ideal
                        </span>
                    </template>

                    <span class="text-xs font-bold uppercase tracking-widest text-white/70 block mb-1"
                          x-text="carreraModal.data?.area"></span>
                    <h2 class="text-2xl font-extrabold text-white leading-tight" x-text="carreraModal.data?.nombre"></h2>
                </div>
            </div>

            <!-- Body -->
            <div class="p-8 space-y-7">

                <!-- Intro -->
                <p class="text-slate-600 leading-relaxed text-sm" x-text="carreraModal.data?.intro"></p>

                <!-- Pros & Cons -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-green-50 border border-green-100 rounded-2xl p-5">
                        <h4 class="text-sm font-bold text-green-800 mb-3 flex items-center gap-2">
                            <i data-lucide="thumbs-up" class="w-4 h-4"></i> Ventajas
                        </h4>
                        <ul class="space-y-2">
                            <template x-for="pro in (carreraModal.data?.pros || [])">
                                <li class="flex items-start gap-2 text-sm text-green-700">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0 mt-0.5 text-green-500"></i>
                                    <span x-text="pro"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                    <div class="bg-orange-50 border border-orange-100 rounded-2xl p-5">
                        <h4 class="text-sm font-bold text-orange-800 mb-3 flex items-center gap-2">
                            <i data-lucide="alert-circle" class="w-4 h-4"></i> Desventajas
                        </h4>
                        <ul class="space-y-2">
                            <template x-for="con in (carreraModal.data?.cons || [])">
                                <li class="flex items-start gap-2 text-sm text-orange-700">
                                    <i data-lucide="circle-dot" class="w-4 h-4 shrink-0 mt-0.5 text-orange-400"></i>
                                    <span x-text="con"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>

                <!-- Universities -->
                <div>
                    <h4 class="text-sm font-bold text-slate-700 mb-3 flex items-center gap-2">
                        <i data-lucide="building" class="w-4 h-4 text-blue-600"></i> Disponible en
                    </h4>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="uni in (carreraModal.data?.unis || [])">
                            <span class="px-3 py-1.5 bg-blue-50 border border-blue-100 text-blue-700 text-xs font-bold rounded-full" x-text="uni"></span>
                        </template>
                    </div>
                </div>

                <!-- Linked Challenges -->
                <div>
                    <h4 class="text-sm font-bold text-slate-700 mb-3 flex items-center gap-2">
                        <i data-lucide="target" class="w-4 h-4 text-purple-600"></i> Retos Vinculados
                    </h4>
                    <template x-if="carreraRetosLinked.length === 0">
                        <p class="text-sm text-slate-400 italic">No hay retos vinculados aún para esta carrera.</p>
                    </template>
                    <div class="space-y-2">
                        <template x-for="reto in carreraRetosLinked">
                            <div class="flex items-center justify-between bg-slate-50 border border-slate-100 rounded-xl px-4 py-3">
                                <div>
                                    <p class="text-sm font-bold text-slate-800" x-text="reto.titulo"></p>
                                    <p class="text-xs text-slate-400" x-text="reto.carrera"></p>
                                </div>
                                <span :class="{
                                    'bg-green-100 text-green-700': reto.dif === 'Fácil',
                                    'bg-blue-100 text-blue-700': reto.dif === 'Media',
                                    'bg-purple-100 text-purple-700': reto.dif === 'Avanzada'
                                }" class="text-[11px] font-bold px-2.5 py-1 rounded-full" x-text="reto.dif"></span>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- CTA -->
                <button @click="activeTab = 'retos'; carreraModal.open = false"
                        class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-bold shadow-lg shadow-blue-600/20 transition-all flex items-center justify-center gap-2 text-sm">
                    <i data-lucide="rocket" class="w-4 h-4"></i> Ver todos los Retos de esta área
                </button>
            </div>
        </div>
    </div>

    <!-- ===== EMPRESA MODAL ===== -->
    <div x-show="empresaModal.open" x-cloak
         @keydown.escape.window="empresaModal.open = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="empresaModal.open = false"></div>

        <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto z-10"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4">

            <!-- Header -->
            <div class="relative p-8 pb-6 rounded-t-3xl overflow-hidden"
                 :style="`background: ${empresaModal.data?.headerBg || 'linear-gradient(135deg,#2563eb,#1e40af)'}`">
                <div class="absolute -right-10 -top-10 w-48 h-48 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
                <button @click="empresaModal.open = false"
                        class="absolute top-4 right-4 w-9 h-9 bg-white/20 hover:bg-white/30 text-white rounded-full flex items-center justify-center transition-colors backdrop-blur-sm border border-white/20">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>

                <div class="relative z-10 flex items-start gap-4">
                    <div class="w-14 h-14 shrink-0 rounded-2xl flex items-center justify-center text-2xl font-black text-white bg-white/20 border border-white/30"
                         x-text="empresaModal.data?.logo"></div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <template x-if="empresaModal.data?.premium">
                                <span class="inline-flex items-center gap-1 bg-amber-400 text-yellow-900 text-[10px] font-black px-2.5 py-0.5 rounded-full shadow">
                                    <i data-lucide="star" class="w-3 h-3 fill-current"></i> Partner Premium
                                </span>
                            </template>
                            <span class="text-xs font-bold text-white/60 uppercase tracking-widest" x-text="empresaModal.data?.area"></span>
                        </div>
                        <h2 class="text-2xl font-extrabold text-white leading-tight" x-text="empresaModal.data?.nombre"></h2>
                    </div>
                </div>
            </div>

            <!-- Body -->
            <div class="p-8 space-y-6">

                <!-- Intro -->
                <p class="text-slate-600 leading-relaxed text-sm" x-text="empresaModal.data?.intro"></p>

                <!-- Maestria bar -->
                <div class="bg-gradient-to-r from-slate-50 to-blue-50 border border-blue-100 rounded-2xl p-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-bold text-slate-700 flex items-center gap-1.5">
                            <i data-lucide="award" class="w-4 h-4 text-blue-600"></i> Maestría con la Empresa
                        </span>
                        <span class="text-lg font-black text-blue-700" x-text="calcMaestria(empresaModal.data) + '%'"></span>
                    </div>
                    <div class="w-full bg-slate-200 h-2.5 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-700"
                             :class="calcMaestria(empresaModal.data) >= 70 ? 'bg-gradient-to-r from-blue-500 to-blue-600' : calcMaestria(empresaModal.data) >= 40 ? 'bg-gradient-to-r from-amber-400 to-amber-500' : 'bg-slate-300'"
                             :style="`width: ${calcMaestria(empresaModal.data)}%`"></div>
                    </div>
                    <p class="text-xs text-slate-500 mt-1.5">Basado en los retos completados de esta empresa.</p>
                </div>

                <!-- Pros & Cons -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-green-50 border border-green-100 rounded-2xl p-5">
                        <h4 class="text-sm font-bold text-green-800 mb-3 flex items-center gap-2">
                            <i data-lucide="thumbs-up" class="w-4 h-4"></i> Ventajas
                        </h4>
                        <ul class="space-y-2">
                            <template x-for="pro in (empresaModal.data?.pros || [])">
                                <li class="flex items-start gap-2 text-sm text-green-700">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0 mt-0.5 text-green-500"></i>
                                    <span x-text="pro"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                    <div class="bg-orange-50 border border-orange-100 rounded-2xl p-5">
                        <h4 class="text-sm font-bold text-orange-800 mb-3 flex items-center gap-2">
                            <i data-lucide="alert-circle" class="w-4 h-4"></i> Desventajas
                        </h4>
                        <ul class="space-y-2">
                            <template x-for="con in (empresaModal.data?.cons || [])">
                                <li class="flex items-start gap-2 text-sm text-orange-700">
                                    <i data-lucide="circle-dot" class="w-4 h-4 shrink-0 mt-0.5 text-orange-400"></i>
                                    <span x-text="con"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>

                <!-- Advanced Challenges -->
                <div>
                    <h4 class="text-sm font-bold text-slate-700 mb-3 flex items-center gap-2">
                        <i data-lucide="flame" class="w-4 h-4 text-purple-600"></i>
                        Retos Avanzados de esta Empresa
                    </h4>
                    <div class="space-y-2">
                        <template x-for="reto in empresaRetosLinked">
                            <div class="flex items-center justify-between bg-purple-50 border border-purple-100 rounded-xl px-4 py-3">
                                <div>
                                    <p class="text-sm font-bold text-slate-800" x-text="reto.titulo"></p>
                                    <p class="text-xs text-slate-400" x-text="reto.carrera"></p>
                                </div>
                                <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-purple-100 text-purple-700">Avanzada</span>
                            </div>
                        </template>
                        <template x-if="empresaRetosLinked.length === 0">
                            <p class="text-sm text-slate-400 italic">No hay retos avanzados vinculados aún.</p>
                        </template>
                    </div>
                </div>

                <!-- CTA -->
                <button @click="activeTab = 'retos'; empresaModal.open = false"
                        class="w-full py-3.5 bg-slate-900 hover:bg-black text-white rounded-2xl font-bold shadow-lg transition-all flex items-center justify-center gap-2 text-sm">
                    <i data-lucide="rocket" class="w-4 h-4"></i> Explorar todos los Retos
                </button>
            </div>
        </div>
    </div>

    <!-- RETO MODAL -->
    <div x-show="retoModal.open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div x-show="retoModal.open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="retoModal.open = false"></div>

        <div x-show="retoModal.open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative bg-white rounded-3xl shadow-2xl w-full max-w-4xl overflow-hidden flex flex-col max-h-[90vh] transition-all transform border border-slate-200">
            
            <!-- Header -->
            <div class="bg-gradient-to-br from-orange-500 to-orange-700 px-8 py-6 flex justify-between items-start text-white relative overflow-hidden shrink-0">
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                <div class="relative z-10 flex items-center gap-4">
                    <div class="w-14 h-14 bg-white/20 backdrop-blur-md border border-white/20 rounded-2xl flex items-center justify-center text-white shadow-xl">
                        <i data-lucide="trophy" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-1.5">
                            <span class="px-2.5 py-1 rounded-md bg-white/20 border border-white/20 text-[10px] font-bold uppercase tracking-widest backdrop-blur-sm" x-text="retoModal.data?.cat"></span>
                            <span class="px-2.5 py-1 rounded-md bg-black/20 border border-white/10 text-[10px] font-bold uppercase tracking-widest backdrop-blur-sm" x-text="retoModal.data?.carrera"></span>
                        </div>
                        <h2 class="text-2xl font-black tracking-tight" id="modal-title" x-text="retoModal.data?.titulo"></h2>
                    </div>
                </div>
                <button @click="retoModal.open = false" class="relative z-10 text-white/70 hover:text-white hover:bg-white/20 p-2 rounded-xl transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Body - Two columns on md+ -->
            <div class="p-8 overflow-y-auto flex-1 bg-slate-50 flex flex-col md:flex-row gap-8">
                
                <!-- Left Col: Instructions & Upload -->
                <div class="flex-1 space-y-6">
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <h3 class="text-base font-bold text-slate-900 mb-3 flex items-center gap-2">
                            <i data-lucide="file-text" class="w-5 h-5 text-orange-500"></i> Instrucciones
                        </h3>
                        <p class="text-slate-600 text-sm leading-relaxed mb-4">
                            Sigue cuidadosamente las indicaciones para completar este reto. Este desafío pondrá a prueba tus habilidades en 
                            <strong class="text-slate-800" x-text="retoModal.data?.carrera"></strong>.
                        </p>
                        <ul class="space-y-2 text-sm text-slate-600">
                            <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 mt-0.5 text-green-500 shrink-0"></i> Lee la documentación y requerimientos.</li>
                            <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 mt-0.5 text-green-500 shrink-0"></i> Desarrolla tu solución o entregable.</li>
                            <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 mt-0.5 text-green-500 shrink-0"></i> Puedes subir el archivo en estos formatos dependiendo el los requerimientos del Mentor .pdf, .xlsx o .docx</li>
                        </ul>
                        
                        <template x-if="retoModal.data?.dif === 'Avanzada'">
                            <div class="mt-5 bg-orange-50 border border-orange-100 rounded-xl p-4 flex gap-3 items-start">
                                <i data-lucide="award" class="w-5 h-5 text-orange-600 shrink-0 mt-0.5"></i>
                                <p class="text-sm text-orange-800 font-medium">Has dado un gran paso hacia tu certificación profesional. ¡Éxito!</p>
                            </div>
                        </template>
                    </div>

                    <!-- Upload Area -->
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm relative overflow-hidden">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                                <i data-lucide="upload-cloud" class="w-5 h-5 text-blue-500"></i> Entregable
                            </h3>
                            <!-- Timer badge cuando está en progreso -->
                            <template x-if="retoModal.activeStatus === 'progreso'">
                                <div class="flex items-center gap-2">
                                    <div class="px-3 py-1 rounded-full text-xs font-bold flex items-center gap-1 animate-pulse"
                                         :class="retoModal.timerUrgent ? 'bg-red-100 text-red-700 border border-red-200' : 'bg-orange-100 text-orange-700 border border-orange-200'">
                                        <i data-lucide="timer" class="w-4 h-4"></i>
                                        <span x-text="retoModal.timerText || 'Calculando...'"></span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- ═══ Estado: Sin iniciar — Mostrar botón Iniciar ═══ -->
                        <template x-if="(!retoModal.activeStatus || retoModal.activeStatus === 'pendiente') && !retoModal.submissionStatus">
                            <div class="text-center p-6 bg-slate-50 rounded-xl border border-slate-200 mb-4">
                                <i data-lucide="play-circle" class="w-10 h-10 text-blue-500 mx-auto mb-3"></i>
                                <h4 class="font-bold text-slate-800 mb-1">Iniciar Reto</h4>
                                <p class="text-xs text-slate-500 mb-1">Al iniciar comenzará tu tiempo límite basado en la dificultad.</p>
                                <div class="flex items-center justify-center gap-2 mb-4">
                                    <span class="text-xs font-bold px-2.5 py-1 rounded-full"
                                          :class="{
                                              'bg-green-100 text-green-700': retoModal.data?.dif === 'Fácil',
                                              'bg-blue-100 text-blue-700': retoModal.data?.dif === 'Media' || retoModal.data?.dif === 'Medio',
                                              'bg-purple-100 text-purple-700': retoModal.data?.dif === 'Avanzada' || retoModal.data?.dif === 'Avanzado',
                                              'bg-red-100 text-red-700': retoModal.data?.dif === 'Difícil',
                                          }">
                                        <span x-text="retoModal.data?.dif"></span> —
                                        <span x-text="getDifficultyHours(retoModal.data?.dif) + 'h'"></span>
                                    </span>
                                </div>

                                <!-- Botón Iniciar con tooltip de límite -->
                                <div class="relative inline-block" x-data="{ showLimitTip: false }">
                                    <button @click="startReto()"
                                            @mouseenter="if(retosActivos.filter(r => r.status === 'progreso').length >= 3) showLimitTip = true"
                                            @mouseleave="showLimitTip = false"
                                            :disabled="retoModal.startingReto"
                                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-8 rounded-xl text-sm transition-all shadow-lg shadow-blue-600/20 flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                                        <template x-if="retoModal.startingReto">
                                            <i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i>
                                        </template>
                                        <template x-if="!retoModal.startingReto">
                                            <i data-lucide="play" class="w-4 h-4"></i>
                                        </template>
                                        <span x-text="retoModal.startingReto ? 'Iniciando...' : 'Comenzar Ahora'"></span>
                                    </button>
                                    <!-- Tooltip de límite de 3 retos -->
                                    <div x-show="showLimitTip" x-cloak
                                         class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 px-4 py-2 bg-slate-900 text-white text-xs font-medium rounded-lg shadow-xl whitespace-nowrap z-50">
                                        Solo puedes tener 3 retos activos. Termina uno para iniciar otro.
                                        <div class="absolute top-full left-1/2 -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-t-4 border-l-transparent border-r-transparent border-t-slate-900"></div>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <!-- ═══ Estado: Bloqueado/Fallado — Mostrar mensaje de bloqueo ═══ -->
                        <template x-if="(retoModal.activeStatus === 'bloqueado' || retoModal.activeStatus === 'fallado') && !retoModal.submissionStatus">
                            <div class="text-center p-6 bg-red-50 rounded-xl border border-red-200 mb-4">
                                <div class="w-14 h-14 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i data-lucide="lock" class="w-7 h-7 text-red-500"></i>
                                </div>
                                <h4 class="font-bold text-red-800 mb-1">Reto Bloqueado</h4>
                                <p class="text-sm text-red-600 mb-3">Reto bloqueado por incumplimiento. Inténtalo de nuevo en 3 días.</p>
                                <template x-if="retoModal.blockedUntil">
                                    <div class="bg-red-100 border border-red-200 rounded-lg px-4 py-2 inline-flex items-center gap-2">
                                        <i data-lucide="clock" class="w-4 h-4 text-red-500"></i>
                                        <span class="text-xs font-bold text-red-700">Disponible: <span x-text="formatBlockedUntil(retoModal.blockedUntil)"></span></span>
                                    </div>
                                </template>
                                <!-- Si el bloqueo ya expiró, mostrar botón para reiniciar -->
                                <template x-if="retoModal.blockedUntil && new Date(retoModal.blockedUntil) < new Date()">
                                    <div class="mt-4">
                                        <p class="text-xs text-green-700 font-bold mb-2">¡El bloqueo ha expirado!</p>
                                        <button @click="startReto()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg text-sm transition">
                                            Reiniciar Reto
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <!-- ═══ Estado: En Progreso — Timer + Upload habilitado ═══ -->
                        <template x-if="retoModal.activeStatus === 'progreso' && (!retoModal.submissionStatus || retoModal.submissionStatus === 'devuelto')">
                            <div class="mb-4">
                                <!-- Barra de progreso visual del tiempo -->
                                <div class="bg-gradient-to-r from-blue-50 to-orange-50 border border-blue-100 rounded-xl p-4 mb-4">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-xs font-bold text-slate-600 flex items-center gap-1.5">
                                            <i data-lucide="timer" class="w-3.5 h-3.5 text-blue-600"></i> Tiempo Restante
                                        </span>
                                        <span class="text-lg font-black tabular-nums"
                                              :class="retoModal.timerUrgent ? 'text-red-600' : 'text-blue-700'"
                                              x-text="retoModal.timerText || 'Calculando...'"></span>
                                    </div>
                                    <div class="w-full bg-slate-200 h-2 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full transition-all duration-1000"
                                             :class="retoModal.timerUrgent ? 'bg-gradient-to-r from-red-500 to-red-400' : 'bg-gradient-to-r from-blue-500 to-blue-400'"
                                             :style="`width: ${retoModal.timerPercent}%`"></div>
                                    </div>
                                    <p class="text-[10px] text-slate-400 mt-1.5 flex justify-between items-center">
                                        <span>
                                            Dificultad: <span class="font-bold" x-text="retoModal.data?.dif"></span> —
                                            Inicio: <span class="font-bold" x-text="retoModal.startedAtText || '-'"></span>
                                        </span>
                                        <button @click="cancelReto" :disabled="retoModal.startingReto" class="text-red-500 hover:text-red-700 font-semibold hover:underline flex items-center gap-1 disabled:opacity-50">
                                            <i data-lucide="x-circle" class="w-3 h-3"></i> Cancelar Reto
                                        </button>
                                    </p>
                                </div>
                            </div>
                        </template>

                        <!-- ═══ Zona de Upload — Habilitada solo en progreso o entregado ═══ -->
                        <div :class="(retoModal.activeStatus !== 'progreso' && (!retoModal.submissionStatus || retoModal.submissionStatus === 'devuelto')) ? 'opacity-30 pointer-events-none select-none' : ''">
                            <template x-if="!retoModal.submissionStatus || retoModal.submissionStatus === 'devuelto'">
                                <div>
                                    <label class="border-2 border-dashed border-slate-300 hover:border-orange-400 bg-slate-50 hover:bg-orange-50/50 rounded-xl p-8 flex flex-col items-center justify-center cursor-pointer transition-colors group">
                                        <input type="file" class="hidden" @change="handleRetoFileUpload" accept=".pdf,.xlsx,.docx">
                                        <div class="w-12 h-12 bg-white rounded-full shadow-sm flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                                            <i data-lucide="folder-up" class="w-6 h-6 text-slate-400 group-hover:text-orange-500"></i>
                                        </div>
                                        <p class="text-sm font-medium text-slate-700 mb-1" x-text="retoModal.file ? retoModal.file.name : 'Haz clic para subir tu archivo'"></p>
                                        <p class="text-xs text-slate-400">PDF, Excel o Word (Max. 10MB)</p>
                                    </label>

                                    <button @click="submitReto" 
                                            :disabled="!retoModal.file || retoModal.loading"
                                            class="w-full mt-4 py-3 rounded-xl font-bold transition-all shadow-sm flex items-center justify-center gap-2 text-sm disabled:opacity-50 disabled:cursor-not-allowed"
                                            :class="retoModal.file ? 'bg-orange-500 hover:bg-orange-600 text-white shadow-orange-500/20' : 'bg-slate-100 text-slate-400'">
                                        <template x-if="retoModal.loading">
                                            <i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i>
                                        </template>
                                        <span x-text="retoModal.loading ? 'Enviando...' : 'Completar Reto'"></span>
                                    </button>
                                </div>
                            </template>

                        <template x-if="retoModal.submissionStatus && retoModal.submissionStatus !== 'devuelto'">
                            <div class="text-center p-6 bg-green-50 rounded-xl border border-green-100">
                                <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                                </div>
                                <h4 class="font-bold text-green-800 mb-1">Entregado con éxito</h4>
                                <p class="text-sm text-green-700 font-semibold mb-2" x-text="'Archivo entregado: ' + (retoModal.fileName || 'Entregable')"></p>
                                <p class="text-xs text-green-700 capitalize" x-text="'Estado: ' + retoModal.submissionStatus"></p>
                                
                                <template x-if="retoModal.submissionStatus === 'enviado' || (retoModal.score < 70 && retoModal.activeStatus === 'progreso')">
                                    <div class="mt-4 border-t border-green-200 pt-4">
                                        <!-- Re-entrega file input -->
                                        <label class="block border-2 border-dashed border-orange-300 bg-white hover:bg-orange-50 rounded-xl p-4 flex flex-col items-center justify-center cursor-pointer transition-colors group">
                                            <input type="file" class="hidden" @change="handleRetoFileUpload" accept=".pdf,.xlsx,.docx">
                                            <div class="flex items-center gap-2 mb-1">
                                                <i data-lucide="upload-cloud" class="w-5 h-5 text-orange-500"></i>
                                                <span class="text-sm font-bold text-orange-600" x-text="retoModal.file ? retoModal.file.name : 'Subir nuevo archivo'"></span>
                                            </div>
                                            <p class="text-xs text-slate-500">PDF, Excel o Word (Max. 10MB)</p>
                                        </label>

                                        <!-- Botón dinámico 'Enviar nuevamente' -->
                                        <template x-if="retoModal.file">
                                            <button @click="submitReto" 
                                                    :disabled="retoModal.loading"
                                                    class="w-full mt-3 bg-orange-500 hover:bg-orange-600 text-white font-bold py-2.5 rounded-xl text-sm transition-all shadow-md shadow-orange-500/20 flex items-center justify-center gap-2">
                                                <template x-if="retoModal.loading">
                                                    <i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i>
                                                </template>
                                                <template x-if="!retoModal.loading">
                                                    <i data-lucide="send" class="w-4 h-4"></i>
                                                </template>
                                                <span x-text="retoModal.loading ? 'Enviando...' : '📤 Enviar nuevamente'"></span>
                                            </button>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Right Col: Feedback & Chat -->
                <div class="md:w-80 shrink-0 flex flex-col gap-6">
                    
                    <!-- Calificación -->
                    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                        <h3 class="text-sm font-bold text-slate-900 mb-4 flex items-center gap-2">
                            <i data-lucide="star" class="w-4 h-4 text-yellow-500 text-yellow-500"></i> Evaluación del Mentor
                        </h3>
                        
                        <template x-if="retoModal.submissionStatus === 'revisado' || retoModal.submissionStatus === 'calificado' || retoModal.submissionStatus === 'devuelto'">
                            <div>
                                <div class="flex items-end justify-center gap-1 mb-4">
                                    <span class="text-4xl font-black leading-none" :class="retoModal.score >= 70 ? 'text-green-600' : 'text-red-600'" x-text="retoModal.score"></span>
                                    <span class="text-lg font-bold text-slate-400 mb-1">/100</span>
                                </div>
                                <div class="text-sm text-slate-600 bg-slate-50 p-3 rounded-xl border border-slate-100 mb-3">
                                    <p class="font-semibold text-slate-800 mb-1">Feedback:</p>
                                    <p x-text="retoModal.feedback || 'Buen trabajo.'"></p>
                                </div>
                                
                                <template x-if="retoModal.score < 70 && retoModal.activeStatus === 'progreso' && retoModal.submissionStatus !== 'devuelto'">
                                    <div class="mt-2">
                                        <p class="text-[11px] text-orange-700 font-medium mb-2 text-center">
                                            Tu calificación fue baja. Tienes hasta que el cronómetro llegue a cero para mejorar tu entrega.
                                        </p>
                                        <button @click="retryReto" :disabled="retoModal.loading" class="w-full bg-orange-100 text-orange-700 hover:bg-orange-200 border border-orange-200 font-bold py-2 px-4 rounded-xl text-sm transition flex items-center justify-center gap-2">
                                            <template x-if="retoModal.loading">
                                                <i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i>
                                            </template>
                                            <template x-if="!retoModal.loading">
                                                <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                                            </template>
                                            <span x-text="retoModal.loading ? 'Procesando...' : '🔄 Intentar de nuevo'"></span>
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </template>
                        <template x-if="!retoModal.submissionStatus || retoModal.submissionStatus === 'enviado'">
                            <div class="text-center py-4">
                                <div class="w-10 h-10 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-2">
                                    <i data-lucide="clock" class="w-5 h-5 text-slate-400"></i>
                                </div>
                                <p class="text-sm text-slate-500">Pendiente de revisión</p>
                            </div>
                        </template>
                    </div>

                    <!-- Chat de Dudas -->
                    <template x-if="retoModal.submissionStatus">
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm flex flex-col h-72">
                            <div class="p-3 border-b border-slate-100 flex items-center gap-2 bg-slate-50/50 rounded-t-2xl">
                                <div class="w-2 h-2 rounded-full bg-green-500"></div>
                                <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wide">Chat con el Mentor</h3>
                            </div>
                            
                            <div class="flex-1 overflow-y-auto p-4 space-y-3 bg-slate-50" id="alumno-chat-container">
                                <div x-show="retoModal.threads.length === 0" class="flex flex-col h-full items-center justify-center text-slate-400">
                                    <i data-lucide="message-circle" class="w-8 h-8 mb-2 opacity-50"></i>
                                    <p class="text-xs text-center">No hay mensajes previos.</p>
                                </div>
                                <template x-for="msg in retoModal.threads" :key="msg.id">
                                    <div class="flex flex-col w-full" :class="msg.user_id === {{ $user->id }} ? 'items-end' : 'items-start'">
                                        <div class="max-w-[85%] rounded-2xl px-3 py-2 text-sm shadow-sm"
                                             :class="msg.user_id === {{ $user->id }} ? 'bg-orange-500 text-white rounded-br-none' : 'bg-white border border-slate-200 text-slate-700 rounded-bl-none'">
                                            <span x-text="msg.message"></span>
                                        </div>
                                        <div class="text-[9px] text-slate-400 mt-1 font-medium" :class="msg.user_id === {{ $user->id }} ? 'text-right' : 'text-left'" x-text="msg.user_id === {{ $user->id }} ? 'Tú' : 'Mentor (' + msg.user.name + ')'"></div>
                                    </div>
                                </template>
                            </div>

                            <div class="p-3 border-t border-slate-100 bg-white rounded-b-2xl">
                                <form @submit.prevent="sendThreadMessage" class="flex gap-2">
                                    <input type="text" x-model="retoModal.newMessage" placeholder="Escribe al mentor..." class="flex-1 px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none" :disabled="retoModal.sendingMessage">
                                    <button type="submit" class="p-2 bg-slate-900 text-white rounded-lg hover:bg-black transition-colors" :disabled="!retoModal.newMessage.trim() || retoModal.sendingMessage">
                                        <i data-lucide="send" class="w-4 h-4" x-show="!retoModal.sendingMessage"></i>
                                        <i data-lucide="loader" class="w-4 h-4 animate-spin" x-show="retoModal.sendingMessage"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <script>

        function dashboardData() {
            return {
                activeTab: 'inicio',
                profileMenuOpen: false,
                notificationsOpen: false,
                retosCompletados: {!! json_encode($retosCompletadosTitulos ?? []) !!},
                totalRetos: {{ $totalRetos ?? 31 }},
                retosRevisados: {{ $retosRevisados ?? 0 }},
                retosEnviados: {{ $retosEnviados ?? 0 }},
                notificaciones: {!! json_encode($notificaciones ?? []) !!},
                dismissedNotifs: [],
                showToast: false,
                toastMessage: '',

                dismissNotificacion(id = null) {
                    if (id) {
                        this.notificaciones = this.notificaciones.filter(n => n.id !== id);
                    } else {
                        this.notificaciones = [];
                    }
                    
                    fetch('{{ route("dashboard.dismissNotificacion") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ id: id })
                    });
                    
                    this.toastMessage = id ? 'Notificación eliminada' : 'Todas las notificaciones marcadas como leídas';
                    this.showToast = true;
                    setTimeout(() => this.showToast = false, 3000);
                },

                // Polling and timer are set up in the init() method at the bottom
                toastMessage: 'Actualizado correctamente',

                // ── Modals ─────────────────────────────────────────────
                carreraModal:  { open: false, data: null },
                empresaModal:  { open: false, data: null },
                retoModal: {
                    open: false,
                    data: null,
                    submissionStatus: null, // null, 'enviado', 'revisado', etc
                    score: null,
                    feedback: null,
                    threads: [],
                    newMessage: '',
                    sendingMessage: false,
                    file: null,
                    loading: false,
                    activeStatus: null, // 'progreso', 'fallado', 'bloqueado', 'entregado'
                    deadlineAt: null,
                    blockedUntil: null,
                    startedAt: null,
                    timerText: '',
                    timerUrgent: false,    // true cuando queda < 1 hora
                    timerPercent: 100,     // porcentaje para la barra de progreso
                    startedAtText: '',     // fecha formateada de inicio
                    startingReto: false,   // loading state del botón iniciar
                },
                retosActivos: [],

                // Area colour map used by cards & modal header
                areaColors: {
                    'Ingeniería':      { iconBg: 'bg-blue-50 text-blue-600',      badge: 'bg-blue-100 text-blue-700',      headerBg: 'bg-gradient-to-br from-blue-600 to-blue-800',    borderL: 'border-l-blue-500' },
                    'Salud':           { iconBg: 'bg-emerald-50 text-emerald-600', badge: 'bg-emerald-100 text-emerald-700', headerBg: 'bg-gradient-to-br from-emerald-500 to-green-700', borderL: 'border-l-emerald-500' },
                    'Negocios':        { iconBg: 'bg-amber-50 text-amber-600',     badge: 'bg-amber-100 text-amber-700',     headerBg: 'bg-gradient-to-br from-amber-500 to-yellow-600', borderL: 'border-l-amber-500' },
                    'Artes/Educación': { iconBg: 'bg-purple-50 text-purple-600',   badge: 'bg-purple-100 text-purple-700',   headerBg: 'bg-gradient-to-br from-purple-600 to-violet-800', borderL: 'border-l-purple-500' },
                },

                // Career extra details keyed by name
                carreraDetails: {
                    'Ing. en Sistemas Computacionales': {
                        intro: 'Forma profesionales capaces de diseñar, desarrollar y gestionar sistemas de software y hardware, con énfasis en bases de datos, redes y seguridad informática.',
                        pros: ['Alta demanda laboral en la región', 'Salarios competitivos desde el inicio', 'Diversidad de especialidades (IA, ciberseguridad, cloud)'],
                        cons: ['Curva de aprendizaje constante', 'Requiere actualización tecnológica continua', 'Alta competencia entre egresados'],
                        retosKey: ['Sistemas', 'TI'],
                    },
                    'Ing. en Software': {
                        intro: 'Se enfoca en el ciclo de vida del software: análisis, diseño, desarrollo, pruebas y mantenimiento de aplicaciones web, móviles y empresariales.',
                        pros: ['Trabajo remoto altamente viable', 'Amplio ecosistema de frameworks', 'Startups y freelance como opción'],
                        cons: ['Deuda técnica constante en proyectos', 'Rotación alta en el sector tech', 'Exige habilidades de comunicación sólidas'],
                        retosKey: ['Software'],
                    },
                    'Ing. en TI': {
                        intro: 'Combina administración de redes, soporte técnico, ciberseguridad y gestión de infraestructura tecnológica para empresas de cualquier tamaño.',
                        pros: ['Perfil versátil muy valorado', 'Oportunidades en sector público y privado', 'Certificaciones internacionales disponibles'],
                        cons: ['Trabajo en guardia o turno nocturno frecuente', 'Presupuestos de TI ajustados en PyMEs'],
                        retosKey: ['TI'],
                    },
                    'Ing. en Negocios Digitales': {
                        intro: 'Fusiona tecnología con estrategia comercial: e-commerce, marketing digital, analítica de datos y gestión de proyectos tecnológicos.',
                        pros: ['Puente entre tech y business', 'Alta empleabilidad en e-commerce', 'Ecosistema de startups en crecimiento'],
                        cons: ['Perfil no siempre bien definido en el mercado local', 'Requiere habilidades duales (técnicas + comerciales)'],
                        retosKey: ['Negocios Digitales', 'Estrategia'],
                    },
                    'Ing. Petrolera / Química': {
                        intro: 'Diseña y opera procesos de extracción, refinación y transformación de hidrocarburos y compuestos químicos, pilar de la industria tampiqueña.',
                        pros: ['Sector estratégico en la región', 'Salarios altos en PEMEX y privados', 'Proyectos de gran escala'],
                        cons: ['Riesgo laboral elevado', 'Dependencia del precio del petróleo', 'Menor oferta de empleo en recesión'],
                        retosKey: ['QFB'],
                    },
                    'Ing. Civil / Industrial': {
                        intro: 'Planifica, diseña y supervisa la construcción de infraestructura (carreteras, edificios, puentes) y optimiza procesos productivos en planta.',
                        pros: ['Proyectos de alto impacto social', 'Siempre hay infraestructura que construir', 'Buena remuneración en obra pública'],
                        cons: ['Trabajo de campo en condiciones extremas', 'Ciclos de proyecto largos', 'Corrupción en licitaciones públicas'],
                        retosKey: ['Civil'],
                    },
                    'Ing. Mecánico Naval': {
                        intro: 'Especialidad única en Tampico: diseño, construcción y mantenimiento de embarcaciones y sistemas mecánicos en entornos marítimos y portuarios.',
                        pros: ['Nicho muy especializado y exclusivo', 'Puerto de Tampico como empleador clave', 'Posibilidad de trabajo internacional'],
                        cons: ['Oferta educativa muy limitada', 'Mercado laboral reducido localmente'],
                        retosKey: [],
                    },
                    'Animación y Arte Digital': {
                        intro: 'Producción de contenido visual 3D/2D para videojuegos, cine, publicidad y realidad virtual, integrando diseño artístico con herramientas digitales.',
                        pros: ['Industria creativa en crecimiento', 'Trabajo freelance y remoto viables', 'Proyectos personales como portafolio'],
                        cons: ['Competencia global intensa', 'Ingresos variables al inicio', 'Equipamiento costoso'],
                        retosKey: ['Animación'],
                    },
                    'Médico Cirujano': {
                        intro: 'La carrera más exigente del área de salud: diagnóstico, tratamiento y cirugía de enfermedades, con amplia práctica clínica en hospitales locales.',
                        pros: ['Alta demanda y vocación de servicio', 'Especialidades diversas disponibles', 'Respeto y reconocimiento social'],
                        cons: ['12+ años de formación (pregrado + especialidad)', 'Deuda estudiantil elevada', 'Burnout frecuente en el sector'],
                        retosKey: ['Médico Cirujano'],
                    },
                    'Enfermería / Odontología': {
                        intro: 'Cuidado integral del paciente (enfermería) y salud bucodental (odontología); dos pilares fundamentales del sistema de salud regional.',
                        pros: ['Demanda constante en hospitales y clínicas', 'Consultorios propios como negocio', 'Trabajo comunitario significativo'],
                        cons: ['Sueldos iniciales bajos en enfermería', 'Alta exposición a patógenos', 'Largas jornadas hospitalarias'],
                        retosKey: ['Enfermería'],
                    },
                    'Nutrición': {
                        intro: 'Diseña planes alimenticios personalizados para prevenir enfermedades crónicas, optimizar el rendimiento deportivo y mejorar la calidad de vida.',
                        pros: ['Creciente interés en bienestar y salud', 'Consulta privada como emprendimiento', 'Trabajo multidisciplinario'],
                        cons: ['Saturación en algunas ciudades', 'Regulación poco clara en redes sociales', 'Competencia de coaches sin título'],
                        retosKey: ['Nutrición'],
                    },
                    'Psicología': {
                        intro: 'Estudia el comportamiento humano y los procesos mentales para intervenir en salud mental, organizaciones, educación y contextos sociales.',
                        pros: ['Altísima demanda post-pandemia', 'Consulta online viable', 'Diversidad de áreas de aplicación'],
                        cons: ['Carga emocional del terapeuta', 'Ingresos variables en práctica privada'],
                        retosKey: ['Psicología'],
                    },
                    'Químico Farmacobiólogo': {
                        intro: 'Análisis clínico, control de calidad en laboratorios y desarrollo de medicamentos; esencial en hospitales, industria farmacéutica y sector alimentario.',
                        pros: ['Trabajo en laboratorios de alto nivel', 'Sector farmacéutico estable', 'Oportunidades en investigación'],
                        cons: ['Exposición a reactivos peligrosos', 'Horarios inflexibles en laboratorio', 'Mercado local limitado'],
                        retosKey: ['QFB'],
                    },
                    'Radiología': {
                        intro: 'Especialidad paramédica que opera equipos de diagnóstico por imagen (rayos X, resonancia, tomografía) en hospitales y clínicas.',
                        pros: ['Perfil técnico muy específico', 'Buenos salarios en hospitales privados', 'Tecnología de vanguardia'],
                        cons: ['Exposición a radiación (con protocolos)', 'Dependencia de equipo costoso'],
                        retosKey: [],
                    },
                    'Admin / Contaduría': {
                        intro: 'Gestión financiera, contable y administrativa de organizaciones; base indispensable para cualquier empresa o emprendimiento.',
                        pros: ['Demanda en todos los sectores', 'Perfil versátil y transversal', 'Posibilidad de despacho propio'],
                        cons: ['Alta competencia de egresados', 'Automatización amenaza tareas básicas', 'Temporalidad en declaraciones fiscales'],
                        retosKey: ['Contaduría', 'Admin'],
                    },
                    'Estrategia y Negocios': {
                        intro: 'Visión estratégica empresarial para lanzar, escalar y optimizar organizaciones en mercados competitivos, con enfoque en liderazgo e innovación.',
                        pros: ['Perfil ejecutivo de alto valor', 'Emprendimiento como salida natural', 'Redes de contacto internacionales'],
                        cons: ['Colegiatura elevada (ITESM)', 'Requiere experiencia para roles senior'],
                        retosKey: ['Estrategia'],
                    },
                    'Derecho': {
                        intro: 'Formación jurídica para ejercer en litigios, asesoría corporativa, gobierno, derechos humanos y notaría, en un entorno legal cada vez más complejo.',
                        pros: ['Campo de acción muy amplio', 'Litigio independiente como opción', 'Esencial en cualquier organización'],
                        cons: ['Saturación del mercado legal', 'Años adicionales para especializarse', 'Ética bajo presión constante'],
                        retosKey: ['Derecho'],
                    },
                    'Criminología': {
                        intro: 'Estudio científico del crimen, el criminal y la víctima para apoyar a instituciones de seguridad, justicia y rehabilitación social.',
                        pros: ['Perfil único en seguridad pública', 'Creciente demanda en México', 'Trabajo con PGJ, SSP y privados'],
                        cons: ['Exposición a entornos de riesgo', 'Burocracia en instituciones gubernamentales'],
                        retosKey: ['Criminología'],
                    },
                    'Turismo': {
                        intro: 'Planificación y gestión de destinos turísticos, hotelería, eventos y experiencias culturales en una región con potencial histórico único.',
                        pros: ['Tampico como destino emergente', 'Sector de eventos y MICE en crecimiento', 'Emprendimiento en turismo local viable'],
                        cons: ['Estacionalidad del sector', 'Salarios iniciales bajos en hotelería', 'Vulnerabilidad ante crisis (pandemia, etc.)'],
                        retosKey: ['Turismo'],
                    },
                    'Arquitectura': {
                        intro: 'Diseño y planificación de espacios habitables, desde vivienda hasta urbanismo, integrando estética, funcionalidad y sustentabilidad.',
                        pros: ['Proyectos creativos de alto impacto', 'Despacho propio como meta alcanzable', 'Arquitectura sustentable en auge'],
                        cons: ['Carrera larga con muchas materias de taller', 'Inversión alta en materiales y software', 'Mercado saturado en ciudades grandes'],
                        retosKey: ['Arquitectura'],
                    },
                    'Diseño Gráfico': {
                        intro: 'Comunicación visual para branding, publicidad, medios digitales y editoriales, usando herramientas de diseño de nivel profesional.',
                        pros: ['Freelance y remoto altamente viables', 'Portafolio como carta de presentación', 'Demanda constante en marketing digital'],
                        cons: ['Subvaloración del trabajo creativo', 'Clientes difíciles frecuentes', 'Herramientas con licencias costosas'],
                        retosKey: ['Diseño', 'Diseño Gráfico'],
                    },
                    'Gastronomía': {
                        intro: 'Arte y ciencia de la cocina: técnicas culinarias, administración de restaurantes, repostería y cocina de autor en un contexto cultural rico.',
                        pros: ['Industria restaurantera en crecimiento local', 'Creatividad como herramienta de trabajo', 'Emprendimiento accesible'],
                        cons: ['Horarios nocturnos y en fines de semana', 'Alta rotación en el sector', 'Inversión inicial para negocio propio'],
                        retosKey: ['Gastronomía'],
                    },
                    'Comunicación': {
                        intro: 'Producción de contenidos periodísticos, audiovisuales y digitales para medios de comunicación, redes sociales y relaciones públicas.',
                        pros: ['Era digital abre infinidad de canales', 'Creación de contenido como negocio', 'Habilidades transferibles a cualquier sector'],
                        cons: ['Medios tradicionales en declive', 'Desinformación como reto ético constante'],
                        retosKey: ['Comunicación'],
                    },
                    'Música': {
                        intro: 'Formación en interpretación, composición y producción musical con énfasis en teoría musical, historia y tecnología de audio.',
                        pros: ['Expresión artística única', 'Producción musical digital accesible', 'Docencia como salida laboral estable'],
                        cons: ['Mercado laboral muy limitado localmente', 'Ingresos variables e impredecibles', 'Alta dedicación en práctica diaria'],
                        retosKey: ['Música'],
                    },
                },

                navItems: [
                    { id: 'inicio', label: 'Inicio', icon: 'home' },
                    { id: 'carreras', label: 'Carreras', icon: 'graduation-cap' },
                    { id: 'empresas', label: 'Empresas Afiliadas', icon: 'building-2' },
                    { id: 'retos', label: 'Retos', icon: 'trophy' }
                ],
                // Data for Carreras
                carrerasSearch: '',
                carrerasArea: 'Todas',
                areas: ['Todas', 'Ingeniería', 'Salud', 'Negocios', 'Artes/Educación'],
                carreras: [
                    { area: 'Ingeniería', nombre: 'Ing. en Sistemas Computacionales', unis: ['UAT', 'ITCM'] },
                    { area: 'Ingeniería', nombre: 'Ing. en Software', unis: ['Tecmilenio'] },
                    { area: 'Ingeniería', nombre: 'Ing. en TI', unis: ['UT Altamira'] },
                    { area: 'Ingeniería', nombre: 'Ing. en Negocios Digitales', unis: ['IEST'] },
                    { area: 'Ingeniería', nombre: 'Ing. Petrolera / Química', unis: ['ITCM', 'UNE'] },
                    { area: 'Ingeniería', nombre: 'Ing. Civil / Industrial', unis: ['UAT', 'ITCM', 'IEST'] },
                    { area: 'Ingeniería', nombre: 'Ing. Mecánico Naval', unis: ['Escuela Náutica'] },
                    { area: 'Ingeniería', nombre: 'Animación y Arte Digital', unis: ['UVM'] },
                    { area: 'Salud', nombre: 'Médico Cirujano', unis: ['UAT', 'UNE', 'IEST', 'ICEST'] },
                    { area: 'Salud', nombre: 'Enfermería / Odontología', unis: ['UAT'] },
                    { area: 'Salud', nombre: 'Nutrición', unis: ['UNE', 'UVM'] },
                    { area: 'Salud', nombre: 'Psicología', unis: ['UAT', 'IEST', 'UVM', 'UPN'] },
                    { area: 'Salud', nombre: 'Químico Farmacobiólogo', unis: ['UNE'] },
                    { area: 'Salud', nombre: 'Radiología', unis: ['ICEST', 'UAT'] },
                    { area: 'Negocios', nombre: 'Admin / Contaduría', unis: ['UAT', 'IEST', 'UNE', 'UNID'] },
                    { area: 'Negocios', nombre: 'Estrategia y Negocios', unis: ['ITESM'] },
                    { area: 'Negocios', nombre: 'Derecho', unis: ['UAT', 'IEST', 'UVM'] },
                    { area: 'Negocios', nombre: 'Criminología', unis: ['ICEST', 'UNID'] },
                    { area: 'Negocios', nombre: 'Turismo', unis: ['UNID'] },
                    { area: 'Artes/Educación', nombre: 'Arquitectura', unis: ['UAT/FADU', 'IEST'] },
                    { area: 'Artes/Educación', nombre: 'Diseño Gráfico', unis: ['UAT', 'IEST', 'UNE', 'Tecmilenio'] },
                    { area: 'Artes/Educación', nombre: 'Gastronomía', unis: ['IEST', 'Sugar'] },
                    { area: 'Artes/Educación', nombre: 'Comunicación', unis: ['UAT', 'UNE'] },
                    { area: 'Artes/Educación', nombre: 'Música', unis: ['UAT'] }
                ],
                get filteredCarreras() {
                    return this.carreras.filter(c => {
                        const matchArea = this.carrerasArea === 'Todas' || c.area === this.carrerasArea;
                        const matchSearch = c.nombre.toLowerCase().includes(this.carrerasSearch.toLowerCase()) || 
                                            c.unis.join(' ').toLowerCase().includes(this.carrerasSearch.toLowerCase());
                        return matchArea && matchSearch;
                    }).sort((a, b) => {
                        const vocArea = this.vocationalArea;
                        if (this.carrerasArea === 'Todas' && vocArea) {
                            const aMatch = a.area === vocArea;
                            const bMatch = b.area === vocArea;
                            if (aMatch && !bMatch) return -1;
                            if (!aMatch && bMatch) return 1;
                        }
                        return 0;
                    });
                },
                
                // Data for Empresas
                empresas: [
                    {
                        nombre: 'Microsoft / Windows', logo: 'MS', area: 'Ingeniería', premium: true,
                        desc: 'Líder global en software empresarial y soluciones en la nube (Azure, Microsoft 365). Referente mundial en innovación tecnológica.',
                        intro: 'Microsoft impulsa la transformación digital de organizaciones en todo el mundo. Sus pasantías en la zona ofrecen acceso a proyectos reales de Azure, Power Platform y desarrollo con .NET, con mentoría de ingenieros senior certificados.',
                        pros: ['Mentoría de ingenieros senior certificados', 'Acceso a tecnologías de clase mundial', 'Posibilidad de oferta laboral directa', 'Certificaciones Microsoft incluidas'],
                        cons: ['Alta carga de trabajo y presión de entrega', 'Inglés técnico requerido (B2+)', 'Competencia muy alta entre candidatos'],
                        skillTags: ['Azure', 'C#', '.NET', 'SQL', 'React', 'TypeScript', 'Power BI'],
                        retosKey: ['Sistemas', 'Software', 'TI'],
                        borderL: 'border-l-blue-500', logoBg: 'bg-blue-600', glowBg: 'bg-blue-500',
                        areaBadge: 'bg-blue-100 text-blue-700', linkColor: 'text-blue-600 hover:text-blue-800',
                        headerBg: 'linear-gradient(135deg, #2563eb, #1e40af)',
                    },
                    {
                        nombre: 'Apple / Mac', logo: 'AP', area: 'Artes/Educación', premium: true,
                        desc: 'Innovación en hardware premium y ecosistemas creativos para diseñadores y desarrolladores.',
                        intro: 'Apple define los estándares del diseño de producto y experiencia de usuario a nivel global. Sus programas de pasantía se enfocan en UI/UX, desarrollo Swift y diseño industrial con herramientas de vanguardia.',
                        pros: ['Portafolio de primer nivel al egreso', 'Ambiente de trabajo creativo e innovador', 'Acceso a hardware y software exclusivos'],
                        cons: ['Cultura de confidencialidad muy estricta', 'Expectativas de perfección muy altas', 'Pocas plazas disponibles regionalmente'],
                        skillTags: ['Swift', 'Figma', 'Diseño UX', 'Motion Design', 'Final Cut'],
                        retosKey: ['Diseño', 'Animación', 'Software'],
                        borderL: 'border-l-purple-500', logoBg: 'bg-slate-800', glowBg: 'bg-purple-500',
                        areaBadge: 'bg-purple-100 text-purple-700', linkColor: 'text-purple-600 hover:text-purple-800',
                        headerBg: 'linear-gradient(135deg, #7c3aed, #4c1d95)',
                    },
                    {
                        nombre: 'Cisco', logo: 'CI', area: 'Ingeniería', premium: false,
                        desc: 'Gigante mundial de redes, ciberseguridad y telecomunicaciones empresariales.',
                        intro: 'Cisco es el backbone de internet a nivel global. En la zona Tampico-Madero trabaja con empresas del sector energético y portuario. Sus pasantías se enfocan en infraestructura de redes, ciberseguridad y automatización con Python.',
                        pros: ['Certificaciones CCNA/CCNP financiadas', 'Proyectos reales en sector industrial', 'Red de contactos internacional'],
                        cons: ['Turnos de guardia frecuentes', 'Curva de aprendizaje técnico empinada', 'Movilidad geográfica requerida a veces'],
                        skillTags: ['CCNA', 'Python', 'Linux', 'Ciberseguridad', 'VLANs', 'Firewall'],
                        retosKey: ['TI', 'Sistemas'],
                        borderL: 'border-l-cyan-500', logoBg: 'bg-cyan-600', glowBg: 'bg-cyan-500',
                        areaBadge: 'bg-cyan-100 text-cyan-700', linkColor: 'text-cyan-600 hover:text-cyan-800',
                        headerBg: 'linear-gradient(135deg, #0891b2, #164e63)',
                    },
                    {
                        nombre: 'MN Home Center', logo: 'MN', area: 'Negocios', premium: false,
                        desc: 'Soluciones locales de construcción y hogar (MN del Golfo) en la zona Tampico/Madero.',
                        intro: 'MN Home Center es referente en el mercado regional de materiales de construcción. Ofrece oportunidades en gestión de inventarios, cadena de suministro, ventas B2B y logística de última milla.',
                        pros: ['Empresa local con arraigo regional', 'Ambiente de aprendizaje práctico', 'Alta probabilidad de contratación fija'],
                        cons: ['Salarios competitivos pero menores que corporativos', 'Menor exposición a tecnología de punta', 'Ritmo de trabajo intenso en temporadas'],
                        skillTags: ['Excel', 'SAP', 'Logística', 'Ventas', 'Inventarios'],
                        retosKey: ['Negocios', 'Admin', 'Contaduría'],
                        borderL: 'border-l-amber-500', logoBg: 'bg-amber-600', glowBg: 'bg-amber-500',
                        areaBadge: 'bg-amber-100 text-amber-700', linkColor: 'text-amber-600 hover:text-amber-800',
                        headerBg: 'linear-gradient(135deg, #d97706, #92400e)',
                    },
                    {
                        nombre: 'Sinergia Software Factory', logo: 'SF', area: 'Ingeniería', premium: true,
                        desc: 'Expertos en desarrollo ágil y arquitectura de software en la zona Tampico–Madero.',
                        intro: 'Sinergia Software Factory es una fábrica de software local de alto rendimiento especializada en arquitecturas modernas (microservicios, DDD, CI/CD). Sus pasantes trabajan codo a codo con arquitectos senior en proyectos para clientes de energía y finanzas.',
                        pros: ['Mentoría directa de Arquitectos de Software', 'Stack moderno (Docker, Kubernetes, Go)', 'Ambiente ágil con sprints reales', 'Empresa local con proyección nacional'],
                        cons: ['Alta carga de trabajo en sprints finales', 'Requiere autogestión y proactividad', 'Poca estructura para perfiles muy junior'],
                        skillTags: ['Docker', 'Kubernetes', 'Laravel', 'React', 'Go', 'CI/CD', 'MySQL', 'Redis'],
                        retosKey: ['Software', 'Sistemas'],
                        borderL: 'border-l-blue-600', logoBg: 'bg-gradient-to-br from-blue-600 to-indigo-700', glowBg: 'bg-indigo-500',
                        areaBadge: 'bg-indigo-100 text-indigo-700', linkColor: 'text-indigo-600 hover:text-indigo-800',
                        headerBg: 'linear-gradient(135deg, #4f46e5, #1e1b4b)',
                    },
                    {
                        nombre: 'PetroGolfo Engineering', logo: 'PG', area: 'Ingeniería', premium: true,
                        desc: 'Consultoría de ingeniería para plataformas offshore y ductos en el Golfo de México.',
                        intro: 'PetroGolfo Engineering provee servicios de ingeniería de integridad estructural a PEMEX y empresas privadas del sector energético en el Golfo. Sus pasantes participan en simulaciones FEM, inspección de ductos y análisis de fatiga de materiales.',
                        pros: ['Sector estratégico con alta remuneración', 'Uso de software ANSYS y AutoCAD Plant 3D', 'Exposición a proyectos de gran escala', 'Posibilidad de trabajo offshore'],
                        cons: ['Riesgo laboral inherente al sector', 'Zonas de trabajo alejadas de la ciudad', 'Dependencia del precio del petróleo'],
                        skillTags: ['ANSYS', 'AutoCAD', 'SolidWorks', 'Mecánica', 'Cálculo Estructural', 'Python'],
                        retosKey: ['Civil', 'QFB'],
                        borderL: 'border-l-orange-500', logoBg: 'bg-gradient-to-br from-orange-500 to-red-700', glowBg: 'bg-orange-500',
                        areaBadge: 'bg-orange-100 text-orange-700', linkColor: 'text-orange-600 hover:text-orange-800',
                        headerBg: 'linear-gradient(135deg, #ea580c, #7c2d12)',
                    },
                    {
                        nombre: 'BioSalud Digital', logo: 'BS', area: 'Salud', premium: false,
                        desc: 'Startup de innovación en telemedicina y expedientes clínicos electrónicos seguros.',
                        intro: 'BioSalud Digital combina medicina y tecnología para ofrecer plataformas de telemedicina a clínicas y hospitales en el norte de Tamaulipas. Sus pasantes trabajan en equipos mixtos (médicos + devs) desarrollando soluciones con cifrado HIPAA-compliant.',
                        pros: ['Impacto social directo en salud regional', 'Trabajo interdisciplinario médico-tecnológico', 'Stack moderno con enfoque en privacidad', 'Startup = aprendizaje acelerado'],
                        cons: ['Startup con recursos limitados', 'Alta responsabilidad por sensibilidad de datos', 'Ritmo de trabajo acelerado e impredecible'],
                        skillTags: ['Laravel', 'Vue.js', 'Criptografía', 'MySQL', 'HIPAA', 'REST API', 'Telemedicina'],
                        retosKey: ['Software', 'Sistemas', 'TI'],
                        borderL: 'border-l-emerald-500', logoBg: 'bg-gradient-to-br from-emerald-500 to-green-700', glowBg: 'bg-emerald-500',
                        areaBadge: 'bg-emerald-100 text-emerald-700', linkColor: 'text-emerald-600 hover:text-emerald-800',
                        headerBg: 'linear-gradient(135deg, #059669, #064e3b)',
                    },
                    {
                        nombre: 'Nexus Logistics & Port', logo: 'NL', area: 'Negocios', premium: false,
                        desc: 'Operaciones logísticas inteligentes en el Puerto de Altamira, tercero en volumen nacional.',
                        intro: 'Nexus Logistics & Port gestiona operaciones de importación/exportación en el Puerto de Altamira. Sus pasantes trabajan en optimización de rutas, gestión de inventarios JIT y proyectos de digitalización de procesos aduanales con tecnología IoT.',
                        pros: ['Exposición real a comercio exterior', 'Ambiente dinámico e internacional', 'Acceso a tecnología IoT y WMS avanzado'],
                        cons: ['Horarios operativos en puertos (24/7)', 'Alta presión en períodos de alta carga', 'Movilidad al Puerto de Altamira requerida'],
                        skillTags: ['Excel avanzado', 'SAP', 'SQL', 'Python', 'Logística', 'Comercio Exterior', 'Power BI'],
                        retosKey: ['TI', 'Estrategia', 'Admin'],
                        borderL: 'border-l-teal-500', logoBg: 'bg-gradient-to-br from-teal-600 to-cyan-700', glowBg: 'bg-teal-500',
                        areaBadge: 'bg-teal-100 text-teal-700', linkColor: 'text-teal-600 hover:text-teal-800',
                        headerBg: 'linear-gradient(135deg, #0d9488, #134e4a)',
                    },
                    {
                        nombre: 'FADU Studio Center', logo: 'FS', area: 'Artes/Educación', premium: true,
                        desc: 'Estudio de arquitectura y diseño de vanguardia especializado en proyectos sustentables.',
                        intro: 'FADU Studio Center es el estudio de arquitectura más reconocido de la región, con proyectos de diseño bioclimático, renderizado paramétrico y urbanismo táctico. Sus pasantes participan en el proceso creativo completo, de boceto a render fotorrealista.',
                        pros: ['Portafolio arquitectónico de nivel profesional', 'Uso de Revit, Rhino y Lumion desde el día 1', 'Proyectos con impacto urbano real', 'Premio Nacional de Arquitectura 2024'],
                        cons: ['Cultura de perfeccionismo exigente', 'Trabajo extra en días de entrega', 'Compensación económica modesta al inicio'],
                        skillTags: ['AutoCAD', 'Revit', 'Rhino', 'Lumion', 'SketchUp', 'Diseño Bioclimático', 'Renderizado 3D'],
                        retosKey: ['Arquitectura', 'Diseño'],
                        borderL: 'border-l-violet-500', logoBg: 'bg-gradient-to-br from-violet-600 to-purple-800', glowBg: 'bg-violet-500',
                        areaBadge: 'bg-violet-100 text-violet-700', linkColor: 'text-violet-600 hover:text-violet-800',
                        headerBg: 'linear-gradient(135deg, #7c3aed, #3b0764)',
                    },
                    {
                        nombre: 'AquaMar Construction', logo: 'AM', area: 'Ingeniería', premium: false,
                        desc: 'Infraestructura marítima y construcción civil especializada en entornos costeros y portuarios.',
                        intro: 'AquaMar Construction construye y rehabilita muelles, escolleras y estructuras marítimas en el Golfo de México. Sus pasantes colaboran en el cálculo estructural, batimetría, análisis de suelos marinos y supervisión de obra costera.',
                        pros: ['Proyectos únicos de ingeniería costera', 'Trabajo de campo en entornos marítimos', 'Alta especialización en nicho exclusivo', 'Crecimiento acelerado por obra pública'],
                        cons: ['Trabajo en zonas remotas y bajo el sol', 'Riesgo ambiental y seguridad laboral', 'Temporadas irregulares de obra'],
                        skillTags: ['AutoCAD', 'Civil 3D', 'Cálculo Estructural', 'Geotécnia', 'SAP2000', 'Mecánica de Suelos'],
                        retosKey: ['Civil'],
                        borderL: 'border-l-sky-500', logoBg: 'bg-gradient-to-br from-sky-500 to-blue-700', glowBg: 'bg-sky-500',
                        areaBadge: 'bg-sky-100 text-sky-700', linkColor: 'text-sky-600 hover:text-sky-800',
                        headerBg: 'linear-gradient(135deg, #0284c7, #0c4a6e)',
                    },
                ],

                // Data for Retos
                retosSearch: '',
                retosCategoria: 'Todas',
                retos: {!! json_encode($retos ?? []) !!},
                retosGrouped: {!! json_encode($retosGrouped ?? []) !!},
                vocationalArea: '{{ $vocationalArea ?? '' }}',
                
                get filteredGroupedRetos() {
                    return this.retosGrouped.map(group => {
                        return {
                            category: group.category,
                            retos: group.retos.filter(r => {
                                const matchCat = this.retosCategoria === 'Todas' || r.cat === this.retosCategoria;
                                const matchSearch = r.titulo.toLowerCase().includes(this.retosSearch.toLowerCase()) || 
                                                    r.carrera.toLowerCase().includes(this.retosSearch.toLowerCase());
                                return matchCat && matchSearch;
                            })
                        };
                    }).filter(group => group.retos.length > 0);
                },

                // Perfil data
                name: '{{ $user->name ?? "" }}',
                email: '{{ $user->email ?? "" }}',
                profilePhotoUrl: '{{ $user->profile_photo_url ?? "" }}',
                photoFile: null,
                skills: {!! json_encode($user->skills ?? []) !!},
                get progress() {
                    let p = 0;
                    if (this.name && this.name.trim() !== '') p += 25;
                    if (this.email && this.email.trim() !== '') p += 25;
                    if (this.profilePhotoUrl && this.profilePhotoUrl !== '') p += 25;
                    if (this.skills && this.skills.length > 0) p += 25;
                    return p;
                },
                evolutionModal: {
                    open: false,
                    loading: false,
                    history: [],
                    chartInstance: null
                },
                saving: false,
                showToast: false,

                // Recent activities loaded from backend
                recentActivities: {!! json_encode($alumno?->recent_activities ?? []) !!},

                // Computed: retos linked to current modal career via retosKey
                get carreraRetosLinked() {
                    if (!this.carreraModal.data) return [];
                    const detail = this.carreraDetails[this.carreraModal.data.nombre];
                    if (!detail || !detail.retosKey || detail.retosKey.length === 0) return [];
                    return this.retos.filter(r =>
                        r.carrera && detail.retosKey.some(k => r.carrera.toLowerCase().includes(k.toLowerCase()))
                    );
                },

                // Check if opened career's area matches vocational test result
                isMatchIdeal(area) {
                    const vocArea = '{{ $vocationalArea ?? '' }}';
                    return vocArea && area && vocArea.trim() === area.trim();
                },

                // Open modal, enrich with detail data, record view
                openCarreraModal(carrera) {
                    const detail = this.carreraDetails[carrera.nombre] || {};
                    this.carreraModal.data = { ...carrera, ...detail };
                    this.carreraModal.open = true;
                    this.$nextTick(() => lucide.createIcons());

                    // Record view in backend
                    fetch('{{ route('career.view') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            carrera_nombre: carrera.nombre,
                            carrera_unis: carrera.unis.join(', '),
                            carrera_area: carrera.area,
                        })
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            // Sync recentActivities so Inicio tab updates immediately
                            this.recentActivities = data.activities;
                        }
                    })
                    .catch(() => {});
                },


                // Open empresa modal & record view in recent activities
                openEmpresaModal(empresa) {
                    this.empresaModal.data = empresa;
                    this.empresaModal.open = true;
                    this.$nextTick(() => lucide.createIcons());

                    fetch('{{ route('career.view') }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ carrera_nombre: empresa.nombre, carrera_unis: empresa.area, carrera_area: empresa.area, type: 'empresa' })
                    }).then(r => r.json()).then(d => { if (d.success) this.recentActivities = d.activities; }).catch(() => {});
                },

                openRetoModal(reto) {
                    this.retoModal.data = reto;
                    this.retoModal.submissionStatus = null;
                    this.retoModal.score = null;
                    this.retoModal.feedback = null;
                    this.retoModal.threads = [];
                    this.retoModal.newMessage = '';
                    this.retoModal.sendingMessage = false;
                    this.retoModal.file = null;
                    this.retoModal.startingReto = false;
                    
                    let act = this.retosActivos.find(r => r.titulo === reto.titulo);
                    if (act) {
                        this.retoModal.activeStatus = act.status;
                        this.retoModal.deadlineAt = act.expires_at || act.deadline_at;
                        this.retoModal.blockedUntil = act.blocked_until;
                        this.retoModal.startedAt = act.started_at;
                        // Format started_at for display
                        if (act.started_at) {
                            const d = new Date(act.started_at);
                            this.retoModal.startedAtText = d.toLocaleString('es-MX', { day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit' });
                        }
                    } else {
                        this.retoModal.activeStatus = null;
                        this.retoModal.deadlineAt = null;
                        this.retoModal.blockedUntil = null;
                        this.retoModal.startedAt = null;
                        this.retoModal.startedAtText = '';
                    }
                    this.retoModal.timerText = '';
                    this.retoModal.timerUrgent = false;
                    this.retoModal.timerPercent = 100;
                    
                    this.retoModal.open = true;
                    this.$nextTick(() => lucide.createIcons());

                    // Record view
                    fetch('{{ route('career.view') }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ carrera_nombre: reto.titulo, carrera_unis: reto.dif, carrera_area: reto.carrera, type: 'reto' })
                    }).then(r => r.json()).then(d => { if (d.success) this.recentActivities = d.activities; }).catch(() => {});

                    // Fetch status
                    fetch('{{ route('submission.status') }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ challenge_title: reto.titulo })
                    }).then(r => r.json()).then(d => {
                        if (d.success && d.submission) {
                            this.retoModal.submissionStatus = d.submission.status;
                            this.retoModal.score = d.submission.score;
                            this.retoModal.feedback = d.submission.feedback;
                            this.retoModal.fileName = d.submission.file_name;
                            if (d.submission.status === 'enviado' || d.submission.status === 'revisado' || d.submission.status === 'aprobado') {
                                this.retoModal.activeStatus = 'entregado';
                            }
                            if (this.retosCompletados.indexOf(reto.titulo) === -1) {
                                this.retosCompletados.push(reto.titulo);
                            }
                            this.loadThreads(d.submission.id);
                        }
                    }).catch(() => {});
                },

                async startReto() {
                    this.retoModal.startingReto = true;
                    try {
                        const res = await fetch('{{ route("dashboard.startReto") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ challenge_title: this.retoModal.data.titulo })
                        });
                        const json = await res.json();
                        this.retoModal.startingReto = false;

                        if (json.success) {
                            this.showToastMsg(`¡Reto Iniciado! Tienes ${json.hours}h para completarlo.`);
                            this.retoModal.activeStatus = 'progreso';
                            this.retoModal.deadlineAt = json.expires_at;
                            this.retoModal.startedAt = json.started_at;
                            this.retoModal.timerPercent = 100;
                            this.retoModal.timerUrgent = false;
                            
                            // Format started_at for display
                            const d = new Date(json.started_at);
                            this.retoModal.startedAtText = d.toLocaleString('es-MX', { day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit' });
                            
                            // Optimistic update for UI to reflect changes immediately
                            if (!this.retosActivos.find(r => r.titulo === this.retoModal.data.titulo)) {
                                this.retosActivos.push({ titulo: this.retoModal.data.titulo, status: 'progreso' });
                            }
                            this.$nextTick(() => lucide.createIcons());
                            
                            // Force immediate counts update
                            fetch('{{ route("dashboard.counts") }}').then(r => r.json()).then(data => {
                                this.retosActivos = data.retosActivos || [];
                                this.retosEnviados = data.retosEnviados;
                                this.retosCompletados = data.retosCompletadosTitulos || [];
                            });
                        } else {
                            // Manejar errores específicos
                            if (json.limit) {
                                this.showToastMsg('⚠️ Solo puedes tener 3 retos activos. Termina uno para iniciar otro.');
                            } else if (json.blocked) {
                                this.retoModal.activeStatus = 'fallado';
                                this.retoModal.blockedUntil = json.blocked_until;
                                this.showToastMsg('🔒 ' + json.message);
                            } else {
                                this.showToastMsg('❌ ' + (json.message || 'Error al iniciar reto'));
                            }
                            this.$nextTick(() => lucide.createIcons());
                        }
                    } catch (e) {
                        this.retoModal.startingReto = false;
                        console.error(e);
                        this.showToastMsg('Error de conexión al iniciar el reto');
                    }
                },

                loadThreads(submissionId) {
                    fetch('{{ route('submission.threads') }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ submission_id: submissionId })
                    }).then(r => r.json()).then(d => {
                        this.retoModal.threads = d;
                        this.$nextTick(() => {
                            const container = document.getElementById('alumno-chat-container');
                            if (container) container.scrollTop = container.scrollHeight;
                        });
                    }).catch(() => {});
                },

                sendThreadMessage() {
                    if (!this.retoModal.newMessage.trim() || this.retoModal.sendingMessage) return;
                    this.retoModal.sendingMessage = true;
                    
                    fetch('{{ route('submission.status') }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ challenge_title: this.retoModal.data.titulo })
                    }).then(r => r.json()).then(d => {
                        if (d.success && d.submission) {
                            fetch('{{ route('submission.message') }}', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({ submission_id: d.submission.id, message: this.retoModal.newMessage })
                            }).then(r2 => r2.json()).then(d2 => {
                                if (d2.success) {
                                    this.retoModal.threads.push(d2.message);
                                    this.retoModal.newMessage = '';
                                    this.$nextTick(() => {
                                        const container = document.getElementById('alumno-chat-container');
                                        if (container) container.scrollTop = container.scrollHeight;
                                    });
                                }
                                this.retoModal.sendingMessage = false;
                            }).catch(() => { this.retoModal.sendingMessage = false; });
                        } else {
                            this.retoModal.sendingMessage = false;
                        }
                    }).catch(() => { this.retoModal.sendingMessage = false; });
                },

                handleRetoFileUpload(event) {
                    const file = event.target.files[0];
                    if (file) {
                        const ext = file.name.split('.').pop().toLowerCase();
                        if (['pdf', 'xlsx', 'docx'].includes(ext)) {
                            this.retoModal.file = file;
                        } else {
                            alert('Formato de archivo no permitido. Usa .pdf, .xlsx o .docx');
                            event.target.value = '';
                            this.retoModal.file = null;
                        }
                    }
                },

                retryReto() {
                    this.retoModal.loading = true;
                    fetch('/submission/retry', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ challenge_title: this.retoModal.data.titulo })
                    }).then(r => r.json()).then(d => {
                        this.retoModal.loading = false;
                        if (d.success) {
                            this.retoModal.submissionStatus = 'devuelto';
                            this.retoModal.file = null;
                            this.retoModal.fileName = null;
                            this.retoModal.activeStatus = 'progreso';
                            // Note: the red dot for this notification will disappear next time counts refresh or we can proactively fetch
                            this.fetchCounts();
                            setTimeout(() => { lucide.createIcons(); }, 50);
                        }
                    }).catch(e => {
                        this.retoModal.loading = false;
                        console.error(e);
                    });
                },

                submitReto() {
                    if (!this.retoModal.file) return;
                    this.retoModal.loading = true;
                    
                    const formData = new FormData();
                    formData.append('challenge_title', this.retoModal.data.titulo);
                    formData.append('challenge_area', this.retoModal.data.carrera);
                    formData.append('challenge_difficulty', this.retoModal.data.dif);
                    formData.append('file', this.retoModal.file);
                    formData.append('_token', '{{ csrf_token() }}');

                    fetch('{{ route('submission.store') }}', {
                        method: 'POST',
                        body: formData
                    })
                    .then(r => r.json())
                    .then(d => {
                        this.retoModal.loading = false;
                        if (d.success) {
                            this.retoModal.submissionStatus = 'enviado';
                            this.retoModal.activeStatus = 'entregado';
                            this.retoModal.fileName = this.retoModal.file.name;
                            this.retoModal.file = null;
                            
                            // Optimistic local update of retosActivos
                            const act = this.retosActivos.find(r => r.titulo === this.retoModal.data.titulo);
                            if (act) {
                                act.status = 'entregado';
                            } else {
                                this.retosActivos.push({ titulo: this.retoModal.data.titulo, status: 'entregado' });
                            }
                            
                            if (!this.retosCompletados.includes(this.retoModal.data.titulo)) {
                                this.retosCompletados.push(this.retoModal.data.titulo);
                            }
                            this.retosEnviados++;
                            this.$nextTick(() => lucide.createIcons());
                            
                            // Confetti
                            confetti({
                                particleCount: 150,
                                spread: 70,
                                origin: { y: 0.6 },
                                colors: ['#f97316', '#3b82f6', '#10b981']
                            });

                            // Refresh counts to update Retos en Progreso counter
                            fetch('{{ route("dashboard.counts") }}').then(r => r.json()).then(data => {
                                this.retosActivos = data.retosActivos || [];
                                this.retosEnviados = data.retosEnviados;
                                this.retosCompletados = data.retosCompletadosTitulos || [];
                            });

                            // Calculate company mastery
                            const empresa = this.empresas.find(e => e.retosKey && e.retosKey.some(k => this.retoModal.data.carrera && this.retoModal.data.carrera.toLowerCase().includes(k.toLowerCase())));
                            if (empresa) {
                                const maestria = this.calcMaestria(empresa);
                                this.showToastMsg(`¡Tu maestría con ${empresa.nombre} ha subido al ${maestria}%!`);
                            } else {
                                this.showToastMsg('¡Reto enviado con éxito!');
                            }
                        } else {
                            // Handle server-side errors (expired time, blocked, etc.)
                            this.showToastMsg('❌ ' + (d.message || 'Error al enviar el reto'));
                            // Refresh state in case the reto was blocked server-side
                            fetch('{{ route("dashboard.counts") }}').then(r => r.json()).then(data => {
                                this.retosActivos = data.retosActivos || [];
                                let act = this.retosActivos.find(r => r.titulo === this.retoModal.data?.titulo);
                                if (act) {
                                    this.retoModal.activeStatus = act.status;
                                    this.retoModal.blockedUntil = act.blocked_until;
                                }
                            });
                        }
                    })
                    .catch(() => {
                        this.retoModal.loading = false;
                        this.showToastMsg('Error de conexión al enviar el reto');
                    });
                },

                // Retos Avanzados for the open empresa modal
                get empresaRetosLinked() {
                    if (!this.empresaModal.data?.retosKey) return [];
                    return this.retos.filter(r =>
                        r.dif === 'Avanzada' && r.carrera &&
                        this.empresaModal.data.retosKey.some(k => r.carrera.toLowerCase().includes(k.toLowerCase()))
                    );
                },

                // Maestria % based on completed challenges for this company
                calcMaestria(empresa) {
                    if (!empresa?.retosKey) return 0;
                    const retosDeEmpresa = this.retos.filter(r => 
                        r.carrera && empresa.retosKey.some(k => r.carrera.toLowerCase().includes(k.toLowerCase()))
                    );
                    if (retosDeEmpresa.length === 0) return 0;
                    const completados = retosDeEmpresa.filter(r => this.retosCompletados.includes(r.titulo)).length;
                    return Math.min(100, Math.round((completados / retosDeEmpresa.length) * 100));
                },

                completarReto(reto) {
                    if (this.retosCompletados.includes(reto.titulo)) return;
                    this.retosCompletados.push(reto.titulo);
                    
                    const empresa = this.empresas.find(e => e.retosKey && e.retosKey.some(k => reto.carrera && reto.carrera.toLowerCase().includes(k.toLowerCase())));
                    
                    if (empresa) {
                        const maestria = this.calcMaestria(empresa);
                        this.toastMessage = `¡Tu maestría con ${empresa.nombre} ha subido al ${maestria}%!`;
                        this.showToast = true;
                        setTimeout(() => this.showToast = false, 4000);
                        
                        // Actualizar visto recientemente automáticamente
                        fetch('{{ route('career.view') }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ carrera_nombre: empresa.nombre, carrera_unis: empresa.area, carrera_area: empresa.area, type: 'empresa' })
                        }).then(r => r.json()).then(d => { if (d.success) this.recentActivities = d.activities; }).catch(() => {});
                    } else {
                        this.toastMessage = `¡Reto completado con éxito!`;
                        this.showToast = true;
                        setTimeout(() => this.showToast = false, 4000);
                    }
                    this.$nextTick(() => lucide.createIcons());
                },

                // ── Helper: Mostrar toast genérico ──
                showToastMsg(msg) {
                    this.toastMessage = msg;
                    this.showToast = true;
                    setTimeout(() => this.showToast = false, 4000);
                },

                // ── Helper: Horas según dificultad (para UI) ──
                getDifficultyHours(dif) {
                    const map = { 'Fácil': 12, 'Media': 24, 'Medio': 24, 'Difícil': 36, 'Avanzada': 48, 'Avanzado': 48 };
                    return map[dif] || 12;
                },

                // ── Helper: Formatear blocked_until para display ──
                formatBlockedUntil(dateStr) {
                    if (!dateStr) return '-';
                    const d = new Date(dateStr);
                    return d.toLocaleString('es-MX', { day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' });
                },

                // ── Helper: Verificar si un reto está en progreso ──
                isRetoInProgress(titulo) {
                    const act = this.retosActivos.find(r => r.titulo === titulo);
                    return act && act.status === 'progreso';
                },

                // ── Helper: Verificar si un reto está enviado/entregado ──
                isRetoEnviado(titulo) {
                    if (this.retosCompletados.includes(titulo)) return true;
                    const act = this.retosActivos.find(r => r.titulo === titulo);
                    return act && act.status === 'entregado';
                },

                // ── Helper: Cancelar Reto ──
                async cancelReto() {
                    if (!confirm('¿Estás seguro de cancelar? Se perderá tu progreso y el archivo subido en este reto.')) {
                        return;
                    }
                    this.retoModal.startingReto = true;
                    try {
                        const res = await fetch('{{ route("dashboard.cancelReto") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ challenge_title: this.retoModal.data.titulo })
                        });
                        const json = await res.json();
                        this.retoModal.startingReto = false;

                        if (json.success) {
                            this.showToastMsg('Reto cancelado exitosamente.');
                            this.retoModal.activeStatus = null;
                            this.retoModal.deadlineAt = null;
                            this.retoModal.startedAt = null;
                            this.retoModal.timerText = '';
                            this.retoModal.timerPercent = 100;
                            this.retoModal.timerUrgent = false;
                            this.retoModal.file = null; // Clean up UI file
                            
                            // Remove from active challenges to update UI immediately
                            this.retosActivos = this.retosActivos.filter(r => r.titulo !== this.retoModal.data.titulo);
                            
                            // Force immediate counts update
                            fetch('{{ route("dashboard.counts") }}').then(r => r.json()).then(data => {
                                this.retosActivos = data.retosActivos || [];
                                this.retosEnviados = data.retosEnviados;
                                this.retosCompletados = data.retosCompletadosTitulos || [];
                            });
                            
                            this.$nextTick(() => lucide.createIcons());
                        } else {
                            this.showToastMsg('❌ ' + (json.message || 'Error al cancelar reto'));
                        }
                    } catch (e) {
                        this.retoModal.startingReto = false;
                        console.error(e);
                        this.showToastMsg('Error de conexión al cancelar el reto');
                    }
                },

                async openEvolutionModal() {
                    this.evolutionModal.open = true;
                    this.evolutionModal.loading = true;

                    try {
                        const res = await fetch('{{ route("test.history") }}');
                        const data = await res.json();
                        if (data.success) {
                            this.evolutionModal.history = data.history;
                        }
                    } catch (e) {
                        console.error('Error loading history:', e);
                    } finally {
                        this.evolutionModal.loading = false;
                        if (this.evolutionModal.history.length > 0) {
                            this.$nextTick(() => {
                                this.renderEvolutionChart();
                                lucide.createIcons();
                            });
                        } else {
                            this.$nextTick(() => lucide.createIcons());
                        }
                    }
                },

                async renderEvolutionChart() {
                    if (typeof Chart === 'undefined') {
                        await new Promise((resolve) => {
                            const script = document.createElement('script');
                            script.src = 'https://cdn.jsdelivr.net/npm/chart.js';
                            script.onload = resolve;
                            document.head.appendChild(script);
                        });
                    }

                    const canvas = document.getElementById('evolutionRadarChart');
                    if (!canvas) return;

                    if (this.evolutionModal.chartInstance) {
                        this.evolutionModal.chartInstance.destroy();
                    }

                    const history = this.evolutionModal.history;
                    const firstTest = history[0];
                    const lastTest = history[history.length - 1];

                    const labels = ['Ingeniería', 'Salud', 'Negocios', 'Artes/Educación'];
                    
                    const firstScores = labels.map(l => firstTest.scores[l] || 0);
                    const lastScores = labels.map(l => lastTest.scores[l] || 0);
                    
                    const datasets = [
                        {
                            label: history.length === 1 ? 'Tu Perfil Actual' : 'Primer Test',
                            data: firstScores,
                            backgroundColor: history.length === 1 ? 'rgba(59, 130, 246, 0.4)' : 'rgba(148, 163, 184, 0.3)',
                            borderColor: history.length === 1 ? '#2563eb' : '#64748b',
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: history.length === 1 ? '#2563eb' : '#64748b',
                            pointBorderWidth: 2,
                            borderWidth: 2,
                        }
                    ];

                    if (history.length > 1) {
                        datasets.push({
                            label: 'Último Test (Actual)',
                            data: lastScores,
                            backgroundColor: 'rgba(16, 185, 129, 0.4)',
                            borderColor: '#059669',
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#059669',
                            pointBorderWidth: 2,
                            borderWidth: 2,
                        });
                    }

                    const ctx = canvas.getContext('2d');
                    this.evolutionModal.chartInstance = new Chart(ctx, {
                        type: 'radar',
                        data: {
                            labels: labels,
                            datasets: datasets
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                r: {
                                    angleLines: { color: 'rgba(0, 0, 0, 0.05)' },
                                    grid: { color: 'rgba(0, 0, 0, 0.05)' },
                                    pointLabels: {
                                        font: { family: "'Inter', sans-serif", size: 11, weight: 'bold' },
                                        color: '#64748b'
                                    },
                                    ticks: { display: false, beginAtZero: true }
                                }
                            },
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: { font: { family: "'Inter', sans-serif", size: 12 }, usePointStyle: true }
                                }
                            }
                        }
                    });
                },

                // downloadEvolutionReport logic is handled inline in the button with x-data

                addSkill(skillName) {
                    const trimmed = skillName.trim();
                    if (trimmed && !this.skills.some(s => s.toLowerCase() === trimmed.toLowerCase())) {
                        this.skills.push(trimmed);
                        this.$nextTick(() => lucide.createIcons());
                    }
                },

                handlePhotoUpload(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.photoFile = file;
                        this.profilePhotoUrl = URL.createObjectURL(file);
                        this.$nextTick(() => lucide.createIcons());
                    }
                },

                saveProfile() {
                    this.saving = true;
                    
                    const formData = new FormData();
                    formData.append('name', this.name);
                    formData.append('email', this.email);
                    this.skills.forEach((skill, index) => {
                        formData.append(`skills[${index}]`, skill);
                    });
                    if (this.photoFile) {
                        formData.append('profile_photo', this.photoFile);
                    }
                    formData.append('_token', '{{ csrf_token() }}');

                    fetch('{{ route("profile.update") }}', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        this.saving = false;
                        if (data.success) {
                            this.name = data.user.name;
                            this.email = data.user.email;
                            this.profilePhotoUrl = data.user.profile_photo_url || this.profilePhotoUrl;
                            this.skills = data.user.skills || [];
                            
                            this.showToast = true;
                            setTimeout(() => this.showToast = false, 3000);
                        }
                    })
                    .catch(error => {
                        this.saving = false;
                        console.error('Error:', error);
                    });
                },

                init() {
                    lucide.createIcons();
                    this.$watch('activeTab', () => { this.$nextTick(() => lucide.createIcons()); });
                    this.$watch('filteredCarreras', () => { this.$nextTick(() => lucide.createIcons()); });
                    this.$watch('filteredGroupedRetos', () => { this.$nextTick(() => lucide.createIcons()); });
                    this.$watch('carreraModal.open', (val) => {
                        this.$nextTick(() => lucide.createIcons());
                        document.body.style.overflow = val ? 'hidden' : '';
                    });
                    this.$watch('empresaModal.open', (val) => {
                        this.$nextTick(() => lucide.createIcons());
                        document.body.style.overflow = val ? 'hidden' : '';
                    });
                    this.$watch('retoModal.open', (val) => {
                        this.$nextTick(() => lucide.createIcons());
                        document.body.style.overflow = val ? 'hidden' : '';
                    });
                    this.$watch('retoModal.threads', () => {
                        this.$nextTick(() => lucide.createIcons());
                    });

                    // ── Polling: Sync data from server every 5s ──
                    setInterval(() => {
                        fetch('{{ route('dashboard.counts') }}')
                            .then(r => r.json())
                            .then(data => {
                                if (data.totalRetos !== undefined) {
                                    this.totalRetos = data.totalRetos;
                                    this.retosRevisados = data.retosRevisados;
                                    this.retosEnviados = data.retosEnviados;
                                    this.retosCompletados = data.retosCompletadosTitulos || [];
                                    this.notificaciones = data.notificaciones.filter(n => !this.dismissedNotifs.includes(n.id));
                                    this.retosActivos = data.retosActivos || [];
                                    
                                    if (data.empresasMaestria) {
                                        this.empresas.forEach(emp => {
                                            if (data.empresasMaestria[emp.nombre] !== undefined) {
                                                emp.progreso = data.empresasMaestria[emp.nombre];
                                            }
                                        });
                                    }
                                }
                            });
                    }, 5000);
                    
                    // ── Timer: Countdown regresivo HH:MM:SS persistente ──
                    setInterval(() => {
                        if (this.retoModal.open && this.retoModal.activeStatus === 'progreso' && this.retoModal.deadlineAt) {
                            const end = new Date(this.retoModal.deadlineAt).getTime();
                            const now = new Date().getTime();
                            const diff = end - now;
                            
                            if (diff <= 0) {
                                this.retoModal.timerText = '00:00:00';
                                this.retoModal.timerUrgent = true;
                                this.retoModal.timerPercent = 0;
                                this.retoModal.activeStatus = 'fallado';
                                fetch('{{ route("dashboard.counts") }}').then(r => r.json()).then(data => {
                                    this.retosActivos = data.retosActivos || [];
                                    let act = this.retosActivos.find(r => r.titulo === this.retoModal.data?.titulo);
                                    if (act) {
                                        this.retoModal.activeStatus = act.status;
                                        this.retoModal.blockedUntil = act.blocked_until;
                                    }
                                    this.retosEnviados = data.retosEnviados;
                                    this.retosCompletados = data.retosCompletadosTitulos || [];
                                });
                                this.showToastMsg('⏰ El tiempo ha expirado. Reto bloqueado por 72 horas.');
                            } else {
                                const h = Math.floor(diff / (1000 * 60 * 60));
                                const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                                const s = Math.floor((diff % (1000 * 60)) / 1000);
                                this.retoModal.timerText = `${h.toString().padStart(2,'0')}:${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`;
                                this.retoModal.timerUrgent = diff < (60 * 60 * 1000);
                                
                                if (this.retoModal.startedAt) {
                                    const start = new Date(this.retoModal.startedAt).getTime();
                                    const total = end - start;
                                    this.retoModal.timerPercent = Math.max(0, Math.min(100, (diff / total) * 100));
                                }
                            }
                        }
                    }, 1000);
                }
            }
        }
    </script>
    
    <!-- TOAST NOTIFICATION -->
    <div x-show="showToast" x-cloak
         class="fixed bottom-4 right-4 z-[100] bg-slate-900 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4">
        <div class="w-8 h-8 rounded-full bg-green-500/20 flex items-center justify-center text-green-400">
            <i data-lucide="check" class="w-5 h-5"></i>
        </div>
        <p class="font-bold text-sm" x-text="toastMessage"></p>
    </div>
</body>
</html>
