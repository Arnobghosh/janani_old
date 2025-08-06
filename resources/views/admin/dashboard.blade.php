@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page heading-->
    <div class="page-heading">
        <div class="page-breadcrumb">
            <h1 class="page-title">Dashboard</h1><br>
            {{-- @can('view category')
            <br><h1 class="page-title">Category</h1>
        @endcan --}}
        </div>
    </div>
    <!-- BEGIN: Page content-->
    <div>
        <style>
            .card-body {
                padding: 1rem !important;
            }

            .dbhr h4 {
                color: #ff33a6;
                margin-bottom: 0px;
            }

            .dbhr span {
                color: #ff33a6;
                /* margin-top: -27px; */
            }
        </style>

        <div class="row">



            <div class="row">
                @can('view main dashboard')
                {{-- <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-icons" style="background-color: #FF5733!important;">
                                <i class="ft-dollar-sign"></i>
                            </div>
                            <div class="d-content">
                                <h6 class="mb-2 font-14 text-muted font-weight-normal">Available Stock</h6>
                                <div class="h3 mb-0 font-weight-normal">{{ $availableStock ?? '0' }}</div>
                            </div>
                        </div>
                    </div>
                </div> --}}

                <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-icons" style="background-color: #33FF57!important;">
                                <i class="ft-briefcase"></i>
                            </div>
                            <div class="d-content">
                                <h6 class="mb-2 font-14 text-muted font-weight-normal">Stock Value</h6>
                                <div class="h3 mb-0 font-weight-normal">{{ $purchaseStockValue ?? '0' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-icons" style="background-color: #3357FF!important;">
                                <i class="ft-users"></i>
                            </div>
                            <div class="d-content">
                                <h6 class="mb-2 font-14 text-muted font-weight-normal">Sale Stock Value</h6>
                                <div class="h3 mb-0 font-weight-normal">{{ number_format($saleStockValue, 2) }}</div>
                            </div>
                        </div>
                    </div>
                </div> --}}


                {{-- <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-icons" style="background-color: #FF33A6!important;">
                                <i class="ft-user"></i>
                            </div>
                            <div class="d-content">
                                <h6 class="mb-2 font-14 text-muted font-weight-normal">Available Damage Stock</h6>
                                <div class="h3 mb-0 font-weight-normal">{{ $availableDamageStock ?? '0' }}</div>
                            </div>
                        </div>
                    </div>
                </div> --}}

                <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-icons" style="background-color: #57FF33!important;">
                                <i class="ft-dollar-sign"></i>
                            </div>
                            <div class="d-content">
                                <h6 class="mb-2 font-14 text-muted font-weight-normal">Damage Stock Value </h6>
                                <div class="h3 mb-0 font-weight-normal">{{ $availableDamageStockValue ?? '0' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-icons" style="background-color: #FF5733!important;">
                                <i class="ft-dollar-sign"></i>
                            </div>
                            <div class="d-content">
                                <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Customer Due</h6>
                                <div class="h3 mb-0 font-weight-normal">{{ $totalCustomerDue ?? '0' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-icons" style="background-color: #33FFBD!important;">
                                <i class="ft-dollar-sign"></i>
                            </div>
                            <div class="d-content">
                                <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Supplier Due</h6>
                                <div class="h3 mb-0 font-weight-normal">
                                    {{ $totalSupplierDue ?? '0' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-icons" style="background-color: #8C33FF!important;">
                                <i class="ft-dollar-sign"></i>
                            </div>
                            <div class="d-content">
                                <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Staff Collection</h6>
                                <div class="h3 mb-0 font-weight-normal">
                                    {{ number_format($todayStaffCollection, 2) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-icons" style="background-color: #8C33FF!important;">
                                <i class="ft-dollar-sign"></i>
                            </div>
                            <div class="d-content">
                                <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Staff Collection</h6>
                                <div class="h3 mb-0 font-weight-normal">
                                    {{ number_format($totalStaffCollection, 2) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-icons" style="background-color: #8C33FF!important;">
                                <i class="ft-dollar-sign"></i>
                            </div>
                            <div class="d-content">
                                <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Customer Collection</h6>
                                <div class="h3 mb-0 font-weight-normal">
                                    {{ number_format($todayCustomerCollection, 2) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-icons" style="background-color: #8C33FF!important;">
                                <i class="ft-dollar-sign"></i>
                            </div>
                            <div class="d-content">
                                <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Customer Collection</h6>
                                <div class="h3 mb-0 font-weight-normal">
                                    {{ number_format($totalCustomerCollection, 2) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-icons" style="background-color: #8C33FF!important;">
                                <i class="ft-dollar-sign"></i>
                            </div>
                            <div class="d-content">
                                <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Expense</h6>
                                <div class="h3 mb-0 font-weight-normal">
                                    {{ number_format($todayExpense, 2) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endcan

                @can('view bank balance')
                    <div class="col-12 col-md-12">
                    <div class="dbhr">
                        <h4>Bank Balance</h4>
                        <span>-----------------------------</span>
                    </div>
                </div>

                <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-icons" style="background-color: #8C33FF!important;">
                                <i class="ft-dollar-sign"></i>
                            </div>
                            <div class="d-content">
                                <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Cash Balance</h6>
                                <div class="h3 mb-0 font-weight-normal">
                                    {{ number_format($totalCashInHand, 2) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-icons" style="background-color: #8C33FF!important;">
                                <i class="ft-dollar-sign"></i>
                            </div>
                            <div class="d-content">
                                <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Bank Balance</h6>
                                <div class="h3 mb-0 font-weight-normal">
                                    {{ number_format($totalBankBalance, 2) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-icons" style="background-color: #8C33FF!important;">
                                <i class="ft-dollar-sign"></i>
                            </div>
                            <div class="d-content">
                                <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Mobile Bank Balance</h6>
                                <div class="h3 mb-0 font-weight-normal">
                                    {{ number_format($totalMobileBank, 2) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-icons" style="background-color: #8C33FF!important;">
                                <i class="ft-dollar-sign"></i>
                            </div>
                            <div class="d-content">
                                <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Balance</h6>
                                <div class="h3 mb-0 font-weight-normal">
                                    {{ number_format($totalMobileBank +$totalBankBalance + $totalCashInHand , 2) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endcan


                

                @can('view main dashboard')
                


                

                

                <div class="col-12 col-md-3 col-sm-6 col-lg-3 d-none">
                    <div class="card">
                        <div class="card-body d-flex align-items-center">
                            <div class="d-icons" style="background-color: #FF3367!important;">
                                <i class="ft-dollar-sign"></i>
                            </div>
                            <div class="d-content">
                                <h6 class="mb-2 font-14 text-muted font-weight-normal">TODAY PROFIT</h6>
                                <div class="h3 mb-0 font-weight-normal">
                                    0
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endcan

            </div>

        </div>


        <div class="row">
            @can('view daily sales data')
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card card-fullheight">
                        <div class="card-body">
                            <div id="chartContainer" style="height:350px;"></div>
                        </div>
                    </div>
                </div>
            @endcan

            @can('view monthly sale report')
            <div class="col-12 col-md-6 col-lg-6">
                <div class="card card-fullheight">
                    <div class="card-body">
                        <h5 class="box-title">Monthly Sale Reports</h5>
                        <canvas id="bar_chart" style="max-height:250px;"></canvas>
                    </div>
                </div>
            </div>
            @endcan

            @can('view last 8 days sale')
            <div class="col-12 col-md-6 col-lg-6">
                <div class="card card-fullheight">
                    <div class="card-body">
                        <h5 class="box-title">Last 8 Days Sale History</h5>
                        <canvas id="line_chart" style="max-height:250px;"></canvas>
                    </div>
                </div>
            </div>
            @endcan

            @can('view purchase history')
            <div class="col-12 col-md-6 col-lg-6">
                <div class="card card-fullheight">
                    <div class="card-body">
                        <h5 class="box-title">Purhcase History</h5>
                        <canvas id="purhcase_history" style="max-height:250px;"></canvas>
                    </div>
                </div>
            </div>
            @endcan


            @can('view sale history')
            <div class="col-12 col-md-6 col-lg-6">
                <div class="card card-fullheight">
                    <div class="card-body">
                        <h5 class="box-title">Sale History</h5>
                        <canvas id="transaction_history" style="max-height:250px;"></canvas>
                    </div>
                </div>
            </div>
            @endcan


        </div>


        
       

    </div><!-- END: Page content-->

    <div>

    </div><!-- END: Page content-->
@endsection
@section('script')
    <script>
        var monthlyData = @json($monthly_sales->pluck('monthly_total_sales')); // Pluck the sales data
        var monthlyProfit = @json($monthly_sales->pluck('monthly_sale_profit')); // Pluck the sales data
        var months = @json($monthly_sales->pluck('month_name')); // Pluck the month names
        var color = Chart.helpers.color;

        var config = {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                        label: 'Dataset 1',
                        backgroundColor: color(theme_color('primary')).rgbString(),
                        data: monthlyData
                    },
                    {
                        label: 'Dataset 2',
                        backgroundColor: theme_color('light'),
                        data: monthlyProfit
                    }
                ],
            },
            options: {
                responsive: true,
            }
        };
        var ctx = document.getElementById("bar_chart").getContext("2d");
        new Chart(ctx, config);

        // Extract dates, regular sales, and online sales from the fetched data
        var MonthNames = @json($monthNames); // Pluck the sales data
        var totalPurchaseAmount = @json($purchaseAmounts); // Pluck the sales data
        var totalPurchaseReturn = @json($returnAmounts); // Pluck the month names


        var configs = {
            type: 'bar',
            data: {
                labels: MonthNames,
                datasets: [{
                        label: 'Purchase',
                        backgroundColor: color(theme_color('primary')).rgbString(),
                        data: totalPurchaseReturn
                    },
                    {
                        label: 'Purchase Return + Delete',
                        backgroundColor: theme_color('light'),
                        data: totalPurchaseAmount
                    }
                ],
            },
            options: {
                responsive: true,
            }
        };
        var ctxs = document.getElementById("purhcase_history").getContext("2d");
        new Chart(ctxs, configs);
    </script>

    <script>
        $(function() {
            if ($('#donut_chart_1').length) {
                var ctx = document.getElementById("donut_chart_1").getContext("2d");
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ["In-Store Sales", 'Online Sales'],
                        datasets: [{
                            data: [0, {{ $total_online_sale }}],
                            backgroundColor: [
                                theme_color('primary'),
                                theme_color('danger'),
                                color(theme_color('primary')).alpha(0.4).rgbString(),
                            ],
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        legend: {
                            display: false
                        },
                        cutoutPercentage: 65,
                    }
                });
            }
        });
    </script>

    <script>
        window.onload = function() {

            var dataPoints = [];

            var options = {
                animationEnabled: true,
                theme: "light2",
                title: {
                    text: "Daily Sales Data"
                },
                axisX: {
                    valueFormatString: "DD MMM YYYY",
                },
                axisY: {
                    title: "BD",
                    titleFontSize: 24
                },
                data: [{
                    type: "spline",
                    yValueFormatString: "#,###.##",
                    dataPoints: dataPoints
                }]
            };

            function addData(data) {
                for (var i = 0; i < data.length; i++) {
                    dataPoints.push({
                        x: new Date(data[i].date),
                        y: data[i].units
                    });
                }
                $("#chartContainer").CanvasJSChart(options);
            }

            $.getJSON("{{ route('sale.lasteightdaysales') }}", addData);

            function updateChart(salesData) {
                // Extract dates, regular sales, and online sales from the fetched data
                const labels = salesData.map(sale => sale.day_name);
                const regularSales = salesData.map(sale => sale.online_sales);
                // const onlineSales = salesData.map(sale => sale.online_sales);

                // Chart.js configuration
                var ctx = document.getElementById("line_chart").getContext("2d");
                var config = {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                                label: 'Regular Sale',
                                data: regularSales,
                                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                fill: false,
                                borderDash: [5, 5],
                            },
                            // {
                            //     label: 'Online Sale',
                            //     data: onlineSales,
                            //     backgroundColor: 'rgba(255, 99, 132, 0.2)',
                            //     borderColor: 'rgba(255, 99, 132, 1)',
                            //     fill: false,
                            // }
                        ]
                    },
                    options: {
                        responsive: true,
                    }
                };
                new Chart(ctx, config);
            }

            $.getJSON("{{ route('sale.lasteightdayallsales') }}", updateChart);

            $.ajax({
                url: '{{ route('sale.last8dyassalesummery') }}', // Replace with your actual endpoint
                method: 'GET',
                success: function(data) {
                    // Process the data to prepare for the chart
                    var labels = data.map(item => item.day_name);
                    var regularSales = data.map(item => item.online_sales);
                    // var regularSales = data.map(item => item.online_sales);
                    var regularReturnSales = data.map(item => item.regular_return_sales);
                    // var onlineReturnSales = data.map(item => item.online_return_sales);
                    var regularDeleteSales = data.map(item => item.regular_delete_sales);
                    // var onlineDeleteSales = data.map(item => item.online_delete_sales);

                    // Now you can render the chart using the processed data
                    var ctx = document.getElementById("transaction_history").getContext("2d");
                    var config = {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                    label: 'Regular Sales',
                                    data: regularSales,
                                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                    borderColor: 'rgba(54, 162, 235, 1)',
                                    fill: false,
                                },
                                // {
                                //     label: 'Online Sales',
                                //     data: onlineSales,
                                //     backgroundColor: 'rgba(255, 99, 132, 0.2)',
                                //     borderColor: 'rgba(255, 99, 132, 1)',
                                //     fill: false,
                                // },
                                {
                                    label: 'Regular Return Sales',
                                    data: regularReturnSales,
                                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                    borderColor: 'rgba(75, 192, 192, 1)',
                                    fill: false,
                                },
                                // {
                                //     label: 'Online Return Sales',
                                //     data: onlineReturnSales,
                                //     backgroundColor: 'rgba(153, 102, 255, 0.2)',
                                //     borderColor: 'rgba(153, 102, 255, 1)',
                                //     fill: false,
                                // },
                                {
                                    label: 'Regular Delete Sales',
                                    data: regularDeleteSales,
                                    backgroundColor: 'rgba(255, 159, 64, 0.2)',
                                    borderColor: 'rgba(255, 159, 64, 1)',
                                    fill: false,
                                },
                                // {
                                //     label: 'Online Delete Sales',
                                //     data: onlineDeleteSales,
                                //     backgroundColor: 'rgba(255, 206, 86, 0.2)',
                                //     borderColor: 'rgba(255, 206, 86, 1)',
                                //     fill: false,
                                // },
                            ]
                        },
                        options: {
                            responsive: true,
                        }
                    };
                    new Chart(ctx, config);
                },
                error: function(error) {
                    console.error("Error fetching sales data", error);
                }
            });


        }
    </script>
    <script src="{{ URL::to('//cdn.canvasjs.com/jquery.canvasjs.min.js') }}"></script>

    <script>
        $('#low-stock-data').DataTable({
            processing: true,
            responsive: true,
            serverSide: true,
            destroy: true,
            ajax: {
                url: "{{ route('lowstock.data') }}",
                type: 'GET',
                cache: false,
                data: function(d) {


                }
            },
            columns: [{
                    data: 'id',
                    name: 'id'
                },
                {
                    data: 'product.product_name',
                    name: 'product.product_name'
                },
                // {
                //     data: 'serials',
                //     name: 'serials'
                // },
                {
                    data: 'purchase_price',
                    name: 'purchase_price'
                },
                {
                    data: 'available_stock',
                    name: 'available_stock'
                },
                {
                    data: 'total_value',
                    name: 'total_value'
                }
            ]
        });
    </script>
@endsection
