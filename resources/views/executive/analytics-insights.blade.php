<x-layouts.executive-bi title="Executive BI Platform - Analytics Insights" page-title="Analytics Insights" active="analytics">
    <section class="executive-section">
        <header class="executive-section-head">
            <h3>Executive Conclusions</h3>
            <a href="{{ route('executive.dashboard') }}" class="executive-link-action"><- Back to Dashboard</a>
        </header>

        <div class="executive-analytics-grid">
            @foreach ($analyticsSections as $section)
                <article class="executive-card executive-analytics-card">
                    <p class="executive-kpi-title">{{ $section['title'] }}</p>
                    <p class="executive-kpi-value">{{ $section['value'] }}</p>
                    <p class="executive-card-subtitle">{{ $section['summary'] }}</p>
                    <div class="executive-sparkline" aria-hidden="true">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="executive-section executive-two-column">
        <article class="executive-card">
            <h3 class="executive-card-title">Loss and Leakage Trend</h3>
            <p class="executive-card-subtitle">Interventions are reducing technical and non-technical losses quarter-over-quarter.</p>
            <div class="executive-bar-stack">
                <div class="executive-bar-row">
                    <span class="executive-bar-label">Q1</span>
                    <div class="executive-bar-track"><div class="executive-bar-fill is-muted" style="width: 81%;"></div></div>
                    <span class="executive-bar-value">18.9%</span>
                </div>
                <div class="executive-bar-row">
                    <span class="executive-bar-label">Q2</span>
                    <div class="executive-bar-track"><div class="executive-bar-fill is-muted" style="width: 77%;"></div></div>
                    <span class="executive-bar-value">17.6%</span>
                </div>
                <div class="executive-bar-row">
                    <span class="executive-bar-label">Q3</span>
                    <div class="executive-bar-track"><div class="executive-bar-fill is-highlight" style="width: 73%;"></div></div>
                    <span class="executive-bar-value">16.2%</span>
                </div>
            </div>
        </article>

        <article class="executive-card">
            <h3 class="executive-card-title">Collection Efficiency</h3>
            <p class="executive-card-subtitle">Conclusions prioritized for management action and follow-up.</p>
            <div class="executive-insight-list">
                <div class="executive-mini-insight">
                    <p>Digital payment adoption drove 63% of monthly collection gains.</p>
                </div>
                <div class="executive-mini-insight">
                    <p>Two regional teams are below target and need active escalation.</p>
                </div>
                <div class="executive-mini-insight">
                    <p>Expected full-year collection efficiency remains above 94% baseline.</p>
                </div>
            </div>
        </article>
    </section>

    <section class="executive-section">
        <div class="executive-prototype-flow">
            <a href="{{ route('executive.dashboard') }}" class="executive-link-action"><- Back (Prototype Flow)</a>
        </div>
    </section>
</x-layouts.executive-bi>
