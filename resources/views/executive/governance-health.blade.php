<x-layouts.executive-bi title="Executive BI Platform - Governance" page-title="Governance & Trust" active="reporting">
    <section class="executive-section">
        <header class="executive-section-head">
            <h3>System Trust Signals</h3>
            <a href="{{ route('executive.dashboard') }}" class="executive-link-action">Return to Dashboard -></a>
        </header>

        <div class="executive-governance-grid">
            @foreach ($statusCards as $card)
                <article class="executive-card executive-governance-card">
                    <p class="executive-kpi-title">{{ $card['label'] }}</p>
                    <p class="executive-governance-value">{{ $card['value'] }}</p>
                    <span class="executive-status-pill {{ $card['tag'] === 'ok' ? 'is-ok' : 'is-info' }}">
                        {{ $card['tag'] === 'ok' ? 'Verified' : 'Monitoring' }}
                    </span>
                </article>
            @endforeach
        </div>
    </section>

    <section class="executive-section executive-two-column">
        <article class="executive-card">
            <h3 class="executive-card-title">Data Governance</h3>
            <p class="executive-card-subtitle">Audit logging and traceability are enabled across ingestion and forecasting workflows.</p>
            <div class="executive-health-list">
                <div>
                    <span>Pipeline Integrity Checks</span>
                    <strong>Passed</strong>
                </div>
                <div>
                    <span>Access Policy Review</span>
                    <strong>Compliant</strong>
                </div>
                <div>
                    <span>Audit Trail Retention</span>
                    <strong>365 Days</strong>
                </div>
            </div>
        </article>

        <article class="executive-card">
            <h3 class="executive-card-title">Executive Confidence</h3>
            <p class="executive-card-subtitle">This layer communicates production readiness and control maturity for leadership stakeholders.</p>
            <div class="executive-insight-list">
                <div class="executive-mini-insight"><p>Platform health remains stable under daily reporting load.</p></div>
                <div class="executive-mini-insight"><p>Model lifecycle events are captured and auditable.</p></div>
                <div class="executive-mini-insight"><p>No unresolved critical events in the last 30 days.</p></div>
            </div>
        </article>
    </section>
</x-layouts.executive-bi>
