<div>
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">@lang('word.blood_type_distribution')</h3>
            <div class="card-tools d-flex align-items-center gap-2">
                <span class="badge text-bg-secondary">
                    {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}
                </span>
                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                    <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                    <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                </button>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div id="pie-chart"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            function buildPieOptions(chartData, isDark) {
                return {
                    chart: {
                        type: 'pie',
                        height: 350,
                        background: 'transparent',
                        foreColor: isDark ? '#f8f9fa' : '#212529'
                    },
                    series: chartData.map(d => d.percentage),
                    labels: chartData.map(d => d.blood_type),
                    legend: {
                        labels: { colors: isDark ? '#f8f9fa' : '#212529' }
                    },
                    noData: {
                        text: '@lang('word.no_data')',
                        style: { color: isDark ? '#f8f9fa' : '#212529' }
                    }
                };
            }

            function initPieChart() {
                let isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
                let chartData = @json($chartData);

                window.pieChart = new ApexCharts(
                    document.querySelector('#pie-chart'),
                    buildPieOptions(chartData, isDark)
                );
                window.pieChart.render();

                // Dark mode watcher
                new MutationObserver(() => {
                    isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
                    window.pieChart.updateOptions(
                        buildPieOptions(window.__pieChartData || chartData, isDark)
                    );
                }).observe(document.documentElement, {
                    attributes: true,
                    attributeFilter: ['data-bs-theme']
                });

                // Livewire period-change listener
                Livewire.on('pieChartUpdated', ({ chartData: newData }) => {
                    window.__pieChartData = newData;
                    isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
                    window.pieChart.updateOptions(buildPieOptions(newData, isDark));
                });
            }

            // Re-init safely whether Livewire has loaded or not
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initPieChart);
            } else {
                initPieChart();
            }
        })();
    </script>
</div>