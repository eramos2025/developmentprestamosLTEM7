
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante de Pago - Cuota #{{ $pago->nro_cuota }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
            padding: 20px;
            background: #f5f5f5;
        }

        .comprobante {
            max-width: 800px;
            margin: 0 auto;
            border: 2px solid #333;
            padding: 30px;
            background: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .header h2 {
            font-size: 18px;
            color: #e74c3c;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 11px;
            color: #7f8c8d;
        }

        .info-section {
            margin-bottom: 25px;
        }

        .info-section h3 {
            background: #34495e;
            color: white;
            padding: 8px 15px;
            font-size: 14px;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .info-row {
            display: flex;
            margin-bottom: 10px;
            padding: 8px;
            background: #f8f9fa;
        }

        .info-row:nth-child(even) {
            background: #e9ecef;
        }

        .info-label {
            font-weight: bold;
            width: 200px;
            color: #2c3e50;
        }

        .info-value {
            flex: 1;
            color: #34495e;
        }

        .monto-destacado {
            background: #27ae60;
            color: white;
            padding: 20px;
            text-align: center;
            margin: 30px 0;
            border-radius: 5px;
        }

        .monto-destacado h3 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .monto-destacado .monto {
            font-size: 36px;
            font-weight: bold;
        }

        .tabla-detalle {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .tabla-detalle th {
            background: #34495e;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 11px;
        }

        .tabla-detalle td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .tabla-detalle tr:hover {
            background: #f8f9fa;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .firma-section {
            margin-top: 80px;
            display: flex;
            justify-content: space-between;
        }

        .firma-box {
            width: 45%;
            text-align: center;
        }

        .firma-linea {
            border-top: 2px solid #333;
            margin-top: 60px;
            margin-bottom: 10px;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #333;
            font-size: 10px;
            color: #7f8c8d;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
        }

        .badge-success {
            background: #27ae60;
            color: white;
        }

        .badge-warning {
            background: #f39c12;
            color: white;
        }

        .badge-info {
            background: #3498db;
            color: white;
        }

        @media print {
            body {
                padding: 0;
                background: white;
            }
            
            .no-print {
                display: none;
            }
            
            .comprobante {
                border: none;
                max-width: 100%;
                box-shadow: none;
            }
        }

        /* Watermark */
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 120px;
            color: rgba(0, 0, 0, 0.05);
            z-index: -1;
            font-weight: bold;
        }
    </style>
</head>
<body>
    {{-- Marca de agua --}}
    <div class="watermark">PAGADO</div>

    <div class="comprobante">
        {{-- Header --}}
        <div class="header">
            <h1>🏦 SisGaranticlub</h1>
            <h2>COMPROBANTE DE PAGO</h2>
            <p>Fecha de Emisión: {{ now()->format('d/m/Y H:i:s') }}</p>
            <p>Comprobante N°: {{ str_pad($pago->id, 8, '0', STR_PAD_LEFT) }}</p>
        </div>

        {{-- Información del Cliente --}}
        <div class="info-section">
            <h3>📋 Información del Cliente</h3>
            <div class="info-row">
                <div class="info-label">Cliente:</div>
                <div class="info-value">
                    <strong>
                        {{ $pago->prestamo->cliente->nombre }} 
                        {{ $pago->prestamo->cliente->apellido }}
                    </strong>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Documento:</div>
                <div class="info-value">
                    {{ $pago->prestamo->cliente->tipo_documento }}: 
                    {{ $pago->prestamo->cliente->nro_documento }}
                </div>
            </div>
            @if($pago->prestamo->cliente->telefono)
            <div class="info-row">
                <div class="info-label">Teléfono:</div>
                <div class="info-value">{{ $pago->prestamo->cliente->telefono }}</div>
            </div>
            @endif
            @if($pago->prestamo->cliente->direccion)
            <div class="info-row">
                <div class="info-label">Dirección:</div>
                <div class="info-value">{{ $pago->prestamo->cliente->direccion }}</div>
            </div>
            @endif
        </div>

        {{-- Información del Préstamo --}}
        <div class="info-section">
            <h3>💰 Información del Préstamo</h3>
            <div class="info-row">
                <div class="info-label">Número de Préstamo:</div>
                <div class="info-value"><strong>#{{ $pago->prestamo->id }}</strong></div>
            </div>
            <div class="info-row">
                <div class="info-label">Monto del Préstamo:</div>
                <div class="info-value">S/ {{ number_format($pago->prestamo->monto_prestamo, 2) }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Total de Cuotas:</div>
                <div class="info-value">{{ $pago->prestamo->nro_total_cuotas }} cuotas</div>
            </div>
            <div class="info-row">
                <div class="info-label">Frecuencia de Pago:</div>
                <div class="info-value">{{ ucfirst($pago->prestamo->frecuencia_pago) }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Inversionista:</div>
                <div class="info-value">
                    {{ $pago->prestamo->inversionista->nombre }} 
                    {{ $pago->prestamo->inversionista->apellido }}
                </div>
            </div>
        </div>

        {{-- Detalle del Pago --}}
        <div class="info-section">
            <h3>🧾 Detalle del Pago</h3>
            
            <table class="tabla-detalle">
                <thead>
                    <tr>
                        <th>Concepto</th>
                        <th class="text-right">Monto</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Cuota N°</strong></td>
                        <td class="text-right"><strong>{{ $pago->nro_cuota }}</strong></td>
                    </tr>
                    <tr>
                        <td>Fecha Programada</td>
                        <td class="text-right">{{ $pago->fecha_programada ? $pago->fecha_programada->format('d/m/Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <td>Fecha de Pago</td>
                        <td class="text-right"><strong>{{ $pago->fecha_pagada ? $pago->fecha_pagada->format('d/m/Y') : '-' }}</strong></td>
                    </tr>
                    <tr>
                        <td>Monto Programado</td>
                        <td class="text-right">S/ {{ number_format($pago->monto_programado, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Interés</td>
                        <td class="text-right">S/ {{ number_format($pago->interes, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Amortización Capital</td>
                        <td class="text-right">S/ {{ number_format($pago->amortizacion, 2) }}</td>
                    </tr>
                    @if($pago->dias_atraso > 0)
                    <tr style="background: #fee;">
                        <td>Mora ({{ $pago->dias_atraso }} días)</td>
                        <td class="text-right" style="color: #c0392b;">
                            <strong>S/ {{ number_format($pago->total_mora, 2) }}</strong>
                        </td>
                    </tr>
                    @endif
                    <tr style="background: #d5f4e6;">
                        <td><strong>TOTAL PAGADO</strong></td>
                        <td class="text-right">
                            <strong style="font-size: 16px; color: #27ae60;">
                                S/ {{ number_format($pago->monto_pagado ?? 0, 2) }}
                            </strong>
                        </td>
                    </tr>
                    @if($pago->monto_pendiente > 0)
                    <tr style="background: #ffeaa7;">
                        <td><strong>SALDO PENDIENTE</strong></td>
                        <td class="text-right">
                            <strong style="color: #d63031;">
                                S/ {{ number_format($pago->monto_pendiente, 2) }}
                            </strong>
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        {{-- Monto Destacado --}}
        <div class="monto-destacado">
            <h3>MONTO TOTAL PAGADO</h3>
            <div class="monto">S/ {{ number_format($pago->monto_pagado ?? 0, 2) }}</div>
            <p style="margin-top: 10px;">
                Método de Pago: <strong>{{ ucfirst($pago->metodo_pago ?? 'N/A') }}</strong>
            </p>
            @if($pago->nro_comprobante)
                <p>Comprobante/Referencia: <strong>{{ $pago->nro_comprobante }}</strong></p>
            @endif
        </div>

        {{-- Estado y Observaciones --}}
        <div class="info-section">
            <div class="info-row">
                <div class="info-label">Estado:</div>
                <div class="info-value">
                    <span class="badge badge-{{ $pago->estado_badge }}">
                        {{ $pago->estado_formateado }}
                    </span>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Tipo de Pago:</div>
                <div class="info-value">{{ ucfirst($pago->tipo_pago ?? 'N/A') }}</div>
            </div>
            @if($pago->observaciones)
            <div class="info-row">
                <div class="info-label">Observaciones:</div>
                <div class="info-value">{{ $pago->observaciones }}</div>
            </div>
            @endif
            <div class="info-row">
                <div class="info-label">Registrado por:</div>
                <div class="info-value">{{ $pago->usuarioModifico->name ?? 'Sistema' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Saldo Capital Restante:</div>
                <div class="info-value"><strong>S/ {{ number_format($pago->saldo_capital_pendiente, 2) }}</strong></div>
            </div>
        </div>

        {{-- Firmas --}}
        <div class="firma-section">
            <div class="firma-box">
                <div class="firma-linea"></div>
                <p><strong>Firma del Cliente</strong></p>
                <p>{{ $pago->prestamo->cliente->nombre }} {{ $pago->prestamo->cliente->apellido }}</p>
                <p>{{ $pago->prestamo->cliente->tipo_documento }}: {{ $pago->prestamo->cliente->nro_documento }}</p>
            </div>
            <div class="firma-box">
                <div class="firma-linea"></div>
                <p><strong>Firma del Cobrador</strong></p>
                <p>{{ $pago->usuarioModifico->name ?? 'Sistema' }}</p>
            </div>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <p><strong>Sistema de Gestión de Préstamos - SisGaranticlub</strong></p>
            <p>Este comprobante es válido como constancia de pago</p>
            <p>Fecha y Hora de Impresión: {{ now()->format('d/m/Y H:i:s') }}</p>
            <p style="margin-top: 10px;">
                <small>Comprobante generado electrónicamente - No requiere firma ni sello para su validez</small>
            </p>
        </div>

        {{-- Botones para imprimir (no se imprimen) --}}
        <div class="no-print" style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 2px dashed #ccc;">
            <button onclick="window.print()" style="padding: 12px 30px; font-size: 16px; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; margin: 0 5px;">
                🖨️ Imprimir Comprobante
            </button>
            <button onclick="window.close()" style="padding: 12px 30px; font-size: 16px; background: #95a5a6; color: white; border: none; border-radius: 5px; cursor: pointer; margin: 0 5px;">
                ❌ Cerrar
            </button>
            <button onclick="window.location.href='{{ route('admin.pagos.show', $pago->id) }}'" style="padding: 12px 30px; font-size: 16px; background: #27ae60; color: white; border: none; border-radius: 5px; cursor: pointer; margin: 0 5px;">
                👁️ Ver Detalle
            </button>
        </div>
    </div>

    <script>
        // Auto-print option (comentado por defecto)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
