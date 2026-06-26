<div>
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">@lang('word.donations_trend')</h3>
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
                    <div id="donation-trend"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            function initDonationChart() {
                const donationData = @json($donationTrend);

                function getChartOptions(isDark) {
                    return {
                        chart: {
                            type: 'line',
                            height: 350,
                            background: 'transparent',
                            foreColor: isDark ? '#f8f9fa' : '#212529',
                            toolbar: { show: false },
                            animations: { enabled: true, speed: 400 }
                        },
                        series: [{
                            name: '@lang('word.donations')',
                            data: donationData.map(i => i.total)
                        }],
                        xaxis: {
                            categories: donationData.map(i => i.date),
                            labels: {
                                style: { colors: isDark ? '#f8f9fa' : '#212529' },
                                rotate: -45
                            }
                        },
                        yaxis: {
                            min: 0,
                            labels: {
                                style: { colors: isDark ? '#f8f9fa' : '#212529' },
                                formatter: val => Math.round(val)
                            }
                        },
                        colors: ['#dc3545'],
                        stroke: { curve: 'smooth', width: 2 },
                        markers: { size: 4 },
                        dataLabels: { enabled: false },
                        grid: {
                            borderColor: isDark ? '#334155' : '#e2e8f0',
                            strokeDashArray: 4
                        },
                        tooltip: { theme: isDark ? 'dark' : 'light' },
                        noData: {
                            text: '@lang('word.no_data')',
                            style: { color: isDark ? '#f8f9fa' : '#212529' }
                        }
                    };
                }

                let isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
                const chart = new ApexCharts(document.querySelector('#donation-trend'), getChartOptions(isDark));
                chart.render();

                new MutationObserver(() => {
                    isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
                    chart.updateOptions(getChartOptions(isDark));
                }).observe(document.documentElement, {
                    attributes: true,
                    attributeFilter: ['data-bs-theme']
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initDonationChart);
            } else {
                initDonationChart();
            }
        })();
    </script>
</div>