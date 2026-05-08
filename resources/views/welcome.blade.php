<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pasantías Express - Impulsa tu carrera con mentores expertos</title>
    <meta name="description" content="Conectamos talento joven con mentores expertos para validar habilidades en proyectos reales. Aprende haciendo y da el siguiente paso profesional.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'fade-in-up': 'fadeInUp 0.7s ease-out both',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-12px)' },
                        },
                        fadeInUp: {
                            from: { opacity: '0', transform: 'translateY(28px)' },
                            to: { opacity: '1', transform: 'translateY(0)' },
                        },
                    },
                }
            }
        }
    </script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; }
        section { scroll-margin-top: 80px; }
        .hero-gradient { background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 60%, #e0f2fe 100%); }
        .step-badge {
            position: absolute;
            top: -10px;
            right: -10px;
            width: 26px;
            height: 26px;
            background: #2563eb;
            color: white;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(37,99,235,0.35);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased">

    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 bg-white/95 backdrop-blur-sm shadow-sm border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center">
                    <span class="text-white font-bold text-base">P</span>
                </div>
                <span class="text-xl font-bold text-slate-900">Pasantías<span class="text-blue-600">Express</span></span>
            </div>
            <div class="hidden md:flex items-center gap-8">
                <a href="#como-funciona" class="text-slate-600 hover:text-blue-600 transition-colors duration-200 font-medium text-sm">Cómo funciona</a>
                <a href="#testimonios" class="text-slate-600 hover:text-blue-600 transition-colors duration-200 font-medium text-sm">Testimonios</a>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2 bg-blue-600 text-white rounded-full font-semibold text-sm hover:bg-blue-700 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-slate-600 hover:text-blue-600 transition-colors duration-200 font-medium text-sm">Iniciar sesión</a>
                        <a href="{{ route('register') }}" class="px-5 py-2 bg-blue-600 text-white rounded-full font-semibold text-sm hover:bg-blue-700 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">Empezar ahora</a>
                    @endauth
                @else
                    <a href="{{ route('auth') }}" class="px-5 py-2 bg-blue-600 text-white rounded-full font-semibold text-sm hover:bg-blue-700 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">Empezar ahora</a>
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-28 pb-20 md:pt-36 md:pb-28 px-6 bg-gradient-to-br from-slate-50 via-blue-50/40 to-slate-50">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-2 gap-14 items-center">
                <!-- Left Content -->
                <div class="animate-fade-in-up">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 bg-blue-50 text-blue-600 rounded-full text-sm font-semibold mb-5 border border-blue-100">
                        <span>✦</span> Mentorías reales con expertos del rubro
                    </span>
                    <h1 class="text-5xl md:text-6xl font-extrabold text-slate-900 leading-tight tracking-tight mb-4">
                        Impulsa tu carrera con <span class="text-blue-600">pasantías guiadas</span> por mentores.
                    </h1>
                    <p class="text-lg text-slate-600 leading-relaxed mb-8">
                        Conectamos a alumnos con mentores expertos para que validen su talento en proyectos reales. Aprende haciendo, recibe feedback y da el siguiente paso profesional.
                    </p>
                    <div class="flex flex-wrap gap-4 mb-10">
                        <a href="{{ route('auth') }}" class="px-8 py-3 bg-blue-600 text-white rounded-full font-semibold hover:bg-blue-700 transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-1">
                            Empezar ahora →
                        </a>
                        <a href="#como-funciona" class="px-8 py-3 bg-white text-slate-700 border border-slate-200 rounded-full font-semibold hover:bg-slate-50 transition-all duration-200 hover:shadow-sm">
                            Saber más
                        </a>
                    </div>
                    <div class="flex gap-10 pt-8 border-t border-slate-200">
                        <div>
                            <div class="text-3xl font-extrabold text-blue-600">2.5K+</div>
                            <p class="text-sm text-slate-500 mt-0.5">Alumnos activos</p>
                        </div>
                        <div>
                            <div class="text-3xl font-extrabold text-blue-600">400+</div>
                            <p class="text-sm text-slate-500 mt-0.5">Mentores</p>
                        </div>
                        <div>
                            <div class="text-3xl font-extrabold text-blue-600">98%</div>
                            <p class="text-sm text-slate-500 mt-0.5">Satisfacción</p>
                        </div>
                    </div>
                </div>

                <!-- Right Graphic -->
                <div class="animate-float">
                    <div class="hero-gradient rounded-3xl p-8 space-y-4 shadow-sm">
                        <!-- Mentor Card 1 -->
                        <div class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-1">
                            <div class="flex items-center gap-4 mb-3">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center text-white font-bold">LM</div>
                                <div>
                                    <h4 class="font-bold text-slate-900 text-sm">Lucía M.</h4>
                                    <p class="text-xs text-slate-500">Alumna · Frontend</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-1 text-amber-400 text-sm mb-1.5">★★★★★</div>
                            <p class="text-blue-600 font-semibold text-xs">Match con mentor</p>
                        </div>

                        <!-- Mentor Card 2 -->
                        <div class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-1">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-full flex items-center justify-center text-white font-bold">CR</div>
                                    <div>
                                        <h4 class="font-bold text-slate-900 text-sm">Carlos R.</h4>
                                        <p class="text-xs text-slate-500">Mentor · Sr. Engineer</p>
                                    </div>
                                </div>
                                <span class="text-blue-600 font-bold text-sm">4.9 ★</span>
                            </div>
                        </div>

                        <!-- Progress Card -->
                        <div class="bg-white rounded-2xl p-5 shadow-sm">
                            <h5 class="font-bold text-slate-900 text-sm mb-1">Pasantía en curso</h5>
                            <p class="text-xs text-slate-500 mb-3">Producto Web · 8 semanas</p>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full transition-all duration-500" style="width: 75%"></div>
                            </div>
                            <p class="text-xs text-slate-500 mt-2">75% completado</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="como-funciona" class="py-24 px-6 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <span class="inline-block px-4 py-1.5 bg-blue-50 text-blue-600 rounded-full text-sm font-semibold mb-4 border border-blue-100">Cómo funciona</span>
                <h2 class="text-4xl font-extrabold text-slate-900 leading-tight mb-3">Tres pasos para empezar tu próxima pasantía</h2>
                <p class="text-lg text-slate-500 max-w-2xl mx-auto">Diseñado para que el camino del aprendizaje al trabajo real sea simple y guiado.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Step 1 -->
                <div class="group bg-white border border-slate-100 rounded-2xl p-8 text-center shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                    <div class="relative inline-block mb-6">
                        <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                        </div>
                        <span class="step-badge">1</span>
                    </div>
                    <h3 class="font-bold text-xl text-slate-900 mb-3">Crea tu perfil</h3>
                    <p class="text-slate-500 leading-relaxed text-sm">Cuéntanos tus intereses, habilidades y objetivos profesionales en menos de 5 minutos.</p>
                </div>

                <!-- Step 2 -->
                <div class="group bg-white border border-slate-100 rounded-2xl p-8 text-center shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                    <div class="relative inline-block mb-6">
                        <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <span class="step-badge">2</span>
                    </div>
                    <h3 class="font-bold text-xl text-slate-900 mb-3">Conecta con tu mentor</h3>
                    <p class="text-slate-500 leading-relaxed text-sm">Te emparejamos con expertos del rubro que se ajustan a tu perfil y disponibilidad.</p>
                </div>

                <!-- Step 3 -->
                <div class="group bg-white border border-slate-100 rounded-2xl p-8 text-center shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                    <div class="relative inline-block mb-6">
                        <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                            </svg>
                        </div>
                        <span class="step-badge">3</span>
                    </div>
                    <h3 class="font-bold text-xl text-slate-900 mb-3">Inicia tu pasantía</h3>
                    <p class="text-slate-500 leading-relaxed text-sm">Aprende haciendo en proyectos reales, con guía constante y feedback profesional.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonios" class="py-24 px-6 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <span class="inline-block px-4 py-1.5 bg-blue-50 text-blue-600 rounded-full text-sm font-semibold mb-4 border border-blue-100">Testimonios</span>
                <h2 class="text-4xl font-extrabold text-slate-900 leading-tight mb-3">Historias que nos inspiran</h2>
                <p class="text-lg text-slate-500 max-w-2xl mx-auto">Alumnos y mentores comparten cómo Pasantías Express transformó su recorrido profesional.</p>
            </div>

            <!-- Modern Grid: 3 cols on desktop, 1 col on mobile -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Testimonial 1 (Artes) -->
                <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-500 border-t-4 border-purple-500 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <img src="https://i.pravatar.cc/150?img=1" alt="Avatar" class="w-12 h-12 rounded-full object-cover border border-slate-100">
                            <i data-lucide="quote" class="w-8 h-8 text-slate-200 fill-current"></i>
                        </div>
                        <div class="flex gap-1 text-amber-400 mb-4">
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        </div>
                        <p class="text-slate-600 mb-6 leading-relaxed italic">
                            "Mi mentor me guió en un proyecto de rediseño de app y, al terminar la pasantía, conseguí mi primer trabajo como diseñadora. Vale cada minuto."
                        </p>
                    </div>
                    <div class="pt-4 border-t border-slate-100">
                        <h5 class="font-bold text-slate-900">Lucía Martínez</h5>
                        <p class="text-sm text-slate-500">Alumna · Diseño Gráfico</p>
                    </div>
                </div>

                <!-- Testimonial 2 (Salud) -->
                <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-500 border-t-4 border-emerald-500 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <img src="https://i.pravatar.cc/150?img=11" alt="Avatar" class="w-12 h-12 rounded-full object-cover border border-slate-100">
                            <i data-lucide="quote" class="w-8 h-8 text-slate-200 fill-current"></i>
                        </div>
                        <div class="flex gap-1 text-amber-400 mb-4">
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        </div>
                        <p class="text-slate-600 mb-6 leading-relaxed italic">
                            "Acompañar a estudiantes de medicina motivados en sus primeras prácticas es muy gratificante. La plataforma facilita la conexión mentor-alumno."
                        </p>
                    </div>
                    <div class="pt-4 border-t border-slate-100">
                        <h5 class="font-bold text-slate-900">Dr. Carlos Ramírez</h5>
                        <p class="text-sm text-slate-500">Mentor · Médico Cirujano</p>
                    </div>
                </div>

                <!-- Testimonial 3 (Negocios) -->
                <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-500 border-t-4 border-amber-500 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <img src="https://i.pravatar.cc/150?img=5" alt="Avatar" class="w-12 h-12 rounded-full object-cover border border-slate-100">
                            <i data-lucide="quote" class="w-8 h-8 text-slate-200 fill-current"></i>
                        </div>
                        <div class="flex gap-1 text-amber-400 mb-4">
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        </div>
                        <p class="text-slate-600 mb-6 leading-relaxed italic">
                            "Aprendí más sobre gestión financiera en 8 semanas con mi mentora que en un semestre entero. El feedback constante marca la diferencia."
                        </p>
                    </div>
                    <div class="pt-4 border-t border-slate-100">
                        <h5 class="font-bold text-slate-900">Sofía Álvarez</h5>
                        <p class="text-sm text-slate-500">Alumna · Admin. y Contaduría</p>
                    </div>
                </div>

                <!-- Testimonial 4 (Ingeniería) -->
                <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-500 border-t-4 border-blue-500 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <img src="https://i.pravatar.cc/150?img=12" alt="Avatar" class="w-12 h-12 rounded-full object-cover border border-slate-100">
                            <i data-lucide="quote" class="w-8 h-8 text-slate-200 fill-current"></i>
                        </div>
                        <div class="flex gap-1 text-amber-400 mb-4">
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        </div>
                        <p class="text-slate-600 mb-6 leading-relaxed italic">
                            "Como mentor identifiqué a dos alumnos con un talento enorme programando. Es la mejor forma de detectar talento joven antes que nadie."
                        </p>
                    </div>
                    <div class="pt-4 border-t border-slate-100">
                        <h5 class="font-bold text-slate-900">Ing. Diego Fernández</h5>
                        <p class="text-sm text-slate-500">Mentor · Sistemas Computacionales</p>
                    </div>
                </div>

                <!-- Testimonial 5 (Artes/Arquitectura) -->
                <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-500 border-t-4 border-purple-500 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <img src="https://i.pravatar.cc/150?img=9" alt="Avatar" class="w-12 h-12 rounded-full object-cover border border-slate-100">
                            <i data-lucide="quote" class="w-8 h-8 text-slate-200 fill-current"></i>
                        </div>
                        <div class="flex gap-1 text-amber-400 mb-4">
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        </div>
                        <p class="text-slate-600 mb-6 leading-relaxed italic">
                            "Hice una micro-pasantía colaborando en renders arquitectónicos en mi último año y me dio la confianza que necesitaba antes de graduarme."
                        </p>
                    </div>
                    <div class="pt-4 border-t border-slate-100">
                        <h5 class="font-bold text-slate-900">Valentina Ortiz</h5>
                        <p class="text-sm text-slate-500">Alumna · Arquitectura</p>
                    </div>
                </div>

                <!-- Testimonial 6 (Salud/Psicología) -->
                <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-500 border-t-4 border-emerald-500 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <img src="https://i.pravatar.cc/150?img=13" alt="Avatar" class="w-12 h-12 rounded-full object-cover border border-slate-100">
                            <i data-lucide="quote" class="w-8 h-8 text-slate-200 fill-current"></i>
                        </div>
                        <div class="flex gap-1 text-amber-400 mb-4">
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        </div>
                        <p class="text-slate-600 mb-6 leading-relaxed italic">
                            "El proceso de match me conectó con un psicólogo clínico excelente. Su mentoría me ayudó a definir mi especialidad y ganar seguridad."
                        </p>
                    </div>
                    <div class="pt-4 border-t border-slate-100">
                        <h5 class="font-bold text-slate-900">Tomás Herrera</h5>
                        <p class="text-sm text-slate-500">Alumno · Psicología</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="contacto" class="py-24 px-6 bg-gradient-to-br from-slate-800 via-blue-900 to-slate-900">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-4xl md:text-5xl font-extrabold text-white leading-tight mb-5">¿Listo para empezar tu próxima pasantía?</h2>
            <p class="text-lg text-blue-200 mb-10">Únete hoy y conecta con un mentor que te lleve al siguiente nivel.</p>
            <a href="{{ route('auth') }}" class="inline-block px-10 py-4 bg-white text-blue-700 rounded-full font-bold hover:bg-blue-50 transition-all duration-200 hover:shadow-xl hover:-translate-y-1">
                Empezar ahora →
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-14 px-6 bg-slate-900 text-slate-400">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-4 gap-10 mb-10">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                            <span class="text-white font-bold text-sm">P</span>
                        </div>
                        <span class="text-white font-bold">Pasantías<span class="text-blue-400">Express</span></span>
                    </div>
                    <p class="text-sm leading-relaxed text-slate-500">Conectando talento joven con mentores expertos para transformar carreras.</p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4 text-sm">Producto</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#como-funciona" class="hover:text-white transition-colors duration-200">Cómo funciona</a></li>
                        <li><a href="#" class="hover:text-white transition-colors duration-200">Precios</a></li>
                        <li><a href="#" class="hover:text-white transition-colors duration-200">Para mentores</a></li>
                        <li><a href="#" class="hover:text-white transition-colors duration-200">Para alumnos</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4 text-sm">Empresa</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition-colors duration-200">Acerca de</a></li>
                        <li><a href="#" class="hover:text-white transition-colors duration-200">Blog</a></li>
                        <li><a href="#" class="hover:text-white transition-colors duration-200">Carreras</a></li>
                        <li><a href="#" class="hover:text-white transition-colors duration-200">Contacto</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4 text-sm">Legal</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition-colors duration-200">Privacidad</a></li>
                        <li><a href="#" class="hover:text-white transition-colors duration-200">Términos de servicio</a></li>
                        <li><a href="#" class="hover:text-white transition-colors duration-200">Políticas de cookies</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-sm text-slate-500">© 2026 Pasantías Express. Todos los derechos reservados.</p>
                <div class="flex gap-5">
                    <a href="#" class="text-slate-500 hover:text-white transition-colors duration-200 text-sm">Twitter</a>
                    <a href="#" class="text-slate-500 hover:text-white transition-colors duration-200 text-sm">LinkedIn</a>
                    <a href="#" class="text-slate-500 hover:text-white transition-colors duration-200 text-sm">Instagram</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
