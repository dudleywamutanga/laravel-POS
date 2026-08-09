@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h2 class="mb-4">Dashboard</h2>
    <p class="text-muted">Overview of current stock and product activity.</p>

    <div class="row mt-4">
        <div class="col-md-4">
            <p>Stock Status</p>
            <canvas id="stockStatusChart"></canvas>
        </div>
        <div class="col-md-4">
            <p>Products by Category</p>
            <canvas id="categoryChart"></canvas>
        </div>
        <div class="col-md-4">
            <p>Stock In vs Out</p>
            <canvas id="movementChart"></canvas>
        </div>
    </div>

    <script>
        new Chart(document.getElementById('stockStatusChart'), {
            type: 'pie',
            data: {
                labels: ['In Stock', 'Low Stock'],
                datasets: [{ data: [70, 30], backgroundColor: ['#28a745', '#dc3545'] }]
            }
        });

        new Chart(document.getElementById('categoryChart'), {
            type: 'pie',
            data: {
                labels: ['Electronics', 'Groceries', 'Other'],
                datasets: [{ data: [40, 35, 25], backgroundColor: ['#2f89fc', '#ffc107', '#6c757d'] }]
            }
        });

        new Chart(document.getElementById('movementChart'), {
            type: 'pie',
            data: {
                labels: ['Stock In', 'Stock Out'],
                datasets: [{ data: [60, 40], backgroundColor: ['#17a2b8', '#fd7e14'] }]
            }
        });
    </script>
@endsection