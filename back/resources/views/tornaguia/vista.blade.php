<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vista Previa Tornaguía</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Source+Sans+3:wght@400;600;700&display=swap');

        :root {
            --rojo: #D52B1E;
            --amarillo: #F4E400;
            --verde: #007A3D;
            --texto: #1A1A1A;
            --verde-oscuro: #1a472a;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Source Sans 3', Arial, sans-serif;
            font-size: 13px;
            color: var(--texto);
            background: #e0e0e0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }

        .paper-container {
            background: #fff;
            width: 100%;
            max-width: 850px;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            border-radius: 4px;
        }

        /* ── Cabecera ── */
        .header-wrapper {
            border: 2px solid var(--verde-oscuro);
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 15px;
        }

        .franja { display: flex; height: 8px; }
        .franja div { flex: 1; }
        .bg-rojo    { background: #C0392B; }
        .bg-amarillo{ background: #D4AC0D; }
        .bg-verde   { background: #1a5c35; }

        table.header-tbl {
            width: 100%;
            border-collapse: collapse;
            background: #f8f8f4;
        }
        table.header-tbl td {
            padding: 15px;
            vertical-align: middle;
            border: none !important;
        }
        .header-logo-cell { width: 110px; text-align: center; }
        .header-logo-cell img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
            border-radius: 50%;
            border: 2px solid var(--verde-oscuro);
        }
        .header-center-cell {
            text-align: center;
            border-left: 1px solid #ccc !important;
            border-right: 1px solid #ccc !important;
        }
        .titulo-doc {
            font-family: 'Merriweather', serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--verde-oscuro);
            text-transform: uppercase;
            line-height: 1.2;
        }
        .subtitulo-doc {
            font-size: 11px;
            color: #555;
            margin-top: 5px;
        }
        .numero-tg {
            display: inline-block;
            margin-top: 10px;
            background: #C0392B;
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            padding: 4px 20px;
            border-radius: 3px;
        }

        /* ── Tablas de Datos ── */
        table.datos {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table.datos th, table.datos td {
            border: 1px solid #ccc !important;
            padding: 8px 10px;
            vertical-align: top;
        }
        .section-header {
            background: var(--verde-oscuro);
            color: #fff;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 6px 10px !important;
        }
        table.datos tr:nth-child(even) td { background: #f9fdfa; }
        table.datos strong { color: var(--verde-oscuro); }

        .mineral-row td {
            background: #fff8e0 !important;
            border-top: 2px solid #D4AC0D !important;
            border-bottom: 2px solid #D4AC0D !important;
        }

        /* ── Firmas ── */
        .firmas-box {
            margin-top: 20px;
            border: 2px solid var(--verde-oscuro);
            border-radius: 4px;
        }
        .firmas-header {
            background: var(--verde-oscuro);
            color: #fff;
            padding: 5px 10px;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
        }
        table.firmas { width: 100%; border-collapse: collapse; }
        table.firmas td {
            padding: 10px;
            border: none !important;
            border-bottom: 1px solid #eee !important;
            vertical-align: top;
        }
        .linea-firma {
            border-bottom: 1px dashed #999;
            display: block;
            margin-top: 15px;
            height: 5px;
        }

        /* ── QR ── */
        .qr-wrap {
            text-align: center;
            border: 1px solid var(--verde-oscuro);
            padding: 5px;
            background: white;
            display: inline-block;
            float: right;
        }
        .qr-wrap img { width: 100px; }
        .qr-label { font-size: 9px; font-weight: bold; color: var(--verde-oscuro); }

        .clearfix::after { content: ""; clear: both; display: table; }
    </style>
</head>
<body>

<div class="paper-container">
    {{-- Cabecera --}}
    <div class="header-wrapper">
        <div class="franja">
            <div class="bg-rojo"></div>
            <div class="bg-amarillo"></div>
            <div class="bg-verde"></div>
        </div>
        <table class="header-tbl">
            <tr>
                {{-- ✅ LOGO 1: usa asset() para vista web --}}
                <td class="header-logo-cell">
                    <img src="{{ asset('logo.png') }}" alt="Logo Cooperativa">
                </td>
                <td class="header-center-cell">
                    <div class="titulo-doc">Torna-Guía para Transporte de Minerales</div>
                    <div class="subtitulo-doc">Personería Jurídica 104/08 &nbsp;·&nbsp; Testimonio N° 457/2026</div>
                    <div class="numero-tg"> {{ $tg->numero ?? '---' }}</div>
                </td>
                {{-- ✅ LOGO 2: usa asset() para vista web --}}
                <td class="header-logo-cell">
                    <img src="{{ asset('logo2.jpg') }}" alt="Logo Institución">
                </td>
            </tr>
        </table>
    </div>

    {{-- Información General --}}
    <table class="datos">
        <tr><td colspan="4" class="section-header">Información General</td></tr>
        <tr>
            <td><strong>Fecha:</strong> {{ $tg->fecha ?? '---' }}</td>
            <td><strong>Departamento:</strong> {{ $tg->departamento ?? '---' }}</td>
            <td><strong>Centro minero:</strong> {{ $tg->centroMinero ?? '---' }}</td>
            <td><strong>Yacimiento:</strong> {{ $tg->yacimiento ?? '---' }}</td>
        </tr>
        <tr>
            <td><strong>Tranca de Salida:</strong> {{ $tg->trancaSalida ?? '---' }}</td>
            <td colspan="3"><strong>Cuadrilla:</strong> {{ $tg->cuadrilla ?? '---' }}</td>
        </tr>

        <tr><td colspan="4" class="section-header">Transporte</td></tr>
        <tr>
            <td><strong>Medio de transporte:</strong> {{ $tg->transporte->tipo ?? '---' }}</td>
            <td><strong>Marca:</strong> {{ $tg->transporte->marca ?? '---' }}</td>
            <td><strong>Color:</strong> {{ $tg->transporte->color ?? '---' }}</td>
            <td><strong>Placa:</strong> {{ $tg->transporte->placa ?? '---' }}</td>
        </tr>
        <tr>
            <td><strong>Chofer:</strong> {{ $tg->driver->name ?? '---' }}</td>
            <td><strong>C.I.:</strong> {{ $tg->driver->contacto ?? '---' }}</td>
            <td colspan="2"><strong>Licencia:</strong> {{ $tg->driver->licencia ?? '---' }}</td>
        </tr>

        <tr><td colspan="4" class="section-header">Empresa y Destino</td></tr>
        <tr>
            <td><strong>Cooperativa:</strong> {{ $tg->empresa->nombre ?? '---' }}</td>
            <td><strong>NIT:</strong> {{ $tg->nit ?? '---' }}</td>
            <td><strong>Comprador:</strong> {{ $tg->comprador ?? '---' }}</td>
            <td><strong>Destino:</strong> {{ $tg->destino ?? '---' }}</td>
        </tr>

        <tr><td colspan="4" class="section-header">Mineral</td></tr>
        <tr class="mineral-row">
            <td><strong>Tipo Material:</strong> {{ $tg->tipoMaterial ?? '---' }}</td>
            <td><strong>Peso (kg):</strong> {{ $tg->broza ?? '---' }}</td>
            <td colspan="2"><strong>Sacos:</strong> {{ $tg->sacos ?? '---' }}</td>
        </tr>
        <tr class="mineral-row">
            <td><strong>Mineral:</strong> {{ $tg->minerales ?? '---' }}</td>
            <td colspan="3"><strong>N° de Lote:</strong> {{ $tg->lote ?? '---' }}</td>
        </tr>
    </table>

    {{-- Firmas --}}
    <div class="firmas-box">
        <div class="firmas-header">Firmas y Controles</div>
        <table class="firmas">
            <tr>
                <td width="50%"><strong>Responsable:</strong><div class="linea-firma"></div></td>
                <td><strong>Encargado de emitir:</strong><div class="linea-firma"></div></td>
            </tr>
            <tr>
                <td><strong>Recepción Empresa:</strong><div class="linea-firma"></div></td>
                <td><strong>Fecha Recepción:</strong><div class="linea-firma"></div></td>
            </tr>
            <tr>
                <td colspan="2" class="clearfix">
                    <div style="float: left; width: 70%;">
                        <strong>Sello de la Cooperativa:</strong>
                        <div class="linea-firma" style="width: 80%; margin-top: 30px;"></div>
                    </div>
                    <div class="qr-wrap">
                        <img src="{{ $qr ?? 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=Prueba' }}" alt="QR">
                        <div class="qr-label">VALIDACIÓN DIGITAL</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- Franja Final --}}
    <div class="franja" style="margin-top: 15px; border-radius: 4px; overflow: hidden;">
        <div class="bg-rojo"></div>
        <div class="bg-amarillo"></div>
        <div class="bg-verde"></div>
    </div>
</div>

</body>
</html>
