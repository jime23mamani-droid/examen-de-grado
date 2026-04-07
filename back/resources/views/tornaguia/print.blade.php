<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        /* Intentamos cargar fuentes, pero ponemos backups estándar para el PDF */
        @import url('https://fonts.googleapis.com/css2?family=Merriweather:wght@700&family=Source+Sans+3:wght@400;600;700&display=swap');

        * { box-sizing: border-box; margin: 2; padding: 2; }

        body {
            font-family: 'Source Sans 3', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #1A1A1A;
            background: #fff;
            padding: 10px;
        }

        /* ── Cabecera tipo documento oficial ── */
        .header-wrapper {
            border: 2px solid #1a472a;
            border-radius: 4px;
            margin-bottom: 10px;
        }

        /* Franja tricolor usando tabla para compatibilidad PDF */
        .tabla-franja {
            width: 100%;
            border-collapse: collapse;
            height: 6px;
        }
        .bg-rojo { background: #C0392B; width: 33.3%; }
        .bg-amarillo { background: #D4AC0D; width: 33.3%; }
        .bg-verde { background: #1a5c35; width: 33.3%; }

        table.header-tbl {
            width: 100%;
            border-collapse: collapse;
            background: #f8f8f4;
        }
        table.header-tbl td {
            padding: 10px;
            vertical-align: middle;
            border: none;
        }
        .header-logo-cell { width: 90px; text-align: center; }
        .header-logo-cell img { width: 85px; display: block; margin: 0 auto; }
        
        .header-center-cell {
            text-align: center;
            border-left: 1px solid #ccc !important;
            border-right: 1px solid #ccc !important;
        }
        .titulo-doc {
            font-family: 'Merriweather', serif;
            font-size: 20px;
            font-weight: 700;
            color: #1a472a;
            text-transform: uppercase;
        }
        .subtitulo-doc {
            font-size: 12px;
            color: #555;
            margin-top: 2px;
        }
        .numero-tg {
            display: inline-block;
            margin-top: 5px;
            background: #C0392B;
            color: #fff;
            font-weight: 700;
            font-size: 16px;
            padding: 3px 15px;
            border-radius: 3px;
        }

        /* ── Tabla principal de datos ── */
        table.datos {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0px;
        }
        table.datos td {
            border: 1px solid #ccc;
            padding: 8px 10px;
            vertical-align: top;
        }
        .section-header {
            background: #1a472a;
            color: #fff;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            padding: 4px 8px;
        }
        /* Filas alternadas para lectura fácil */
        .fila-par { background: #f9fdfa; }
        table.datos strong { color: #1a472a; }

        .mineral-row td {
            background: #fff8e0 !important;
            border-top: 2px solid #D4AC0D;
            border-bottom: 2px solid #D4AC0D;
        }

        /* ── Sección de firmas ── */
        .firmas-box {
            margin-top: 10px;
            border: 1.5px solid #1a472a;
            border-radius: 4px;
        }
        .firmas-header {
            background: #1a472a;
            color: #fff;
            padding: 4px 10px;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
        }
        table.firmas { width: 100%; border-collapse: collapse; }
        table.firmas td {
            padding: 8px;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }
        .linea-firma {
            border-bottom: 1px dashed #999;
            display: block;
            margin-top: 12px;
            height: 2px;
            width: 90%;
        }

        /* ── QR ── */
        .qr-wrap {
            text-align: center;
            border: 1px solid #1a472a;
            padding: 4px;
            background: white;
            display: inline-block;
        }
        .qr-wrap img { width: 90px; height: 90px; }
        .qr-label { font-size: 8px; font-weight: bold; color: #1a472a; margin-top: 2px; }

    </style>
</head>
<body>

<div class="header-wrapper">
    {{-- Franja superior --}}
    <table class="tabla-franja">
        <tr>
            <td class="bg-rojo"></td>
            <td class="bg-amarillo"></td>
            <td class="bg-verde"></td>
        </tr>
    </table>

    <table class="header-tbl">
        <tr>
            <td class="header-logo-cell"><img src="{{ $logo1 }}" alt="Logo"></td>
            <td class="header-center-cell">
                <div class="titulo-doc">Torna-Guía para Transporte de Minerales</div>
                <div class="subtitulo-doc">Personería Jurídica 104/08 &nbsp;·&nbsp; Testimonio N° 457/2026</div>
                <div class="numero-tg">{{ $tg->numero }}</div>
            </td>
            <td class="header-logo-cell"><img src="{{ $logo2 }}" alt="Logo"></td>
        </tr>
    </table>
</div>

<table class="datos">
    <tr><td colspan="4" class="section-header">Información General</td></tr>
    <tr>
        <td><strong>Fecha:</strong> {{ $tg->fecha }}</td>
        <td><strong>Departamento:</strong> {{ $tg->departamento }}</td>
        <td><strong>Centro minero:</strong> {{ $tg->centroMinero }}</td>
        <td><strong>Yacimiento:</strong> {{ $tg->yacimiento }}</td>
    </tr>
    <tr class="fila-par">
        <td><strong>Tranca de Salida:</strong> {{ $tg->trancaSalida }}</td>
        <td colspan="3"><strong>Cuadrilla:</strong> {{ $tg->cuadrilla }}</td>
    </tr>

    <tr><td colspan="4" class="section-header">Transporte</td></tr>
    <tr>
        <td><strong>Medio:</strong> {{ $tg->transporte->tipo ?? '' }}</td>
        <td><strong>Marca:</strong> {{ $tg->transporte->marca ?? '' }}</td>
        <td><strong>Color:</strong> {{ $tg->transporte->color ?? '' }}</td>
        <td><strong>Placa:</strong> {{ $tg->transporte->placa ?? '' }}</td>
    </tr>
    <tr class="fila-par">
        <td><strong>Chofer:</strong> {{ $tg->driver->name ?? '' }}</td>
        <td><strong>C.I.:</strong> {{ $tg->driver->contacto ?? '' }}</td>
        <td colspan="2"><strong>Licencia:</strong> {{ $tg->driver->licencia ?? '' }}</td>
    </tr>

    <tr><td colspan="4" class="section-header">Empresa y Destino</td></tr>
    <tr>
        <td><strong>Cooperativa:</strong> {{ $tg->empresa->nombre ?? '' }}</td>
        <td><strong>NIT:</strong> {{ $tg->nit ?? '' }}</td>
        <td><strong>Comprador:</strong> {{ $tg->comprador ?? '' }}</td>
        <td><strong>Destino:</strong> {{ $tg->destino ?? '' }}</td>
    </tr>

    <tr><td colspan="4" class="section-header">Mineral</td></tr>
    <tr class="mineral-row">
        <td><strong>Tipo Material:</strong> {{ $tg->tipoMaterial }}</td>
        <td><strong>Peso (kg):</strong> {{ $tg->broza }}</td>
        <td colspan="2"><strong>Sacos:</strong> {{ $tg->sacos }}</td>
    </tr>
    <tr class="mineral-row">
        <td><strong>Mineral:</strong> {{ $tg->minerales }}</td>
        <td colspan="3"><strong>N° de Lote:</strong> {{ $tg->lote }}</td>
    </tr>
</table>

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
            <td colspan="2">
                <table style="width: 100%; border: none;">
                    <tr>
                        <td style="width: 70%; border: none;">
                            <strong>Sello de la Cooperativa:</strong>
                            <div class="linea-firma" style="width: 80%; margin-top: 25px;"></div>
                        </td>
                        <td style="text-align: right; border: none;">
                            <div class="qr-wrap">
                                <img src="{{ $qr }}" alt="QR">
                                <div class="qr-label">VALIDACIÓN</div>
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</div>

{{-- Franja Final --}}
<table class="tabla-franja" style="margin-top: 10px;">
    <tr>
        <td class="bg-rojo" style="border-radius: 0 0 0 4px;"></td>
        <td class="bg-amarillo"></td>
        <td class="bg-verde" style="border-radius: 0 0 4px 0;"></td>
    </tr>
</table>

</body>
</html>