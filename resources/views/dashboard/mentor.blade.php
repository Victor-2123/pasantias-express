<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Mentor · Pasantías Express</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
        .gradient-blue { background: linear-gradient(135deg, #2563EB 0%, #1E40AF 100%); }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex text-slate-800" x-data="mentorDashboard()">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 min-h-screen flex flex-col fixed">
        <div class="p-6 border-b border-slate-800">
            <div class="flex items-center gap-2">
                <div class="w-9 h-9 bg-blue-500 rounded-full flex items-center justify-center">
                    <span class="text-white font-bold text-sm">P</span>
                </div>
                <span class="font-extrabold text-white">Pasantías<span class="text-blue-400">Express</span></span>
            </div>
        </div>

        <nav class="flex-1 p-4 space-y-2">
            <button @click="activeTab = 'dashboard'" :class="activeTab === 'dashboard' ? 'bg-blue-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white'" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm transition-colors">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Inicio
            </button>
            <button @click="activeTab = 'borradores'" :class="activeTab === 'borradores' ? 'bg-blue-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white'" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm transition-colors">
                <i data-lucide="file-edit" class="w-5 h-5"></i> Mis Borradores
                <span x-show="borradores.length > 0" class="ml-auto bg-slate-800 text-slate-300 py-0.5 px-2 rounded-full text-xs font-bold" x-text="borradores.length"></span>
            </button>
        </nav>

        <div class="p-4 border-t border-slate-800">
            <form action="{{ route('auth.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-red-400 font-medium text-sm transition-colors">
                    <i data-lucide="log-out" class="w-5 h-5"></i> Cerrar sesión
                </button>
            </form>
        </div>
    </aside>

    <!-- Main -->
    <main class="flex-1 p-8 ml-64">
        <div class="flex items-center justify-between mb-8">
            <div>
                <div class="flex items-center gap-4">
                    <h2 class="text-2xl font-extrabold text-slate-900">Panel de Mentor: Hola, <span x-text="profile.name"></span> 🎓</h2>
                    <button @click="openRetoModal()" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-sm transition shadow-sm flex items-center gap-2">
                        <i data-lucide="plus" class="w-4 h-4"></i> Crear Reto
                    </button>
                </div>
                <p class="text-slate-500 text-sm mt-1">{{ now()->format('l, d \d\e F \d\e Y') }}</p>
            </div>
            
            <div class="flex items-center gap-6">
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
                                        'border-orange-500 bg-orange-50/30': notif.color === 'naranja' || notif.color === 'orange',
                                        'border-purple-500 bg-purple-50/30': notif.color === 'morado',
                                        'border-blue-500 bg-blue-50/30': notif.color === 'azul' || notif.color === 'blue'
                                     }">
                                    <button @click.stop="dismissNotificacion(notif.id)" class="absolute right-3 top-3 opacity-0 group-hover:opacity-100 transition-opacity text-slate-400 hover:text-slate-600 focus:outline-none">
                                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                    </button>
                                    <p class="text-sm font-bold text-slate-900 mb-0.5 flex items-center gap-2 pr-6">
                                        <span class="w-2 h-2 rounded-full shrink-0" :class="{
                                            'bg-orange-500': notif.color === 'naranja' || notif.color === 'orange',
                                            'bg-purple-500': notif.color === 'morado',
                                            'bg-blue-500': notif.color === 'azul' || notif.color === 'blue'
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

                <div class="relative" @click.outside="profileMenuOpen = false">
                    <button @click="profileMenuOpen = !profileMenuOpen" class="flex items-center gap-3 hover:bg-slate-50 p-1.5 rounded-full transition-colors focus:outline-none">
                        <div class="w-11 h-11 bg-gradient-to-r from-blue-600 to-blue-500 rounded-full flex items-center justify-center text-white font-bold text-lg overflow-hidden border-2 border-white ring-2 ring-blue-100 shadow-sm">
                            <template x-if="profile.photo_url">
                                <img :src="profile.photo_url" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!profile.photo_url">
                                <span x-text="profile.name.charAt(0).toUpperCase()"></span>
                            </template>
                        </div>
                    </button>
                    
                    <div x-show="profileMenuOpen" x-cloak class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-slate-100 py-2 z-50">
                        <button @click="openProfileModal(); profileMenuOpen = false" class="w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 flex items-center gap-2">
                            <i data-lucide="user" class="w-4 h-4"></i> Mi Perfil
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="activeTab === 'dashboard'" x-cloak>
            <!-- Hero -->
            <div class="gradient-blue rounded-3xl p-10 text-white shadow-xl shadow-blue-900/10 relative overflow-hidden mb-8 mt-2">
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
                        Mentor
                    </span>
                    <h2 class="text-4xl font-extrabold mb-3 tracking-tight">¡Hola, {{ Auth::user()->name ?? 'Mentor' }}!</h2>
                    <p class="text-blue-100 text-lg max-w-2xl">Bienvenido a tu panel de control. Crea retos, orienta a los alumnos y revisa sus entregas para forjar el talento de la próxima generación.</p>
                </div>
            </div>

            <!-- Perfil del Mentor (Completado) -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-8 p-6" x-show="profileProgress < 100" x-cloak>
            <div class="flex flex-col md:flex-row gap-6 items-center">
                <div class="flex-1 w-full">
                    <h3 class="text-lg font-bold text-slate-900 mb-1">Completa tu perfil de Mentor</h3>
                    <p class="text-sm text-slate-500 mb-4">Un perfil completo genera más confianza y permite a los alumnos conocer tu trayectoria profesional. ¡Ayúdalos a conectar contigo!</p>
                    <div class="w-full bg-slate-100 rounded-full h-2 mb-2">
                        <div class="bg-orange-500 h-2 rounded-full transition-all duration-500" :style="'width: ' + profileProgress + '%'"></div>
                    </div>
                    <p class="text-xs font-bold text-slate-700 text-right"><span x-text="profileProgress"></span>% Completado</p>
                </div>
                <div>
                    <button @click="openProfileModal()" class="px-6 py-2.5 bg-slate-900 text-white font-bold rounded-xl hover:bg-slate-800 transition shadow-sm whitespace-nowrap">
                        Completar Perfil
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="w-12 h-12 bg-yellow-100 text-yellow-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="clock" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-sm mb-0.5">Pendientes</p>
                    <p class="text-2xl font-extrabold text-slate-900" x-text="stats.pending"></p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="w-12 h-12 bg-green-100 text-green-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-sm mb-0.5">Calificados</p>
                    <p class="text-2xl font-extrabold text-slate-900" x-text="stats.reviewed"></p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="file-text" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-sm mb-0.5">Total Envíos</p>
                    <p class="text-2xl font-extrabold text-slate-900" x-text="stats.total"></p>
                </div>
            </div>
        </div>

        <!-- Tabla de Retos -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <h3 class="text-lg font-bold">Envíos de Alumnos</h3>
                <div class="flex gap-4">
                    <div class="relative">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="text" x-model="searchQuery" placeholder="Buscar alumno o reto..." class="pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition w-64">
                    </div>
                    <select x-model="filterStatus" class="border border-slate-200 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="all">Todos</option>
                        <option value="pending">Pendientes</option>
                        <option value="reviewed">Calificados</option>
                    </select>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-xs uppercase tracking-wider text-slate-500 font-bold">
                            <th class="p-4">Alumno</th>
                            <th class="p-4">Reto</th>
                            <th class="p-4">Historial</th>
                            <th class="p-4">Estado</th>
                            <th class="p-4 text-center">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <template x-for="sub in filteredSubmissions" :key="sub.id">
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center shrink-0" x-text="sub.user.name.charAt(0).toUpperCase()"></div>
                                        <div>
                                            <p class="font-bold text-slate-900" x-text="sub.user.name"></p>
                                            <p class="text-xs text-slate-500" x-text="sub.user.email"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <p class="font-bold text-slate-800" x-text="sub.challenge_title"></p>
                                    <p class="text-xs text-slate-500" x-text="sub.challenge_area || 'General'"></p>
                                </td>
                                <td class="p-4">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-semibold bg-slate-100 text-slate-600">
                                        <i data-lucide="git-commit" class="w-3 h-3"></i> Intento #<span x-text="sub.attempt_number || 1"></span>
                                    </span>
                                </td>
                                <td class="p-4">
                                    <!-- Badges: red (Urgente), yellow (Nuevo), green (Calificado) -->
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold"
                                          :class="{
                                              'bg-red-100 text-red-700': sub.badge_color === 'red',
                                              'bg-yellow-100 text-yellow-700': sub.badge_color === 'yellow',
                                              'bg-green-100 text-green-700': sub.badge_color === 'green',
                                              'bg-blue-100 text-blue-700': sub.badge_color === 'blue'
                                          }">
                                        <i :data-lucide="sub.badge_color === 'green' ? 'check-circle' : (sub.badge_color === 'red' ? 'alert-circle' : (sub.badge_color === 'blue' ? 'message-circle' : 'clock'))" class="w-3.5 h-3.5"></i>
                                        <span x-text="sub.badge_text"></span>
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    <button @click="openModal(sub)" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-lg text-sm font-semibold transition"
                                            :class="(sub.status === 'revisado' || sub.status === 'calificado') ? 'bg-slate-100 text-slate-600 hover:bg-slate-200' : 'bg-blue-600 text-white hover:bg-blue-700'">
                                        <span x-text="(sub.status === 'revisado' || sub.status === 'calificado') ? 'Ver Detalles' : 'Evaluar'"></span>
                                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredSubmissions.length === 0">
                            <td colspan="5" class="p-8 text-center text-slate-500">
                                No se encontraron envíos que coincidan con la búsqueda.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        </div> <!-- End Dashboard Tab -->

        <!-- Borradores Tab -->
        <div x-show="activeTab === 'borradores'" x-cloak>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div>
                        <h3 class="text-lg font-bold">Mis Borradores</h3>
                        <p class="text-sm text-slate-500">Retos que aún no has publicado</p>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-xs uppercase tracking-wider text-slate-500 font-bold">
                                <th class="p-4">Título del Reto</th>
                                <th class="p-4">Especialidad</th>
                                <th class="p-4">Dificultad</th>
                                <th class="p-4 text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <template x-for="reto in borradores" :key="reto.id">
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="p-4 font-bold text-slate-800" x-text="reto.titulo"></td>
                                    <td class="p-4 text-slate-600" x-text="reto.carrera || 'General'"></td>
                                    <td class="p-4">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-semibold bg-slate-100 text-slate-600 flex-wrap">
                                            <i data-lucide="clock" class="w-3 h-3"></i> <span x-text="reto.dif"></span>
                                        </span>
                                    </td>
                                    <td class="p-4 text-center flex gap-2 justify-center">
                                        <button @click="editBorrador(reto)" class="px-4 py-1.5 bg-blue-100 hover:bg-blue-200 text-blue-700 font-bold rounded-lg text-sm transition">
                                            Editar / Publicar
                                        </button>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="borradores.length === 0">
                                <td colspan="4" class="p-8 text-center text-slate-500">
                                    <i data-lucide="folder-open" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                                    No tienes borradores guardados.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal de Evaluación -->
    <div x-show="modal.open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="closeModal()" class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">
            
            <div class="p-6 border-b border-slate-100 flex items-start justify-between bg-slate-50">
                <div>
                    <h3 class="text-xl font-black text-slate-900 mb-1" x-text="modal.data?.challenge_title"></h3>
                    <p class="text-sm text-slate-500 font-medium">Enviado por: <span class="text-slate-800" x-text="modal.data?.user?.name"></span></p>
                </div>
                <button @click="closeModal()" class="text-slate-400 hover:text-slate-600 transition bg-slate-200/50 hover:bg-slate-200 rounded-full p-1.5">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="p-6 space-y-6">
                <!-- Info de Entrega -->
                <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-blue-600 uppercase tracking-wide mb-1">Archivo Adjunto</p>
                        <p class="font-medium text-slate-800 flex items-center gap-2">
                            <i data-lucide="file" class="w-4 h-4 text-blue-500"></i>
                            <span x-text="modal.data?.file_name"></span>
                        </p>
                    </div>
                    <div class="flex gap-2">
                        <a :href="getPreviewUrl(modal.data?.id)" target="_blank" class="bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2 shadow-sm">
                            <i data-lucide="eye" class="w-4 h-4"></i> Previsualizar
                        </a>
                        <a :href="getDownloadUrl(modal.data?.id)" target="_blank" class="bg-white hover:bg-blue-600 hover:text-white text-blue-600 border border-blue-200 px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2 shadow-sm">
                            <i data-lucide="download" class="w-4 h-4"></i> Descargar
                        </a>
                    </div>
                </div>

                <!-- Formulario de Calificación -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Calificación (0-100) <span class="text-red-500">*</span></label>
                    <input type="number" min="0" max="100" x-model="modal.form.score" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none font-bold text-lg" :disabled="modal.isSaving" placeholder="Ej. 85">
                    <p class="text-xs text-slate-500 mt-1">Si la nota es < 70 y el alumno tiene tiempo, se le devolverá para mejora.</p>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Chat de Retroalimentación</label>
                    <div class="flex flex-col h-72 border border-slate-200 rounded-xl overflow-hidden bg-slate-50 relative">
                        <div class="flex-1 p-4 overflow-y-auto space-y-4" id="mentor-chat-container">
                            <div x-show="modal.messages.length === 0" class="h-full flex flex-col items-center justify-center text-slate-400">
                                <i data-lucide="message-circle" class="w-8 h-8 mb-2 opacity-50"></i>
                                <span class="text-sm font-medium italic">Inicia una conversación con el alumno para guiar su aprendizaje.</span>
                            </div>
                            <template x-for="msg in modal.messages" :key="msg.id">
                                <div class="flex w-full" :class="msg.user_id === {{ $user->id }} ? 'justify-end' : 'justify-start'">
                                    <div class="max-w-[80%] rounded-2xl px-4 py-2.5 shadow-sm"
                                         :class="msg.user_id === {{ $user->id }} ? 'bg-blue-100 text-blue-900 rounded-br-none' : 'bg-white border border-slate-200 text-slate-800 rounded-bl-none'">
                                        <p x-text="msg.message" class="text-sm font-medium"></p>
                                        <span class="text-[10px] mt-1 block opacity-60 font-bold" :class="msg.user_id === {{ $user->id }} ? 'text-right' : 'text-left'" x-text="msg.created_at"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <div class="p-3 bg-white border-t border-slate-200 flex gap-2">
                            <input type="text" x-model="modal.newMessage" @keydown.enter="sendMessage()" placeholder="Escribe un mensaje al alumno..." class="flex-1 border border-slate-200 rounded-lg px-4 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition" :disabled="modal.isSending">
                            <button @click="sendMessage()" :disabled="!modal.newMessage.trim() || modal.isSending" class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg w-10 h-10 flex items-center justify-center transition disabled:opacity-50">
                                <i data-lucide="send" class="w-4 h-4" x-show="!modal.isSending"></i>
                                <i data-lucide="loader" class="w-4 h-4 animate-spin" x-show="modal.isSending"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="p-6 border-t border-slate-100 bg-slate-50 flex justify-end gap-3 rounded-b-2xl">
                <button @click="closeModal()" class="px-5 py-2.5 text-sm font-bold text-slate-600 hover:text-slate-800 hover:bg-slate-200 rounded-xl transition">
                    Cancelar
                </button>
                <button @click="submitGrade()" :disabled="modal.isSaving || !modal.form.score" class="px-6 py-2.5 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition flex items-center gap-2 disabled:opacity-50">
                    <i data-lucide="save" class="w-4 h-4" x-show="!modal.isSaving"></i>
                    <i data-lucide="loader" class="w-4 h-4 animate-spin" x-show="modal.isSaving"></i>
                    <span x-text="(modal.data?.status === 'revisado' || modal.data?.status === 'calificado') ? 'Actualizar Evaluación' : 'Guardar Calificación'"></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Modal de Creación de Reto -->
    <div x-show="retoCreator.open" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="retoCreator.open = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl overflow-hidden flex flex-col max-h-[90vh]"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">
             
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50 shrink-0">
                <div>
                    <h3 class="text-xl font-black text-slate-900">Crear Nuevo Reto</h3>
                    <p class="text-sm text-slate-500">Diseña un desafío para los alumnos</p>
                </div>
                <button @click="retoCreator.open = false" class="text-slate-400 hover:text-slate-600 transition bg-slate-200/50 hover:bg-slate-200 rounded-full p-1.5">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto flex-1 space-y-6">
                <!-- Título y Especialidad -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Título del Reto</label>
                        <input type="text" x-model="retoCreator.titulo" placeholder="Ej. Creación de API REST..." class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-orange-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Especialidad (Carrera)</label>
                        <select x-model="retoCreator.carrera_id" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-orange-500 outline-none">
                            <option value="">Selecciona una carrera...</option>
                            <template x-for="c in carreras" :key="c.id">
                                <option :value="c.id" x-text="c.nombre"></option>
                            </template>
                        </select>
                    </div>
                </div>

                <!-- Dificultad y Etiquetas -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Dificultad (Límite de Tiempo)</label>
                        <select x-model="retoCreator.dif" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-orange-500 outline-none">
                            <option value="12h">Fácil (12 horas)</option>
                            <option value="24h">Medio (24 horas)</option>
                            <option value="48h">Difícil (48 horas)</option>
                            <option value="72h">Avanzado (72 horas)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Etiquetas (Skills)</label>
                        <input type="text" x-model="retoCreator.tagsInput" placeholder="Ej. #PHP, #API, #Backend" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-orange-500 outline-none">
                    </div>
                </div>

                <!-- Tipo de Contenido -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Instrucciones del Reto</label>
                    
                    <div class="flex gap-2 p-1 bg-slate-100 rounded-xl w-fit mb-4">
                        <button @click="retoCreator.tipo = 'texto'" class="px-4 py-1.5 rounded-lg text-sm font-bold transition" :class="retoCreator.tipo === 'texto' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700'">Editor de Texto</button>
                        <button @click="retoCreator.tipo = 'archivo'" class="px-4 py-1.5 rounded-lg text-sm font-bold transition" :class="retoCreator.tipo === 'archivo' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700'">Subir Archivo PDF</button>
                    </div>

                    <div x-show="retoCreator.tipo === 'texto'">
                        <textarea x-model="retoCreator.contenido_texto" rows="6" placeholder="Escribe las instrucciones detalladas aquí..." class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-500 outline-none resize-y"></textarea>
                    </div>

                    <div x-show="retoCreator.tipo === 'archivo'" class="border-2 border-dashed border-slate-300 rounded-xl p-8 text-center bg-slate-50 hover:bg-slate-100 transition relative">
                        <input type="file" x-ref="retoFileInput" @change="handleRetoFile" accept=".pdf,.doc,.docx" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        <div class="pointer-events-none">
                            <i data-lucide="upload-cloud" class="w-10 h-10 text-slate-400 mx-auto mb-3"></i>
                            <p class="text-sm font-bold text-slate-700 mb-1" x-text="retoCreator.fileName || 'Arrastra tu archivo aquí o haz clic para buscar'"></p>
                            <p class="text-xs text-slate-500">PDF, DOC, DOCX (Máx. 5MB)</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-6 border-t border-slate-100 bg-slate-50 flex items-center justify-between shrink-0 rounded-b-2xl">
                <button @click="openRetoPreview()" class="text-sm font-bold text-slate-600 hover:text-slate-900 transition flex items-center gap-2">
                    <i data-lucide="eye" class="w-4 h-4"></i> Vista Previa
                </button>
                <div class="flex gap-3">
                    <button @click="saveReto('borrador')" :disabled="retoCreator.isSaving" class="px-5 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-200 bg-slate-100 rounded-xl transition border border-slate-200">
                        Guardar Borrador
                    </button>
                    <button @click="saveReto('publicado')" :disabled="retoCreator.isSaving" class="px-6 py-2.5 text-sm font-bold text-white bg-orange-500 hover:bg-orange-600 rounded-xl transition flex items-center gap-2 disabled:opacity-50">
                        <i data-lucide="send" class="w-4 h-4" x-show="!retoCreator.isSaving"></i>
                        <i data-lucide="loader" class="w-4 h-4 animate-spin" x-show="retoCreator.isSaving"></i>
                        Publicar Reto
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Vista Previa -->
    <div x-show="retoPreview.open" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="retoPreview.open = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden flex flex-col max-h-[90vh]">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50 shrink-0">
                <h3 class="text-xl font-black text-slate-900">Vista Previa para el Alumno</h3>
                <button @click="retoPreview.open = false" class="text-slate-400 hover:text-slate-600 bg-slate-200/50 hover:bg-slate-200 rounded-full p-1.5 transition"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <div class="p-6 overflow-y-auto">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900" x-text="retoCreator.titulo || 'Título del Reto'"></h2>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 text-[10px] font-bold uppercase tracking-wider" x-text="getCarreraNombre() || 'Carrera'"></span>
                            <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold uppercase tracking-wider flex items-center gap-1"><i data-lucide="clock" class="w-3 h-3"></i> <span x-text="retoCreator.dif"></span></span>
                        </div>
                    </div>
                </div>
                
                <div class="flex gap-2 mb-6 flex-wrap">
                    <template x-for="tag in parseTags(retoCreator.tagsInput)" :key="tag">
                        <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2 py-1 rounded-md" x-text="tag"></span>
                    </template>
                </div>

                <div class="prose prose-sm max-w-none mb-6">
                    <h4 class="text-lg font-bold text-slate-800 mb-2">Instrucciones</h4>
                    <div x-show="retoCreator.tipo === 'texto'" x-text="retoCreator.contenido_texto || 'Aún no hay instrucciones escritas.'" class="whitespace-pre-line text-slate-600"></div>
                    <div x-show="retoCreator.tipo === 'archivo'" class="bg-orange-50 border border-orange-100 rounded-xl p-4 flex items-center gap-4">
                        <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center text-orange-600 shrink-0">
                            <i data-lucide="file-text" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="font-bold text-orange-900 text-sm">Archivo de Instrucciones</p>
                            <p class="text-xs text-orange-700" x-text="retoCreator.fileName || 'Ningún archivo seleccionado'"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Perfil Mentor -->
    <div x-show="profileModal.open" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="profileModal.open = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">
             
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <h3 class="text-xl font-black text-slate-900">Perfil del Mentor</h3>
                <button @click="profileModal.open = false" class="text-slate-400 hover:text-slate-600 transition bg-slate-200/50 hover:bg-slate-200 rounded-full p-1.5">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="p-6 space-y-4 max-h-[70vh] overflow-y-auto">
                <div class="flex items-center gap-4 mb-2">
                    <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center border-2 border-slate-200 overflow-hidden relative group">
                        <template x-if="profile.photoPreview || profile.photo_url">
                            <img :src="profile.photoPreview || profile.photo_url" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!profile.photoPreview && !profile.photo_url">
                            <i data-lucide="camera" class="w-6 h-6 text-slate-400"></i>
                        </template>
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer" @click="$refs.photoInput.click()">
                            <i data-lucide="upload" class="w-5 h-5 text-white"></i>
                        </div>
                        <input type="file" x-ref="photoInput" class="hidden" accept="image/*" @change="handlePhotoUpload">
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-800">Foto de perfil</p>
                        <p class="text-xs text-slate-500">JPG, PNG max 2MB</p>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Nombre Completo</label>
                    <input type="text" x-model="profile.name" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Especialidad Técnica</label>
                    <input type="text" x-model="profile.especialidad" placeholder="Ej. Backend, UX/UI, Datos..." class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Empresa actual o Institución</label>
                    <input type="text" x-model="profile.empresa" placeholder="Ej. UAT, ITCM, Microsoft..." class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">LinkedIn o Portafolio (URL)</label>
                    <input type="url" x-model="profile.linkedin" placeholder="https://linkedin.com/in/..." class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <div class="p-6 border-t border-slate-100 bg-slate-50 flex justify-end gap-3 rounded-b-2xl">
                <button @click="profileModal.open = false" class="px-5 py-2 text-sm font-bold text-slate-600 hover:bg-slate-200 rounded-xl transition">Cancelar</button>
                <button @click="saveProfile()" :disabled="profileModal.isSaving" class="px-6 py-2 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4" x-show="!profileModal.isSaving"></i>
                    <i data-lucide="loader" class="w-4 h-4 animate-spin" x-show="profileModal.isSaving"></i>
                    Guardar Cambios
                </button>
            </div>
        </div>
    </div>

    <!-- TOAST -->
    <div x-show="toast.show" x-cloak
         class="fixed bottom-4 right-4 z-[100] bg-slate-900 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3"
         x-transition:enter="transition ease-out duration-300 translate-y-4 opacity-0"
         x-transition:enter-end="translate-y-0 opacity-100"
         x-transition:leave="transition ease-in duration-200 translate-y-0 opacity-100"
         x-transition:leave-end="translate-y-4 opacity-0">
        <div class="w-8 h-8 rounded-full flex items-center justify-center text-white" :class="toast.type === 'error' ? 'bg-red-500/20 text-red-400' : 'bg-green-500/20 text-green-400'">
            <i :data-lucide="toast.type === 'error' ? 'alert-circle' : 'check'" class="w-5 h-5"></i>
        </div>
        <p class="font-bold text-sm" x-text="toast.message"></p>
    </div>

    <script>
        function mentorDashboard() {
            return {
                activeTab: 'dashboard',
                borradores: {!! json_encode($borradores ?? []) !!},
                submissions: {!! json_encode($submissions ?? []) !!},
                notificaciones: {!! json_encode($notificaciones ?? []) !!},
                carreras: {!! json_encode($carreras ?? []) !!},
                notificationsOpen: false,
                profileMenuOpen: false,
                profile: {
                    name: '{{ $user->name }}',
                    email: '{{ $user->email }}',
                    photo_url: '{{ $user->profile_photo_url }}',
                    especialidad: '{{ $mentor->especialidad ?? '' }}',
                    empresa: '{{ $mentor->empresa ?? '' }}',
                    linkedin: '{{ $mentor->linkedin_url ?? '' }}',
                    photoFile: null,
                    photoPreview: null
                },
                profileModal: {
                    open: false,
                    isSaving: false
                },
                retoCreator: {
                    open: false,
                    isSaving: false,
                    titulo: '',
                    carrera_id: '',
                    dif: '24h',
                    tipo: 'texto',
                    contenido_texto: '',
                    file: null,
                    fileName: '',
                    tagsInput: ''
                },
                retoPreview: {
                    open: false
                },
                searchQuery: '',
                filterStatus: 'all',
                modal: {
                    open: false,
                    data: null,
                    isSaving: false,
                    isSending: false,
                    newMessage: '',
                    messages: [],
                    form: {
                        score: ''
                    }
                },
                toast: {
                    show: false,
                    message: '',
                    type: 'success'
                },

                get stats() {
                    return {
                        total: this.submissions.length,
                        pending: this.submissions.filter(s => s.status !== 'revisado' && s.status !== 'calificado').length,
                        reviewed: this.submissions.filter(s => s.status === 'revisado' || s.status === 'calificado').length
                    }
                },

                get filteredSubmissions() {
                    return this.submissions.filter(sub => {
                        const matchesSearch = sub.challenge_title.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
                                              sub.user.name.toLowerCase().includes(this.searchQuery.toLowerCase());
                        
                        const isReviewed = sub.status === 'revisado' || sub.status === 'calificado';
                        const matchesFilter = this.filterStatus === 'all' || 
                                              (this.filterStatus === 'pending' && !isReviewed) || 
                                              (this.filterStatus === 'reviewed' && isReviewed);
                        
                        return matchesSearch && matchesFilter;
                    });
                },

                init() {
                    lucide.createIcons();
                },

                get profileProgress() {
                    const fields = ['name', 'photo_url', 'especialidad', 'empresa', 'linkedin'];
                    const filledFields = fields.filter(field => {
                        if (field === 'photo_url') return this.profile.photo_url || this.profile.photoPreview;
                        return this.profile[field] && this.profile[field].trim() !== '';
                    });
                    return Math.round((filledFields.length / fields.length) * 100);
                },

                dismissNotificacion(id = null) {
                    fetch('{{ route("dashboard.dismissNotificacion") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ id: id })
                    }).then(r => r.json()).then(d => {
                        if (d.success) {
                            if (id) {
                                this.notificaciones = this.notificaciones.filter(n => n.id !== id);
                            } else {
                                this.notificaciones = [];
                                this.notificationsOpen = false;
                            }
                        }
                    });
                },

                openProfileModal() {
                    this.profileModal.open = true;
                },

                handlePhotoUpload(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.profile.photoFile = file;
                        this.profile.photoPreview = URL.createObjectURL(file);
                    }
                },

                async saveProfile() {
                    this.profileModal.isSaving = true;
                    
                    const formData = new FormData();
                    formData.append('name', this.profile.name);
                    formData.append('email', this.profile.email);
                    formData.append('especialidad', this.profile.especialidad);
                    formData.append('empresa', this.profile.empresa);
                    formData.append('linkedin_url', this.profile.linkedin);
                    
                    if (this.profile.photoFile) {
                        formData.append('profile_photo', this.profile.photoFile);
                    }

                    try {
                        const res = await fetch('{{ route("profile.update") }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: formData
                        });
                        const data = await res.json();
                        
                        if (data.success) {
                            this.profile.photo_url = data.user.profile_photo_url;
                            this.profile.photoFile = null;
                            this.profile.photoPreview = null;
                            this.showToast('Perfil actualizado correctamente');
                            this.profileModal.open = false;
                        } else {
                            this.showToast(data.message || 'Error al guardar', 'error');
                        }
                    } catch(e) {
                        this.showToast('Error de conexión', 'error');
                    }
                    this.profileModal.isSaving = false;
                },

                async openModal(sub) {
                    this.modal.data = sub;
                    this.modal.form.score = sub.score || '';
                    this.modal.open = true;
                    this.modal.isSaving = false;
                    this.modal.newMessage = '';
                    this.modal.messages = [];
                    document.body.style.overflow = 'hidden';
                    await this.loadMessages(sub.id);
                },

                openRetoModal() {
                    // Limpiar el form
                    this.retoCreator.id = null;
                    this.retoCreator.titulo = '';
                    this.retoCreator.carrera_id = '';
                    this.retoCreator.dif = '24h';
                    this.retoCreator.tipo = 'texto';
                    this.retoCreator.contenido_texto = '';
                    this.retoCreator.file = null;
                    this.retoCreator.fileName = '';
                    this.retoCreator.tagsInput = '';
                    this.retoCreator.open = true;
                },

                editBorrador(reto) {
                    this.retoCreator.id = reto.id;
                    this.retoCreator.titulo = reto.titulo;
                    this.retoCreator.carrera_id = reto.carrera_id;
                    this.retoCreator.dif = reto.dif;
                    this.retoCreator.tipo = reto.instrucciones_tipo || 'texto';
                    this.retoCreator.contenido_texto = reto.contenido_texto || '';
                    this.retoCreator.file = null;
                    this.retoCreator.fileName = reto.archivo_instrucciones ? reto.archivo_instrucciones.split('/').pop() : '';
                    this.retoCreator.tagsInput = Array.isArray(reto.tags) ? reto.tags.join(', ') : '';
                    this.retoCreator.open = true;
                },

                handleRetoFile(e) {
                    const file = e.target.files[0];
                    if (file) {
                        this.retoCreator.file = file;
                        this.retoCreator.fileName = file.name;
                    }
                },

                parseTags(input) {
                    if (!input) return [];
                    return input.split(',').map(t => t.trim()).filter(t => t.length > 0);
                },

                getCarreraNombre() {
                    const c = this.carreras.find(c => c.id == this.retoCreator.carrera_id);
                    return c ? c.nombre : '';
                },

                openRetoPreview() {
                    this.retoPreview.open = true;
                },

                async saveReto(status) {
                    if (!this.retoCreator.titulo || !this.retoCreator.carrera_id) {
                        this.showToast('Título y carrera son obligatorios', 'error');
                        return;
                    }

                    if (this.retoCreator.tipo === 'texto' && !this.retoCreator.contenido_texto) {
                        this.showToast('Debes agregar instrucciones', 'error');
                        return;
                    }
                    
                    if (this.retoCreator.tipo === 'archivo' && !this.retoCreator.file && status === 'publicado') {
                        this.showToast('Debes seleccionar un archivo', 'error');
                        return;
                    }

                    this.retoCreator.isSaving = true;

                    const formData = new FormData();
                    formData.append('titulo', this.retoCreator.titulo);
                    formData.append('carrera_id', this.retoCreator.carrera_id);
                    formData.append('dif', this.retoCreator.dif);
                    formData.append('instrucciones_tipo', this.retoCreator.tipo);
                    formData.append('contenido_texto', this.retoCreator.contenido_texto);
                    formData.append('tags', JSON.stringify(this.parseTags(this.retoCreator.tagsInput)));
                    formData.append('status', status);

                    if (this.retoCreator.tipo === 'archivo' && this.retoCreator.file) {
                        formData.append('archivo_instrucciones', this.retoCreator.file);
                    }

                    if (this.retoCreator.id) {
                        formData.append('reto_id', this.retoCreator.id);
                    }

                    try {
                        const res = await fetch('{{ route('reto.store') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: formData
                        });
                        const data = await res.json();
                        
                        if (data.success) {
                            this.showToast(data.message);
                            this.retoCreator.open = false;
                            
                            // Update borradores localmente para UX
                            if (status === 'publicado') {
                                this.borradores = this.borradores.filter(b => b.id !== data.reto.id);
                            } else {
                                const exist = this.borradores.findIndex(b => b.id === data.reto.id);
                                if (exist > -1) {
                                    this.borradores[exist] = data.reto;
                                } else {
                                    this.borradores.unshift(data.reto);
                                }
                            }
                            
                            // Reset
                            this.retoCreator.titulo = '';
                            this.retoCreator.contenido_texto = '';
                            this.retoCreator.file = null;
                            this.retoCreator.fileName = '';
                            this.retoCreator.tagsInput = '';
                        } else {
                            this.showToast(data.message || 'Error al guardar el reto', 'error');
                        }
                    } catch(e) {
                        this.showToast('Error de conexión', 'error');
                    }
                    this.retoCreator.isSaving = false;
                },

                async loadMessages(submissionId) {
                    try {
                        const res = await fetch('{{ route("submission.threads") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ submission_id: submissionId })
                        });
                        const data = await res.json();
                        this.modal.messages = data;
                        this.scrollToBottom();
                    } catch(e) {
                        console.error(e);
                    }
                },

                async sendMessage() {
                    if (!this.modal.newMessage.trim() || this.modal.isSending) return;
                    this.modal.isSending = true;
                    try {
                        const res = await fetch('{{ route("submission.message") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                submission_id: this.modal.data.id,
                                message: this.modal.newMessage
                            })
                        });
                        const data = await res.json();
                        if (data.success) {
                            this.modal.messages.push(data.message);
                            this.modal.newMessage = '';
                            this.scrollToBottom();
                            // If first message, it changes state potentially
                        }
                    } catch(e) {
                        console.error(e);
                        this.showToast('Error al enviar mensaje', 'error');
                    }
                    this.modal.isSending = false;
                },

                scrollToBottom() {
                    this.$nextTick(() => {
                        const container = document.getElementById('mentor-chat-container');
                        if(container) container.scrollTop = container.scrollHeight;
                        lucide.createIcons();
                    });
                },

                closeModal() {
                    this.modal.open = false;
                    document.body.style.overflow = '';
                },

                getPreviewUrl(id) {
                    if (!id) return '#';
                    return `/submission/${id}/file`;
                },
                getDownloadUrl(id) {
                    if (!id) return '#';
                    return `/submission/${id}/file?download=1`;
                },

                showToast(msg, type = 'success') {
                    this.toast.message = msg;
                    this.toast.type = type;
                    this.toast.show = true;
                    setTimeout(() => { this.toast.show = false; }, 4000);
                    this.$nextTick(() => lucide.createIcons());
                },

                async submitGrade() {
                    if (!this.modal.form.score) return;
                    this.modal.isSaving = true;

                    try {
                        const res = await fetch('{{ route("submission.grade") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                submission_id: this.modal.data.id,
                                score: parseInt(this.modal.form.score),
                                feedback: '' // feedback no longer required since chat takes over
                            })
                        });

                        const data = await res.json();
                        this.modal.isSaving = false;

                        if (data.success) {
                            this.showToast('Calificación guardada y alumno notificado');
                            
                            // Update local data
                            const idx = this.submissions.findIndex(s => s.id === this.modal.data.id);
                            if (idx !== -1) {
                                this.submissions[idx].status = 'revisado';
                                this.submissions[idx].score = data.submission.score;
                                this.submissions[idx].badge_color = 'green';
                                this.submissions[idx].badge_text = 'Calificado';
                            }
                            
                            this.closeModal();
                        } else {
                            this.showToast(data.message || 'Error al guardar', 'error');
                        }
                    } catch (e) {
                        console.error(e);
                        this.modal.isSaving = false;
                        this.showToast('Error de conexión', 'error');
                    }
                }
            }
        }
    </script>
</body>
</html>
