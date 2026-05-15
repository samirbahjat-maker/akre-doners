<div>
    
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">@lang('word.blood_type_distribution')</h3>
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
                            <div id="pie-chart"></div>
                        </div>
                        <!-- /.col -->
                    </div>
                    <!--end::Row-->
                </div>
                <!-- /.card-body -->

            </div>
       
   

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Function to build chart options based on theme
            function getChartOptions(isDark) {
                return {
                    chart: {
                        type: 'pie',
                        height: 350,
                        background: 'transparent',
                        foreColor: isDark ? '#f8f9fa' : '#212529'
                    },
                    series: @json(collect($chartData)->pluck('percentage')),
                    labels: @json(collect($chartData)->pluck('blood_type')),
                    title: {
                        text: ''  
                        
                    },
                    legend: {
                        labels: {
                            colors: isDark ? '#f8f9fa' : '#212529'
                        }
                    }
                };
            }

            // Detect current theme
            let isDark = document.documentElement.getAttribute("data-bs-theme") === "dark";
            let chart = new ApexCharts(document.querySelector("#pie-chart"), getChartOptions(isDark));
            chart.render();

            // Watch for theme changes (Bootstrap 5 dark mode toggle)
            const observer = new MutationObserver(() => {
                let newIsDark = document.documentElement.getAttribute("data-bs-theme") === "dark";
                chart.updateOptions(getChartOptions(newIsDark));
            });

            observer.observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['data-bs-theme']
            });
        });
    </script>




</div>
