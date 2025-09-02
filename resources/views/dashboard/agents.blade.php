<x-layouts.app title="Dashboard">
   <div class="container-fluid">
                    <div class="mb-3">
                        <h3 class="fw-bold fs-4 mb-3">Agent Dashboard</h3>
                        <!-- rows -->
                        <div class="row">
                            <div class="col-12 col-md-6 offset-md-3">
                                <div class="card shadow-sm border-0 text-center">
                                <div class="card-body py-5">
                                    <h5 class="text-muted fw-semibold mb-3">
                                    Registered Drivers
                                    </h5>
                                    <h1 class="display-4 fw-bold text-secondary">
                                     {{ $myDriverCount }}
                                    </h1>
                                    <p class="text-muted mb-0">
                                    Total drivers registered under your account
                                    </p>
                                </div>
                                </div>
                            </div>
                            </div>

                        <h3 class="fw-bold fs-4 my-3">Driver Registration Overview
                        </h3>
                           <!-- Graph/Chart Placeholder -->
                        <div class="row g-4">
                        <!-- <h5 class="mb-3">Driver Registration Overview</h5> -->
                        <div class="col-md-6">
                            <div class="card p-3">
                                <h5>Drivers Performance</h5>
                                <canvas id="performanceChart"></canvas>
                            </div>
                        </div>

                    <!-- Drivers Payment Trend -->
                        <div class="col-md-6">
                        <div class="card p-3">
                            <h5>Drivers Payment Trend</h5>
                            <canvas id="paymentTrendChart"></canvas>
                        </div>
                        </div>

                    </div>
                </div>

                
</x-layouts.app>
