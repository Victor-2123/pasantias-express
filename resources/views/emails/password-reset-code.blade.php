<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Código de Verificación</title>
    <style>
        body { margin: 0; padding: 0; font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; background: #f1f5f9; }
        .wrapper { max-width: 560px; margin: 40px auto; background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #2563eb, #1d4ed8); padding: 40px 32px; text-align: center; }
        .logo-box { width: 56px; height: 56px; background: rgba(255,255,255,0.2); border-radius: 14px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 16px; }
        .brand { font-size: 24px; font-weight: 800; color: white; margin: 0; }
        .brand span { color: #bfdbfe; }
        .body { padding: 40px 32px; }
        .greeting { font-size: 16px; color: #475569; margin-bottom: 8px; }
        .body h2 { font-size: 22px; font-weight: 700; color: #0f172a; margin: 0 0 16px 0; }
        .body p { font-size: 14px; color: #64748b; line-height: 1.6; margin: 0 0 28px 0; }
        .code-box { background: #f8fafc; border: 2px solid #e2e8f0; border-radius: 16px; padding: 28px; text-align: center; margin-bottom: 28px; }
        .code { font-size: 42px; font-weight: 800; letter-spacing: 12px; color: #2563eb; font-family: 'Courier New', monospace; }
        .expiry { font-size: 13px; color: #94a3b8; margin-top: 10px; }
        .warning { background: #fef3c7; border-left: 4px solid #f59e0b; border-radius: 8px; padding: 12px 16px; font-size: 13px; color: #92400e; margin-bottom: 28px; }
        .footer { border-top: 1px solid #f1f5f9; padding: 24px 32px; text-align: center; }
        .footer p { font-size: 12px; color: #94a3b8; margin: 0; }
        .footer a { color: #2563eb; text-decoration: none; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <div class="logo-box">
                <svg width="28" height="28" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422A12 12 0 0112 21.5a12 12 0 01-6.16-10.922L12 14z"/>
                </svg>
            </div>
            <p class="brand">Pasantías<span>Express</span></p>
        </div>
        <div class="body">
            <p class="greeting">Hola, <strong>{{ $userName }}</strong></p>
            <h2>Tu código de verificación</h2>
            <p>Recibimos una solicitud para restablecer la contraseña de tu cuenta. Usa el siguiente código de 6 dígitos para continuar:</p>

            <div class="code-box">
                <div class="code">{{ $code }}</div>
                <p class="expiry">⏱ Válido por 15 minutos</p>
            </div>

            <div class="warning">
                <strong>⚠️ Importante:</strong> Si no solicitaste este código, ignora este correo. Tu contraseña no cambiará.
            </div>

            <p>Si tienes problemas, visita <a href="{{ config('app.url') }}" style="color:#2563eb;">pasantías-express</a> o responde a este correo.</p>
        </div>
        <div class="footer">
            <p>© {{ date('Y') }} Pasantías Express · <a href="#">Términos</a> · <a href="#">Privacidad</a></p>
            <p style="margin-top:6px;">Este es un correo automático, por favor no respondas directamente.</p>
        </div>
    </div>
</body>
</html>
