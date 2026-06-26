<div>
    <div class="row">
        <!-- Start col -->
        <div class="col-md-12 mb-3">


            <!--begin::Latest requist Widget-->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">@lang('word.latest_requests')</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                            <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                            <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                        </button>

                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table m-0">
                            <thead>
                                <tr>
                                    <th>@lang('word.request_id')</th>
                                    <th>@lang('word.name')</th>
                                    <th>@lang('word.status')</th>
                                    <th>@lang('word.hospital')</th>
                                    <th>@lang('word.request_for')</th>
                                    <th>@lang('word.blood_type')</th>
                                    <th>@lang('word.time')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($requists as $rs)
                                    <tr>
                                        <td>
                                            <a href="{{ route('adminrecipientsid', [
                                                'id' => $rs->id,
                                            ]) }}"
                                                class="link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">{{ $rs->id }}</a>
                                        </td>
                                        <td>{{ $rs->name }}</td>
                                        <td><span class="badge text-bg-warning"> @lang('word.' . $rs->status) </span></td>
                                        <td>@lang('word.' . ($rs->hospitals->name ?? 'N/A'))</td>
                                        <td>@lang('word.' . $rs->request_type) </td>
                                        <td>{{ $rs->blood_type }}</td>
                                        <td>{{ \Carbon\Carbon::parse($rs->request_date)->diffForHumans() }}</td>

                                    </tr>
                                @empty
                                    <div class="card border-0 shadow-sm mt-3">
                                        <div class="card-body text-center"> <i class="bi bi-inbox text-muted"
                                                style="font-size: 2rem;"></i>
                                            <h5 class="mt-2">@lang('word.no_requests_found')</h5>
                                            <p class="text-muted mb-0">@lang('word.no_pending_requests')
                                            </p>
                                        </div>
                                    </div>
                                @endforelse


                            </tbody>
                        </table>
                    </div>
                    <!-- /.table-responsive -->
                </div>
                <!-- /.card-body -->
                <div class="card-footer clearfix">
                    <a href="{{ route('adminaddrecipients') }}" class="btn btn-sm btn-primary float-start">
                        @lang('word.place_new_request')
                    </a>
                    <a href="{{ route('adminallrequest') }}" class="btn btn-sm btn-secondary float-end">
                        @lang('word.view_all_requests')
                    </a>
                </div>
                <!-- /.card-footer -->
            </div>
            <!-- /.card -->
        </div> <!-- /.col -->

        <!-- /.col -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">@lang('word.inventory_records')</h3>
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


                <!-- /.card-header -->
                <div class="card-body ">
                    <!--begin::Row-->
                    <div class="row">
                        <div class="col-12 ">
                            <div id="blood-chart"></div>
                        </div>
                        <!-- /.col -->
                    </div>
                    <!--end::Row-->
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <div class="row">
                        <div class="col-md-4 col-12 text-center border-end">
                            <span class="text-danger"><i class="bi bi-droplet-fill"></i></span>
                            <h5 class="fw-bold mb-0">{{ $expiredCount }}</h5>
                            <span class="text-uppercase">@lang('word.expired_units_2')</span>
                        </div>
                        <div class="col-md-4 col-12 text-center border-end">
                            <span class="text-primary"><i class="bi bi-arrow-down-circle"></i></span>
                            <h5 class="fw-bold mb-0">{{ $incomingCount }}</h5>
                            <span class="text-uppercase">@lang('word.incoming_units')</span>
                        </div>
                        <div class="col-md-4 col-12 text-center">
                            <span class="text-warning"><i class="bi bi-arrow-up-circle"></i></span>
                            <h5 class="fw-bold mb-0">{{ $outgoingCount }}</h5>
                            <span class="text-uppercase">@lang('word.outgoing_units')</span>
                        </div>
                    </div>
                </div>


            </div>
        </div>
        <div class="col-md-4">

            <div class="info-box mb-3 text-bg-success">
                <span class="info-box-icon"> <i class="bi bi-heart-fill"></i> </span>
                <div class="info-box-content">
                    <a class="link-light link-offset-2 link-offset-3-hover link-underline link-underline-opacity-0 link-underline-opacity-75-hover"
                        href="{{ route('adminusersrecord') }}">

                        <span class="info-box-text">@lang('word.active_users')</span>
                        <span class="info-box-number">{{ $doners }}</span>
                    </a>
                </div>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
            <div class="info-box mb-3 text-bg-danger">

                <span class="info-box-icon"> <i class="bi bi-calendar-x"></i> </span>
                <div class="info-box-content">
                    <a class="link-light link-offset-2 link-offset-3-hover link-underline link-underline-opacity-0 link-underline-opacity-75-hover"
                        href="{{ route('adminexunits') }}">
                        <span class="info-box-text">@lang('word.expired_units') : {{ $expiredCount }}</span>
                        <span class="info-box-number">@lang('word.see_all') @lang('word.units')</span>
                    </a>


                </div>
                <!-- /.info-box-content -->
            </div>
            <livewire:admins.percentageoftypes></livewire:admins.percentageoftypes>
            <!-- /.card -->

        </div>
        <div class="clo-md-8">
            <livewire:admins.requisttypeschart></livewire:admins.requisttypeschart>
        </div>
        <div class="col-md-6">
            <livewire:admins.chartdonatintime></livewire:admins.chartdonatintime>
        </div>
        <div class="col-md-6">
            <livewire:admins.newusers></livewire:admins.newusers>
        </div>


    </div>


    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
        integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8=" crossorigin="anonymous"></script>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const bloodData = @json($data);
            // $data should look like:
            // [
            //   { blood_type: "O+", total_incoming: 120, total_outgoing: 80, total_expired: 15 },
            //   { blood_type: "A-", total_incoming: 60, total_outgoing: 40, total_expired: 5 },
            //   ...
            // ]
            const seriesIncoming = @json(__('word.incoming'));
            const seriesOutgoing = @json(__('word.outgoing'));
            const seriesExpired = @json(__('word.expired'));

            function getChartOptions(isDark) {
                return {
                    chart: {
                        type: 'area',
                        height: 350,
                        background: 'transparent',
                        foreColor: isDark ? '#f8f9fa' : '#212529'
                    },
                    series: [{
                            name: seriesIncoming,
                            data: bloodData.map(item => item.total_incoming)
                        },
                        {
                            name: seriesOutgoing,
                            data: bloodData.map(item => item.total_outgoing)
                        },
                        {
                            name: seriesExpired,
                            // ensure expired values are positive
                            data: bloodData.map(item => Math.abs(item.total_expired))
                        }
                    ],
                    xaxis: {
                        categories: bloodData.map(item => item.blood_type),
                        labels: {
                            style: {
                                colors: isDark ? '#f8f9fa' : '#212529'
                            }
                        }
                    },
                    colors: ['#0d6efd', '#ffc107', '#dc3545'], // blue, yellow, red
                    dataLabels: {
                        enabled: false
                    },
                    markers: {
                        size: 4
                    },
                    legend: {
                        show: true,
                        labels: {
                            colors: isDark ? '#f8f9fa' : '#212529'
                        }
                    },

                };
            }

            let isDark = document.documentElement.getAttribute("data-bs-theme") === "dark";
            let chart = new ApexCharts(document.querySelector("#blood-chart"), getChartOptions(isDark));
            chart.render();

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
