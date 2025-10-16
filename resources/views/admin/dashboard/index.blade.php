@extends('layouts.admin.master')
@section('title', 'Dashboard')

@section('main')
<div class="min-h-screen bg-gray-50 p-6">
    <!-- Header -->
    <header class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Admin Dashboard</h1>
            <p class="text-gray-500">Welcome back, {{ Auth::user()->name ?? 'Admin' }} 👋</p>
        </div>
        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
            + Add New
        </button>
    </header>

    <!-- Stats Cards -->
    <div class="grid gap-6 mb-8 md:grid-cols-2 lg:grid-cols-4">
        <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Users</p>
                    <h3 class="text-2xl font-bold text-gray-800">1,245</h3>
                </div>
                <span class="p-3 bg-blue-100 text-blue-600 rounded-full">
                    <i class="fa-solid fa-users"></i>
                </span>
            </div>
        </div>

        <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Revenue</p>
                    <h3 class="text-2xl font-bold text-gray-800">$54,300</h3>
                </div>
                <span class="p-3 bg-green-100 text-green-600 rounded-full">
                    <i class="fa-solid fa-dollar-sign"></i>
                </span>
            </div>
        </div>

        <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Orders</p>
                    <h3 class="text-2xl font-bold text-gray-800">342</h3>
                </div>
                <span class="p-3 bg-yellow-100 text-yellow-600 rounded-full">
                    <i class="fa-solid fa-cart-shopping"></i>
                </span>
            </div>
        </div>

        <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Feedback</p>
                    <h3 class="text-2xl font-bold text-gray-800">89%</h3>
                </div>
                <span class="p-3 bg-purple-100 text-purple-600 rounded-full">
                    <i class="fa-solid fa-chart-line"></i>
                </span>
            </div>
        </div>
    </div>

    <!-- Charts & Tables -->
    <div class="grid gap-6 lg:grid-cols-2">
        <!-- Chart Card -->
        <div class="p-6 bg-white rounded-xl shadow">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Sales Overview</h2>
            <canvas id="salesChart" height="150"></canvas>
        </div>

        <!-- Recent Activity Table -->
        <div class="p-6 bg-white rounded-xl shadow">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Recent Users</h2>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-500 text-sm border-b">
                        <th class="py-2">Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Date Joined</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-2 font-medium text-gray-800">Jane Doe</td>
                        <td>jane@example.com</td>
                        <td>Admin</td>
                        <td>Oct 12, 2025</td>
                    </tr>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-2 font-medium text-gray-800">John Smith</td>
                        <td>john@example.com</td>
                        <td>Editor</td>
                        <td>Oct 10, 2025</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="py-2 font-medium text-gray-800">Sarah Lee</td>
                        <td>sarah@example.com</td>
                        <td>Viewer</td>
                        <td>Oct 9, 2025</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('salesChart');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
            label: 'Sales',
            data: [1200, 1900, 3000, 2500, 3200, 4000],
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59,130,246,0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>
@endsection
