<x-layouts.executive-bi title="Executive BI Platform - Forecasting Overview" page-title="Forecasting Overview" active="forecasting">
    <section class="executive-section executive-gap-compact">
        <div class="executive-forecast-kpi-grid">
            @foreach ($forecastKpis as $kpi)
                <article class="executive-card executive-forecast-kpi">
                    <p class="executive-kpi-title">{{ $kpi['title'] }}</p>
                    <p class="executive-kpi-value">{{ $kpi['value'] }}</p>
                    <p class="executive-card-subtitle">{{ $kpi['meta'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="executive-section">
        <article class="executive-card executive-chart-card">
            <header class="executive-card-header">
                <div>
                    <h3 class="executive-card-title">Actual vs Forecasted Revenue</h3>
                    <p class="executive-card-subtitle">Rolling horizon projection</p>
                </div>
                <div class="executive-toggle-group">
                    <button type="button" class="executive-toggle">3 Months</button>
                    <button type="button" class="executive-toggle is-active">6 Months</button>
                    <button type="button" class="executive-toggle">12 Months</button>
                </div>
            </header>

            <div class="executive-line-chart" role="img" aria-label="Actual versus forecast chart">
                <svg viewBox="0 0 1040 260" preserveAspectRatio="none">
                    <rect width="1040" height="260" fill="#FFFFFF" />
                    <g stroke="#D9E2EC" stroke-width="1">
                        <line x1="40" y1="40" x2="1000" y2="40" />
                        <line x1="40" y1="90" x2="1000" y2="90" />
                        <line x1="40" y1="140" x2="1000" y2="140" />
                        <line x1="40" y1="190" x2="1000" y2="190" />
                        <line x1="40" y1="240" x2="1000" y2="240" />
                    </g>
                    <path d="M40 200 C120 182, 190 170, 250 160 C330 147, 390 124, 470 113 C550 102, 610 89, 690 82 C760 76, 840 68, 920 62 C960 58, 985 52, 1000 49" fill="none" stroke="#3E5CFF" stroke-width="4" stroke-linecap="round" />
                    <path d="M40 214 C120 198, 190 186, 250 175 C330 163, 390 145, 470 133 C550 122, 610 109, 690 101 C760 93, 840 84, 920 78 C960 73, 985 68, 1000 64" fill="none" stroke="#4C44C0" stroke-width="3" stroke-dasharray="8 8" stroke-linecap="round" />
                </svg>
                <div class="executive-axis-labels">
                    <span>Jan</span>
                    <span>Mar</span>
                    <span>May</span>
                    <span>Jul</span>
                    <span>Sep</span>
                    <span>Dec</span>
                </div>
            </div>
        </article>
    </section>

    <section class="executive-section">
        <article class="executive-card executive-callout">
            <p>Forecast indicates 8% growth if loss reduction measures hold.</p>
            <a href="{{ route('executive.forecast-drill-down') }}" class="executive-link-action">Open drill-down -></a>
        </article>
    </section>

    <section class="executive-section">
        <div class="executive-prototype-flow">
            <a href="{{ route('executive.analytics') }}" class="executive-link-action">Continue to Analytics -></a>
        </div>
    </section>
</x-layouts.executive-bi>
