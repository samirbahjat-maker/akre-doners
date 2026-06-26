<div>
    <div class="col-md-12 mb-3">


        <!--begin::Latest Order Widget-->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">@lang('word.donation_and_type')</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                    </button>

                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body p-0">
                <div class="row m-2">
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon text-bg-primary shadow-sm">
                                <i class="bi bi-droplet"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">A+</span>
                                <span class="info-box-number">

                                    {{ $Aplus }}
                                </span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                    <!-- /.col -->
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box">

                            <span class="info-box-icon text-bg-primary shadow-sm">
                                <i class="bi bi-droplet"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">A-</span>
                                <span class="info-box-number">{{ $Amin }}</span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                    <!-- /.col -->
                    <!-- fix for small devices only -->
                    <!-- <div class="clearfix hidden-md-up"></div> -->
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon text-bg-warning shadow-sm">
                                <i class="bi bi-droplet"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">B+</span>
                                <span class="info-box-number">{{ $Bplus }}</span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                    <!-- /.col -->
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon text-bg-warning shadow-sm">
                                <i class="bi bi-droplet"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">B-</span>
                                <span class="info-box-number">{{ $Bmin }}</span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                    <!-- /.col -->
                </div>
                <div class="row m-2">
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon text-bg-danger shadow-sm">
                                <i class="bi bi-droplet"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">AB+</span>
                                <span class="info-box-number">

                                    {{ $ABplus }}
                                </span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                    <!-- /.col -->
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon text-bg-danger shadow-sm">
                                <i class="bi bi-droplet"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">AB-</span>
                                <span class="info-box-number">{{ $ABmin }}</span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                    <!-- /.col -->
                    <!-- fix for small devices only -->
                    <!-- <div class="clearfix hidden-md-up"></div> -->
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon text-bg-success shadow-sm">
                                <i class="bi bi-droplet"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">O+</span>
                                <span class="info-box-number">{{ $Oplus }}</span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                    <!-- /.col -->
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon text-bg-success shadow-sm">
                                <i class="bi bi-droplet"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">O-</span>
                                <span class="info-box-number">{{ $Omin }}</span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon text-bg-info shadow-sm">
                                <i class="bi bi-graph-up"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">@lang('word.total')</span>
                                <span class="info-box-number">{{ $total }} @lang('word.donation') </span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                    <!-- /.col -->
                </div>
            </div>
            <!-- /.card-body -->

        </div>
        <!-- /.card -->
    </div> <!-- /.col -->

</div>
