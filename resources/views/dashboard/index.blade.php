@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'HYDROSHIELD / DASHBOARD')
@section('page-title', 'Vue d\'ensemble')

@section('content')
<div x-data="{
    kpis: {{ Js::from($kpis) }},
    animatedValues: [0, 0, 0, 0],
    init() {
        this.kpis.forEach((kpi, i) => {
            let start = 0;
            const end = kpi.value;
            const duration = 1200;
            const startTime = performance.now();
            const animate = (now) => {
                const elapsed = now - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                this.animatedValues[i] = start + (end - start) * eased;
                if (progress < 1) requestAnimationFrame(animate);
            };
            setTimeout(() => requestAnimationFrame(animate), i * 80);
        });
    },
    formatValue(val, kpi) {
        if (kpi.unit === 'MAD') return Math.round(val).toLocaleString('fr-MA');
        if (kpi.unit === '') return Math.round(val);
        return val.toFixed(1);
    }
}">

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        @foreach($kpis as $i => $kpi)
        <div class="card-enter relative overflow-hidden"
             style="background: var(--bg-surface); border: 1px solid var(--border); border-left: 2px solid var(--accent-cyan); border-radius: 2px; padding: 24px; animation-delay: {{ $i * 60 }}ms;">
            {{-- Label --}}
            <p class="font-sans text-xs uppercase tracking-widest font-medium mb-3" style="color: var(--text-secondary);">
                {{ $kpi['label'] }}
            </p>
            {{-- Value --}}
            <div class="flex items-baseline gap-2 mb-1">
                <span class="font-mono text-4xl font-medium" style="color: var(--text-primary);"
                      x-text="formatValue(animatedValues[{{ $i }}], kpis[{{ $i }}])">0</span>
                @if($kpi['unit'])
                <span class="font-mono text-sm" style="color: var(--text-muted);">{{ $kpi['unit'] }}</span>
                @endif
            </div>
            {{-- Delta --}}
            <div class="flex items-center gap-1 mb-4">
                @if($kpi['delta'] >= 0)
                    <span class="font-mono text-xs" style="color: var(--accent-teal);">&#9650; {{ abs($kpi['delta']) }}%</span>
                @else
                    <span class="font-mono text-xs" style="color: var(--accent-red);">&#9660; {{ abs($kpi['delta']) }}%</span>
                @endif
                <span class="font-sans text-xs" style="color: var(--text-muted);">vs mois dernier</span>
            </div>
            {{-- Sparkline --}}
            <div style="height: 32px; position: relative;">
                <canvas id="sparkline-{{ $i }}"></canvas>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Middle Row: Charts + Network Map --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-6">

        {{-- Flow Chart (2 cols) --}}
        <div class="xl:col-span-2 card-enter"
             style="background: var(--bg-surface); border: 1px solid var(--border); border-top: 2px solid var(--accent-cyan); border-radius: 2px; padding: 24px; animation-delay: 240ms;">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-mono text-sm font-medium" style="color: var(--text-primary);">Débit réseau — 24h</h3>
                    <p class="font-sans text-xs mt-1" style="color: var(--text-secondary);">Mesures horaires en m³/h</p>
                </div>
                <span class="font-mono text-xs px-2 py-0.5"
                      style="background: rgba(255,68,68,0.12); color: var(--accent-red); border: 1px solid rgba(255,68,68,0.3); border-radius: 2px;">
                    PIC 14:00
                </span>
            </div>
            <div style="height: 180px;">
                <canvas id="debitChart"></canvas>
            </div>
        </div>

        {{-- Network Map Placeholder --}}
        <div class="card-enter"
             style="background: var(--bg-surface); border: 1px solid var(--border); border-radius: 2px; padding: 24px; animation-delay: 300ms;">
            <h3 class="font-mono text-sm font-medium mb-4" style="color: var(--text-primary);">Topologie réseau</h3>
            <div class="relative" style="height: 180px; border: 1px solid var(--border); border-radius: 2px; overflow: hidden;">
                {{-- Minimal network visualization --}}
                <svg viewBox="0 0 300 220" class="w-full h-full" style="opacity: 0.9;">
                    {{-- Grid lines --}}
                    <defs>
                        <pattern id="grid" width="20" height="20" patternUnits="userSpaceOnUse">
                            <path d="M 20 0 L 0 0 0 20" fill="none" style="stroke: var(--border);" stroke-width="0.5"/>
                        </pattern>
                    </defs>
                    <rect width="300" height="220" fill="url(#grid)" />

                    {{-- Connection lines --}}
                    <line x1="150" y1="40" x2="60" y2="100" style="stroke: var(--border-accent);" stroke-width="1.5"/>
                    <line x1="150" y1="40" x2="240" y2="100" style="stroke: var(--border-accent);" stroke-width="1.5"/>
                    <line x1="150" y1="40" x2="150" y2="110" style="stroke: var(--border-accent);" stroke-width="1.5"/>
                    <line x1="60" y1="100" x2="40" y2="170" style="stroke: var(--border-accent);" stroke-width="1.5"/>
                    <line x1="60" y1="100" x2="100" y2="170" style="stroke: var(--border-accent);" stroke-width="1.5"/>
                    <line x1="240" y1="100" x2="210" y2="170" style="stroke: var(--border-accent);" stroke-width="1.5"/>
                    <line x1="240" y1="100" x2="260" y2="170" style="stroke: var(--accent-red);" stroke-width="1.5" stroke-dasharray="4"/>
                    <line x1="150" y1="110" x2="150" y2="175" style="stroke: var(--border-accent);" stroke-width="1.5"/>

                    {{-- Hub node --}}
                    <rect x="140" y="30" width="20" height="20" style="fill: var(--bg-surface); stroke: var(--accent-cyan);" stroke-width="1.5" rx="2"/>
                    <text x="150" y="44" text-anchor="middle" font-family="DM Mono" font-size="8" style="fill: var(--accent-cyan);">HUB</text>

                    {{-- Zone nodes --}}
                    <rect x="45" y="90" width="30" height="20" style="fill: var(--bg-surface); stroke: var(--accent-teal);" stroke-width="1" rx="2"/>
                    <text x="60" y="104" text-anchor="middle" font-family="DM Mono" font-size="6" style="fill: var(--text-secondary);">CUISINE</text>

                    <rect x="135" y="102" width="30" height="16" style="fill: var(--bg-surface); stroke: var(--accent-teal);" stroke-width="1" rx="2"/>
                    <text x="150" y="113" text-anchor="middle" font-family="DM Mono" font-size="6" style="fill: var(--text-secondary);">CHAMB.</text>

                    <rect x="225" y="90" width="30" height="20" style="fill: var(--bg-surface); stroke: var(--accent-amber);" stroke-width="1" rx="2"/>
                    <text x="240" y="104" text-anchor="middle" font-family="DM Mono" font-size="6" style="fill: var(--text-secondary);">SPA</text>

                    {{-- Sensor nodes --}}
                    <circle cx="40" cy="170" r="6" style="fill: var(--bg-surface); stroke: var(--accent-teal);" stroke-width="1"/>
                    <text x="40" y="186" text-anchor="middle" font-family="DM Mono" font-size="6" style="fill: var(--text-muted);">CAP-01</text>

                    <circle cx="100" cy="170" r="6" style="fill: var(--bg-surface); stroke: var(--accent-teal);" stroke-width="1"/>
                    <text x="100" y="186" text-anchor="middle" font-family="DM Mono" font-size="6" style="fill: var(--text-muted);">CAP-06</text>

                    <circle cx="150" cy="175" r="6" style="fill: var(--bg-surface); stroke: var(--accent-teal);" stroke-width="1"/>
                    <text x="150" y="191" text-anchor="middle" font-family="DM Mono" font-size="6" style="fill: var(--text-muted);">CAP-02</text>

                    <circle cx="210" cy="170" r="6" style="fill: var(--bg-surface); stroke: var(--accent-teal);" stroke-width="1"/>
                    <text x="210" y="186" text-anchor="middle" font-family="DM Mono" font-size="6" style="fill: var(--text-muted);">CAP-04</text>

                    {{-- Alerting node --}}
                    <circle cx="260" cy="170" r="6" style="fill: var(--accent-red); stroke: var(--accent-red);" stroke-width="1" opacity="0.8">
                        <animate attributeName="opacity" values="0.4;1;0.4" dur="1.5s" repeatCount="indefinite"/>
                    </circle>
                    <text x="260" y="186" text-anchor="middle" font-family="DM Mono" font-size="6" style="fill: var(--accent-red);">CAP-03</text>
                </svg>
            </div>
            <div class="flex items-center gap-4 mt-3">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full" style="background: var(--accent-teal);"></span>
                    <span class="font-mono text-xs" style="color: var(--text-muted);">Normal</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full" style="background: var(--accent-amber);"></span>
                    <span class="font-mono text-xs" style="color: var(--text-muted);">Alerte</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full" style="background: var(--accent-red);"></span>
                    <span class="font-mono text-xs" style="color: var(--text-muted);">Critique</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Row: Zone Chart + Alert Feed --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">

        {{-- Zone Bar Chart --}}
        <div class="card-enter"
             style="background: var(--bg-surface); border: 1px solid var(--border); border-top: 2px solid var(--accent-cyan); border-radius: 2px; padding: 24px; animation-delay: 360ms;">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-mono text-sm font-medium" style="color: var(--text-primary);">Consommation par zone</h3>
                    <p class="font-sans text-xs mt-1" style="color: var(--text-secondary);">Volume mensuel en m³ — Avril vs Mars</p>
                </div>
                <span class="font-mono text-xs px-2 py-0.5"
                      style="background: rgba(0,194,255,0.12); color: var(--accent-cyan); border: 1px solid rgba(0,194,255,0.2); border-radius: 2px;">
                    AVR 2026
                </span>
            </div>
            <div style="height: 180px;">
                <canvas id="zoneChart"></canvas>
            </div>
        </div>

        {{-- Alert Feed --}}
        <div class="card-enter"
             style="background: var(--bg-surface); border: 1px solid var(--border); border-radius: 2px; padding: 0; animation-delay: 420ms;">
            <div class="px-6 py-4" style="border-bottom: 1px solid var(--border);">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full pulse-dot" style="background: var(--accent-red);"></span>
                        <h3 class="font-mono text-sm font-medium" style="color: var(--text-primary);">Alertes actives</h3>
                    </div>
                    <a href="/alertes" class="font-mono text-xs hover:opacity-80 transition-opacity" style="color: var(--accent-cyan);">
                        Voir tout &rarr;
                    </a>
                </div>
            </div>
            <div>
                @foreach($alertesTicker as $index => $alerte)
                @php
                    $borderColor = match($alerte['severity']) {
                        'critique' => 'var(--accent-red)',
                        'modéré' => 'var(--accent-amber)',
                        default => 'var(--accent-cyan)',
                    };
                @endphp
                <div class="slide-in-left flex items-center justify-between px-6 py-3.5 group"
                     style="border-left: 2px solid {{ $borderColor }}; border-bottom: 1px solid var(--border); animation-delay: {{ ($index + 6) * 60 }}ms;"
                     x-data="{ hovered: false }" @mouseenter="hovered = true" @mouseleave="hovered = false">
                    <div class="flex-1 min-w-0">
                        <p class="font-sans text-sm font-medium truncate" style="color: var(--text-primary);">
                            {{ $alerte['message'] }}
                        </p>
                        <p class="font-mono text-xs mt-0.5" style="color: var(--text-muted);">
                            {{ $alerte['capteur'] }}
                        </p>
                    </div>
                    <div class="flex items-center gap-3 ml-4">
                        <button x-show="hovered" x-transition
                                class="font-mono text-xs hover:opacity-80 transition-opacity"
                                style="color: var(--text-secondary); display: none;">
                            Acquitter
                        </button>
                        <span class="font-mono text-xs whitespace-nowrap" style="color: var(--text-muted);">
                            {{ $alerte['time'] }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

</div>

<script>
function initDashboardCharts() {
    applyChartDefaults();

    // Destroy any existing charts
    Chart.helpers.each(Chart.instances, (instance) => { instance.destroy(); });

    const gc = (v) => hsColor(v);

    // ── Sparklines ──
    const sparklineData = @json(array_column($kpis, 'sparkline'));
    sparklineData.forEach((data, i) => {
        const ctx = document.getElementById('sparkline-' + i);
        if (!ctx) return;
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.map((_, j) => j),
                datasets: [{
                    data: data,
                    borderColor: gc('--accent-cyan'),
                    borderWidth: 1,
                    pointRadius: 0,
                    tension: 0.3,
                    fill: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { enabled: false } },
                scales: { x: { display: false }, y: { display: false } },
            }
        });
    });

    // ── Débit Line Chart ──
    const debitData = @json($debitData);
    const labels24h = Array.from({length: 24}, (_, i) => i.toString().padStart(2, '0') + ':00');

    new Chart(document.getElementById('debitChart'), {
        type: 'line',
        data: {
            labels: labels24h,
            datasets: [{
                label: 'Débit (m³/h)',
                data: debitData,
                borderColor: gc('--accent-cyan'),
                borderWidth: 1.5,
                pointRadius: 0,
                pointHoverRadius: 4,
                pointHoverBackgroundColor: gc('--accent-cyan'),
                tension: 0.3,
                fill: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            scales: {
                x: {
                    grid: { color: gc('--chart-grid'), drawBorder: false },
                    ticks: { color: gc('--chart-tick'), maxTicksLimit: 12 },
                },
                y: {
                    grid: { color: gc('--chart-grid'), drawBorder: false },
                    ticks: { color: gc('--chart-tick') },
                    beginAtZero: true,
                }
            }
        }
    });

    // ── Zone Bar Chart ──
    const zones = @json($zones);
    const zoneData = @json($zoneData);
    const zonePrevData = @json($zonePrevData);

    new Chart(document.getElementById('zoneChart'), {
        type: 'bar',
        data: {
            labels: zones,
            datasets: [
                {
                    label: 'Avril 2026',
                    data: zoneData,
                    backgroundColor: 'rgba(0,194,255,0.4)',
                    borderColor: gc('--accent-cyan'),
                    borderWidth: 1,
                    borderRadius: 2,
                    borderSkipped: false,
                },
                {
                    label: 'Mars 2026',
                    data: zonePrevData,
                    backgroundColor: 'rgba(0,229,192,0.25)',
                    borderColor: gc('--accent-teal'),
                    borderWidth: 1,
                    borderRadius: 2,
                    borderSkipped: false,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: {
                        color: gc('--text-secondary'),
                        font: { family: 'DM Mono', size: 10 },
                        boxWidth: 12,
                        boxHeight: 3,
                        padding: 16,
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(ctx) { return ctx.dataset.label + ': ' + ctx.parsed.y + ' m³'; }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: gc('--chart-tick'), font: { weight: '500' } },
                },
                y: {
                    grid: { color: gc('--chart-grid'), drawBorder: false },
                    ticks: { color: gc('--chart-tick') },
                    beginAtZero: true,
                }
            }
        }
    });
}

document.addEventListener('DOMContentLoaded', initDashboardCharts);
window.addEventListener('theme-changed', () => setTimeout(initDashboardCharts, 50));
</script>
@endsection

