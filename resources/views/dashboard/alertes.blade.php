@extends('layouts.app')

@section('title', 'Alertes')
@section('breadcrumb', 'HYDROSHIELD / ALERTES')
@section('page-title', 'Alertes')

@section('content')
<div x-data="{
    activeTab: 'all',
    alertes: {{ Js::from($alertes) }},
    resolving: null,
    toast: null,
    get filteredAlertes() {
        if (this.activeTab === 'all') return this.alertes;
        if (this.activeTab === 'active') return this.alertes.filter(a => !a.resolved);
        if (this.activeTab === 'resolved') return this.alertes.filter(a => a.resolved);
        return this.alertes.filter(a => a.severity === this.activeTab);
    },
    get countBySeverity() {
        return {
            all: this.alertes.length,
            active: this.alertes.filter(a => !a.resolved).length,
            critique: this.alertes.filter(a => a.severity === 'critique').length,
            'modéré': this.alertes.filter(a => a.severity === 'modéré').length,
            faible: this.alertes.filter(a => a.severity === 'faible').length,
            resolved: this.alertes.filter(a => a.resolved).length,
        };
    },
    async resolveAlerte(id) {
        this.resolving = id;
        try {
            const res = await fetch('/alertes/' + id + '/resolve', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json',
                }
            });
            const data = await res.json();
            if (data.success) {
                const el = document.getElementById('alert-row-' + id);
                if (el) el.classList.add('fade-out-right');
                setTimeout(() => {
                    const idx = this.alertes.findIndex(a => a.id === id);
                    if (idx !== -1) this.alertes[idx].resolved = true;
                    this.resolving = null;
                    this.toast = 'Alerte #' + id + ' résolue';
                    setTimeout(() => this.toast = null, 3000);
                }, 300);
            }
        } catch(e) {
            this.resolving = null;
            console.error(e);
        }
    },
    borderColor(severity) {
        return severity === 'critique' ? 'var(--accent-red)' : severity === 'modéré' ? 'var(--accent-amber)' : 'var(--accent-cyan)';
    }
}">

    {{-- Severity Filter Tabs --}}
    <div class="flex items-center gap-1 mb-6 overflow-x-auto pb-1" style="border-bottom: 1px solid var(--border);">
        @php
            $tabs = [
                ['key' => 'all', 'label' => 'TOUTES'],
                ['key' => 'active', 'label' => 'ACTIVES'],
                ['key' => 'critique', 'label' => 'CRITIQUES'],
                ['key' => 'modéré', 'label' => 'MODÉRÉES'],
                ['key' => 'faible', 'label' => 'FAIBLES'],
                ['key' => 'resolved', 'label' => 'RÉSOLUES'],
            ];
        @endphp
        @foreach($tabs as $tab)
        <button @click="activeTab = '{{ $tab['key'] }}'"
                class="flex items-center gap-2 px-4 py-3 font-mono text-xs uppercase tracking-wider whitespace-nowrap transition-colors"
                :style="activeTab === '{{ $tab['key'] }}'
                    ? 'color: var(--accent-cyan); border-bottom: 2px solid var(--accent-cyan); margin-bottom: -1px;'
                    : 'color: var(--text-muted); border-bottom: 2px solid transparent; margin-bottom: -1px;'"
                :class="activeTab === '{{ $tab['key'] }}' ? '' : 'hover:text-text-secondary'">
                {{ $tab['label'] }}
                <span class="font-mono text-xs px-1.5 py-0.5"
                      :style="activeTab === '{{ $tab['key'] }}'
                        ? 'background: rgba(0,194,255,0.12); color: var(--accent-cyan); border-radius: 2px;'
                        : 'background: var(--bg-elevated); color: var(--text-muted); border-radius: 2px;'"
                      x-text="countBySeverity['{{ $tab['key'] }}']"></span>
        </button>
        @endforeach
    </div>

    {{-- Alert Feed --}}
    <div class="card-enter"
         style="background: var(--bg-surface); border: 1px solid var(--border); border-radius: 2px; overflow: hidden;">

        <template x-for="(alerte, index) in filteredAlertes" :key="alerte.id">
            <div :id="'alert-row-' + alerte.id"
                 class="slide-in-left flex items-start gap-4 px-6 py-4 group"
                 :style="'border-left: 2px solid ' + borderColor(alerte.severity) + '; border-bottom: 1px solid var(--border); animation-delay: ' + (index * 60) + 'ms; opacity:' + (alerte.resolved ? '0.5' : '1')"
                 x-data="{ hovered: false }" @mouseenter="hovered = true" @mouseleave="hovered = false">

                {{-- Severity indicator --}}
                <div class="flex-shrink-0 mt-0.5">
                    <span class="font-mono text-xs px-2 py-0.5 uppercase"
                          :style="alerte.severity === 'critique'
                            ? 'background: rgba(255,68,68,0.12); color: var(--accent-red); border: 1px solid rgba(255,68,68,0.3); border-radius: 2px;'
                            : alerte.severity === 'modéré'
                                ? 'background: rgba(255,176,32,0.12); color: var(--accent-amber); border: 1px solid rgba(255,176,32,0.3); border-radius: 2px;'
                                : 'background: rgba(0,194,255,0.12); color: var(--accent-cyan); border: 1px solid rgba(0,194,255,0.2); border-radius: 2px;'"
                          x-text="alerte.severity"></span>
                </div>

                {{-- Content --}}
                <div class="flex-1 min-w-0">
                    <p class="font-sans text-sm font-medium" style="color: var(--text-primary);" x-text="alerte.description"></p>
                    <div class="flex items-center gap-4 mt-1.5">
                        <span class="font-mono text-xs" style="color: var(--text-muted);">
                            Capteur: <span style="color: var(--accent-cyan);" x-text="alerte.capteur"></span>
                        </span>
                        <span class="font-mono text-xs" style="color: var(--text-muted);">
                            Zone: <span x-text="alerte.zone"></span>
                        </span>
                        <span class="font-mono text-xs" style="color: var(--text-muted);">
                            Confiance: <span x-text="alerte.confiance + '%'"></span>
                        </span>
                    </div>
                    {{-- Confidence bar --}}
                    <div class="mt-2 w-48 h-1" style="background: var(--border); border-radius: 2px; overflow: hidden;">
                        <div class="h-full transition-all duration-700" style="border-radius: 2px;"
                             :style="'width:' + alerte.confiance + '%; background:' + borderColor(alerte.severity)"></div>
                    </div>
                </div>

                {{-- Right side: actions + time --}}
                <div class="flex items-center gap-3 flex-shrink-0">
                    {{-- Acknowledge button (hover only) --}}
                    <button x-show="hovered && !alerte.resolved"
                            x-transition
                            @click="resolveAlerte(alerte.id)"
                            :disabled="resolving === alerte.id"
                            class="font-mono text-xs px-3 py-1.5 transition-colors"
                            style="color: var(--accent-cyan); border: 1px solid var(--accent-cyan); border-radius: 2px; background: transparent; display: none;"
                            onmouseenter="this.style.background='rgba(0,194,255,0.12)'"
                            onmouseleave="this.style.background='transparent'">
                        <span x-text="resolving === alerte.id ? 'En cours...' : 'Acquitter'"></span>
                    </button>

                    {{-- Resolved badge --}}
                    <span x-show="alerte.resolved"
                          class="font-mono text-xs px-2 py-0.5"
                          style="background: rgba(0,229,192,0.10); color: var(--accent-teal); border: 1px solid rgba(0,229,192,0.25); border-radius: 2px;">
                        RÉSOLUE
                    </span>

                    {{-- Timestamp --}}
                    <span class="font-mono text-xs whitespace-nowrap" style="color: var(--text-muted);" x-text="alerte.time"></span>
                </div>
            </div>
        </template>

        {{-- Empty state --}}
        <div x-show="filteredAlertes.length === 0" class="py-16 text-center">
            <svg class="w-10 h-10 mx-auto mb-4" fill="none" stroke="var(--text-muted)" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="font-mono text-sm" style="color: var(--text-muted);">Aucune alerte dans cette catégorie</p>
        </div>
    </div>

    {{-- Toast --}}
    <div x-show="toast"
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
            <span x-text="toast"></span>
        </div>
    </div>

</div>
@endsection
