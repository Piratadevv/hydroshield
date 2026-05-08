@extends('layouts.app')

@section('title', 'Capteurs')
@section('breadcrumb', 'HYDROSHIELD / CAPTEURS')
@section('page-title', 'Capteurs')

@section('content')
<div x-data="{
    filterType: 'all',
    filterStatut: 'all',
    search: '',
    drawerOpen: false,
    drawerSensor: null,
    capteurs: {{ Js::from($capteurs) }},
    charts: {},
    get filteredCapteurs() {
        return this.capteurs.filter(c => {
            if (this.filterType !== 'all' && c.type !== this.filterType) return false;
            if (this.filterStatut !== 'all' && c.statut !== this.filterStatut) return false;
            if (this.search && !c.id.toLowerCase().includes(this.search.toLowerCase()) && !c.zone.toLowerCase().includes(this.search.toLowerCase())) return false;
            return true;
        });
    },
    openDrawer(capteur) {
        this.drawerSensor = capteur;
        this.drawerOpen = true;
        this.$nextTick(() => {
            const canvas = document.getElementById('drawer-chart');
            if (this.charts['drawer']) { this.charts['drawer'].destroy(); }
            const data = Array.from({length: 24}, () => (Math.random() * 3 + parseFloat(capteur.valeur) * 0.5).toFixed(2));
            this.charts['drawer'] = new Chart(canvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: Array.from({length: 24}, (_, i) => i.toString().padStart(2, '0') + 'h'),
                    datasets: [{
                        data: data,
                        borderColor: hsColor('--accent-cyan'),
                        borderWidth: 1.5,
                        pointRadius: 0,
                        pointHoverRadius: 3,
                        tension: 0.3,
                        fill: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { grid: { color: hsColor('--chart-grid') }, ticks: { color: hsColor('--chart-tick'), maxTicksLimit: 12 } },
                        y: { grid: { color: hsColor('--chart-grid') }, ticks: { color: hsColor('--chart-tick') }, beginAtZero: true }
                    }
                }
            });
        });
    },
    closeDrawer() {
        this.drawerOpen = false;
        this.drawerSensor = null;
    }
}">

    {{-- Header bar with filters --}}
    <div class="flex flex-wrap items-center gap-4 mb-6">
        {{-- Search --}}
        <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4" fill="none" stroke="var(--text-muted)" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" x-model="search" placeholder="Rechercher..."
                   class="pl-10 pr-4 py-2 font-mono text-xs w-56"
                   style="background: transparent; border: none; border-bottom: 1px solid var(--border-accent); color: var(--text-primary); outline: none; transition: border-color 0.3s;"
                   onfocus="this.style.borderBottomColor='var(--accent-cyan)'" onblur="this.style.borderBottomColor='var(--border-accent)'">
        </div>

        {{-- Type filter --}}
        <div class="flex items-center gap-2">
            <span class="font-mono text-xs uppercase tracking-wider" style="color: var(--text-muted);">Type</span>
            <select x-model="filterType"
                    class="font-mono text-xs px-3 py-2 cursor-pointer"
                    style="background: var(--bg-elevated); color: var(--text-secondary); border: 1px solid var(--border); border-radius: 2px; outline: none;">
                <option value="all">Tous</option>
                <option value="Débit">Débit</option>
                <option value="Pression">Pression</option>
            </select>
        </div>

        {{-- Status filter --}}
        <div class="flex items-center gap-2">
            <span class="font-mono text-xs uppercase tracking-wider" style="color: var(--text-muted);">Statut</span>
            <select x-model="filterStatut"
                    class="font-mono text-xs px-3 py-2 cursor-pointer"
                    style="background: var(--bg-elevated); color: var(--text-secondary); border: 1px solid var(--border); border-radius: 2px; outline: none;">
                <option value="all">Tous</option>
                <option value="actif">Actif</option>
                <option value="hors ligne">Hors ligne</option>
            </select>
        </div>

        {{-- Count --}}
        <div class="ml-auto font-mono text-xs" style="color: var(--text-muted);">
            <span x-text="filteredCapteurs.length"></span> capteur(s)
        </div>
    </div>

    {{-- Data Table --}}
    <div class="card-enter"
         style="background: var(--bg-surface); border: 1px solid var(--border); border-radius: 2px; overflow: hidden;">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr style="background: var(--bg-elevated);">
                        <th class="text-left font-mono text-xs uppercase tracking-wider px-6 py-3" style="color: var(--text-muted);">ID</th>
                        <th class="text-left font-mono text-xs uppercase tracking-wider px-6 py-3" style="color: var(--text-muted);">Type</th>
                        <th class="text-left font-mono text-xs uppercase tracking-wider px-6 py-3" style="color: var(--text-muted);">Zone</th>
                        <th class="text-left font-mono text-xs uppercase tracking-wider px-6 py-3" style="color: var(--text-muted);">Valeur</th>
                        <th class="text-left font-mono text-xs uppercase tracking-wider px-6 py-3" style="color: var(--text-muted);">Batterie</th>
                        <th class="text-left font-mono text-xs uppercase tracking-wider px-6 py-3" style="color: var(--text-muted);">Statut</th>
                        <th class="text-left font-mono text-xs uppercase tracking-wider px-6 py-3" style="color: var(--text-muted);">Dernière MAJ</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(capteur, index) in filteredCapteurs" :key="capteur.id">
                        <tr @click="openDrawer(capteur)"
                            class="cursor-pointer transition-colors"
                            :style="index % 2 === 1 ? 'background: rgba(255,255,255,0.02)' : ''"
                            onmouseenter="this.style.background='rgba(0,194,255,0.04)'"
                            onmouseleave="this.style.background=''">
                            <td class="px-6 py-3.5">
                                <span class="font-mono text-sm font-medium" style="color: var(--accent-cyan);" x-text="capteur.id"></span>
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="font-sans text-sm" style="color: var(--text-secondary);" x-text="capteur.type"></span>
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="font-sans text-sm" style="color: var(--text-secondary);" x-text="capteur.zone"></span>
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="font-mono text-sm font-medium" style="color: var(--text-primary);" x-text="capteur.valeur + ' ' + capteur.unite"></span>
                            </td>
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-2">
                                    <div class="w-16 h-1" style="background: var(--border); border-radius: 2px; overflow: hidden;">
                                        <div class="h-full" style="border-radius: 2px; transition: width 0.3s;"
                                             :style="'width:' + capteur.batterie + '%; background:' + (capteur.batterie > 50 ? 'var(--accent-teal)' : capteur.batterie > 20 ? 'var(--accent-amber)' : 'var(--accent-red)')"></div>
                                    </div>
                                    <span class="font-mono text-xs" style="color: var(--text-muted);" x-text="capteur.batterie + '%'"></span>
                                </div>
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="inline-flex items-center gap-1.5 font-mono text-xs px-2 py-0.5"
                                      :style="capteur.statut === 'actif'
                                        ? 'background: rgba(0,229,192,0.10); color: var(--accent-teal); border: 1px solid rgba(0,229,192,0.25); border-radius: 2px;'
                                        : 'background: rgba(255,68,68,0.12); color: var(--accent-red); border: 1px solid rgba(255,68,68,0.3); border-radius: 2px;'">
                                    <span class="w-1.5 h-1.5 rounded-full"
                                          :class="capteur.statut === 'actif' ? 'pulse-dot' : ''"
                                          :style="'background:' + (capteur.statut === 'actif' ? 'var(--accent-teal)' : 'var(--accent-red)')"></span>
                                    <span x-text="capteur.statut === 'actif' ? 'EN LIGNE' : 'HORS LIGNE'"></span>
                                </span>
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="font-mono text-xs" style="color: var(--text-muted);" x-text="capteur.lastSeen"></span>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        {{-- Empty state --}}
        <div x-show="filteredCapteurs.length === 0" class="py-16 text-center">
            <p class="font-mono text-sm" style="color: var(--text-muted);">Aucun capteur ne correspond aux filtres</p>
        </div>
    </div>

    {{-- ═══ Detail Drawer ═══ --}}
    <div x-show="drawerOpen"
         x-transition:enter="transition-opacity duration-200 ease-out"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity duration-150 ease-out"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click.self="closeDrawer()"
         class="fixed inset-0 z-50 flex justify-end"
         style="background: rgba(10,13,18,0.7); display: none;">

        <div x-show="drawerOpen"
             x-transition:enter="transition-transform duration-200 ease-out"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition-transform duration-150 ease-out"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full"
             class="w-full max-w-md h-full overflow-y-auto"
             style="background: var(--bg-surface); border-left: 1px solid var(--border);">

            <template x-if="drawerSensor">
                <div>
                    {{-- Drawer Header --}}
                    <div class="flex items-center justify-between px-6 py-5" style="border-bottom: 1px solid var(--border);">
                        <div>
                            <p class="font-mono text-xs uppercase tracking-widest" style="color: var(--text-muted);">DÉTAIL CAPTEUR</p>
                            <h2 class="font-mono text-lg font-medium mt-1" style="color: var(--accent-cyan);" x-text="drawerSensor.id"></h2>
                        </div>
                        <button @click="closeDrawer()" class="p-2 hover:opacity-80 transition-opacity" style="color: var(--text-muted);">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Sensor Info --}}
                    <div class="px-6 py-5 space-y-4" style="border-bottom: 1px solid var(--border);">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="font-mono text-xs uppercase tracking-wider" style="color: var(--text-muted);">Type</p>
                                <p class="font-sans text-sm font-medium mt-1" style="color: var(--text-primary);" x-text="drawerSensor.type"></p>
                            </div>
                            <div>
                                <p class="font-mono text-xs uppercase tracking-wider" style="color: var(--text-muted);">Zone</p>
                                <p class="font-sans text-sm font-medium mt-1" style="color: var(--text-primary);" x-text="drawerSensor.zone"></p>
                            </div>
                            <div>
                                <p class="font-mono text-xs uppercase tracking-wider" style="color: var(--text-muted);">Valeur actuelle</p>
                                <p class="font-mono text-xl font-medium mt-1" style="color: var(--text-primary);" x-text="drawerSensor.valeur + ' ' + drawerSensor.unite"></p>
                            </div>
                            <div>
                                <p class="font-mono text-xs uppercase tracking-wider" style="color: var(--text-muted);">Signal</p>
                                <p class="font-sans text-sm font-medium mt-1" x-text="drawerSensor.signal"
                                   :style="'color:' + (drawerSensor.signal === 'fort' ? 'var(--accent-teal)' : drawerSensor.signal === 'moyen' ? 'var(--accent-amber)' : 'var(--accent-red)')"></p>
                            </div>
                        </div>
                        {{-- Battery visual --}}
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <p class="font-mono text-xs uppercase tracking-wider" style="color: var(--text-muted);">Batterie</p>
                                <span class="font-mono text-xs" style="color: var(--text-secondary);" x-text="drawerSensor.batterie + '%'"></span>
                            </div>
                            <div class="w-full h-2" style="background: var(--border); border-radius: 2px; overflow: hidden;">
                                <div class="h-full transition-all duration-500" style="border-radius: 2px;"
                                     :style="'width:' + drawerSensor.batterie + '%; background:' + (drawerSensor.batterie > 50 ? 'var(--accent-teal)' : drawerSensor.batterie > 20 ? 'var(--accent-amber)' : 'var(--accent-red)')"></div>
                            </div>
                        </div>
                        {{-- Status --}}
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 font-mono text-xs px-2 py-0.5"
                                  :style="drawerSensor.statut === 'actif'
                                    ? 'background: rgba(0,229,192,0.10); color: var(--accent-teal); border: 1px solid rgba(0,229,192,0.25); border-radius: 2px;'
                                    : 'background: rgba(255,68,68,0.12); color: var(--accent-red); border: 1px solid rgba(255,68,68,0.3); border-radius: 2px;'">
                                <span class="w-1.5 h-1.5 rounded-full"
                                      :style="'background:' + (drawerSensor.statut === 'actif' ? 'var(--accent-teal)' : 'var(--accent-red)')"></span>
                                <span x-text="drawerSensor.statut === 'actif' ? 'EN LIGNE' : 'HORS LIGNE'"></span>
                            </span>
                            <span class="font-mono text-xs" style="color: var(--text-muted);">
                                Dernière MAJ: <span x-text="drawerSensor.lastSeen"></span>
                            </span>
                        </div>
                    </div>

                    {{-- Chart --}}
                    <div class="px-6 py-5">
                        <h3 class="font-mono text-xs uppercase tracking-wider mb-4" style="color: var(--text-muted);">Historique 24h</h3>
                        <div style="height: 150px;">
                            <canvas id="drawer-chart"></canvas>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

</div>
@endsection
