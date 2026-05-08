<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recuperar contraseña · Pasantías Express</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .step-panel { transition: opacity 0.35s ease, transform 0.35s ease; }
        .step-hidden { opacity: 0; pointer-events: none; position: absolute; transform: translateY(12px); }
        .step-visible { opacity: 1; pointer-events: auto; position: relative; transform: translateY(0); }
        .input-ok  { border-color: #22c55e !important; }
        .input-err { border-color: #ef4444 !important; }
        .toast-base { transition: opacity .4s, transform .4s; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 via-blue-50 to-slate-100 flex flex-col items-center justify-center px-4 py-10">

    <!-- Back -->
    <a href="/auth" class="mb-6 flex items-center gap-2 text-slate-500 hover:text-blue-600 transition-colors text-sm font-medium">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Volver al inicio de sesión
    </a>

    <!-- Toast -->
    <div id="toast" class="toast-base fixed top-5 right-5 z-50 opacity-0 pointer-events-none translate-y-2
         flex items-center gap-3 px-5 py-3 rounded-2xl shadow-lg text-sm font-medium border max-w-xs">
        <svg id="toastIcon" class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"></svg>
        <span id="toastMsg"></span>
    </div>

    <!-- Card -->
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl p-8 relative overflow-hidden">

        <!-- Logo -->
        <div class="flex flex-col items-center mb-6">
            <div class="w-14 h-14 bg-blue-600 rounded-2xl flex items-center justify-center mb-3 shadow-md">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900">Pasantías<span class="text-blue-600">Express</span></h1>
            <p id="stepTitle" class="text-slate-500 text-sm mt-1">Recupera tu contraseña</p>
        </div>

        <!-- Stepper -->
        <div class="flex items-center gap-2 mb-8">
            <div id="bar1" class="flex-1 h-1.5 rounded-full bg-blue-600 transition-all duration-500"></div>
            <div id="bar2" class="flex-1 h-1.5 rounded-full bg-slate-200 transition-all duration-500"></div>
            <div id="bar3" class="flex-1 h-1.5 rounded-full bg-slate-200 transition-all duration-500"></div>
        </div>

        <!-- Step labels -->
        <div class="flex justify-between text-xs text-slate-400 -mt-6 mb-6 px-0.5">
            <span id="lbl1" class="font-semibold text-blue-600">Identificación</span>
            <span id="lbl2">Verificación</span>
            <span id="lbl3">Restablecimiento</span>
        </div>

        <!-- ── STEP 1 ── -->
        <div id="step1" class="step-panel step-visible">
            <h2 class="text-lg font-bold text-slate-900 mb-1">Ingresa tu correo</h2>
            <p class="text-sm text-slate-500 mb-6">Te enviaremos un código de 6 dígitos para verificar tu identidad.</p>

            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-1">Correo electrónico</label>
                <div class="relative">
                    <input id="s1Email" type="email" placeholder="tu@correo.com"
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 transition pr-10"
                        oninput="validateS1Email()">
                    <span id="s1EmailOk" class="absolute right-3 top-1/2 -translate-y-1/2 text-lg hidden">✅</span>
                </div>
                <p id="errS1Email" class="text-red-500 text-xs mt-1 hidden">Ingresa un correo válido (sin espacios, formato correcto).</p>
            </div>

            <button id="btnS1" onclick="submitStep1()"
                class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold text-sm transition-all flex items-center justify-center gap-2">
                <span id="btnS1Text">Enviar código →</span>
                <svg id="spinS1" class="hidden animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>
            </button>
        </div>

        <!-- ── STEP 2 ── -->
        <div id="step2" class="step-panel step-hidden">
            <div class="bg-blue-50 border border-blue-100 rounded-xl px-4 py-3 mb-6 flex items-start gap-3">
                <svg class="w-5 h-5 text-blue-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-sm text-blue-700">Código enviado a <strong id="emailDisplay"></strong>. Revisa tu bandeja de entrada.</p>
            </div>

            <h2 class="text-lg font-bold text-slate-900 mb-1">Ingresa el código</h2>
            <p class="text-sm text-slate-500 mb-5">Código de 6 dígitos enviado a tu correo.</p>

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-1">Código de verificación</label>
                <input id="s2Code" type="text" maxlength="6" placeholder="• • • • • •"
                    class="w-full border border-slate-200 rounded-xl px-4 py-3 text-center text-xl tracking-[0.5em] font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-300 transition"
                    oninput="this.value=this.value.replace(/\D/g,'')">
                <p id="errS2Code" class="text-red-500 text-xs mt-1 hidden">Ingresa el código de 6 dígitos.</p>
            </div>

            <button id="btnS2" onclick="submitStep2()"
                class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold text-sm transition-all flex items-center justify-center gap-2">
                <span id="btnS2Text">Verificar código →</span>
                <svg id="spinS2" class="hidden animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>
            </button>
            <button onclick="gotoStep(1)" class="w-full mt-3 py-2 text-slate-500 text-sm hover:text-blue-600 transition font-medium">← Cambiar correo</button>
        </div>

        <!-- ── STEP 3 ── -->
        <div id="step3" class="step-panel step-hidden">
            <h2 class="text-lg font-bold text-slate-900 mb-1">Nueva contraseña</h2>
            <p class="text-sm text-slate-500 mb-5">Crea una contraseña segura para tu cuenta.</p>

            <!-- New password -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Nueva contraseña</label>
                <div class="relative">
                    <input id="s3Pass" type="password" placeholder="Mínimo 8 caracteres"
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 transition pr-10"
                        oninput="validateS3Passwords()">
                    <button type="button" onclick="toggleEye('s3Pass','eye3a')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                        <svg id="eye3a" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                <!-- Strength rules -->
                <div class="mt-2 space-y-1">
                    <div class="flex items-center gap-2 text-xs" id="ruleLen">
                        <span id="dotLen" class="w-3 h-3 rounded-full bg-slate-200 transition-colors"></span>
                        <span id="txtLen" class="text-slate-400">Mínimo 8 caracteres</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs" id="ruleUpper">
                        <span id="dotUpper" class="w-3 h-3 rounded-full bg-slate-200 transition-colors"></span>
                        <span id="txtUpper" class="text-slate-400">Al menos una mayúscula</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs" id="ruleNum">
                        <span id="dotNum" class="w-3 h-3 rounded-full bg-slate-200 transition-colors"></span>
                        <span id="txtNum" class="text-slate-400">Al menos un número</span>
                    </div>
                </div>
            </div>

            <!-- Confirm password -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-1">Confirmar contraseña</label>
                <div class="relative">
                    <input id="s3Confirm" type="password" placeholder="Repite tu nueva contraseña"
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 transition pr-10"
                        oninput="validateS3Passwords()">
                    <button type="button" onclick="toggleEye('s3Confirm','eye3b')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                        <svg id="eye3b" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                    <span id="matchIcon" class="hidden absolute right-10 top-1/2 -translate-y-1/2 text-green-500 font-bold text-lg">✓</span>
                </div>
                <p id="errS3Confirm" class="text-red-500 text-xs mt-1 hidden">Las contraseñas no coinciden.</p>
            </div>

            <button id="btnS3" onclick="submitStep3()"
                class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold text-sm transition-all flex items-center justify-center gap-2">
                <span id="btnS3Text">Restablecer contraseña</span>
                <svg id="spinS3" class="hidden animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>
            </button>
        </div>

        <!-- ── SUCCESS ── -->
        <div id="stepSuccess" class="step-panel step-hidden text-center">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-5">
                <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h2 class="text-xl font-extrabold text-slate-900 mb-2">¡Contraseña actualizada!</h2>
            <p class="text-slate-500 text-sm mb-7">Tu contraseña fue restablecida exitosamente. Ya puedes iniciar sesión.</p>
            <a href="/auth" class="block w-full py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold text-sm transition text-center">
                Iniciar sesión →
            </a>
        </div>

    </div>

<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
let savedEmail = '';
let savedCode  = '';
let currentStep = 1;

// ── Step navigation ──────────────────────────────────────
function gotoStep(n) {
    const panels = { 1: 'step1', 2: 'step2', 3: 'step3', 0: 'stepSuccess' };
    const titles  = { 1: 'Recupera tu contraseña', 2: 'Verifica tu código', 3: 'Crea nueva contraseña', 0: '¡Listo!' };
    const bars    = ['bar1','bar2','bar3'];
    const lbls    = ['lbl1','lbl2','lbl3'];

    Object.values(panels).forEach(id => {
        const el = document.getElementById(id);
        el.classList.remove('step-visible');
        el.classList.add('step-hidden');
    });

    const target = document.getElementById(panels[n] ?? 'stepSuccess');
    target.classList.remove('step-hidden');
    target.classList.add('step-visible');

    document.getElementById('stepTitle').textContent = titles[n] ?? titles[0];
    currentStep = n;

    bars.forEach((b, i) => {
        const bar = document.getElementById(b);
        const lbl = document.getElementById(lbls[i]);
        if (i < n) {
            bar.classList.replace('bg-slate-200', 'bg-blue-600');
            lbl.classList.add('text-blue-600', 'font-semibold');
            lbl.classList.remove('text-slate-400');
        } else {
            bar.classList.replace('bg-blue-600', 'bg-slate-200');
            lbl.classList.remove('text-blue-600', 'font-semibold');
            lbl.classList.add('text-slate-400');
        }
    });
    // active label
    if (n >= 1 && n <= 3) {
        const lbl = document.getElementById(lbls[n-1]);
        lbl.classList.add('text-blue-600','font-semibold');
        lbl.classList.remove('text-slate-400');
    }
}

// ── Toast ────────────────────────────────────────────────
function showToast(msg, type = 'error') {
    const t    = document.getElementById('toast');
    const icon = document.getElementById('toastIcon');
    const txt  = document.getElementById('toastMsg');

    txt.textContent = msg;
    t.className = 'toast-base fixed top-5 right-5 z-50 flex items-center gap-3 px-5 py-3 rounded-2xl shadow-lg text-sm font-medium border max-w-xs ';

    if (type === 'error') {
        t.className += 'bg-red-50 border-red-200 text-red-700';
        icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>`;
        icon.className = 'w-5 h-5 text-red-500 shrink-0';
    } else {
        t.className += 'bg-green-50 border-green-200 text-green-700';
        icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>`;
        icon.className = 'w-5 h-5 text-green-500 shrink-0';
    }

    t.classList.remove('opacity-0','pointer-events-none','translate-y-2');
    t.classList.add('opacity-100','translate-y-0');
    setTimeout(() => {
        t.classList.add('opacity-0','translate-y-2');
        t.classList.remove('opacity-100','translate-y-0');
    }, 3500);
}

// ── Spinner helper ───────────────────────────────────────
function setLoading(step, on, label) {
    const btn  = document.getElementById('btnS' + step);
    const txt  = document.getElementById('btnS' + step + 'Text');
    const spin = document.getElementById('spinS' + step);
    btn.disabled = on;
    txt.textContent = on ? 'Cargando...' : label;
    spin.classList.toggle('hidden', !on);
}

// ── Validation helpers ───────────────────────────────────
function validateS1Email() {
    const val = document.getElementById('s1Email').value.trim();
    const ok  = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val) && !val.includes(' ') && val.endsWith('.com');
    document.getElementById('s1Email').classList.toggle('input-ok',  ok);
    document.getElementById('s1Email').classList.toggle('input-err', !ok && val.length > 0);
    document.getElementById('s1EmailOk').classList.toggle('hidden', !ok);
    document.getElementById('errS1Email').classList.toggle('hidden', ok || val.length === 0);
    return ok;
}

function validateS3Passwords() {
    const p = document.getElementById('s3Pass').value;
    const c = document.getElementById('s3Confirm').value;

    const rLen   = p.length >= 8;
    const rUpper = /[A-Z]/.test(p);
    const rNum   = /\d/.test(p);
    const rMatch = p === c && c.length > 0;

    setRule('dotLen',   'txtLen',   rLen,   'Mínimo 8 caracteres');
    setRule('dotUpper', 'txtUpper', rUpper, 'Al menos una mayúscula');
    setRule('dotNum',   'txtNum',   rNum,   'Al menos un número');

    const passOk = rLen && rUpper && rNum;
    document.getElementById('s3Pass').classList.toggle('input-ok',  passOk);
    document.getElementById('s3Pass').classList.toggle('input-err', !passOk && p.length > 0);

    document.getElementById('matchIcon').classList.toggle('hidden', !rMatch);
    document.getElementById('s3Confirm').classList.toggle('input-ok',  rMatch);
    document.getElementById('s3Confirm').classList.toggle('input-err', !rMatch && c.length > 0);
    document.getElementById('errS3Confirm').classList.toggle('hidden', rMatch || c.length === 0);

    return passOk && rMatch;
}

function setRule(dotId, txtId, ok, label) {
    const dot = document.getElementById(dotId);
    const txt = document.getElementById(txtId);
    dot.classList.toggle('bg-green-500', ok);
    dot.classList.toggle('bg-slate-200', !ok);
    txt.classList.toggle('text-green-600', ok);
    txt.classList.toggle('text-slate-400', !ok);
}

// ── Eye toggle ───────────────────────────────────────────
function toggleEye(inputId, iconId) {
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

// ── STEP 1: Send code ────────────────────────────────────
async function submitStep1() {
    if (!validateS1Email()) { document.getElementById('s1Email').focus(); return; }
    const email = document.getElementById('s1Email').value.trim();
    setLoading(1, true);
    try {
        const res  = await fetch('/password/send-code', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ email }),
        });
        const json = await res.json();
        if (!res.ok) { showToast(json.error || 'Error al enviar el código.'); setLoading(1, false, 'Enviar código →'); return; }
        savedEmail = email;
        document.getElementById('emailDisplay').textContent = email;
        showToast('¡Código enviado! Revisa tu correo.', 'success');
        gotoStep(2);
    } catch { showToast('Error de red. Intenta de nuevo.'); }
    setLoading(1, false, 'Enviar código →');
}

// ── STEP 2: Verify code ──────────────────────────────────
async function submitStep2() {
    const code = document.getElementById('s2Code').value;
    if (code.length !== 6) { document.getElementById('errS2Code').classList.remove('hidden'); return; }
    document.getElementById('errS2Code').classList.add('hidden');
    setLoading(2, true);
    try {
        const res  = await fetch('/password/verify-code', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ email: savedEmail, code }),
        });
        const json = await res.json();
        if (!res.ok) { showToast(json.error || 'Código incorrecto.'); setLoading(2, false, 'Verificar código →'); return; }
        savedCode = code;
        gotoStep(3);
    } catch { showToast('Error de red. Intenta de nuevo.'); }
    setLoading(2, false, 'Verificar código →');
}

// ── STEP 3: Reset password ───────────────────────────────
async function submitStep3() {
    if (!validateS3Passwords()) { showToast('Corrige los errores antes de continuar.'); return; }
    const password = document.getElementById('s3Pass').value;
    const confirm  = document.getElementById('s3Confirm').value;
    setLoading(3, true);
    try {
        const res  = await fetch('/password/reset', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ email: savedEmail, code: savedCode, password, password_confirmation: confirm }),
        });
        const json = await res.json();
        if (!res.ok) { showToast(json.error || 'Error al restablecer.'); setLoading(3, false, 'Restablecer contraseña'); return; }
        showToast('¡Contraseña actualizada!', 'success');
        setTimeout(() => gotoStep(0), 800);
    } catch { showToast('Error de red. Intenta de nuevo.'); }
    setLoading(3, false, 'Restablecer contraseña');
}

// Init
gotoStep(1);
</script>
</body>
</html>
