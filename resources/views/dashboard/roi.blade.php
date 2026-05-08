@extends('layouts.app')

@section('title', 'Simulateur ROI')
@section('breadcrumb', 'HYDROSHIELD / SIMULATEUR ROI')
@section('page-title', 'Simulateur ROI')

@section('content')
<div x-data="{
    facture: 300000,
    fuites: 12,
    efficacite: 70,
    installation: 14000,
    abonnement: 10000,
    animatedEconomie: 0,
    animatedGainCumul: 0,
    get economie() { return Math.round(this.facture * this.fuites/100 * this.efficacite/100) },
    get gainAn1() { return this.economie - this.installation - this.abonnement },
    get gainAn2() { return this.economie - this.abonnement },
    get gainCumul() { return this.gainAn1 + this.gainAn2 * 2 },
    get roiMonths() {
        if (this.economie <= 0) return 'N/A';
        const totalCost = this.installation + this.abonnement;
        const months = Math.ceil(totalCost / (this.economie / 12));
        return months;
    },
    fmt(n) { return n.toLocaleString('fr-MA') },
    init() {
        this.$watch('economie', (val) => { this.animateValue('animatedEconomie', val); });
        this.$watch('gainCumul', (val) => { this.animateValue('animatedGainCumul', val); });
        this.animatedEconomie = this.economie;
        this.animatedGainCumul = this.gainCumul;
    },
    animateValue(prop, target) {
        const start = this[prop];
        const duration = 400;
        const startTime = performance.now();
        const animate = (now) => {
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            this[prop] = Math.round(start + (target - start) * eased);
            if (progress < 1) requestAnimationFrame(animate);
        };
        requestAnimationFrame(animate);
    }
}">

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        {{-- ═══ LEFT: Parameter Inputs ═══ --}}
        <div class="card-enter"
             style="background: var(--bg-surface); border: 1px solid var(--border); border-radius: 2px; padding: 0; animation-delay: 0ms;">

            <div class="px-6 py-5" style="border-bottom: 1px solid var(--border);">
                <p class="font-mono text-xs uppercase tracking-widest" style="color: var(--text-muted);">PARAMÈTRES</p>
                <h3 class="font-sans text-base font-semibold mt-1" style="color: var(--text-primary);">Configurez votre simulation</h3>
            </div>

            <div class="px-6 py-6 space-y-8">

                {{-- Slider 1: Annual water bill --}}
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <label class="font-mono text-xs uppercase tracking-wider" style="color: var(--text-secondary);">Facture eau annuelle</label>
                        <span class="font-mono text-sm font-medium" style="color: var(--accent-cyan);" x-text="fmt(facture) + ' MAD'"></span>
                    </div>
                    <input type="range" x-model.number="facture" min="50000" max="1000000" step="10000">
                    <div class="flex justify-between mt-2">
                        <span class="font-mono text-xs" style="color: var(--text-muted);">50 000</span>
                        <span class="font-mono text-xs" style="color: var(--text-muted);">1 000 000</span>
                    </div>
                </div>

                {{-- Slider 2: Leak estimate --}}
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <label class="font-mono text-xs uppercase tracking-wider" style="color: var(--text-secondary);">Estimation pertes par fuites</label>
                        <span class="font-mono text-sm font-medium" style="color: var(--accent-cyan);" x-text="fuites + '%'"></span>
                    </div>
                    <input type="range" x-model.number="fuites" min="5" max="40" step="1">
                    <div class="flex justify-between mt-2">
                        <span class="font-mono text-xs" style="color: var(--text-muted);">5%</span>
                        <span class="font-mono text-xs" style="color: var(--text-muted);">40%</span>
                    </div>
                </div>

                {{-- Slider 3: Detection efficiency --}}
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <label class="font-mono text-xs uppercase tracking-wider" style="color: var(--text-secondary);">Efficacité détection</label>
                        <span class="font-mono text-sm font-medium" style="color: var(--accent-cyan);" x-text="efficacite + '%'"></span>
                    </div>
                    <input type="range" x-model.number="efficacite" min="30" max="95" step="5">
                    <div class="flex justify-between mt-2">
                        <span class="font-mono text-xs" style="color: var(--text-muted);">30%</span>
                        <span class="font-mono text-xs" style="color: var(--text-muted);">95%</span>
                    </div>
                </div>

                <div style="border-top: 1px solid var(--border); padding-top: 2rem;">
                    {{-- Slider 4: Installation cost --}}
                    <div class="mb-8">
                        <div class="flex items-center justify-between mb-4">
                            <label class="font-mono text-xs uppercase tracking-wider" style="color: var(--text-secondary);">Coût installation</label>
                            <span class="font-mono text-sm font-medium" style="color: var(--text-secondary);" x-text="fmt(installation) + ' MAD'"></span>
                        </div>
                        <input type="range" x-model.number="installation" min="5000" max="50000" step="1000">
                        <div class="flex justify-between mt-2">
                            <span class="font-mono text-xs" style="color: var(--text-muted);">5 000</span>
                            <span class="font-mono text-xs" style="color: var(--text-muted);">50 000</span>
                        </div>
                    </div>

                    {{-- Slider 5: Annual subscription --}}
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <label class="font-mono text-xs uppercase tracking-wider" style="color: var(--text-secondary);">Abonnement annuel</label>
                            <span class="font-mono text-sm font-medium" style="color: var(--text-secondary);" x-text="fmt(abonnement) + ' MAD'"></span>
                        </div>
                        <input type="range" x-model.number="abonnement" min="3000" max="30000" step="1000">
                        <div class="flex justify-between mt-2">
                            <span class="font-mono text-xs" style="color: var(--text-muted);">3 000</span>
                            <span class="font-mono text-xs" style="color: var(--text-muted);">30 000</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══ RIGHT: Results ═══ --}}
        <div class="space-y-4">

            {{-- ROI Header Card --}}
            <div class="card-enter"
                 style="background: var(--bg-surface); border: 1px solid var(--border); border-top: 2px solid var(--accent-cyan); border-radius: 2px; padding: 32px; text-align: center; animation-delay: 60ms;">
                <p class="font-mono text-xs uppercase tracking-widest mb-3" style="color: var(--text-secondary);">Retour sur investissement</p>
                <p class="font-mono text-5xl font-medium mb-2"
                   :style="'color:' + (gainAn1 > 0 ? 'var(--accent-teal)' : 'var(--accent-amber)')"
                   x-text="roiMonths + ' mois'"></p>
                <p class="font-sans text-sm" style="color: var(--text-secondary);">
                    Économie annuelle : <span class="font-mono font-medium" style="color: var(--accent-cyan);" x-text="fmt(animatedEconomie) + ' MAD'"></span>
                </p>
            </div>

            {{-- Financial Projection Table --}}
            <div class="card-enter"
                 style="background: var(--bg-surface); border: 1px solid var(--border); border-radius: 2px; overflow: hidden; animation-delay: 120ms;">
                <div class="px-6 py-4" style="border-bottom: 1px solid var(--border);">
                    <h3 class="font-mono text-sm font-medium" style="color: var(--text-primary);">Projection financière</h3>
                </div>
                <table class="w-full">
                    <thead>
                        <tr style="background: var(--bg-elevated);">
                            <th class="text-left font-mono text-xs uppercase tracking-wider px-6 py-3" style="color: var(--text-muted);">Indicateur</th>
                            <th class="text-right font-mono text-xs uppercase tracking-wider px-6 py-3" style="color: var(--text-muted);">Montant (MAD)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid var(--border);">
                            <td class="px-6 py-3.5 font-sans text-sm" style="color: var(--text-secondary);">Économie annuelle estimée</td>
                            <td class="px-6 py-3.5 font-mono text-sm text-right font-medium" style="color: var(--accent-cyan);" x-text="fmt(economie)"></td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--border); background: rgba(255,255,255,0.02);">
                            <td class="px-6 py-3.5 font-sans text-sm" style="color: var(--text-secondary);">Coût année 1 (installation + abo)</td>
                            <td class="px-6 py-3.5 font-mono text-sm text-right font-medium" style="color: var(--text-muted);" x-text="'−' + fmt(installation + abonnement)"></td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--border);">
                            <td class="px-6 py-3.5 font-sans text-sm" style="color: var(--text-secondary);">Gain net année 1</td>
                            <td class="px-6 py-3.5 font-mono text-sm text-right font-medium"
                                :style="'color:' + (gainAn1 >= 0 ? 'var(--accent-teal)' : 'var(--accent-red)')"
                                x-text="(gainAn1 >= 0 ? '+' : '') + fmt(gainAn1)"></td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--border); background: rgba(255,255,255,0.02);">
                            <td class="px-6 py-3.5 font-sans text-sm" style="color: var(--text-secondary);">Gain net année 2</td>
                            <td class="px-6 py-3.5 font-mono text-sm text-right font-medium"
                                :style="'color:' + (gainAn2 >= 0 ? 'var(--accent-teal)' : 'var(--accent-red)')"
                                x-text="(gainAn2 >= 0 ? '+' : '') + fmt(gainAn2)"></td>
                        </tr>
                        <tr style="background: rgba(0,194,255,0.04);">
                            <td class="px-6 py-4 font-sans text-sm font-semibold" style="color: var(--text-primary);">Gain cumulé sur 3 ans</td>
                            <td class="px-6 py-4 font-mono text-lg text-right font-medium"
                                :style="'color:' + (gainCumul >= 0 ? 'var(--accent-teal)' : 'var(--accent-red)')"
                                x-text="(gainCumul >= 0 ? '+' : '') + fmt(animatedGainCumul)"></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Year-by-year breakdown visual --}}
            <div class="card-enter"
                 style="background: var(--bg-surface); border: 1px solid var(--border); border-radius: 2px; padding: 24px; animation-delay: 180ms;">
                <h3 class="font-mono text-xs uppercase tracking-wider mb-4" style="color: var(--text-muted);">Projection 3 ans</h3>
                <div class="space-y-3">
                    {{-- Year 1 --}}
                    <div class="flex items-center gap-3">
                        <span class="font-mono text-xs w-10 flex-shrink-0" style="color: var(--text-muted);">AN 1</span>
                        <div class="flex-1 h-6 relative" style="background: var(--border); border-radius: 2px; overflow: hidden;">
                            <div class="h-full transition-all duration-500" style="border-radius: 2px;"
                                 :style="'width:' + Math.max(0, Math.min(100, (gainAn1 / Math.max(Math.abs(gainAn1), Math.abs(gainAn2), 1)) * 50 + 50)) + '%; background:' + (gainAn1 >= 0 ? 'rgba(0,229,192,0.4)' : 'rgba(255,68,68,0.4)')"></div>
                        </div>
                        <span class="font-mono text-xs w-24 text-right flex-shrink-0"
                              :style="'color:' + (gainAn1 >= 0 ? 'var(--accent-teal)' : 'var(--accent-red)')"
                              x-text="(gainAn1 >= 0 ? '+' : '') + fmt(gainAn1)"></span>
                    </div>
                    {{-- Year 2 --}}
                    <div class="flex items-center gap-3">
                        <span class="font-mono text-xs w-10 flex-shrink-0" style="color: var(--text-muted);">AN 2</span>
                        <div class="flex-1 h-6 relative" style="background: var(--border); border-radius: 2px; overflow: hidden;">
                            <div class="h-full transition-all duration-500" style="border-radius: 2px;"
                                 :style="'width:' + Math.max(0, Math.min(100, (gainAn2 / Math.max(Math.abs(gainAn1), Math.abs(gainAn2), 1)) * 50 + 50)) + '%; background:' + (gainAn2 >= 0 ? 'rgba(0,229,192,0.5)' : 'rgba(255,68,68,0.4)')"></div>
                        </div>
                        <span class="font-mono text-xs w-24 text-right flex-shrink-0"
                              :style="'color:' + (gainAn2 >= 0 ? 'var(--accent-teal)' : 'var(--accent-red)')"
                              x-text="(gainAn2 >= 0 ? '+' : '') + fmt(gainAn2)"></span>
                    </div>
                    {{-- Year 3 --}}
                    <div class="flex items-center gap-3">
                        <span class="font-mono text-xs w-10 flex-shrink-0" style="color: var(--text-muted);">AN 3</span>
                        <div class="flex-1 h-6 relative" style="background: var(--border); border-radius: 2px; overflow: hidden;">
                            <div class="h-full transition-all duration-500" style="border-radius: 2px;"
                                 :style="'width:' + Math.max(0, Math.min(100, (gainAn2 / Math.max(Math.abs(gainAn1), Math.abs(gainAn2), 1)) * 50 + 50)) + '%; background:' + (gainAn2 >= 0 ? 'rgba(0,229,192,0.6)' : 'rgba(255,68,68,0.4)')"></div>
                        </div>
                        <span class="font-mono text-xs w-24 text-right flex-shrink-0"
                              :style="'color:' + (gainAn2 >= 0 ? 'var(--accent-teal)' : 'var(--accent-red)')"
                              x-text="(gainAn2 >= 0 ? '+' : '') + fmt(gainAn2)"></span>
                    </div>
                </div>
            </div>

            {{-- Info note --}}
            <div class="card-enter"
                 style="background: transparent; border: 1px solid var(--border); border-radius: 2px; padding: 16px; animation-delay: 240ms;">
                <div class="flex items-start gap-3">
                    <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="var(--text-muted)" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="font-sans text-xs leading-relaxed" style="color: var(--text-muted);">
                        Les calculs sont basés sur les estimations fournies. Le ROI réel peut varier en fonction de la configuration spécifique de votre réseau hydraulique et du nombre de capteurs installés.
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
