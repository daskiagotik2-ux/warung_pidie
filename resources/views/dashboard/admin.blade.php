@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<section class="admin-page">
    <div class="container">
        <header class="admin-page-header">
            <div>
                <span class="section-kicker"><i class="bi bi-shield-check"></i> Pusat kendali</span>
                <h1>Dashboard Admin</h1>
                <p>Selamat datang, {{ auth()->user()->name }}. Kelola aktivitas Warung Digital Pidie dari satu tempat.</p>
                <span class="admin-today"><i class="bi bi-calendar3"></i> {{ now()->format('d M Y') }}</span>
            </div>
            <div class="admin-quick-actions">
                <a href="{{ route('admin.products') }}" class="btn btn-outline-navy"><i class="bi bi-box-seam"></i> Kelola Produk</a>
                <a href="{{ route('admin.categories') }}#create-category" class="btn btn-gold"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>
                <a href="{{ route('admin.stores') }}" class="btn btn-outline-navy"><i class="bi bi-shop"></i> Kelola Toko</a>
            </div>
        </header>
        <div class="admin-workspace">
            <x-admin-navigation active="dashboard" />
            <main class="admin-page-content">
                <div class="admin-stat-grid">
                    <a href="{{ route('admin.users') }}" class="admin-stat-card"><span class="admin-stat-icon"><i class="bi bi-people"></i></span><span class="admin-stat-label">Total pengguna</span><strong>{{ $userCount }}</strong><span class="admin-stat-link">Kelola pengguna <i class="bi bi-arrow-right"></i></span></a>
                    <a href="{{ route('admin.stores') }}" class="admin-stat-card"><span class="admin-stat-icon"><i class="bi bi-shop"></i></span><span class="admin-stat-label">Penjual UMKM</span><strong>{{ $sellerCount }}</strong><span class="admin-stat-link">Lihat penjual <i class="bi bi-arrow-right"></i></span></a>
                    <a href="{{ route('admin.products') }}" class="admin-stat-card"><span class="admin-stat-icon"><i class="bi bi-box-seam"></i></span><span class="admin-stat-label">Total produk</span><strong>{{ $productCount }}</strong><span class="admin-stat-link">Kelola produk <i class="bi bi-arrow-right"></i></span></a>
                    <a href="{{ route('admin.categories') }}" class="admin-stat-card"><span class="admin-stat-icon"><i class="bi bi-grid"></i></span><span class="admin-stat-label">Kategori</span><strong>{{ $categoryCount }}</strong><span class="admin-stat-link">Kelola kategori <i class="bi bi-arrow-right"></i></span></a>
                    <a href="{{ route('admin.stores') }}" class="admin-stat-card"><span class="admin-stat-icon"><i class="bi bi-shop-window"></i></span><span class="admin-stat-label">Toko</span><strong>{{ $storeCount }}</strong><span class="admin-stat-link">Kelola toko <i class="bi bi-arrow-right"></i></span></a>
                    <a href="{{ route('admin.orders') }}" class="admin-stat-card"><span class="admin-stat-icon"><i class="bi bi-receipt"></i></span><span class="admin-stat-label">Pesanan</span><strong>{{ $orderCount }}</strong><span class="admin-stat-link">Kelola pesanan <i class="bi bi-arrow-right"></i></span></a>
                </div>

                <div class="admin-dashboard-grid">
                    <section class="admin-panel admin-orders-panel">
                        <div class="admin-panel-heading">
                            <div><span class="section-kicker">Transaksi</span><h2>Pesanan Terbaru</h2><p>Lima pesanan terakhir yang tercatat.</p></div>
                            <a class="text-link" href="{{ route('admin.orders') }}">Semua pesanan <i class="bi bi-arrow-right"></i></a>
                        </div>
                        <div class="table-responsive">
                            <table class="table admin-orders-table">
                                <thead><tr><th>Nomor pesanan</th><th>Pembeli</th><th>Total</th><th>Status</th></tr></thead>
                                <tbody>
                                    @forelse($recentOrders->take(5) as $order)
                                        <tr>
                                            <td><a href="{{ route('orders.show', $order) }}" class="admin-order-number">{{ $order->order_number }}</a><small>{{ $order->created_at->format('d M Y') }}</small></td>
                                            <td>{{ $order->user->name }}</td>
                                            <td>Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                                            <td><span class="status-pill status-{{ $order->status }}">{{ ['pending' => 'Menunggu', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'][$order->status] ?? ucfirst($order->status) }}</span></td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4"><div class="admin-empty-state"><i class="bi bi-receipt"></i><b>Belum ada pesanan</b><span>Pesanan akan muncul setelah pembeli menyelesaikan checkout.</span></div></td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </section>
                    <aside class="admin-panel admin-chart-panel">
                        <div class="admin-panel-heading"><div><span class="section-kicker">Performa</span><h2>Ringkasan Penjualan</h2><p>Nilai pesanan yang berstatus selesai.</p></div></div>
                        @if($salesByMonth->isNotEmpty())
                            <canvas id="salesChart" height="210" aria-label="Grafik penjualan bulanan" role="img"></canvas>
                        @else
                            <div class="admin-empty-state"><i class="bi bi-bar-chart"></i><b>Belum ada data penjualan</b><span>Grafik terisi saat ada pesanan selesai.</span></div>
                        @endif
                    </aside>
                </div>
                <div class="admin-capability-note"><i class="bi bi-info-circle"></i><span><b>Informasi pengelolaan toko</b><small>Fitur persetujuan atau penolakan toko belum tersedia. Menu Penjual / Toko saat ini digunakan untuk melihat, mengubah, dan mengelola data toko.</small></span><a href="{{ route('admin.stores') }}">Buka Toko <i class="bi bi-arrow-right"></i></a></div>
            </main>
        </div>
    </div>
</section>
@endsection
@push('scripts')
@if($salesByMonth->isNotEmpty())
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const sales = @json($salesByMonth);
    const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const salesCanvas = document.getElementById('salesChart');
    if (salesCanvas && window.Chart) {
        const chartTextColor = () => getComputedStyle(document.documentElement).getPropertyValue('--text-secondary').trim();
        const chartGridColor = () => document.documentElement.dataset.theme === 'dark' ? 'rgba(182,194,210,.16)' : 'rgba(18,39,77,.08)';
        const salesChart = new Chart(salesCanvas, {
            type: 'bar',
            data: {
                labels: sales.map((item) => monthNames[Number(item.month) - 1] ?? item.month),
                datasets: [{ label: 'Total penjualan (Rp)', data: sales.map((item) => item.total), backgroundColor: '#e5a914', hoverBackgroundColor: '#c99512', borderRadius: 7, maxBarThickness: 28 }],
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: chartTextColor() } },
                    y: { beginAtZero: true, grid: { color: chartGridColor() }, ticks: { color: chartTextColor(), callback: (value) => `Rp${new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value) }` } },
                },
            },
        });
        document.addEventListener('themechange', () => {
            salesChart.options.scales.x.ticks.color = chartTextColor();
            salesChart.options.scales.y.ticks.color = chartTextColor();
            salesChart.options.scales.y.grid.color = chartGridColor();
            salesChart.update('none');
        });
    }
</script>
@endif
@endpush
