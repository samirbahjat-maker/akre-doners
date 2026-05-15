<div>

    <div>
        <div class="row mb-4">

            {{-- ── Bar Chart ── --}}
            <div class="col-lg-7 mb-4 mb-lg-0">
                <div class="card h-100">
                    <div class="card-header">

                        <h3 class="card-title">Requested Types</h3>
                    </div>
                    <div class="card-body">
                        <div wire:ignore id="requistTypes-chart" style="min-height: 365px;"></div>
                    </div>
                    
                </div>
            </div>

            {{-- ── Pie Chart ── --}}
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">Type Distribution</h3>
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <div wire:ignore id="requistTypes-pie" style="min-height: 365px; width: 100%;"></div>
                    </div>
                    <div class="card-footer text-center">
                        <small class="text-muted">Percentage share of each request type</small>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @assets
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"></script>
    @endassets

    @script
        <script>
            const requestData = @json($data);

            const isDark = () =>
                document.documentElement.classList.contains('dark') ||
                document.documentElement.getAttribute('data-bs-theme') === 'dark' ||
                document.documentElement.getAttribute('data-theme') === 'dark';

            // Shared palette — one colour per type, works on both charts
            const PALETTE = ['#991B1B', '#b45309', '#1d4ed8', '#15803d', '#6d28d9'];
            const PALETTE_DARK = ['#f87171', '#fbbf24', '#60a5fa', '#4ade80', '#c084fc'];
            const palette = () => isDark() ? PALETTE_DARK : PALETTE;

            const c = {
                text: () => isDark() ? '#cbd5e1' : '#374151',
                subtext: () => isDark() ? '#94a3b8' : '#6b7280',
                border: () => isDark() ? '#334155' : '#e2e8f0',
                label: () => isDark() ? '#f1f5f9' : '#fff',
                tooltip: () => isDark() ? 'dark' : 'light',
            };

            // ── Bar chart options ──────────────────────────────────────────
            const barOptions = () => ({
                series: [{
                    name: 'Total Requests',
                    data: requestData.map(i => i.total)
                }],
                chart: {
                    type: 'bar',
                    height: 350,
                    toolbar: {
                        show: false
                    },
                    background: 'transparent',
                    foreColor: c.text(),
                    animations: {
                        enabled: true,
                        speed: 400
                    },
                },
                plotOptions: {
                    bar: {
                        borderRadius: 5,
                        horizontal: false,
                        columnWidth: '50%',
                        distributed: true
                    }
                },
                dataLabels: {
                    enabled: true,
                    style: {
                        fontSize: '12px',
                        fontWeight: 500,
                        colors: [c.label()]
                    },
                    dropShadow: {
                        enabled: false
                    },
                },
                legend: {
                    show: false
                },
                xaxis: {
                    categories: requestData.map(i => i.request_type),
                    labels: {
                        style: {
                            fontSize: '12px',
                            colors: c.subtext()
                        }
                    },
                    axisBorder: {
                        color: c.border()
                    },
                    axisTicks: {
                        color: c.border()
                    },
                },
                yaxis: {
                    labels: {
                        style: {
                            fontSize: '12px',
                            colors: c.subtext()
                        }
                    },
                },
                colors: palette(),
                grid: {
                    borderColor: c.border(),
                    strokeDashArray: 4,
                    xaxis: {
                        lines: {
                            show: false
                        }
                    },
                },
                tooltip: {
                    theme: c.tooltip()
                },
                states: {
                    hover: {
                        filter: {
                            type: 'darken',
                            value: 0.85
                        }
                    }
                },
            });

            // ── Pie chart options ──────────────────────────────────────────
            const pieOptions = () => ({
                series: requestData.map(i => i.total),
                chart: {
                    type: 'donut',
                    height: 350,
                    background: 'transparent',
                    foreColor: c.text(),
                    animations: {
                        enabled: true,
                        speed: 400
                    },
                },
                labels: requestData.map(i => i.request_type),
                colors: palette(),
                dataLabels: {
                    enabled: true,
                    formatter: (val) => val.toFixed(1) + '%',
                    style: {
                        fontSize: '12px',
                        fontWeight: 500
                    },
                    dropShadow: {
                        enabled: false
                    },
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '62%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'Total',
                                    fontSize: '13px',
                                    fontWeight: 500,
                                    color: c.subtext(),
                                    formatter: (w) =>
                                        w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                                },
                                value: {
                                    fontSize: '22px',
                                    fontWeight: 600,
                                    color: c.text(),
                                    formatter: (val) => val
                                },
                                name: {
                                    fontSize: '13px',
                                    color: c.subtext(),
                                }
                            }
                        }
                    }
                },
                legend: {
                    position: 'bottom',
                    fontSize: '13px',
                    labels: {
                        colors: c.text()
                    },
                    markers: {
                        width: 10,
                        height: 10,
                        radius: 3
                    },
                    itemMargin: {
                        horizontal: 8,
                        vertical: 4
                    },
                },
                stroke: {
                    width: 2,
                    colors: [isDark() ? '#0f172a' : '#fff']
                },
                tooltip: {
                    theme: c.tooltip()
                },
            });

            // ── Render both charts ─────────────────────────────────────────
            const barChart = new ApexCharts(document.querySelector('#requistTypes-chart'), barOptions());
            barChart.render();

            const pieChart = new ApexCharts(document.querySelector('#requistTypes-pie'), pieOptions());
            pieChart.render();

            // ── Watch for theme toggle ─────────────────────────────────────
            const observer = new MutationObserver(() => {
                barChart.updateOptions(barOptions(), true, true);
                pieChart.updateOptions(pieOptions(), true, true);
            });

            observer.observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['class', 'data-bs-theme', 'data-theme'],
            });
        </script>
    @endscript
</div>
