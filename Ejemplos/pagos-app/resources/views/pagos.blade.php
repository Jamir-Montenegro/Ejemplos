<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayCore Simulator</title>
    <!-- Fuente moderna tipo consola y dashboard -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    
    <style>
       
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6; /* Fondo gris azulado de la referencia */
            color: #111827;
            display: flex;
            height: 100vh;
        }

        
        .sidebar {
            width: 240px;
            background: #fff;
            border-right: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
            padding: 20px;
        }
        .logo { font-weight: 800; font-size: 1.2rem; margin-bottom: 30px; color: #111827; }
        .menu-item {
            padding: 12px;
            margin-bottom: 5px;
            border-radius: 8px;
            color: #6b7280;
            cursor: pointer;
            transition: 0.2s;
            font-size: 0.9rem;
        }
        .menu-item:hover, .menu-item.active {
            background-color: #eff6ff;
            color: #2563eb;
            font-weight: 600;
        }

        
        .main-content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        .header { margin-bottom: 30px; }
        .header h1 { font-size: 1.8rem; font-weight: 700; }
        .header p { color: #6b7280; margin-top: 5px; }
        .status-badge {
            display: inline-block;
            background: #ecfdf5;
            color: #059669;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 10px;
        }

        
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        
        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .card-title {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #6b7280;
            font-weight: 600;
            margin-bottom: 20px;
            border-bottom: 1px solid #f3f4f6;
            padding-bottom: 10px;
        }

        
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-size: 0.9rem; font-weight: 500; margin-bottom: 8px; }
        .form-input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-family: 'JetBrains Mono', monospace; /* Fuente tipo código para montos */
            font-size: 1rem;
        }

        
        .payment-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .payment-option {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
        }
        .payment-option:hover { border-color: #2563eb; background: #eff6ff; }
        /* Radio button oculto */
        .payment-option input { display: none; }
        /* Estilo cuando está seleccionado */
        .payment-option input:checked + div { border-color: #2563eb; background: #eff6ff; color: #2563eb; font-weight: bold; }

       
        .btn-process {
            width: 100%;
            background: #111827; 
            color: #fff;
            padding: 15px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.2s;
        }
        .btn-process:hover { background: #000; }

        
        .console-log {
            background: #111827; 
            color: #9ca3af;
            font-family: 'JetBrains Mono', monospace;
            padding: 15px;
            border-radius: 8px;
            height: 200px;
            overflow-y: auto;
            font-size: 0.85rem;
            line-height: 1.6;
        }
        .log-line { margin-bottom: 5px; }
        .log-time { color: #4b5563; margin-right: 10px; }
        .log-success { color: #34d399; } /* Verde terminal */
        .log-info { color: #60a5fa; }   /* Azul terminal */


        .diagram-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }
        .diagram-box {
            border: 1px solid #d1d5db;
            padding: 10px 20px;
            border-radius: 6px;
            background: #f9fafb;
            font-size: 0.8rem;
            font-weight: 600;
            width: 80%;
            text-align: center;
        }
        .diagram-interface { border: 2px solid #2563eb; color: #2563eb; }
        .diagram-arrow { color: #9ca3af; font-size: 1.2rem; }

    </style>
</head>
<body>

   
    <nav class="sidebar">
        <div class="logo">PayCore Engine</div>
        <div class="menu-item active">SIMULADOR</div>
       
    </nav>

    
    <main class="main-content">
        <div class="header">
            <h1>Simulador de lógica de pago</h1>
            <p>Test de prueba de las abstracciones de pago y las implementaciones de interfaz.</p>
            <span class="status-badge">● SYSTEM_READY_STABLE</span>
        </div>

        <div class="dashboard-grid">
            
            
            <div class="card">
                <div class="card-title">PARÁMETROS DE LA TRANSACCIÓN</div>
                
                <form action="{{ route('pagos.procesar') }}" method="POST">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label">Transaction Amount (USD)</label>
                        <input type="number" name="monto" class="form-input" value="100.00" step="0.01" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Select Processor Abstraction</label>
                        <div class="payment-options">
                            
                            <label class="payment-option">
                                <input type="radio" name="tipo_pago" value="tarjeta" checked>
                                <div>💳 PagoTarjeta</div>
                            </label>
                         
                            <label class="payment-option">
                                <input type="radio" name="tipo_pago" value="efectivo">
                                <div>💵 PagoEfectivo</div>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn-process">▶ PROCESS PAYMENT</button>
                </form>

                
                <div class="console-log" id="console">
                    <div class="log-line">
                        <span class="log-time">[SYSTEM]</span> Waiting for input...
                    </div>
                    
                    @if(isset($resultado))
                        <div class="log-line">
                            <span class="log-time">[{{ date('H:i:s') }}]</span> <span class="log-info">Initializing MetodoPagoInterface bridge...</span>
                        </div>
                        <div class="log-line">
                            <span class="log-time">[{{ date('H:i:s') }}]</span> Abstraction Layer: Resolved to <span class="log-info">{{ $nombreMetodo }}</span> implementation.
                        </div>
                        <div class="log-line">
                            <span class="log-time">[{{ date('H:i:s') }}]</span> <span class="log-success">{{ $resultado }}</span>
                        </div>
                    @endif
                </div>
            </div>

            
    </main>

</body>
</html>