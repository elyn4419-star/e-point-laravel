@extends('layouts.app')

@section('title', 'Dashboard Siswa - E-Point SMK N 1 Pangkalan Kerinci')

@section('page-header', 'Dashboard Siswa')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard Siswa</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="info-box">
                <span class="info-box-icon bg-info"><i class="fas fa-user-graduate"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Poin</span>
                    <span class="info-box-number">750</span>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="info-box">
                <span class="info-box-icon bg-danger"><i class="fas fa-exclamation-triangle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Poin Pelanggaran</span>
                    <span class="info-box-number">150</span>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="info-box">
                <span class="info-box-icon bg-success"><i class="fas fa-trophy"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Poin Prestasi</span>
                    <span class="info-box-number">600</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Riwayat Pelanggaran</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Pelanggaran</th>
                                <th>Poin</th>
                                <th>Guru Pencatat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>2024-01-15</td>
                                <td>Terlambat datang</td>
                                <td><span class="badge badge-danger">-25</span></td>
                                <td>Budi Hartono</td>
                            </tr>
                            <tr>
                                <td>2024-01-20</td>
                                <td>Tidak memakai atribut lengkap</td>
                                <td><span class="badge badge-danger">-30</span></td>
                                <td>Siti Aminah</td>
                            </tr>
                            <tr>
                                <td>2024-02-01</td>
                                <td>Membuang sampah sembarangan</td>
                                <td><span class="badge badge-danger">-20</span></td>
                                <td>Budi Hartono</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Riwayat Prestasi</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Prestasi</th>
                                <th>Poin</th>
                                <th>Tingkat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>2024-01-10</td>
                                <td>Juara 1 Lomba Cerdas Cermat</td>
                                <td><span class="badge badge-success">+100</span></td>
                                <td>Sekolah</td>
                            </tr>
                            <tr>
                                <td>2024-01-25</td>
                                <td>Juara Harapan Lomba Pidato</td>
                                <td><span class="badge badge-success">+50</span></td>
                                <td>Kabupaten</td>
                            </tr>
                            <tr>
                                <td>2024-02-05</td>
                                <td>Best Student of The Month</td>
                                <td><span class="badge badge-success">+75</span></td>
                                <td>Sekolah</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Grafik Perkembangan Poin</h3>
                </div>
                <div class="card-body">
                    <canvas id="pointProgressChart" style="min-height: 400px; height: 400px;"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(function () {
        var ctx = document.getElementById('pointProgressChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [
                    {
                        label: 'Poin Prestasi',
                        data: [100, 150, 200, 250, 300, 350, 400, 450, 500, 550, 580, 600],
                        borderColor: 'rgba(40, 167, 69, 1)',
                        backgroundColor: 'rgba(40, 167, 69, 0.1)',
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Poin Pelanggaran',
                        data: [50, 45, 55, 60, 70, 75, 85, 90, 100, 110, 130, 150],
                        borderColor: 'rgba(220, 53, 69, 1)',
                        backgroundColor: 'rgba(220, 53, 69, 0.1)',
                        fill: true,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
</script>
@endpush