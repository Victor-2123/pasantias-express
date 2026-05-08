<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Test Vocacional · Pasantías Express</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.2/dist/confetti.browser.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
        .gradient-blue { background: linear-gradient(135deg, #2563EB 0%, #1E40AF 100%); }
        .fade-enter { animation: fadeIn .35s ease; }
        @keyframes fadeIn { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }
    </style>
</head>
<body class="bg-slate-50 min-h-screen" x-data="testApp()" x-init="init()">

    <!-- Top Bar -->
    <header class="gradient-blue h-16 px-6 flex items-center justify-between shadow-lg">
        <div></div>
        <span class="font-extrabold text-white tracking-tight text-lg">Pasantías<span class="text-blue-200">Express</span></span>
        <span class="text-blue-100 text-sm font-semibold">Test Vocacional</span>
    </header>

    <div class="max-w-3xl mx-auto px-4 py-10">

        <!-- ── PANTALLA: PREGUNTAS ── -->
        <div x-show="phase === 'test'">

            <!-- Barra de progreso -->
            <div class="mb-8">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm font-bold text-slate-600">Pregunta <span x-text="currentIndex + 1"></span> de <span x-text="questions.length"></span></span>
                    <div class="flex items-center gap-4">
                        @if($hasPreviousResult)
                        <a href="{{ route('dashboard.alumno') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs font-semibold bg-white border border-red-300 text-red-600 rounded-lg hover:bg-red-50 hover:border-red-400 transition-all duration-200">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i> Cancelar y Volver
                        </a>
                        @endif
                        <span class="text-sm font-bold text-blue-600" x-text="progressPercentage + '%'"></span>
                    </div>
                </div>
                <div class="w-full bg-slate-200 h-3 rounded-full overflow-hidden shadow-inner">
                    <div class="gradient-blue h-full rounded-full transition-all duration-500"
                         :style="`width: ${progressPercentage}%`"></div>
                </div>
            </div>

            <!-- Tarjeta de Pregunta -->
            <div class="bg-white rounded-3xl shadow-xl border border-slate-100 p-8 mb-6 fade-enter" :key="currentIndex">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl gradient-blue flex items-center justify-center text-white font-black text-sm shrink-0" x-text="currentIndex + 1"></div>
                    <p class="text-xl font-bold text-slate-900 leading-snug" x-text="questions[currentIndex]?.text"></p>
                </div>

                <div class="grid grid-cols-1 gap-3">
                    <template x-for="(opt, oIdx) in questions[currentIndex]?.options" :key="oIdx">
                        <button @click="selectAnswer(opt.category)"
                                :class="selectedCategory === opt.category ? 'border-blue-500 bg-blue-50 text-blue-700 ring-2 ring-blue-200' : 'border-slate-200 bg-slate-50 hover:border-blue-300 hover:bg-blue-50/50 text-slate-700'"
                                class="w-full text-left px-5 py-4 rounded-2xl border-2 font-semibold transition-all duration-150 flex items-center gap-3">
                            <div :class="selectedCategory === opt.category ? 'bg-blue-600 border-blue-600' : 'border-slate-300'"
                                 class="w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0 transition-colors">
                                <div x-show="selectedCategory === opt.category" class="w-2.5 h-2.5 rounded-full bg-white"></div>
                            </div>
                            <span x-text="opt.text"></span>
                        </button>
                    </template>
                </div>
            </div>

            <div class="flex justify-between items-center">
                <button @click="prevQuestion" :disabled="currentIndex === 0"
                        class="flex items-center gap-2 px-5 py-3 rounded-xl border border-slate-200 font-semibold text-slate-600 hover:bg-slate-100 transition-colors disabled:opacity-40 disabled:cursor-not-allowed">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Anterior
                </button>
                <button @click="nextQuestion" :disabled="selectedCategory === null"
                        :class="selectedCategory !== null ? 'gradient-blue text-white shadow-lg shadow-blue-600/30 hover:-translate-y-0.5 hover:shadow-xl' : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                        class="flex items-center gap-2 px-6 py-3 rounded-xl font-bold transition-all">
                    <span x-text="currentIndex === questions.length - 1 ? 'Ver mi resultado' : 'Siguiente'"></span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <!-- ── PANTALLA: CALCULANDO ── -->
        <div x-show="phase === 'calculating'" x-cloak class="flex flex-col items-center justify-center min-h-[60vh] text-center fade-enter">
            <div class="w-20 h-20 rounded-full gradient-blue flex items-center justify-center mb-6 shadow-2xl shadow-blue-500/40 animate-pulse">
                <i data-lucide="brain" class="w-10 h-10 text-white"></i>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 mb-2">Analizando tus respuestas…</h2>
            <p class="text-slate-500">Estamos calculando tu perfil vocacional ideal.</p>
        </div>

        <!-- ── PANTALLA: RESULTADO ── -->
        <div x-show="phase === 'result'" x-cloak class="space-y-6 fade-enter">

            <!-- Header resultado -->
            <div class="rounded-3xl p-8 text-white text-center shadow-xl relative overflow-hidden"
                 :class="areaColors[result.winner]?.bg ?? 'gradient-blue'">
                <div class="absolute -right-10 -top-10 w-48 h-48 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 backdrop-blur-sm">
                        <i :data-lucide="areaColors[result.winner]?.icon ?? 'star'" class="w-8 h-8"></i>
                    </div>
                    <p class="text-sm font-bold uppercase tracking-widest opacity-80 mb-2">Tu perfil vocacional es</p>
                    <h2 class="text-4xl font-extrabold mb-3" x-text="result.winner"></h2>
                    <p class="text-white/80 text-lg">¡Tu perfil encaja con <strong x-text="reco.carrera"></strong>, disponible en <strong x-text="reco.uni"></strong>!</p>
                </div>
            </div>

            <!-- Radar Chart -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
                <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                    <i data-lucide="radar" class="w-5 h-5 text-blue-600"></i> Tu mapa de potencial
                </h3>
                <div class="max-w-sm mx-auto">
                    <canvas id="radarChart" width="400" height="400"></canvas>
                </div>
            </div>

            <!-- Desglose de puntajes -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
                <h3 class="text-lg font-bold text-slate-900 mb-6">Desglose de resultados</h3>
                <div class="space-y-4">
                    <template x-for="(score, area) in result.scores" :key="area">
                        <div>
                            <div class="flex justify-between text-sm font-bold mb-1">
                                <span x-text="area" :class="result.winner === area ? 'text-blue-700' : 'text-slate-700'"></span>
                                <span x-text="score + ' pts'" :class="result.winner === area ? 'text-blue-600' : 'text-slate-400'"></span>
                            </div>
                            <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-700"
                                     :class="result.winner === area ? 'gradient-blue' : 'bg-slate-300'"
                                     :style="`width: ${Math.round((score / maxScore) * 100)}%`"></div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Recursos Estratégicos -->
            <div class="mt-8">
                <h3 class="text-xl font-bold text-slate-900 mb-6 flex items-center gap-2">
                    <i data-lucide="compass" class="w-6 h-6 text-blue-600"></i> Más Información y Próximos Pasos
                </h3>

                <!-- Links por Área Vocacional -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <!-- INGENIERÍA -->
                    <template x-if="result.winner === 'Ingeniería'">
                        <div class="contents">
                            <!-- PEGA AQUÍ EL LINK DE BECAS (Ejemplo de Placeholder) -->
                            <a href="https://fiuat.mx/ingenieria-en-sistemas-computacionales/" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-blue-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="terminal" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Ing. en Sistemas Computacionales</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Conoce el programa en la FIUAT y el ITCM.</p>
                                    <span class="text-xs font-bold text-blue-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://universidad.tecmilenio.mx/campus-tampico" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-blue-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="code-2" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Ing. en Software</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Oferta académica en Tecmilenio Tampico.</p>
                                    <span class="text-xs font-bold text-blue-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://www.utaltamira.edu.mx/carreras/" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-blue-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="network" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Ing. en TI</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Opciones en la Universidad Tecnológica de Altamira.</p>
                                    <span class="text-xs font-bold text-blue-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://www.anahuac.mx/iest/licenciatura" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-blue-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="smartphone" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Ing. en Negocios Digitales</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Descubre la carrera en el IEST Anáhuac.</p>
                                    <span class="text-xs font-bold text-blue-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://www.cdmadero.tecnm.mx/" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-blue-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="droplet" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Ing. Petrolera / Química</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Información en el ITCM y UNE.</p>
                                    <span class="text-xs font-bold text-blue-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://fiuat.mx/" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-blue-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="hard-hat" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Ing. Civil / Industrial</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Explora opciones en FIUAT, ITCM y IEST.</p>
                                    <span class="text-xs font-bold text-blue-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://www.fidena.gob.mx/tampico" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-blue-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="anchor" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Ing. Mecánico Naval</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Descubre la Escuela Náutica de Tampico.</p>
                                    <span class="text-xs font-bold text-blue-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://uvm.mx/" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-blue-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="monitor-play" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Animación y Arte Digital</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Oferta académica en UVM.</p>
                                    <span class="text-xs font-bold text-blue-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                        </div>
                    </template>

                    <!-- SALUD -->
                    <template x-if="result.winner === 'Salud'">
                        <div class="contents">
                            <a href="https://medicina.uat.edu.mx/" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-emerald-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="stethoscope" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-emerald-600 transition-colors">Médico Cirujano</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Facultad de Medicina de Tampico UAT.</p>
                                    <span class="text-xs font-bold text-emerald-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://medicina.uat.edu.mx/" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-emerald-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="activity" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-emerald-600 transition-colors">Enfermería / Odontología</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Información de ciencias de la salud en UAT.</p>
                                    <span class="text-xs font-bold text-emerald-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://www.une.edu.mx/licenciatura/" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-emerald-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="apple" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-emerald-600 transition-colors">Nutrición</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Oferta en UNE y otras universidades.</p>
                                    <span class="text-xs font-bold text-emerald-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://fadycs.uat.edu.mx/" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-emerald-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="brain" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-emerald-600 transition-colors">Psicología</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Facultad de Derecho y Ciencias Sociales UAT.</p>
                                    <span class="text-xs font-bold text-emerald-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://www.une.edu.mx/licenciatura/lqc/" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-emerald-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="flask-conical" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-emerald-600 transition-colors">Químico Farmacobiólogo</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Conoce el programa en la UNE.</p>
                                    <span class="text-xs font-bold text-emerald-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://www.icest.edu.mx/" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-emerald-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="scan" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-emerald-600 transition-colors">Radiología</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Estudia en el ICEST o UAT.</p>
                                    <span class="text-xs font-bold text-emerald-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                        </div>
                    </template>

                    <!-- NEGOCIOS -->
                    <template x-if="result.winner === 'Negocios'">
                        <div class="contents">
                            <a href="https://fcat.uat.edu.mx/" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-amber-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="pie-chart" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-amber-600 transition-colors">Admin / Contaduría</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Facultad de Comercio y Administración UAT.</p>
                                    <span class="text-xs font-bold text-amber-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://conecta.tec.mx/es/campus-tampico" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-amber-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="target" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-amber-600 transition-colors">Estrategia y Negocios</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Opciones en ITESM Campus Tampico.</p>
                                    <span class="text-xs font-bold text-amber-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://fadycs.uat.edu.mx/" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-amber-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="scale" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-amber-600 transition-colors">Derecho</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Facultad de Derecho y Ciencias Sociales UAT.</p>
                                    <span class="text-xs font-bold text-amber-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://www.icest.edu.mx/ofertas-educativas/educacion-superior/carreras-ejecutivas/area-de-humanidades-y-ciencias-sociales/" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-amber-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="search" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-amber-600 transition-colors">Criminología</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Conoce más sobre esta carrera en ICEST / UNID.</p>
                                    <span class="text-xs font-bold text-amber-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://www.unid.talisis.com/campus/tampico" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-amber-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="plane" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-amber-600 transition-colors">Turismo</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Estudia en UNID Campus Tampico.</p>
                                    <span class="text-xs font-bold text-amber-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                        </div>
                    </template>

                    <!-- ARTES / EDUCACIÓN -->
                    <template x-if="result.winner === 'Artes/Educación'">
                        <div class="contents">
                            <a href="https://www.serfadu.com.mx/" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-purple-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="home" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-purple-600 transition-colors">Arquitectura</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Facultad de Arquitectura, Diseño y Urbanismo (FADU).</p>
                                    <span class="text-xs font-bold text-purple-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://www.une.edu.mx/licenciatura/" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-purple-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="pen-tool" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-purple-600 transition-colors">Diseño Gráfico</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Opciones creativas en UNE, FADU e IEST.</p>
                                    <span class="text-xs font-bold text-purple-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://iegsugar.edu.mx/campus-tampico.html" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-purple-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="utensils-crossed" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-purple-600 transition-colors">Gastronomía</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Estudia en Instituto Culinario Sugar o IEST.</p>
                                    <span class="text-xs font-bold text-purple-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://fadycs.uat.edu.mx/" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-purple-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="mic" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-purple-600 transition-colors">Comunicación</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">FADYCS UAT y UNE ofrecen excelentes programas.</p>
                                    <span class="text-xs font-bold text-purple-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                            <a href="https://musica.uat.edu.mx/" target="_blank" class="bg-white border border-slate-200 rounded-3xl p-6 hover:shadow-xl hover:scale-105 hover:border-purple-300 transition-all duration-300 group flex items-start gap-4">
                                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center shrink-0">
                                    <i data-lucide="music" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-purple-600 transition-colors">Música</h4>
                                    <p class="text-sm text-slate-500 mt-1 mb-3">Facultad de Música y Artes Mtro. Consuelo Velázquez UAT.</p>
                                    <span class="text-xs font-bold text-purple-600 flex items-center gap-1">Explorar ahora <i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                                </div>
                            </a>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Testimonios Dinámicos de Prueba Social -->
            <div x-show="result.winner !== null"
                 x-transition:enter="transition ease-out duration-700 delay-300"
                 x-transition:enter-start="opacity-0 translate-y-8"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="mt-8 mb-10">
                
                <h3 class="text-xl font-bold text-slate-900 mb-6 flex items-center gap-2">
                    <i data-lucide="message-square-heart" class="w-6 h-6 text-pink-500"></i> Lo que dicen tus futuros colegas
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Artes/Educación -->
                    <template x-if="result.winner === 'Artes/Educación'">
                        <div class="contents">
                            <!-- Testimonio 1 -->
                            <div class="bg-white rounded-2xl p-6 shadow-sm border-t-4 border-purple-500 hover:shadow-md transition-shadow">
                                <div class="flex items-center gap-4 mb-4">
                                    <img src="https://i.pravatar.cc/150?img=1" alt="María J." class="w-10 h-10 rounded-full object-cover">
                                    <div>
                                        <h5 class="font-bold text-slate-900 text-sm">María J.</h5>
                                        <span class="px-2 py-0.5 bg-purple-50 text-purple-600 rounded-full text-xs font-semibold">Diseño Gráfico</span>
                                    </div>
                                </div>
                                <p class="text-slate-600 text-sm italic">"El reto de diseño en la FADU me abrió las puertas para mi primera pasantía."</p>
                            </div>
                            <!-- Testimonio 2 -->
                            <div class="bg-white rounded-2xl p-6 shadow-sm border-t-4 border-purple-500 hover:shadow-md transition-shadow">
                                <div class="flex items-center gap-4 mb-4">
                                    <img src="https://i.pravatar.cc/150?img=12" alt="Ricardo A." class="w-10 h-10 rounded-full object-cover">
                                    <div>
                                        <h5 class="font-bold text-slate-900 text-sm">Ricardo A.</h5>
                                        <span class="px-2 py-0.5 bg-purple-50 text-purple-600 rounded-full text-xs font-semibold">Comunicación</span>
                                    </div>
                                </div>
                                <p class="text-slate-600 text-sm italic">"Poder aplicar mis conocimientos de comunicación en proyectos de la UNE fue clave."</p>
                            </div>
                            <!-- Testimonio 3 -->
                            <div class="bg-white rounded-2xl p-6 shadow-sm border-t-4 border-purple-500 hover:shadow-md transition-shadow">
                                <div class="flex items-center gap-4 mb-4">
                                    <img src="https://i.pravatar.cc/150?img=5" alt="Lucía M." class="w-10 h-10 rounded-full object-cover">
                                    <div>
                                        <h5 class="font-bold text-slate-900 text-sm">Lucía M.</h5>
                                        <span class="px-2 py-0.5 bg-purple-50 text-purple-600 rounded-full text-xs font-semibold">Educación</span>
                                    </div>
                                </div>
                                <p class="text-slate-600 text-sm italic">"Los retos pedagógicos me enseñaron a diseñar materiales didácticos innovadores para el aula."</p>
                            </div>
                            <!-- Testimonio 4 -->
                            <div class="bg-white rounded-2xl p-6 shadow-sm border-t-4 border-purple-500 hover:shadow-md transition-shadow">
                                <div class="flex items-center gap-4 mb-4">
                                    <img src="https://i.pravatar.cc/150?img=11" alt="Roberto G." class="w-10 h-10 rounded-full object-cover">
                                    <div>
                                        <h5 class="font-bold text-slate-900 text-sm">Roberto G.</h5>
                                        <span class="px-2 py-0.5 bg-purple-50 text-purple-600 rounded-full text-xs font-semibold">Música/Artes</span>
                                    </div>
                                </div>
                                <p class="text-slate-600 text-sm italic">"Gestionar un proyecto cultural real me dio la experiencia que no se encuentra en los libros."</p>
                            </div>
                        </div>
                    </template>

                    <!-- Salud -->
                    <template x-if="result.winner === 'Salud'">
                        <div class="contents">
                            <!-- Testimonio 1 -->
                            <div class="bg-white rounded-2xl p-6 shadow-sm border-t-4 border-emerald-500 hover:shadow-md transition-shadow">
                                <div class="flex items-center gap-4 mb-4">
                                    <img src="https://i.pravatar.cc/150?img=9" alt="Elena G." class="w-10 h-10 rounded-full object-cover">
                                    <div>
                                        <h5 class="font-bold text-slate-900 text-sm">Elena G.</h5>
                                        <span class="px-2 py-0.5 bg-emerald-50 text-emerald-600 rounded-full text-xs font-semibold">Enfermería</span>
                                    </div>
                                </div>
                                <p class="text-slate-600 text-sm italic">"Los simuladores clínicos aquí son de otro nivel, te preparan de verdad para el hospital."</p>
                            </div>
                            <!-- Testimonio 2 -->
                            <div class="bg-white rounded-2xl p-6 shadow-sm border-t-4 border-emerald-500 hover:shadow-md transition-shadow">
                                <div class="flex items-center gap-4 mb-4">
                                    <img src="https://i.pravatar.cc/150?img=14" alt="Samuel P." class="w-10 h-10 rounded-full object-cover">
                                    <div>
                                        <h5 class="font-bold text-slate-900 text-sm">Samuel P.</h5>
                                        <span class="px-2 py-0.5 bg-emerald-50 text-emerald-600 rounded-full text-xs font-semibold">Nutrición</span>
                                    </div>
                                </div>
                                <p class="text-slate-600 text-sm italic">"Gracias a la orientación de salud, encontré mi pasión en la nutrición clínica."</p>
                            </div>
                            <!-- Testimonio 3 -->
                            <div class="bg-white rounded-2xl p-6 shadow-sm border-t-4 border-emerald-500 hover:shadow-md transition-shadow">
                                <div class="flex items-center gap-4 mb-4">
                                    <img src="https://i.pravatar.cc/150?img=4" alt="Claudia V." class="w-10 h-10 rounded-full object-cover">
                                    <div>
                                        <h5 class="font-bold text-slate-900 text-sm">Claudia V.</h5>
                                        <span class="px-2 py-0.5 bg-emerald-50 text-emerald-600 rounded-full text-xs font-semibold">Medicina</span>
                                    </div>
                                </div>
                                <p class="text-slate-600 text-sm italic">"Diagnosticar casos complejos en los retos me dio una agilidad mental increíble para mis guardias."</p>
                            </div>
                            <!-- Testimonio 4 -->
                            <div class="bg-white rounded-2xl p-6 shadow-sm border-t-4 border-emerald-500 hover:shadow-md transition-shadow">
                                <div class="flex items-center gap-4 mb-4">
                                    <img src="https://i.pravatar.cc/150?img=15" alt="Fernando S." class="w-10 h-10 rounded-full object-cover">
                                    <div>
                                        <h5 class="font-bold text-slate-900 text-sm">Fernando S.</h5>
                                        <span class="px-2 py-0.5 bg-emerald-50 text-emerald-600 rounded-full text-xs font-semibold">Fisioterapia</span>
                                    </div>
                                </div>
                                <p class="text-slate-600 text-sm italic">"Aprendí a diseñar planes de rehabilitación personalizados con casos reales de la plataforma."</p>
                            </div>
                        </div>
                    </template>

                    <!-- Ingeniería -->
                    <template x-if="result.winner === 'Ingeniería'">
                        <div class="contents">
                            <!-- Testimonio 1 -->
                            <div class="bg-white rounded-2xl p-6 shadow-sm border-t-4 border-blue-500 hover:shadow-md transition-shadow">
                                <div class="flex items-center gap-4 mb-4">
                                    <img src="https://i.pravatar.cc/150?img=13" alt="Víctor M." class="w-10 h-10 rounded-full object-cover">
                                    <div>
                                        <h5 class="font-bold text-slate-900 text-sm">Víctor M.</h5>
                                        <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded-full text-xs font-semibold">ISC - UAT</span>
                                    </div>
                                </div>
                                <p class="text-slate-600 text-sm italic">"Optimizar bases de datos MySQL fue un reto duro, pero ahora domino Laravel como un pro."</p>
                            </div>
                            <!-- Testimonio 2 -->
                            <div class="bg-white rounded-2xl p-6 shadow-sm border-t-4 border-blue-500 hover:shadow-md transition-shadow">
                                <div class="flex items-center gap-4 mb-4">
                                    <img src="https://i.pravatar.cc/150?img=8" alt="Jorge L." class="w-10 h-10 rounded-full object-cover">
                                    <div>
                                        <h5 class="font-bold text-slate-900 text-sm">Jorge L.</h5>
                                        <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded-full text-xs font-semibold">Ing. Industrial</span>
                                    </div>
                                </div>
                                <p class="text-slate-600 text-sm italic">"La infraestructura de AWS que aprendí aquí me consiguió mi primer empleo remoto."</p>
                            </div>
                            <!-- Testimonio 3 -->
                            <div class="bg-white rounded-2xl p-6 shadow-sm border-t-4 border-blue-500 hover:shadow-md transition-shadow">
                                <div class="flex items-center gap-4 mb-4">
                                    <img src="https://i.pravatar.cc/150?img=10" alt="Karla F." class="w-10 h-10 rounded-full object-cover">
                                    <div>
                                        <h5 class="font-bold text-slate-900 text-sm">Karla F.</h5>
                                        <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded-full text-xs font-semibold">Mecatrónica</span>
                                    </div>
                                </div>
                                <p class="text-slate-600 text-sm italic">"Automatizar procesos industriales mediante código fue la pieza que faltaba en mi formación."</p>
                            </div>
                            <!-- Testimonio 4 -->
                            <div class="bg-white rounded-2xl p-6 shadow-sm border-t-4 border-blue-500 hover:shadow-md transition-shadow">
                                <div class="flex items-center gap-4 mb-4">
                                    <img src="https://i.pravatar.cc/150?img=16" alt="Esteban D." class="w-10 h-10 rounded-full object-cover">
                                    <div>
                                        <h5 class="font-bold text-slate-900 text-sm">Esteban D.</h5>
                                        <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded-full text-xs font-semibold">Sistemas</span>
                                    </div>
                                </div>
                                <p class="text-slate-600 text-sm italic">"El reto de ciberseguridad me enseñó a proteger aplicaciones reales contra ataques SQLi."</p>
                            </div>
                        </div>
                    </template>

                    <!-- Negocios -->
                    <template x-if="result.winner === 'Negocios'">
                        <div class="contents">
                            <!-- Testimonio 1 -->
                            <div class="bg-white rounded-2xl p-6 shadow-sm border-t-4 border-amber-500 hover:shadow-md transition-shadow">
                                <div class="flex items-center gap-4 mb-4">
                                    <img src="https://i.pravatar.cc/150?img=20" alt="Sofía B." class="w-10 h-10 rounded-full object-cover">
                                    <div>
                                        <h5 class="font-bold text-slate-900 text-sm">Sofía B.</h5>
                                        <span class="px-2 py-0.5 bg-amber-50 text-amber-600 rounded-full text-xs font-semibold">Administración</span>
                                    </div>
                                </div>
                                <p class="text-slate-600 text-sm italic">"Entender el marketing para PyMEs locales me dio una ventaja enorme en mis entrevistas."</p>
                            </div>
                            <!-- Testimonio 2 -->
                            <div class="bg-white rounded-2xl p-6 shadow-sm border-t-4 border-amber-500 hover:shadow-md transition-shadow">
                                <div class="flex items-center gap-4 mb-4">
                                    <img src="https://i.pravatar.cc/150?img=17" alt="Fernando K." class="w-10 h-10 rounded-full object-cover">
                                    <div>
                                        <h5 class="font-bold text-slate-900 text-sm">Fernando K.</h5>
                                        <span class="px-2 py-0.5 bg-amber-50 text-amber-600 rounded-full text-xs font-semibold">Contaduría</span>
                                    </div>
                                </div>
                                <p class="text-slate-600 text-sm italic">"La gestión de procesos financieros es muy intuitiva en esta plataforma."</p>
                            </div>
                            <!-- Testimonio 3 -->
                            <div class="bg-white rounded-2xl p-6 shadow-sm border-t-4 border-amber-500 hover:shadow-md transition-shadow">
                                <div class="flex items-center gap-4 mb-4">
                                    <img src="https://i.pravatar.cc/150?img=21" alt="Andrea L." class="w-10 h-10 rounded-full object-cover">
                                    <div>
                                        <h5 class="font-bold text-slate-900 text-sm">Andrea L.</h5>
                                        <span class="px-2 py-0.5 bg-amber-50 text-amber-600 rounded-full text-xs font-semibold">Comercio Exterior</span>
                                    </div>
                                </div>
                                <p class="text-slate-600 text-sm italic">"Optimizar la cadena de suministro en un reto me ayudó a destacar en mi práctica de logística."</p>
                            </div>
                            <!-- Testimonio 4 -->
                            <div class="bg-white rounded-2xl p-6 shadow-sm border-t-4 border-amber-500 hover:shadow-md transition-shadow">
                                <div class="flex items-center gap-4 mb-4">
                                    <img src="https://i.pravatar.cc/150?img=18" alt="Manuel T." class="w-10 h-10 rounded-full object-cover">
                                    <div>
                                        <h5 class="font-bold text-slate-900 text-sm">Manuel T.</h5>
                                        <span class="px-2 py-0.5 bg-amber-50 text-amber-600 rounded-full text-xs font-semibold">Marketing Digital</span>
                                    </div>
                                </div>
                                <p class="text-slate-600 text-sm italic">"Crear campañas de publicidad con presupuestos reales simulados fue una experiencia invaluable."</p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Botones -->
            <div class="flex gap-4 justify-center">
                <a href="{{ route('dashboard.alumno') }}"
                   class="flex items-center gap-2 px-6 py-3 gradient-blue text-white font-bold rounded-xl shadow-lg hover:-translate-y-0.5 hover:shadow-xl transition-all">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Ir al Dashboard
                </a>
                <button @click="startRetake()" type="button"
                        class="flex items-center gap-2 px-6 py-3 bg-white border border-slate-200 text-slate-700 font-bold rounded-xl shadow-sm hover:bg-slate-50 hover:-translate-y-0.5 transition-all">
                    <i data-lucide="refresh-cw" class="w-5 h-5"></i> 🔄 Volver a realizar Test
                </button>
            </div>
        </div>
    </div>

<script>
function testApp() {
    return {
        phase: 'test',
        isRetaking: false,
        questions: @json($questions->values()),
        answers: @json($answers),
        resultId: {{ $resultId }},
        currentIndex: 0,
        selectedCategory: null,
        preloaded: @json($preloaded),

        // Resultado
        result: { winner: null, scores: {} },
        reco: { carrera: '', uni: '' },
        maxScore: 1,

        areaColors: {
            'Ingeniería':      { bg: 'bg-gradient-to-br from-blue-600 to-blue-800',   icon: 'cpu' },
            'Salud':           { bg: 'bg-gradient-to-br from-emerald-500 to-green-700', icon: 'heart-pulse' },
            'Negocios':        { bg: 'bg-gradient-to-br from-amber-500 to-yellow-600', icon: 'trending-up' },
            'Artes/Educación': { bg: 'bg-gradient-to-br from-purple-600 to-violet-800', icon: 'palette' },
        },

        get progressPercentage() {
            let answeredCount = Object.keys(this.answers).length;
            const currentQId = this.questions[this.currentIndex]?.id;
            
            if (this.selectedCategory !== null && !(currentQId in this.answers)) {
                answeredCount++;
            }
            
            return Math.round((answeredCount / this.questions.length) * 100) || 0;
        },

        init() {
            lucide.createIcons();

            // Si viene con resultado precargado (test ya completado)
            if (this.preloaded) {
                this.result   = { winner: this.preloaded.winner, scores: this.preloaded.scores };
                this.reco     = this.preloaded.reco;
                this.maxScore = Math.max(...Object.values(this.preloaded.scores), 1);
                this.phase    = 'result';
                this.$nextTick(() => { lucide.createIcons(); this.drawRadar(); });
                return;
            }

            // Restaurar progreso guardado
            if (Object.keys(this.answers).length > 0) {
                let lastAnswered = this.questions.length - 1;
                for (let i = 0; i < this.questions.length; i++) {
                    if (!(this.questions[i].id in this.answers)) {
                        lastAnswered = i;
                        break;
                    }
                }
                this.currentIndex = lastAnswered;
            }

            const saved = this.answers[this.questions[this.currentIndex]?.id];
            this.selectedCategory = saved !== undefined ? saved : null;
        },

        selectAnswer(category) {
            this.selectedCategory = category;
        },

        startRetake() {
            this.phase = 'test';
            this.isRetaking = true;
            this.currentIndex = 0;
            this.answers = {};
            this.selectedCategory = null;
            this.$nextTick(() => lucide.createIcons());
        },

        cancelRetake() {
            this.phase = 'result';
            this.isRetaking = false;
            this.answers = {};
            this.selectedCategory = null;
            this.$nextTick(() => { lucide.createIcons(); this.drawRadar(); });
        },

        async nextQuestion() {
            if (this.selectedCategory === null) return;

            const qId = this.questions[this.currentIndex].id;
            this.answers[qId] = this.selectedCategory;

            const isLast = this.currentIndex === this.questions.length - 1;

            if (this.isRetaking && !isLast) {
                // Solo avanzar sin guardar en BD para el estado temporal
                this.currentIndex++;
                this.selectedCategory = this.answers[this.questions[this.currentIndex]?.id] ?? null;
                this.$nextTick(() => lucide.createIcons());
                return;
            }

            if (this.isRetaking && isLast) {
                if (!confirm(`¿Deseas guardar este nuevo resultado y sobrescribir el anterior? Tu perfil anterior era: ${this.preloaded.winner}`)) {
                    return; // Cancelar si el usuario no quiere sobrescribir
                }
            }

            // Guardar en BD (parcial o final)
            const payload = {
                result_id: this.resultId,
                answers: this.answers,
                completed: isLast,
                _token: document.querySelector('meta[name="csrf-token"]').content,
            };

            if (isLast) {
                this.phase = 'calculating';
            }

            const res = await fetch('{{ route("test.submit") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': payload._token },
                body: JSON.stringify(payload),
            }).then(r => r.json());

            if (isLast && res.completed) {
                this.result = { winner: res.winner, scores: res.scores };
                this.reco   = res.reco;
                this.maxScore = Math.max(...Object.values(res.scores), 1);
                this.isRetaking = false;
                this.preloaded = {
                    winner: res.winner,
                    scores: res.scores,
                    reco: res.reco
                };

                // Confetti 🎉
                confetti({ particleCount: 200, spread: 90, origin: { y: 0.5 } });
                setTimeout(() => confetti({ particleCount: 80, spread: 120, origin: { y: 0.4 } }), 400);

                setTimeout(() => {
                    this.phase = 'result';
                    this.$nextTick(() => { lucide.createIcons(); this.drawRadar(); });
                }, 1200);
            } else if (!isLast) {
                this.currentIndex++;
                this.selectedCategory = this.answers[this.questions[this.currentIndex]?.id] ?? null;
                this.$nextTick(() => lucide.createIcons());
            }
        },

        prevQuestion() {
            if (this.currentIndex > 0) {
                this.currentIndex--;
                this.selectedCategory = this.answers[this.questions[this.currentIndex]?.id] ?? null;
                this.$nextTick(() => lucide.createIcons());
            }
        },

        drawRadar() {
            const ctx = document.getElementById('radarChart');
            if (!ctx) return;
            const labels = Object.keys(this.result.scores);
            const data   = Object.values(this.result.scores);
            new Chart(ctx, {
                type: 'radar',
                data: {
                    labels,
                    datasets: [{
                        label: 'Tu Perfil',
                        data,
                        backgroundColor: 'rgba(37,99,235,0.15)',
                        borderColor: '#2563EB',
                        borderWidth: 2.5,
                        pointBackgroundColor: '#2563EB',
                        pointRadius: 5,
                    }]
                },
                options: {
                    responsive: true,
                    scales: { r: { beginAtZero: true, ticks: { display: false }, grid: { color: '#e2e8f0' } } },
                    plugins: { legend: { display: false } },
                }
            });
        }
    }
}
</script>
</body>
</html>
