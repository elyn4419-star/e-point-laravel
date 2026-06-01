@extends('layouts.app')

@section('title', 'Dashboard BK - E-Point SMK N 1 Pangkalan Kerinci')

@section('page-header', 'Dashboard Bimbingan Konseling')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard BK</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>450</h3>
                    <p>Total Siswa</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>128</h3>
                    <p>Total Pelanggaran</p>
                </div>
                <div class="icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>15</h3>
                    <p>Siswa Bermasalah</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>85%</h3>
                    <p>Tingkat Kehadiran</p>
                </div>
                <div class="icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Grafik Pelanggaran per Kelas</h3>
                </div>
                <div class="card-body">
                    <canvas id="violationByClassChart" style="min-height: 300px; height: 300px;"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Kategori Pelanggaran</h3>
                </div>
                <div class="card-body">
                    <canvas id="violationCategoryChart" style="min-height: 300px; height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Top 10 Siswa dengan Poin Pelanggaran Tertinggi</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Total Poin</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>12345</td>
                                <td>Ahmad Rizki</td>
                                <td>XII RPL 1</td>
                                <td><span class="badge badge-danger">350</span></td>
                                <td><span class="badge badge-danger">Kritis</span></td>
                                <td>
                                    <button class="btn btn-sm btn-info">Detail</button>
                                    <button class="btn btn-sm btn-primary">Konseling</button>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>12346</td>
                                <td>Budi Santoso</td>
                                <td>XI RPL 2</td>
                                <td><span class="badge badge-warning">280</span></td>
                                <td><span class="badge badge-warning">Perhatian</span></td>
                                <td>
                                    <button class="btn btn-sm btn-info">Detail</button>
                                    <button class="btn btn-sm btn-primary">Konseling</button>
                                </td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>12347</td>
                                <td>Citra Dewi</td>
                                <td>X RPL 1</td>
                                <td><span class="badge badge-warning">250</span></td>
                                <td><span class="badge badge-warning">Perhatian</span></td>
                                <td>
                                    <button class="btn btn-sm btn-info">Detail</button>
                                    <button class="btn btn-sm btn-primary">Konseling</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(function () {
        var ctx1 = document.getElementById('violationByClassChart').getContext('2d');
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: ['X RPL 1', 'X RPL 2', 'XI RPL 1', 'XI RPL 2', 'XII RPL 1', 'XII RPL 2'],
                datasets: [{
                    label: 'Jumlah Pelanggaran',
                    data: [25, 30, 18, 22, 35, 28],
                    backgroundColor: 'rgba(220, 53, 69, 0.7)',
                    borderColor: 'rgba(220, 53, 69, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        var ctx2 = document.getElementById('violationCategoryChart').getContext('2d');
        new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: ['Kedisiplinan', 'Kesopanan', 'Kebersihan', 'Akademik', 'Lainnya'],
                datasets: [{
                    data: [45, 25, 15, 10, 5],
                    backgroundColor: [
                        'rgba(220, 53, 69, 0.8)',
                        'rgba(255, 193, 7, 0.8)',
                        'rgba(40, 167, 69, 0.8)',
                        'rgba(23, 162, 184, 0.8)',
                        'rgba(108, 117, 125, 0.8)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    });
</script>
@endpush