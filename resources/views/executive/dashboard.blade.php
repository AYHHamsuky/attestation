<x-layouts.executive-bi title="Executive BI Platform - Dashboard" page-title="Executive Dashboard" active="dashboard">
    <section class="executive-section executive-gap-compact">
        <div class="executive-kpi-grid">
            @foreach ($kpis as $kpi)
                <article class="executive-card executive-kpi-card">
                    <p class="executive-kpi-title">{{ $kpi['title'] }}</p>
                    <p class="executive-kpi-value">{{ $kpi['value'] }}</p>
                    <p class="executive-kpi-trend {{ $kpi['trend_direction'] === 'down' ? 'is-down' : 'is-up' }}">
                        <span aria-hidden="true">{{ $kpi['trend_direction'] === 'down' ? '?' : '?' }}</span>
                        <span>{{ $kpi['trend'] }}</span>
                    </p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="executive-section">
        <article class="executive-card executive-chart-card">
            <header class="executive-card-header">
                <div>
                    <h3 class="executive-card-title">Revenue Performance</h3>
                    <p class="executive-card-subtitle">Actual revenue vs forecast with confidence range</p>
                </div>
                <div class="executive-toggle-group">
                    <button type="button" class="executive-toggle is-active">Revenue</button>
                    <button type="button" class="executive-toggle">Consumption</button>
                    <button type="button" class="executive-info">i</button>
                </div>
            </header>

            <div class="executive-line-chart" role="img" aria-label="Revenue performance line chart">
                <svg viewBox="0 0 1040 260" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="confidenceBand" x1="0" x2="0" y1="0" y2="1">
                            <stop offset="0%" stop-color="#3E5CFF" stop-opacity="0.16" />
                            <stop offset="100%" stop-color="#3E5CFF" stop-opacity="0.04" />
                        </linearGradient>
                    </defs>
                    <rect width="1040" height="260" fill="#FFFFFF" />
                    <g stroke="#D9E2EC" stroke-width="1">
                        <line x1="40" y1="40" x2="1000" y2="40" />
                        <line x1="40" y1="90" x2="1000" y2="90" />
                        <line x1="40" y1="140" x2="1000" y2="140" />
                        <line x1="40" y1="190" x2="1000" y2="190" />
                        <line x1="40" y1="240" x2="1000" y2="240" />
                    </g>
                    <path d="M40 190 C130 175, 170 156, 240 148 C305 139, 350 120, 430 112 C520 103, 575 90, 650 86 C735 80, 800 68, 880 60 C930 54, 970 48, 1000 44" fill="none" stroke="#3E5CFF" stroke-width="4" stroke-linecap="round" />
                    <path d="M40 205 C130 192, 170 175, 240 166 C305 160, 350 141, 430 136 C510 130, 575 116, 650 112 C735 104, 800 92, 880 85 C930 79, 970 74, 1000 67" fill="none" stroke="#4C44C0" stroke-width="3" stroke-dasharray="8 8" stroke-linecap="round" />
                    <path d="M40 178 C130 166, 170 144, 240 132 C305 124, 350 103, 430 96 C520 88, 575 78, 650 73 C735 68, 800 58, 880 48 C930 42, 970 38, 1000 34 L1000 96 C970 103, 930 108, 880 117 C800 128, 735 142, 650 149 C575 154, 520 167, 430 176 C350 183, 305 198, 240 206 C170 214, 130 228, 40 238 Z" fill="url(#confidenceBand)" />
                </svg>
                <div class="executive-axis-labels">
                    <span>Jan</span>
                    <span>Mar</span>
                    <span>May</span>
                    <span>Jul</span>
                    <span>Sep</span>
                    <span>Nov</span>
                </div>
            </div>
        </article>
    </section>

    <section class="executive-section executive-two-column">
        <article class="executive-card">
            <header class="executive-card-header">
                <div>
                    <h3 class="executive-card-title">Regional Performance</h3>
                    <p class="executive-card-subtitle">Revenue realization by operating region</p>
                </div>
            </header>

            <div class="executive-bar-stack">
                @foreach ($regions as $region)
                    <div class="executive-bar-row">
                        <span class="executive-bar-label">{{ $region['name'] }}</span>
                        <div class="executive-bar-track">
                            <div class="executive-bar-fill {{ $loop->index < 2 ? 'is-highlight' : 'is-muted' }}" style="width: {{ $region['value'] }}%;"></div>
                        </div>
                        <span class="executive-bar-value">{{ $region['value'] }}%</span>
                    </div>
                @endforeach
            </div>
        </article>

        <article class="executive-card">
            <header class="executive-card-header">
                <h3 class="executive-card-title">AI Explanations</h3>
            </header>
            <div class="executive-insight-list">
                @foreach ($insights as $insight)
                    <article class="executive-mini-insight">
                        <p>{{ $insight }}</p>
                    </article>
                @endforeach
            </div>
        </article>
    </section>

    <section class="executive-section">
        <header class="executive-section-head">
            <h3>Executive Insights</h3>
            <a href="{{ route('executive.forecasting') }}" class="executive-link-action">View forecasting -></a>
        </header>

        <div class="executive-signature-grid">
            <article class="executive-card executive-signature-card">
                <span class="executive-chip">Energy</span>
                <h4>Load stability is holding at favorable levels.</h4>
                <p>Peak demand volatility reduced across the last 5 billing cycles.</p>
                <a href="{{ route('executive.forecast-drill-down') }}">View details -></a>
            </article>
            <article class="executive-card executive-signature-card">
                <span class="executive-chip is-warning">Risk</span>
                <h4>Revenue risk moved down in two high-loss zones.</h4>
                <p>Collections and line-loss improvements are reducing exposure.</p>
                <a href="{{ route('executive.analytics') }}">View details -></a>
            </article>
            <article class="executive-card executive-signature-card">
                <span class="executive-chip is-growth">Growth</span>
                <h4>Forecast confidence improved with cleaner meter data.</h4>
                <p>Current trajectory points to healthier YoY performance.</p>
                <a href="{{ route('executive.governance') }}">View details -></a>
            </article>
        </div>
    </section>
</x-layouts.executive-bi>
