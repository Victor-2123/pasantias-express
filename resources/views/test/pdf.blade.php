<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Vocacional</title>
    <style>
        @page {
            margin: 40px 50px;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #334155;
            line-height: 1.5;
            font-size: 14px;
        }
        .header {
            width: 100%;
            border-bottom: 2px solid #1e3a8a; /* Blue-900 */
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        .header-left {
            float: left;
            width: 50%;
        }
        .header-right {
            float: right;
            width: 50%;
            text-align: right;
            color: #64748b;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding-top: 5px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #0f172a;
        }
        .logo span {
            color: #2563eb;
        }
        .clear {
            clear: both;
        }
        
        .student-box {
            background-color: #f8fafc;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .student-name {
            font-size: 20px;
            font-weight: bold;
            color: #1e3a8a;
            margin-top: 0;
            margin-bottom: 15px;
        }
        .student-table {
            width: 100%;
            border-collapse: collapse;
        }
        .student-table td {
            padding: 5px 0;
            vertical-align: top;
        }
        .student-table td.label {
            font-weight: bold;
            color: #475569;
            width: 150px;
        }
        .student-table td.value {
            color: #334155;
        }
        .pill {
            background-color: #1e3a8a;
            color: white;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }

        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 10px;
            border-left: 4px solid #2563eb;
            padding-left: 10px;
        }
        .section-desc {
            color: #475569;
            margin-bottom: 20px;
        }

        /* Progress bars */
        .bar-container {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
        }
        .bar-header {
            width: 100%;
            margin-bottom: 5px;
        }
        .bar-title {
            float: left;
            font-weight: bold;
            color: #1e293b;
        }
        .bar-percent {
            float: right;
            color: #475569;
        }
        .bar-bg {
            width: 100%;
            background-color: #e2e8f0;
            border-radius: 4px;
            height: 10px;
            margin-top: 5px;
        }
        .bar-fill {
            background-color: #1e3a8a;
            height: 10px;
            border-radius: 4px;
        }

        /* Companies */
        .company-list {
            margin-top: 10px;
            padding-left: 20px;
            color: #334155;
        }
        .company-list li {
            margin-bottom: 5px;
        }
        .company-list li strong {
            color: #1e3a8a;
        }

        .conclusion {
            margin-top: 30px;
            padding: 20px;
            background-color: #f0fdf4;
            border-left: 4px solid #16a34a;
            border-radius: 4px;
            color: #166534;
        }

        /* Footer */
        .footer {
            position: fixed;
            bottom: -20px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
        }
        .quote {
            font-style: italic;
            color: #64748b;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <div class="header-left">
            <div class="logo">Pasantías<span>Express</span></div>
        </div>
        <div class="header-right">
            Reporte de Evolución<br>Vocacional
        </div>
        <div class="clear"></div>
    </div>

    <!-- Student Info -->
    <div class="student-box">
        <h2 class="student-name">{{ $user->name }}</h2>
        <table class="student-table">
            <tr>
                <td class="label">Institución:</td>
                <td class="value">Universidad Autónoma de Tamaulipas (UAT)</td>
            </tr>
            <tr>
                <td class="label">Email:</td>
                <td class="value">{{ $user->email }}</td>
            </tr>
            <tr>
                <td class="label">Fecha de Emisión:</td>
                <td class="value">{{ now()->locale('es')->translatedFormat('d \d\e F, Y') }}</td>
            </tr>
            <tr>
                <td class="label">Perfil Actual:</td>
                <td class="value"><span class="pill">{{ $winner }}</span></td>
            </tr>
        </table>
    </div>

    <!-- Scores Breakdown -->
    <div class="section-title">Análisis de Competencias</div>
    <div class="section-desc">A continuación se presenta el desglose de afinidad vocacional detectado en su última evaluación:</div>

    @foreach($scores as $area => $score)
    <div class="bar-container">
        <div class="bar-header">
            <div class="bar-title">{{ $area }}</div>
            <div class="bar-percent">{{ $score }} pts</div>
            <div class="clear"></div>
        </div>
        <div class="bar-bg">
            <div class="bar-fill" style="width: {{ min(100, ($score / max(1, max($scores))) * 100) }}%;"></div>
        </div>
    </div>
    @endforeach

    <!-- Conclusión -->
    <div style="page-break-inside: avoid;">
        <div class="section-title" style="margin-top: 30px;">Conclusión Profesional</div>
        <p style="margin-bottom: 20px;">
            Basado en los resultados obtenidos, usted demuestra una fuerte inclinación hacia el área de <strong>{{ $winner }}</strong>. 
            Este perfil se alinea con las demandas de las empresas afiliadas a nuestra plataforma.
        </p>

        @if(count($empresas) > 0)
        <div style="margin-top: 20px;">
            <strong style="color: #1e3a8a;">Empresas Recomendadas en la Zona Conurbada (Tampico-Madero-Altamira):</strong>
            <ul class="company-list">
                @foreach($empresas as $empresa)
                <li><strong>{{ $empresa['nombre'] }}</strong> - {{ $empresa['desc'] }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="quote">"Trazando el camino hacia tu éxito profesional."</div>
        &copy; {{ date('Y') }} Pasantías Express - Universidad Autónoma de Tamaulipas | Reporte generado automáticamente
    </div>

</body>
</html>
