<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acceso · Pasantías Express</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .tab-active { background: white; box-shadow: 0 1px 4px rgba(0,0,0,0.12); font-weight: 600; color: #1e293b; }
        .tab-inactive { color: #64748b; font-weight: 500; }
        .input-valid   { border-color: #22c55e !important; }
        .input-invalid { border-color: #ef4444 !important; }
        .field-group { transition: all 0.35s ease; overflow: hidden; }
        #toast { transition: opacity 0.4s, transform 0.4s; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 via-blue-50 to-slate-100 flex flex-col items-center justify-center px-4">

    <!-- Back link -->
    <a href="/" class="mb-6 flex items-center gap-2 text-slate-500 hover:text-blue-600 transition-colors text-sm font-medium">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Volver al inicio
    </a>

    <!-- Toast -->
    <div id="toast" class="fixed top-6 right-6 z-50 opacity-0 pointer-events-none transform translate-y-2
         bg-white border border-green-200 text-green-700 shadow-lg rounded-2xl px-5 py-3 flex items-center gap-3 text-sm font-medium">
        <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        <span id="toastMsg">¡Bienvenido de vuelta!</span>
    </div>

    <!-- Card -->
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl p-8">

        <!-- Logo -->
        <div class="flex flex-col items-center mb-6">
            <div class="w-14 h-14 bg-blue-600 rounded-2xl flex items-center justify-center mb-3 shadow-md">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422A12 12 0 0112 21.5a12 12 0 01-6.16-10.922L12 14z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900">Pasantías<span class="text-blue-600">Express</span></h1>
            <p id="subtitleText" class="text-slate-500 text-sm mt-1">Bienvenido de vuelta</p>
        </div>

        <!-- Role switch -->
        <div class="bg-slate-100 rounded-xl p-1 flex mb-4">
            <button id="btnAlumno" onclick="setRole('alumno')"
                class="flex-1 py-2 rounded-lg text-sm transition-all duration-200 tab-active" type="button">
                Soy Alumno
            </button>
            <button id="btnMentor" onclick="setRole('mentor')"
                class="flex-1 py-2 rounded-lg text-sm transition-all duration-200 tab-inactive" type="button">
                Soy Mentor
            </button>
        </div>

        <!-- Mode switch -->
        <div class="bg-slate-100 rounded-xl p-1 flex mb-6">
            <button id="btnLogin" onclick="setMode('login')"
                class="flex-1 py-2 rounded-lg text-sm transition-all duration-200 tab-inactive" type="button">
                Iniciar sesión
            </button>
            <button id="btnRegister" onclick="setMode('register')"
                class="flex-1 py-2 rounded-lg text-sm transition-all duration-200 tab-active" type="button">
                Registrarse
            </button>
        </div>

        <!-- Form -->
        <form id="authForm" novalidate>
            <input type="hidden" id="roleField" name="role" value="alumno">
            <input type="hidden" id="modeField" name="mode" value="login">

            <!-- Name (register only) -->
            <div id="fieldName" class="field-group mb-4" style="max-height:0;opacity:0;">
                <label class="block text-sm font-medium text-slate-700 mb-1">Nombre completo</label>
                <input id="inpName" name="name" type="text" placeholder="Tu nombre"
                    class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 transition"
                    oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '')">
                <p class="text-slate-400 text-xs mt-1">Solo letras y espacios permitidos.</p>
                <p class="text-red-500 text-xs mt-1 hidden" id="errName">Ingresa tu nombre completo.</p>
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Correo electrónico</label>
                <div class="relative">
                    <input id="inpEmail" name="email" type="email" placeholder="tu@correo.com"
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 transition pr-10"
                        oninput="validateEmail()">
                    <span id="emailIcon" class="absolute right-3 top-1/2 -translate-y-1/2 text-lg hidden">✅</span>
                </div>
                <p class="text-red-500 text-xs mt-1 hidden" id="errEmail">Ingresa un email válido (ej. usuario@dominio.com).</p>
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Contraseña</label>
                <div class="relative">
                    <input id="inpPassword" name="password" type="password" placeholder="Mínimo 8 caracteres"
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 transition pr-10"
                        oninput="validatePassword()">
                    <button type="button" onclick="togglePassword('inpPassword','eyeIcon1')"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                        <svg id="eyeIcon1" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                <p id="hintPassword" class="text-slate-400 text-xs mt-1 hidden">Mínimo 8 caracteres, una mayúscula y un número.</p>
                <p class="text-red-500 text-xs mt-1 hidden" id="errPassword">La contraseña debe tener al menos 8 caracteres.</p>
            </div>

            <!-- Confirm password (register only) -->
            <div id="fieldConfirm" class="field-group mb-4" style="max-height:0;opacity:0;">
                <label class="block text-sm font-medium text-slate-700 mb-1">Confirmar contraseña</label>
                <div class="relative">
                    <input id="inpConfirm" name="password_confirmation" type="password" placeholder="Repite tu contraseña"
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 transition pr-10">
                    <button type="button" onclick="togglePassword('inpConfirm','eyeIcon2')"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                        <svg id="eyeIcon2" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                <p class="text-red-500 text-xs mt-1 hidden" id="errConfirm">Las contraseñas no coinciden.</p>
            </div>

            <!-- Mentor extra fields (register + mentor only) -->
            <div id="fieldMentor" class="field-group" style="max-height:0;opacity:0;">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Cédula profesional</label>
                    <input id="inpCedula" name="cedula_profesional" type="text" placeholder="Ej. 12345678"
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 transition"
                        oninput="this.value=this.value.replace(/\D/g,'')" inputmode="numeric" maxlength="10">
                    <p class="text-slate-400 text-xs mt-1">Solo números. La usamos para verificar tu identidad.</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-1">LinkedIn (opcional)</label>
                    <input id="inpLinkedin" name="linkedin_url" type="url" placeholder="https://linkedin.com/in/tu-perfil"
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 transition">
                    <p class="text-slate-400 text-xs mt-1">Refuerza tu marca personal y acelera la verificación.</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Área de especialidad (opcional)</label>
                    <select id="inpEspecialidad" name="especialidad"
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 transition bg-white">
                        <option value="">Selecciona un área</option>
                        <option value="Frontend">Frontend</option>
                        <option value="Backend">Backend</option>
                        <option value="Diseño UX">Diseño UX/UI</option>
                        <option value="Data Science">Data Science</option>
                        <option value="Marketing Digital">Marketing Digital</option>
                        <option value="Product Management">Product Management</option>
                        <option value="DevOps">DevOps</option>
                        <option value="Otro">Otro</option>
                    </select>
                    <p class="text-slate-400 text-xs mt-1">Facilita el emparejamiento con alumnos.</p>
                </div>
            </div>

            <!-- Server error -->
            <p id="serverError" class="text-red-500 text-sm text-center mb-3 hidden"></p>

            <!-- Submit button -->
            <button id="submitBtn" type="submit"
                class="w-full py-3 bg-blue-600 hover:bg-blue-700 disabled:bg-blue-300 disabled:cursor-not-allowed
                       text-white rounded-xl font-semibold text-sm transition-all duration-200 flex items-center justify-center gap-2">
                <span id="btnText">Iniciar sesión</span>
                <svg id="spinner" class="hidden animate-spin w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>
            </button>

            <!-- Forgot password (login only) -->
            <p id="forgotLink" class="text-center mt-3 text-sm text-slate-500">
                <a href="/forgot-password" class="hover:text-blue-600 transition-colors">¿Olvidaste tu contraseña?</a>
            </p>

        </form>

        <!-- Demo hint -->
        <p class="text-center text-xs text-slate-400 mt-5">
            Cuentas demo:
            <span class="font-medium text-slate-500">juan@demo.com</span> /
            <span class="font-medium text-slate-500">tech@demo.com</span>
            · contraseña <span class="font-medium text-blue-500">Demo1234</span>
        </p>
    </div>

<script>
let currentRole = 'alumno';
let currentMode = 'login';

// ── Initialization ──────────────────────────────────────
setMode('login');

// ── Role / Mode toggles ──────────────────────────────────
function setRole(role) {
    currentRole = role;
    document.getElementById('roleField').value = role;
    const al = document.getElementById('btnAlumno');
    const me = document.getElementById('btnMentor');
    al.className = 'flex-1 py-2 rounded-lg text-sm transition-all duration-200 ' + (role === 'alumno' ? 'tab-active' : 'tab-inactive');
    me.className = 'flex-1 py-2 rounded-lg text-sm transition-all duration-200 ' + (role === 'mentor' ? 'tab-active' : 'tab-inactive');
    updateMentorFields();
    updateBtn();
}

function setMode(mode) {
    currentMode = mode;
    document.getElementById('modeField').value = mode;
    const li = document.getElementById('btnLogin');
    const re = document.getElementById('btnRegister');
    li.className = 'flex-1 py-2 rounded-lg text-sm transition-all duration-200 ' + (mode === 'login' ? 'tab-active' : 'tab-inactive');
    re.className = 'flex-1 py-2 rounded-lg text-sm transition-all duration-200 ' + (mode === 'register' ? 'tab-active' : 'tab-inactive');

    const isReg = mode === 'register';
    showField('fieldName',    isReg);
    showField('fieldConfirm', isReg);
    document.getElementById('hintPassword').classList.toggle('hidden', !isReg);
    document.getElementById('forgotLink').classList.toggle('hidden', isReg);
    document.getElementById('subtitleText').textContent = isReg ? 'Crea tu cuenta en minutos' : 'Bienvenido de vuelta';
    updateMentorFields();
    updateBtn();
}

function updateMentorFields() {
    showField('fieldMentor', currentMode === 'register' && currentRole === 'mentor');
}

function showField(id, show) {
    const el = document.getElementById(id);
    if (show) {
        el.style.maxHeight = '600px';
        el.style.opacity   = '1';
        el.style.marginBottom = '1rem';
    } else {
        el.style.maxHeight = '0';
        el.style.opacity   = '0';
        el.style.marginBottom = '0';
    }
}

function updateBtn() {
    const role = currentRole === 'alumno' ? 'alumno' : 'mentor';
    document.getElementById('btnText').textContent =
        currentMode === 'login' ? 'Iniciar sesión' : `Crear cuenta de ${role}`;
}

// ── Validation ──────────────────────────────────────────
function validateEmail() {
    const val = document.getElementById('inpEmail').value;
    const re  = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const ok  = re.test(val) && val.endsWith('.com');
    setInputState('inpEmail', 'emailIcon', 'errEmail', ok, val.length > 0);
    return ok;
}

function validatePassword() {
    const val = document.getElementById('inpPassword').value;
    const ok  = val.length >= 8;
    document.getElementById('inpPassword').classList.toggle('input-valid',   ok);
    document.getElementById('inpPassword').classList.toggle('input-invalid', !ok && val.length > 0);
    document.getElementById('errPassword').classList.toggle('hidden', ok || val.length === 0);
    return ok;
}

function setInputState(inputId, iconId, errId, ok, dirty) {
    const inp = document.getElementById(inputId);
    const ico = document.getElementById(iconId);
    const err = document.getElementById(errId);
    inp.classList.toggle('input-valid',   ok);
    inp.classList.toggle('input-invalid', !ok && dirty);
    if (ico) ico.classList.toggle('hidden', !ok);
    err.classList.toggle('hidden', ok || !dirty);
}

// ── Password toggle ─────────────────────────────────────
function togglePassword(inputId, iconId) {
    const inp  = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 012.174-3.592M6.53 6.533A9.956 9.956 0 0112 5c4.477 0 8.268 2.943 9.542 7a10.05 10.05 0 01-4.132 5.411M15 12a3 3 0 11-3.75-2.906M3 3l18 18"/>`;
    } else {
        inp.type = 'password';
        icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>`;
    }
}

// ── Toast ────────────────────────────────────────────────
function showToast(msg) {
    const t = document.getElementById('toast');
    document.getElementById('toastMsg').textContent = msg;
    t.classList.remove('opacity-0','pointer-events-none','translate-y-2');
    t.classList.add('opacity-100','translate-y-0');
    setTimeout(() => {
        t.classList.add('opacity-0','translate-y-2');
        t.classList.remove('opacity-100','translate-y-0');
    }, 2800);
}

// ── Spinner ──────────────────────────────────────────────
function setLoading(on, label) {
    const btn  = document.getElementById('submitBtn');
    const txt  = document.getElementById('btnText');
    const spin = document.getElementById('spinner');
    btn.disabled = on;
    txt.textContent  = on ? label : (currentMode === 'login' ? 'Iniciar sesión' : `Crear cuenta de ${currentRole}`);
    spin.classList.toggle('hidden', !on);
}

// ── Form submit ──────────────────────────────────────────
document.getElementById('authForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    // Basic validation
    const emailOk = validateEmail();
    const passOk  = validatePassword();
    if (!emailOk || !passOk) return;

    if (currentMode === 'register') {
        const name = document.getElementById('inpName').value.trim();
        if (!name) { document.getElementById('errName').classList.remove('hidden'); return; }
        const pass  = document.getElementById('inpPassword').value;
        const conf  = document.getElementById('inpConfirm').value;
        if (pass !== conf) {
            document.getElementById('errConfirm').classList.remove('hidden');
            return;
        }
    }

    document.getElementById('serverError').classList.add('hidden');
    setLoading(true, 'Verificando...');

    // Simulate 1.5s delay then submit
    await new Promise(r => setTimeout(r, 1500));

    const url = currentMode === 'login' ? '/auth/login' : '/auth/register';
    const data = new FormData(this);

    try {
        const res  = await fetch(url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                       'Accept': 'application/json' },
            body: data,
        });
        const json = await res.json();

        if (!res.ok) {
            const msgs = json.errors ? Object.values(json.errors).flat().join(' ') : (json.message || 'Error desconocido.');
            document.getElementById('serverError').textContent = msgs;
            document.getElementById('serverError').classList.remove('hidden');
            setLoading(false);
            return;
        }

        showToast(json.message || '¡Bienvenido de vuelta!');
        setTimeout(() => { window.location.href = json.redirect; }, 1200);

    } catch (err) {
        document.getElementById('serverError').textContent = 'Error de red. Intenta de nuevo.';
        document.getElementById('serverError').classList.remove('hidden');
        setLoading(false);
    }
});
</script>
</body>
</html>
