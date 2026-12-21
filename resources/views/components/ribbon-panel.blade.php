{{--
    Componente: Ribbon Panel Institucional con Remolino Atmosférico (#0F172A + acento #1E3A5F)
    Kit Institucional: web-institucional-UI-KIT
    Diseñado por: Mauricio Cardoza
--}}
@props([
    'title' => 'Panel Institucional',
    'subtitle' => null,
    'icon' => null,
    'badge' => null,
    'actions' => null,
    'swirl' => true,
])

<div {{ $attributes->merge(['class' => 'relative overflow-hidden bg-[#0F172A] p-6 sm:p-8 text-white border-b-4 border-[#1E3A5F] rounded-t-2xl shadow-sm']) }}>
    @if($swirl)
        <!-- Fondo Remolino Tormenta Continuo (#0F172A + Blanco) que llena hasta los bordes sin cortes -->
        @php
            $swirlTop = mt_rand(38, 62) . '%';
            $swirlLeft = mt_rand(32, 68) . '%';
            $swirlScale = number_format(mt_rand(98, 134) / 100, 2, '.', '');
            $swirlDelay = '-' . number_format(mt_rand(0, 600) / 10, 1, '.', '') . 's';
            $swirlDuration = mt_rand(55, 75) . 's';
        @endphp
        <div class="absolute inset-0 pointer-events-none select-none overflow-hidden">
            <img src="{{ asset('images/ribbon_storm_swirl.jpg') }}" 
                 alt="Fondo Atmosférico Institucional" 
                 class="absolute w-[2600px] h-[2600px] max-w-none object-cover opacity-25 brightness-75 contrast-110 ribbon-swirl-animate pointer-events-none"
                 style="top: {{ $swirlTop }}; left: {{ $swirlLeft }}; --swirl-scale: {{ $swirlScale }}; --swirl-duration: {{ $swirlDuration }}; animation-delay: {{ $swirlDelay }}; filter: brightness(0.72) contrast(1.1);">
        </div>

        <!-- Capa Azul Traslúcida Institucional con Blur -->
        <div class="absolute inset-0 bg-gradient-to-r from-[#0F172A]/95 via-[#0F172A]/85 to-[#0F172A]/92 backdrop-blur-xs pointer-events-none"></div>
    @endif

    <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div class="flex items-center gap-3.5 min-w-0">
            @if(isset($icon))
                <div class="w-11 h-11 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 flex items-center justify-center text-white flex-shrink-0 shadow-inner">
                    {{ $icon }}
                </div>
            @endif
            <div class="min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                    <h2 class="text-[22px] sm:text-[26px] font-extrabold text-white tracking-tight drop-shadow-md leading-tight font-panel-title truncate">
                        {{ $title }}
                    </h2>
                    @if(isset($badge))
                        {{ $badge }}
                    @endif
                </div>
                @if($subtitle)
                    <p class="text-xs sm:text-sm text-slate-300 font-medium leading-relaxed drop-shadow mt-0.5 font-panel-subtitle">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>
        </div>

        @if(isset($actions) || isset($slot))
            <div class="flex items-center gap-2.5 flex-wrap flex-shrink-0">
                {{ $actions ?? $slot }}
            </div>
        @endif
    </div>
</div>

<style>
    @keyframes ribbon-swirl-spin {
        0% {
            transform: translate(-50%, -50%) scale(var(--swirl-scale, 1)) rotate(0deg);
        }
        50% {
            transform: translate(-50%, -50%) scale(calc(var(--swirl-scale, 1) * 1.08)) rotate(180deg);
        }
        100% {
            transform: translate(-50%, -50%) scale(var(--swirl-scale, 1)) rotate(360deg);
        }
    }
    .ribbon-swirl-animate {
        animation: ribbon-swirl-spin var(--swirl-duration, 60s) linear infinite;
        will-change: transform;
    }
    .font-panel-title {
        font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, "Helvetica Neue", Arial, sans-serif !important;
        letter-spacing: -0.025em !important;
    }
</style>
