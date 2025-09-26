@extends('userPanel.layouts.app')
@section('content')
    <div class="container-fluid">
        <canvas class="particles"></canvas>

        <!-- ========== Page Title Start ========== -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="mb-0">Dashboard</h4>
                </div>
            </div>
        </div>
        <!-- ========== Page Title End ========== -->


        <div class="row">
            <!-- Card 1 -->
            <div class="col-md-6 col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <h5 class="text-center mb-2">Today Charge Back</h5>
                            <div class="col-6">
                                <p class="text-muted mb-0 text-truncate">Rent</p>
                                <h3 class="text-dark mt-2 mb-0">₹ 78.8k</h3>
                            </div>
                            <div class="col-6">
                                <p class="text-muted mb-0 text-truncate">BBPS</p>
                                <h3 class="text-dark mt-2 mb-0">₹ 78.8k</h3>
                                <p><small class="text-muted p-1"></small></p>

                            </div>


                        </div>
                    </div>
                    <div id="chart01"></div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-md-6 col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <h5 class="text-center">Recent Transactions</h5>
                            <div class="col-6">
                                <p class="text-muted mb-0 text-truncate">Rent</p>
                                <h3 class="text-dark mt-2 mb-0">₹ 78.8k</h3>
                                <p><small class="text-muted">{{ date('Y-m-d H:i:s')}}</small></p>
                            </div>
                            <div class="col-6">
                                <p class="text-muted mb-0 text-truncate">BBPS</p>
                                <h3 class="text-dark mt-2 mb-0">₹ 78.8k</h3>
                                <p><small class="text-muted">{{ date('Y-m-d H:i:s')}}</small></p>
                            </div>
                        </div>
                    </div>
                    <div id="chart02"></div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-md-6 col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <h5 class="text-center">Refunds</h5>
                            <div class="col-6">
                                <p class="text-muted mb-0 text-truncate">Under Process</p>
                                <h3 class="text-dark mt-2 mb-0">₹ 78.8k</h3>
                            </div>
                            <div class="col-6">
                                <p class="text-muted mb-0 text-truncate">Refunded Amount</p>
                                <h3 class="text-dark mt-2 mb-0">₹ 78.8k</h3>
                                <p><small class="text-muted">Updated On Quaterly Based</small></p>
                            </div>
                        </div>
                    </div>
                    <div id="chart03"></div>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="page-title-box">
                <div class="form-group d-flex gap-2">
                    <label class="input_title me-2"></label>

                    <!-- Select Box -->
                    <div class="">
                        <select name="type_of_complaint" id="type_of_complaint" class="form-control form-select w-auto">
                            <option value="" disabled selected>--Date Range--</option>
                            <option value="today">Today</option>
                            <option value="7days">7 Days</option>
                            <option value="month">This Month</option>
                            <option value="custom">Custom</option>
                        </select>
                    </div>

                    <!-- Date Range Input (hidden initially) -->
                    <div class="">
                        <div id="custom-range-wrapper" style="display:none;width: 250px;">
                            <input class="form-control" placeholder="Date Range" type="text" name="from_date"
                                id="range-datepicker" readonly>
                        </div>
                    </div>
                </div>
                <ol class="breadcrumb mb-0">
                    <!-- Refresh Button -->
                    <button type="button" id="refresh-btn" class="topbar-button position-relative btn btn-sm btn-secondary">
                        <iconify-icon icon="solar:refresh-outline" class="fs-18 align-middle"></iconify-icon>
                    </button>
                    <span id="timer" class="fw-bold text-white fs-6 mt-1 m-1"></span>
                </ol>
            </div>
        </div>


        <div class="row">
            <div class="col-lg-6">
                <div class="card card-height-100">
                    <div class="card-header d-flex align-items-center justify-content-between gap-2">
                        <h4 class=" mb-0 flex-grow-1 mb-0">Revenue</h4>
                    </div>

                    <div class="card-body pt-0">
                        <div dir="ltr">
                            <div id="dash-performance-chart" class="apex-charts"></div>
                        </div>
                    </div>

                </div> <!-- end card-->
            </div> <!-- end col -->

            <div class="col-lg-6">
                <div class="card card-height-100">
                    <div class="card-header d-flex align-items-center justify-content-between gap-2">
                        <h4 class="card-title flex-grow-1 mb-0">Sales By Category</h4>
                    </div>

                    <div class="card-body">
                        <div dir="ltr">
                            <div id="conversions" class="apex-charts"></div>
                        </div>
                        <!-- end table-responsive-->
                    </div>

                </div> <!-- end card-->
            </div>

        </div>

    </div>
@endsection
@section('scripts')
    <!-- Vector Map Js -->
    <script src="{{ assets_url('userPanel/vendor/jsvectormap/js', 'jsvectormap.min.js') }}"></script>
    <script src="{{ assets_url('userPanel/vendor/jsvectormap/maps', 'world-merc.js') }}"></script>
    <script src="{{ assets_url('userPanel/vendor/jsvectormap/maps', 'world.js') }}"></script>

    <!-- Dashboard Js -->
    <script src="{{ assets_url('userPanel/js/pages', 'dashboard.js') }}"></script>

    <script>
        let elapsedSeconds = 0;
        const timerElement = document.getElementById("timer");

        function updateTimer() {
            let minutes = Math.floor(elapsedSeconds / 60);
            let seconds = elapsedSeconds % 60;
            timerElement.textContent = `Last updated : ${minutes}:${seconds < 10 ? "0" : ""}${seconds} ago`;
            elapsedSeconds++;
        }

        // start timer
        let timerInterval = setInterval(updateTimer, 1000);
        updateTimer(); // initial call

        // Refresh button
        document.getElementById("refresh-btn").addEventListener("click", function () {
            elapsedSeconds = 0; // reset timer
            // If you also want to reload the page:
            location.reload();
        });
    </script>

    <script>
        document.getElementById("range-datepicker").flatpickr({
            mode: "range"
        })
    </script>


    <script>
        const selectBox = document.getElementById("type_of_complaint");
        const customRangeWrapper = document.getElementById("custom-range-wrapper");

        selectBox.addEventListener("change", function () {
            if (this.value === "custom") {
                customRangeWrapper.style.display = "block";
            } else {
                customRangeWrapper.style.display = "none";
            }
        });
    </script>

@endsection