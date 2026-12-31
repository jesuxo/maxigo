@extends('layouts.master')
@section('title')
    Inicio
@endsection
@section('css')
    <style>
        .botoncal{
            background: transparent;
            border: none;
            color: white;
        }
        .botoncal:hover{
            font-size: 13px;
        }
        .linkunderline:hover{
            text-decoration: underline;
        }

        /* Nuevos estilos para el dashboard mejorado */
        .dashboard-card {
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .card-icon-wrapper {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .dashboard-card:hover .card-icon-wrapper {
            transform: scale(1.1);
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 600;
            line-height: 1.2;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
            margin-bottom: 8px;
        }

        .trend-indicator {
            font-size: 0.8rem;
            padding: 3px 8px;
            border-radius: 20px;
            background: #e8f5e9;
            color: #2e7d32;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .trend-indicator.down {
            background: #ffebee;
            color: #c62828;
        }

        .quick-actions {
            background: #0072c5;
            color: white;
            border-radius: 4px;
            padding: 20px;
            margin-top: 20px;
        }

        .quick-action-btn {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .quick-action-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
            color: white;
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title i {
            color: #667eea;
        }

        /* Colores personalizados para cada tarjeta */
        .bg-soft-primary { background-color: rgba(102, 126, 234, 0.1); color: #667eea; }
        .bg-soft-success { background-color: rgba(72, 187, 120, 0.1); color: #48bb78; }
        .bg-soft-warning { background-color: rgba(255, 159, 67, 0.1); color: #ff9f43; }
        .bg-soft-danger { background-color: rgba(245, 101, 101, 0.1); color: #f56565; }
        .bg-soft-info { background-color: rgba(66, 153, 225, 0.1); color: #4299e1; }
        .bg-soft-purple { background-color: rgba(159, 122, 234, 0.1); color: #9f7aea; }
    </style>
@endsection
@section('content')
    <!-- Sección de Bienvenida -->
    <div class="row  ">
        <div class="col-12">
            <div class="card bg-gradient-primary text-white border-0"  style="margin: 0px !important;">
                <div class="card-body  " style="padding: 0px !important;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-1">¡Bienvenido de nuevo, {{ Auth::user()->first_name ?? 'Usuario' }}!</h3>

                        </div>
                        <div class="text-end">
                            <div class="h4 mb-1">{{ now()->format('l, d F Y') }}</div>
                            <div class="opacity-75">{{ now()->format('h:i A') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fila 1: KPIs Principales -->
    <div class="row g-4 mb-4">



            <div class="col-xl-3 col-md-6">
                <div class="card dashboard-card">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between">
                            <div>
                                <div class="stat-label">Motos Prepagadas</div>
                                <a href="/pagos-proveedores" class="stretched-link text-decoration-none">
                                    <div class="mt-3 text-muted small">
                                        Ver reporte  <i class="ri-arrow-right-line"></i>
                                    </div>
                                </a>
                            </div>
                            <div class="card-icon-wrapper bg-soft-warning">
                                <i class="ri-motorbike-fill fs-3 text-warning"></i>
                            </div>
                        </div>

                    </div>
                </div>
            </div>



    </div>

@endsection
@section('scripts')
    <script src="{{ URL::asset('build/js/app.js') }}{{'?vvv='.rand(0,555)}}"></script>

@endsection
