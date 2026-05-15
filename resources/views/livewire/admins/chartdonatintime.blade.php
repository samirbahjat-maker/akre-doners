<div>
     <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">@lang('word.donations_trend')</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                            <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                            <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                        </button>

                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body ">
                    <!--begin::Row-->
                    <div class="row">
                        <div class="col-12 ">
                            <div id="donation-trend"></div>
                        </div>
                        <!-- /.col -->
                    </div>
                    <!--end::Row-->
                </div>
                <!-- /.card-body -->

            </div>
  

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const donationData = @json($donationTrend);

        function getChartOptions(isDark) {
            return {
                chart: {
                    type: 'line',
                    height: 350,
                    background: 'transparent',
                    foreColor: isDark ? '#f8f9fa' : '#212529'
                },
                series: [{
                    name: 'Donations',
                    data: donationData.map(item => item.total)
                }],
                xaxis: {
                    categories: donationData.map(item => item.date),
                    labels: {
                        style: { colors: isDark ? '#f8f9fa' : '#212529' }
                    }
                },
                colors: ['#dc3545'], // red line
                markers: { size: 4 },
                title: {
                    text: '',
                    style: { color: isDark ? '#f8f9fa' : '#212529' }
                },
                legend: {
                    labels: { colors: isDark ? '#f8f9fa' : '#212529' }
                }
            };
        }

        let isDark = document.documentElement.getAttribute("data-bs-theme") === "dark";
        let chart = new ApexCharts(document.querySelector("#donation-trend"), getChartOptions(isDark));
        chart.render();

        // Auto-update on theme change
        const observer = new MutationObserver(() => {
            let newIsDark = document.documentElement.getAttribute("data-bs-theme") === "dark";
            chart.updateOptions(getChartOptions(newIsDark));
        });
        observer.observe(document.documentElement, { attributes: true, attributeFilter: ['data-bs-theme'] });
    });
</script>

</div>
