@extends('admins.layouts.master')
@section('title', 'Dashboard')

@section('content')
    <div class="row mb-2">
        <div class="col-md-5">
            <label for="start">Start Date</label>
            <input type="date" class="form-control" name="start" id="start">
        </div>
        <div class="col-md-5">
            <label for="end">End Date</label>
            <input type="date" class="form-control" name="end" id="end">
        </div>
        <div class="col-md-2">
            <br>
            <button type="button" onclick="dateSearching()" class="btn btn-info">Search</button>
        </div>
    </div>
    <div class="row match-height">
        <!-- Left: Graph Chart -->
        <div class="col-md-8">
            <div class="card py-2 px-1">
                <canvas id="myGraphChart" height="350"></canvas>
            </div>
        </div>

        <!-- Right: Pie Chart -->
        <div class="col-md-4">
            <div class="card py-2 px-1">
                <canvas id="myPieChart" height="350"></canvas>
            </div>
        </div>
    </div>
    <div class="content-body" id="dashboard-analytics"></div>


@endsection


@push('css')
    <link rel="stylesheet" type="text/css"
        href="{{ asset('backends/app-assets/vendors/css/pickers/flatpickr/flatpickr.min.css') }}">

    <style>
        .card-congratulation-medal:hover {
            background-color: #38d0f696;
            transition: all 3s;
        }

        .card-congratulation-medal {
            transition: all 3s;
        }
    </style>
@endpush
@push('js')
    <script src="{{ asset('backends/app-assets/js/scripts/charts/chart-chartjs.js') }}"></script>
    <script src="{{ asset('backends/app-assets/vendors/js/charts/chart.min.js') }}"></script>
    <script src="{{ asset('backends/app-assets/vendors/js/pickers/flatpickr/flatpickr.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.min.js"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> --}}
    <script>
        const orderData = @json($orderCounts); // Laravel array to JS
    </script>
    <script>
        // Bar Chart (12 months)
        const graphCtx = document.getElementById('myGraphChart').getContext('2d');

        const monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
            'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
        ];

        const monthlyData = orderData; // Laravel থেকে আসা data

        const colorSet = [
            'rgba(255, 99, 132, 0.6)',
            'rgba(54, 162, 235, 0.6)',
            'rgba(255, 206, 86, 0.6)',
            'rgba(75, 192, 192, 0.6)',
            'rgba(153, 102, 255, 0.6)',
            'rgba(255, 159, 64, 0.6)',
            'rgba(199, 199, 199, 0.6)',
            'rgba(83, 102, 255, 0.6)',
            'rgba(255, 102, 255, 0.6)',
            'rgba(102, 255, 204, 0.6)',
            'rgba(255, 204, 102, 0.6)',
            'rgba(102, 153, 255, 0.6)'
        ];

        const borderColors = colorSet.map(color => color.replace('0.6', '1'));

        new Chart(graphCtx, {
            type: 'bar',
            data: {
                labels: monthLabels,
                datasets: [{
                        type: 'bar',
                        label: 'Orders',
                        data: monthlyData,
                        backgroundColor: colorSet,
                        borderColor: borderColors,
                        borderWidth: 1
                    },
                    {
                        type: 'line',
                        label: 'Order Trend',
                        data: monthlyData,
                        borderColor: 'rgba(0, 0, 0, 0.7)',
                        backgroundColor: 'rgba(0, 0, 0, 0.1)',
                        fill: false,
                        tension: 0.3,
                        pointBackgroundColor: 'rgba(0, 0, 0, 0.7)',
                        pointBorderColor: '#fff'
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        // Pie Chart - Right Side
        const pieCtx = document.getElementById('myPieChart').getContext('2d');
        new Chart(pieCtx, {
            type: 'pie',
            data: {
                labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
                datasets: [{
                    label: 'Votes',
                    data: [12, 19, 3, 5, 2, 3],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.6)',
                        'rgba(54, 162, 235, 0.6)',
                        'rgba(255, 206, 86, 0.6)',
                        'rgba(75, 192, 192, 0.6)',
                        'rgba(153, 102, 255, 0.6)',
                        'rgba(255, 159, 64, 0.6)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>

    <script>
        function loadBrandSection() {
            $.ajax({
                url: "{{ route('admin.dashboard.analytics') }}",
                type: 'GET',
                success: function(view) {
                    $("#dashboard-analytics").html(view);

                },
                error: function(err) {
                    console.log('Error:', err);
                }
            });
        }

        loadBrandSection();
    </script>


    <script>
        function dateSearching() {

            start = $("#start").val();
            end = $("#end").val();
            url = "{{ route('admin.dashboard.analytics') }}" + '?start=' + start + '&end=' + end;

            $.ajax({
                url: url,
                type: 'GET',
                success: function(view) {
                    $("#dashboard-analytics").html(view);

                },
                error: function(err) {
                    console.log('Error:', err);
                }
            });
        }
    </script>
@endpush
