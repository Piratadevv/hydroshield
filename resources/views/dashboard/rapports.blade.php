@extends('layouts.app')

@section('title', 'Rapports')
@section('breadcrumb', 'HYDROSHIELD / RAPPORTS')
@section('page-title', 'Rapports & Analyses')

@section('content')
<div x-data="{
    dateRange: 'month',
    showToast: false,
    exportPdf() {
        this.showToast = true;
        setTimeout(() => this.showToast = false, 3000);
    }
}">

    {{-- Top Bar: Date Range + Export --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        {{-- Date Range Picker --}}
        <div class="flex items-center gap-1" style="border: 1px solid var(--border); border-radius: 2px; overflow: hidden;">
            @foreach(['week' => '7J', 'month' => '30J', 'quarter' => '90J', 'year' => '1A'] as $key => $label)
            <button @click="dateRange = '{{ $key }}'"
                    class="font-mono text-xs px-4 py-2 transition-colors"
                    :style="dateRange === '{{ $key }}'
                        ? 'background: var(--accent-glow); color: var(--accent-cyan);'
                        : 'background: transparent; color: var(--text-muted);'"
                    onmouseenter="if(!this.classList.contains('active'))this.style.color='var(--text-secondary)'"
                    onmouseleave="if(!this.classList.contains('active'))this.style.color='var(--text-muted)'">
                {{ $label }}
            </button>
            @endforeach
        </div>

        {{-- Export Button --}}
        <button @click="exportPdf()"
                class="flex items-center gap-2 font-mono text-xs px-4 py-2 transition-colors"
                style="color: var(--accent-cyan); border: 1px solid var(--accent-cyan); border-radius: 2px; background: transparent;"
                onmouseenter="this.style.background='var(--accent-glow)'"
                onmouseleave="this.style.background='transparent'">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            EXPORTER PDF
        </button>
    </div>

    {{-- KPI Summary Row --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        @php
            $summaryKpis = [
                ['label' => 'Consommation totale', 'value' => number_format($rapport['consommation_totale'], 0, ',', ' '), 'unit' => 'm³', 'accent' => false],
                ['label' => 'Économies', 'value' => number_format($rapport['economies'], 0, ',', ' '), 'unit' => 'MAD', 'accent' => true],
                ['label' => 'Fuites détectées', 'value' => $rapport['fuites_detectees'], 'unit' => '', 'accent' => false],
                ['label' => 'Fuites résolues', 'value' => $rapport['fuites_resolues'], 'unit' => '', 'accent' => false],
                ['label' => 'Score santé', 'value' => $rapport['score_sante'], 'unit' => '%', 'accent' => false],
            ];
        @endphp
        @foreach($summaryKpis as $i => $kpi)
        <div class="card-enter"
             style="background: var(--bg-surface); border: 1px solid var(--border); {{ $kpi['accent'] ? 'border-left: 2px solid var(--accent-teal);' : '' }} border-radius: 2px; padding: 20px; animation-delay: {{ $i * 60 }}ms;">
            <p class="font-mono text-xs uppercase tracking-widest mb-2" style="color: var(--text-muted);">{{ $kpi['label'] }}</p>
            <div class="flex items-baseline gap-1">
                <span class="font-mono text-2xl font-medium" style="color: var(--text-primary);">{{ $kpi['value'] }}</span>
                @if($kpi['unit'])
                <span class="font-mono text-xs" style="color: var(--text-muted);">{{ $kpi['unit'] }}</span>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    {{-- Charts Grid --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 mb-6">

        {{-- Trend Chart: Consumption over 6 months --}}
        <div class="card-enter"
             style="background: var(--bg-surface); border: 1px solid var(--border); border-top: 2px solid var(--accent-cyan); border-radius: 2px; padding: 24px; animation-delay: 300ms;">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-mono text-sm font-medium" style="color: var(--text-primary);">Tendance consommation</h3>
                    <p class="font-sans text-xs mt-1" style="color: var(--text-secondary);">6 derniers mois — m³/mois</p>
                </div>
            </div>
            <div style="height: 180px;">
                <canvas id="tendanceChart"></canvas>
            </div>
        </div>

        {{-- Daily consumption chart --}}
        <div class="card-enter"
             style="background: var(--bg-surface); border: 1px solid var(--border); border-top: 2px solid var(--accent-teal); border-radius: 2px; padding: 24px; animation-delay: 360ms;">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-mono text-sm font-medium" style="color: var(--text-primary);">Consommation journalière</h3>
                    <p class="font-sans text-xs mt-1" style="color: var(--text-secondary);">Avril 2026 — m³/jour</p>
                </div>
            </div>
            <div style="height: 180px;">
                <canvas id="dailyChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Zone Breakdown --}}
    <div class="card-enter"
         style="background: var(--bg-surface); border: 1px solid var(--border); border-radius: 2px; padding: 24px; animation-delay: 420ms;">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="font-mono text-sm font-medium" style="color: var(--text-primary);">Répartition par zone</h3>
                <p class="font-sans text-xs mt-1" style="color: var(--text-secondary);">Volume mensuel par zone — {{ $rapport['mois'] }}</p>
            </div>
        </div>
        <div style="height: 180px;">
            <canvas id="zoneBreakdownChart"></canvas>
        </div>
    </div>

    {{-- Toast --}}
    <div x-show="showToast"
         x-transition:enter="toast-enter"
         x-transition:leave="transition-opacity duration-200 ease-out"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed bottom-6 right-6 z-50"
         style="display: none;">
        <div class="flex items-center gap-2 px-4 py-3 font-mono text-xs"
             style="background: var(--bg-elevated); color: var(--accent-teal); border: 1px solid rgba(0,229,192,0.25); border-radius: 2px;">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"/>
            </svg>
            Rapport PDF généré avec succès
        </div>
    </div>

</div>

<script>
function initReportCharts() {
    applyChartDefaults();
    Chart.helpers.each(Chart.instances, (instance) => { instance.destroy(); });
    const gc = (v) => hsColor(v);

    // ── Trend Chart (Line with comparison) ──
    const tendanceData = @json($tendance);
    const tendancePrev = @json($tendancePrev);
    const moisLabels = ['Nov', 'Déc', 'Jan', 'Fév', 'Mar', 'Avr'];

    new Chart(document.getElementById('tendanceChart'), {
        type: 'line',
        data: {
            labels: moisLabels,
            datasets: [
                {
                    label: 'Actuel',
                    data: tendanceData,
                    borderColor: gc('--accent-cyan'),
                    borderWidth: 1.5,
                    pointRadius: 3,
                    pointBackgroundColor: gc('--accent-cyan'),
                    pointBorderColor: gc('--bg-surface'),
                    pointBorderWidth: 2,
                    tension: 0.3,
                    fill: false,
                },
                {
                    label: 'Période précédente',
                    data: tendancePrev,
                    borderColor: gc('--border-accent'),
                    borderWidth: 1,
                    borderDash: [4, 4],
                    pointRadius: 0,
                    tension: 0.3,
                    fill: false,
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
                    labels: { color: gc('--text-secondary'), font: { family: 'DM Mono', size: 10 }, boxWidth: 12, boxHeight: 3, padding: 16 }
                },
                tooltip: {
                    callbacks: {
                        label: function(ctx) { return ctx.dataset.label + ': ' + ctx.parsed.y.toLocaleString('fr-MA') + ' m³'; }
                    }
                }
            },
            scales: {
                x: { grid: { color: gc('--chart-grid') }, ticks: { color: gc('--chart-tick'), font: { weight: '500' } } },
                y: { grid: { color: gc('--chart-grid') }, ticks: { color: gc('--chart-tick'), callback: v => v.toLocaleString('fr-MA') }, beginAtZero: false }
            }
        }
    });

    // ── Daily Chart (Bar) ──
    const dailyData = @json($daily);
    const dayLabels = Array.from({length: 30}, (_, i) => (i + 1).toString());

    new Chart(document.getElementById('dailyChart'), {
        type: 'bar',
        data: {
            labels: dayLabels,
            datasets: [{
                data: dailyData,
                backgroundColor: 'rgba(0,229,192,0.3)',
                borderColor: gc('--accent-teal'),
                borderWidth: 1,
                borderRadius: 2,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { grid: { display: false }, ticks: { color: gc('--chart-tick'), maxTicksLimit: 15 } },
                y: { grid: { color: gc('--chart-grid') }, ticks: { color: gc('--chart-tick') }, beginAtZero: true }
            },
            plugins: {
                tooltip: { callbacks: { label: ctx => ctx.parsed.y + ' m³' } }
            }
        }
    });

    // ── Zone Breakdown (Horizontal Bar) ──
    const zoneBreakdown = @json($zoneBreakdown);

    new Chart(document.getElementById('zoneBreakdownChart'), {
        type: 'bar',
        data: {
            labels: zoneBreakdown.zones,
            datasets: [{
                data: zoneBreakdown.values,
                backgroundColor: [
                    'rgba(0,194,255,0.4)',
                    'rgba(0,229,192,0.4)',
                    'rgba(255,176,32,0.4)',
                    'rgba(0,194,255,0.25)',
                    'rgba(0,229,192,0.25)',
                ],
                borderColor: [gc('--accent-cyan'), gc('--accent-teal'), gc('--accent-amber'), gc('--accent-cyan'), gc('--accent-teal')],
                borderWidth: 1,
                borderRadius: 2,
                borderSkipped: false,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { grid: { color: gc('--chart-grid') }, ticks: { color: gc('--chart-tick') }, beginAtZero: true },
                y: { grid: { display: false }, ticks: { color: gc('--text-secondary'), font: { weight: '500' } } }
            },
            plugins: {
                tooltip: { callbacks: { label: ctx => ctx.parsed.x + ' m³' } }
            }
        }
    });
}

document.addEventListener('DOMContentLoaded', initReportCharts);
window.addEventListener('theme-changed', () => setTimeout(initReportCharts, 50));
</script>
@endsection

