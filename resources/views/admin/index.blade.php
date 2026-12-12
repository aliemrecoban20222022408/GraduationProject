@extends('layouts.adminlayout')

@section('page-title', 'Dashboard')

@section('content')
    <h2 class="mb-4">Sales</h2>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="bg-white border rounded p-4">
                <div class="text-muted">Total sales</div>
                <div class="fs-3 fw-bold">$48,250</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="bg-white border rounded p-4">
                <div class="text-muted">Orders</div>
                <div class="fs-3 fw-bold">326</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="bg-white border rounded p-4">
                <div class="text-muted">Average order</div>
                <div class="fs-3 fw-bold">$148</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="bg-white border rounded p-4">
                <h3 class="h5 mb-3">Monthly sales</h3>
                <div style="height: 320px;">
                    <canvas id="monthlySalesChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="bg-white border rounded p-4">
                <h3 class="h5 mb-3">Sales by category</h3>
                <div style="height: 320px;">
                    <canvas id="categorySalesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
    <script>
        const salesOrange = '#f28b00';

        new Chart(document.getElementById('monthlySalesChart'), {
            type: 'bar',
            data: {
                labels: ['May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct'],
                datasets: [{
                    label: 'Sales ($)',
                    data: [6200, 7400, 6900, 9100, 8600, 10050],
                    backgroundColor: salesOrange,
                    borderRadius: 6,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: { beginAtZero: true },
                },
            },
        });

        new Chart(document.getElementById('categorySalesChart'), {
            type: 'doughnut',
            data: {
                labels: ['Accessories', 'Electronics', 'Laptops', 'Mobiles', 'Smart TV'],
                datasets: [{
                    data: [4200, 12800, 15600, 9800, 5850],
                    backgroundColor: ['#f28b00', '#f92400', '#484848', '#fd7e14', '#6c757d'],
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' },
                },
            },
        });
    </script>
@endpush
