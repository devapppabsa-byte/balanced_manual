@php
    $particulas = \App\Models\Configuracion::particulasConfig();
    $tamanoMin = max(5, (int) round($particulas['tamano'] * 0.55));
    $opacidadMin = min($particulas['opacidad'], 0.25);
    $opciones = [
        'fullScreen' => ['enable' => false],
        'background' => ['color' => 'transparent'],
        'detectRetina' => true,
        'particles' => [
            'number' => [
                'value' => $particulas['cantidad'],
                'density' => ['enable' => false],
            ],
            'shape' => [
                'type' => 'emoji',
                'options' => [
                    'emoji' => ['value' => $particulas['emojis_lista']],
                ],
            ],
            'opacity' => [
                'value' => ['min' => $opacidadMin, 'max' => $particulas['opacidad']],
            ],
            'size' => [
                'value' => ['min' => $tamanoMin, 'max' => $particulas['tamano']],
            ],
            'move' => [
                'enable' => true,
                'direction' => $particulas['direccion'],
                'speed' => $particulas['velocidad'],
                'straight' => false,
                'outModes' => ['default' => 'out'],
            ],
            'rotate' => [
                'value' => ['min' => 0, 'max' => 360],
                'animation' => [
                    'enable' => $particulas['rotacion'],
                    'speed' => 8,
                ],
            ],
        ],
        'interactivity' => [
            'events' => [
                'onHover' => ['enable' => false],
                'onClick' => ['enable' => false],
            ],
        ],
    ];
@endphp

@if ($particulas['activo'] && ! request()->routeIs('configuraciones.llenado'))
    @include('partials.particulas-scripts')

    <style>
        #particulas-fondo {
            position: fixed;
            inset: 0;
            z-index: 9999;
            pointer-events: none;
        }

        #particulas-fondo canvas {
            display: block;
        }
    </style>

    <div id="particulas-fondo" aria-hidden="true"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            if (typeof tsParticles === 'undefined' || typeof loadSlim === 'undefined') {
                return;
            }

            (async function () {
                try {
                    await loadSlim(tsParticles);
                    await tsParticles.load({
                        id: 'particulas-fondo',
                        options: @json($opciones)
                    });
                } catch (error) {
                    console.warn('No se pudo iniciar el efecto de partículas', error);
                }
            })();
        });
    </script>
@endif
