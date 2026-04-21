<x-layouts.executive-bi title="Executive BI Platform - Forecast Drill-Down" page-title="Forecast Drill-Down" active="ml-ops">
    <section class="executive-section">
        <article class="executive-card">
            <header class="executive-card-header">
                <div>
                    <h3 class="executive-card-title">Segment Forecast Detail</h3>
                    <p class="executive-card-subtitle">Focused view on high-value customer segments</p>
                </div>
                <a href="{{ route('executive.forecasting') }}" class="executive-link-action">Back to overview -></a>
            </header>

            <div class="executive-table-wrap">
                <table class="executive-table">
                    <thead>
                        <tr>
                            <th>Segment</th>
                            <th>Actual</th>
                            <th>Forecast</th>
                            <th>Variance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($segments as $segment)
                            <tr>
                                <td>{{ $segment['segment'] }}</td>
                                <td>{{ $segment['actual'] }}</td>
                                <td>{{ $segment['forecast'] }}</td>
                                <td class="executive-positive">{{ $segment['variance'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </article>
    </section>

    <section class="executive-section executive-two-column">
        <article class="executive-card">
            <h3 class="executive-card-title">Scenario Planner</h3>
            <p class="executive-card-subtitle">Operational interventions and forecast impact</p>
            <div class="executive-insight-list">
                <div class="executive-mini-insight">
                    <p>Loss reduction +2 pts can lift forecast by approximately $3.2M.</p>
                </div>
                <div class="executive-mini-insight">
                    <p>Improved collection cycle from 42 to 35 days can add $2.1M cash realization.</p>
                </div>
            </div>
        </article>
        <article class="executive-card">
            <h3 class="executive-card-title">Model Watch</h3>
            <p class="executive-card-subtitle">Execution signals for ML / AI operations</p>
            <div class="executive-health-list">
                <div>
                    <span>Drift Level</span>
                    <strong>Low</strong>
                </div>
                <div>
                    <span>Prediction Error (MAPE)</span>
                    <strong>4.8%</strong>
                </div>
                <div>
                    <span>Last Retrain</span>
                    <strong>February 8, 2026</strong>
                </div>
            </div>
        </article>
    </section>
</x-layouts.executive-bi>
