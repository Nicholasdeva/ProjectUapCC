@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
    <div class="page-heading">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-description">Ringkasan kondisi inventaris barang Anda hari ini.</p>
        </div>
        <div class="date-chip"><i class="bi bi-calendar3"></i>{{ now()->translatedFormat('d F Y') }}</div>
    </div>

    <section class="row g-3 mb-4" aria-label="Ringkasan inventaris">
        @foreach ($stats as $stat)
            <div class="col-12 col-sm-6 col-xl-3">
                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">{{ $stat['label'] }}</span>
                        <span class="stat-icon {{ $stat['tone'] }}"><i class="bi {{ $stat['icon'] }}"></i></span>
                    </div>
                    <div class="stat-value">{{ $stat['value'] }}</div>
                    <div class="stat-footnote">
                        @if ($stat['tone'] !== 'orange')
                            <i class="bi bi-arrow-up-right"></i>
                        @endif
                        {{ $stat['change'] }}
                    </div>
                </article>
            </div>
        @endforeach
    </section>

    <section class="row g-3 mb-4">
        <div class="col-12 col-xl-7">
            <article class="panel">
                <div class="panel-heading">
                    <div>
                        <h2 class="panel-title">Ringkasan Stok</h2>
                        <p class="panel-subtitle">Pergerakan stok barang selama 6 bulan terakhir</p>
                    </div>
                    <span class="chart-legend"><span class="legend-dot"></span>Total stok</span>
                </div>
                <div class="chart-wrap">
                    <svg viewBox="0 0 700 250" role="img" aria-labelledby="chartTitle chartDescription" preserveAspectRatio="none">
                        <title id="chartTitle">Grafik ringkasan stok barang</title>
                        <desc id="chartDescription">Grafik dummy jumlah stok dari Januari hingga Juni.</desc>
                        <defs>
                            <linearGradient id="stock-fill" x1="0" x2="0" y1="0" y2="1">
                                <stop offset="0%" stop-color="#557dc6" stop-opacity=".18"/>
                                <stop offset="100%" stop-color="#557dc6" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                        <line class="chart-grid" x1="48" y1="28" x2="690" y2="28"/>
                        <line class="chart-grid" x1="48" y1="76" x2="690" y2="76"/>
                        <line class="chart-grid" x1="48" y1="124" x2="690" y2="124"/>
                        <line class="chart-grid" x1="48" y1="172" x2="690" y2="172"/>
                        <text class="chart-axis" x="5" y="32">1.600</text>
                        <text class="chart-axis" x="5" y="80">1.400</text>
                        <text class="chart-axis" x="5" y="128">1.200</text>
                        <text class="chart-axis" x="5" y="176">1.000</text>
                        <path class="chart-area" d="M58 157 L181 130 L304 143 L427 91 L550 105 L673 52 L673 190 L58 190 Z"/>
                        <path class="chart-line" d="M58 157 L181 130 L304 143 L427 91 L550 105 L673 52"/>
                        <circle class="chart-point" cx="58" cy="157" r="4"/>
                        <circle class="chart-point" cx="181" cy="130" r="4"/>
                        <circle class="chart-point" cx="304" cy="143" r="4"/>
                        <circle class="chart-point" cx="427" cy="91" r="4"/>
                        <circle class="chart-point" cx="550" cy="105" r="4"/>
                        <circle class="chart-point" cx="673" cy="52" r="4"/>
                        <text class="chart-axis" x="48" y="221">Jan</text>
                        <text class="chart-axis" x="171" y="221">Feb</text>
                        <text class="chart-axis" x="294" y="221">Mar</text>
                        <text class="chart-axis" x="417" y="221">Apr</text>
                        <text class="chart-axis" x="540" y="221">Mei</text>
                        <text class="chart-axis" x="663" y="221">Jun</text>
                    </svg>
                </div>
            </article>
        </div>

        <div class="col-12 col-xl-5">
            <article class="panel">
                <div class="panel-heading">
                    <div>
                        <h2 class="panel-title">Aktivitas Terbaru</h2>
                        <p class="panel-subtitle">Pembaruan transaksi inventaris terkini</p>
                    </div>
                    <a class="small text-secondary" href="{{ route('products.index') }}">Lihat barang</a>
                </div>
                <div class="activity-list">
                    @foreach ($activities as $activity)
                        <div class="activity-item">
                            <span class="activity-icon {{ $activity['tone'] }}">
                                <i class="bi {{ $activity['tone'] === 'green' ? 'bi-arrow-down-left' : 'bi-arrow-up-right' }}"></i>
                            </span>
                            <div>
                                <div class="activity-product">{{ $activity['name'] }}</div>
                                <div class="activity-meta">{{ $activity['type'] }} &middot; {{ $activity['time'] }}</div>
                            </div>
                            <span class="activity-quantity {{ $activity['tone'] }}">{{ $activity['quantity'] }}</span>
                        </div>
                    @endforeach
                </div>
            </article>
        </div>
    </section>
@endsection
