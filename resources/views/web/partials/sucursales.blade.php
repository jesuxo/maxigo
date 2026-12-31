@php
    $ciudades = [ ];

    $tabActivo = 'sancristobal';//request('tab', 'todas');
@endphp
<section class="py-5 sucursales-section sucursales-section-dark" id="sucursales">
    <div class="container">

        {{-- HEADER --}}
        <div class="text-center mb-4">
            <span class="badge-cat badge-cat-dark mb-3 d-inline-block">
                <i class="bi bi-geo-alt me-1"></i> Táchira, Venezuela
            </span>
            <h2 class="fw-bold mb-2 text-white">Nuestras sucursales</h2>
            <p class="text-light-emphasis mb-0" style="color: rgba(255, 255, 255, 0.7) !important;">
                11 tiendas en La Fría, San Cristóbal y San Antonio.
                Retira tu moto en tienda o recíbela en tu estado.
            </p>
        </div>

        {{-- TABS --}}
        <div class="suc-tabs-wrapper mb-4">
            <ul class="nav nav-pills suc-tabs justify-content-center" id="sucursalesTabs" role="tablist">

                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $tabActivo === 'todas' ? 'active' : '' }}"
                            data-bs-toggle="pill"
                            data-bs-target="#tab-todas"
                            type="button"
                            role="tab">
                        Todas
                        <span class="suc-tab-count">11</span>
                    </button>
                </li>

                @foreach($ciudades as $key => $ciudad)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $tabActivo === $key ? 'active' : '' }}"
                                data-bs-toggle="pill"
                                data-bs-target="#tab-{{ $key }}"
                                type="button"
                                role="tab">
                            {{ $ciudad['label'] }}
                            <span class="suc-tab-count">{{ $ciudad['count'] }}</span>
                        </button>
                    </li>
                @endforeach

            </ul>
        </div>

        {{-- CONTENIDO DE TABS --}}
        <div class="tab-content" id="sucursalesTabContent">

            {{-- TAB "TODAS" --}}
            <div class="tab-pane fade {{ $tabActivo === 'todas' ? 'show active' : '' }}"
                 id="tab-todas" role="tabpanel">

                @foreach($ciudades as $key => $ciudad)
                    <div class="mb-5">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <h5 class="fw-bold mb-0 text-white">{{ $ciudad['label'] }}</h5>
                            <span class="badge bg-white text-dark">
                                {{ $ciudad['count'] }} {{ $ciudad['count'] == 1 ? 'tienda' : 'tiendas' }}
                            </span>
                        </div>

                        <div class="row g-3">
                            @foreach($ciudad['sucursales'] as $suc)
                                <div class="col-lg-3 col-md-6">
                                    @include('web.partials.card-sucursal', ['suc' => $suc])
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

            </div>

            {{-- TABS POR CIUDAD --}}
            @foreach($ciudades as $key => $ciudad)
                <div class="tab-pane fade {{ $tabActivo === $key ? 'show active' : '' }}"
                     id="tab-{{ $key }}" role="tabpanel">

                    <div class="row g-3">
                        @foreach($ciudad['sucursales'] as $suc)
                            <div class="col-lg-3 col-md-6">
                                @include('web.partials.card-sucursal', ['suc' => $suc])
                            </div>
                        @endforeach
                    </div>

                </div>
            @endforeach

        </div>
    </div>
</section>
