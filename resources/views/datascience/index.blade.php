@extends('layouts.default')
@section('title', 'Data Science & AI Intelligence Studio - RENDY PARFUME')
@section('content')

<style>
    .ds-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid rgba(35, 56, 118, 0.12);
        box-shadow: 0 8px 24px rgba(35, 56, 118, 0.06);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .ds-card:hover {
        box-shadow: 0 12px 30px rgba(35, 56, 118, 0.12);
    }
    .ds-stat-card {
        border-radius: 12px;
        padding: 20px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }
    .ds-stat-card::after {
        content: '';
        position: absolute;
        right: -15px;
        bottom: -15px;
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.12);
        border-radius: 50%;
    }
    .ds-gradient-1 { background: linear-gradient(135deg, #233876, #3b5cb8); }
    .ds-gradient-2 { background: linear-gradient(135deg, #0ba360, #1ee0ac); }
    .ds-gradient-3 { background: linear-gradient(135deg, #696cff, #a389d4); }
    .ds-gradient-4 { background: linear-gradient(135deg, #ff5e3a, #ff9966); }

    .nav-tabs .nav-link {
        font-weight: 700;
        color: #233876;
        border-radius: 8px 8px 0 0;
        padding: 12px 20px;
        border: 1px solid transparent;
    }
    .nav-tabs .nav-link.active {
        background-color: #ffffff;
        border-color: rgba(35, 56, 118, 0.15) rgba(35, 56, 118, 0.15) #ffffff;
        color: #233876 !important;
        border-top: 3px solid #233876;
    }
    .badge-ds {
        font-size: 0.75rem;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
    }
    .metric-value {
        font-size: 1.85rem;
        font-weight: 800;
        line-height: 1.1;
    }
    .metric-sub {
        font-size: 0.8rem;
        opacity: 0.9;
    }
    .cluster-tag {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.75rem;
    }
    .similarity-cell {
        font-weight: 700;
        text-align: center;
        border-radius: 6px;
        padding: 6px 2px;
    }
</style>

<div class="row mb-4">
    <div class="col-12">
        <div class="ds-card p-4 bg-white d-flex flex-wrap align-items-center justify-content-between">
            <div class="d-flex align-items-center mb-3 mb-md-0">
                <div class="avatar avatar-lg me-3" style="width: 58px; height: 58px;">
                    <span class="avatar-initial rounded-circle bg-label-primary d-flex align-items-center justify-content-center" style="background: rgba(35, 56, 118, 0.1) !important; color: #233876;">
                        <i class="bx bx-brain bx-md"></i>
                    </span>
                </div>
                <div>
                    <h3 class="mb-1" style="font-weight: 800; color: #233876;">Data Science & AI Intelligence Studio</h3>
                    <p class="mb-0 text-muted">Platform terintegrasi Machine Learning, Predictive Analytics, NLP, & Recommender System pada <strong>RENDY-PARFUME</strong></p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ URL::to('/datascience/report') }}" target="_blank" class="btn btn-outline-primary" style="border-color: #233876; color: #233876; font-weight: bold;">
                    <i class="bx bx-printer me-1"></i> Cetak Laporan PDF
                </a>
                <a href="{{ URL::to('/ai-fragrance-finder') }}" target="_blank" class="btn btn-primary" style="font-weight: bold;">
                    <i class="bx bx-bot me-1"></i> AI Fragrance Finder
                </a>
            </div>
        </div>
    </div>
</div>

<!-- TOP METRIC CARDS (ML SYSTEM HEALTH) -->
<div class="row mb-4">
    <div class="col-lg-3 col-sm-6 mb-3">
        <div class="ds-stat-card ds-gradient-1">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="metric-sub">TINGKAT DATA SCIENCE</span>
                <i class="bx bx-check-shield bx-sm"></i>
            </div>
            <div class="metric-value">{{ $overview['system_metrics']['data_science_level'] }}</div>
            <div class="metric-sub mt-2">6 Engine ML & AI Aktif 100%</div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <div class="ds-stat-card ds-gradient-2">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="metric-sub">FORECAST ACCURACY (R²)</span>
                <i class="bx bx-line-chart bx-sm"></i>
            </div>
            <div class="metric-value">{{ round($overview['system_metrics']['forecast_r2'] * 100, 1) }}%</div>
            <div class="metric-sub mt-2">R² Score: {{ $overview['system_metrics']['forecast_r2'] }} (Good Fit)</div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <div class="ds-stat-card ds-gradient-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="metric-sub">CLUSTERING QUALITY</span>
                <i class="bx bx-group bx-sm"></i>
            </div>
            <div class="metric-value">{{ $overview['system_metrics']['silhouette_score'] }}</div>
            <div class="metric-sub mt-2">K-Means Silhouette Index (k=4)</div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <div class="ds-stat-card ds-gradient-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="metric-sub">CUSTOMER CSAT INDEX</span>
                <i class="bx bx-smile bx-sm"></i>
            </div>
            <div class="metric-value">{{ $overview['system_metrics']['csat_index'] }}%</div>
            <div class="metric-sub mt-2">NLP Polarity Sentimen Positif</div>
        </div>
    </div>
</div>

<!-- TABS NAVIGATION FOR 6 ENGINES -->
<div class="row">
    <div class="col-12">
        <div class="nav-align-top mb-4">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-forecast">
                        <i class="bx bx-trending-up me-1"></i> 1. Sales & Demand Forecast
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-clustering">
                        <i class="bx bx-pie-chart-alt-2 me-1"></i> 2. Customer RFM & K-Means
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-sentiment">
                        <i class="bx bx-message-square-dots me-1"></i> 3. NLP Sentiment Analytics
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-apriori">
                        <i class="bx bx-cart-add me-1"></i> 4. Market Basket (Apriori)
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-similarity">
                        <i class="bx bx-dna me-1"></i> 5. Fragrance Similarity Matrix
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-anomaly">
                        <i class="bx bx-error-alt me-1"></i> 6. Anomaly & Churn Warning
                    </button>
                </li>
            </ul>

            <div class="tab-content ds-card p-4 mt-2">
                <!-- ========================================== -->
                <!-- TAB 1: PREDICTIVE FORECASTING -->
                <!-- ========================================== -->
                <div class="tab-pane fade show active" id="navs-forecast" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h4 class="mb-1" style="color: #233876; font-weight: 800;">Model Prediksi Tren Penjualan & Kebutuhan Stok</h4>
                            <p class="text-muted mb-0">Algoritma: Linear Trend Regression + Moving Average Seasonality + 95% Confidence Interval</p>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted fw-bold">Horizon:</span>
                            <select id="forecastDaysSelect" class="form-select form-select-sm" style="width: 140px; border-color: #233876;">
                                <option value="30" selected>30 Hari Depan</option>
                                <option value="60">60 Hari Depan</option>
                                <option value="90">90 Hari Depan</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-lg-8 mb-3">
                            <div class="p-3 border rounded bg-white">
                                <div id="salesForecastApexChart" style="min-height: 360px;"></div>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-3">
                            <div class="p-3 border rounded bg-light h-100">
                                <h5 class="fw-bold mb-3" style="color: #233876;"><i class="bx bx-info-circle me-1"></i> Metrik Kinerja Model</h5>
                                <ul class="list-group list-group-flush mb-3">
                                    <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0">
                                        <span>Koefisien Determinasi (R²)</span>
                                        <span class="badge bg-primary" id="r2Badge">{{ $overview['forecasting']['r2_score'] }}</span>
                                    </li>
                                    <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0">
                                        <span>Akurasi Model</span>
                                        <span class="badge bg-success" id="accBadge">{{ $overview['forecasting']['accuracy_percentage'] }}%</span>
                                    </li>
                                    <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0">
                                        <span>Root Mean Squared Error (RMSE)</span>
                                        <span class="fw-bold">Rp {{ number_format($overview['forecasting']['rmse']) }}</span>
                                    </li>
                                    <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0">
                                        <span>Arah Tren (Slope Regression)</span>
                                        <span class="badge bg-label-success">+Rp {{ number_format($overview['forecasting']['slope_trend']) }}/hari</span>
                                    </li>
                                    <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0">
                                        <span>Total Proyeksi Pendapatan</span>
                                        <span class="fw-bold text-primary" id="totalProjected">Rp {{ number_format($overview['forecasting']['total_projected_revenue']) }}</span>
                                    </li>
                                </ul>
                                <div class="alert alert-info py-2 px-3 mb-0" style="font-size: 0.85rem;">
                                    <strong>Insight Preskriptif:</strong> Penjualan menunjukkan tren naik (*bullish*). Disarankan untuk menambah persediaan botol ukuran 50ml dan bahan bibit EDP sebelum akhir pekan.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- INVENTORY SAFETY STOCK DEMAND FORECAST -->
                    <h5 class="fw-bold mb-3" style="color: #233876;"><i class="bx bx-cube me-1"></i> Prediksi Kebutuhan Stok Produk & Reorder Point (ROP)</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Produk Parfum</th>
                                    <th>Harga</th>
                                    <th>Total Terjual</th>
                                    <th>Laju Harian (Demand/day)</th>
                                    <th>Safety Stock</th>
                                    <th>Reorder Point (ROP)</th>
                                    <th>Status Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($overview['inventory_forecast'] as $inv)
                                <tr>
                                    <td>#{{ $inv['produk_id'] }}</td>
                                    <td class="fw-bold">{{ $inv['nama_produk'] }}</td>
                                    <td>Rp {{ number_format((float)$inv['harga']) }}</td>
                                    <td>{{ $inv['historical_sales_qty'] }} pcs</td>
                                    <td>{{ $inv['daily_demand_rate'] }} pcs/hari</td>
                                    <td>{{ $inv['safety_stock'] }} pcs</td>
                                    <td class="fw-bold text-primary">{{ $inv['reorder_point'] }} pcs</td>
                                    <td>
                                        @if($inv['stock_status'] == 'PERLU_RESTOK')
                                            <span class="badge bg-danger">PERLU RESTOK SEGERA</span>
                                        @elseif($inv['stock_status'] == 'WASPADA')
                                            <span class="badge bg-warning">WASPADA (MENIPIS)</span>
                                        @else
                                            <span class="badge bg-success">STOK AMAN</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- TAB 2: CUSTOMER RFM & K-MEANS CLUSTERING -->
                <!-- ========================================== -->
                <div class="tab-pane fade" id="navs-clustering" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h4 class="mb-1" style="color: #233876; font-weight: 800;">Segmentasi Pelanggan K-Means Berbasis RFM</h4>
                            <p class="text-muted mb-0">Fitur: Recency (R), Frequency (F), Monetary (M) | Algoritma: K-Means Clustering (k=4) | Evaluasi: Silhouette Score</p>
                        </div>
                        <span class="badge bg-primary" style="font-size: 0.85rem;">Silhouette Score: {{ $overview['clustering']['silhouette_score'] }}</span>
                    </div>

                    <!-- CLUSTER PERSONAS OVERVIEW CARDS -->
                    <div class="row mb-4">
                        @foreach($overview['clustering']['clusters'] as $cId => $cluster)
                        <div class="col-lg-3 col-sm-6 mb-3">
                            <div class="p-3 border rounded h-100 bg-white shadow-sm" style="border-top: 4px solid {{ $cluster['color'] }} !important;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="cluster-tag" style="background: rgba(35, 56, 118, 0.08); color: {{ $cluster['color'] }};">
                                        Cluster {{ $cId }}
                                    </span>
                                    <span class="fw-bold fs-5" style="color: {{ $cluster['color'] }};">{{ $cluster['count'] }} Pelanggan</span>
                                </div>
                                <h6 class="fw-bold mb-1" style="color: #233876;">{{ $cluster['name'] }}</h6>
                                <p class="text-muted small mb-2">{{ $cluster['description'] }}</p>
                                <div class="bg-light p-2 rounded small mb-2">
                                    <div><strong>Avg Recency:</strong> {{ $cluster['avg_recency'] }} hari</div>
                                    <div><strong>Avg Frequency:</strong> {{ $cluster['avg_frequency'] }}x beli</div>
                                    <div><strong>Avg Spending:</strong> Rp {{ number_format($cluster['avg_monetary']) }}</div>
                                </div>
                                <div class="small text-primary">
                                    <strong>Strategi AI:</strong> {{ $cluster['strategy'] }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- CLUSTER CHARTS & MEMBER LIST -->
                    <div class="row mb-4">
                        <div class="col-lg-6 mb-3">
                            <div class="p-3 border rounded bg-white">
                                <h6 class="fw-bold mb-3" style="color: #233876;">Distribusi Proporsi Cluster Pelanggan</h6>
                                <div id="clusterDonutChart" style="min-height: 300px;"></div>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-3">
                            <div class="p-3 border rounded bg-white">
                                <h6 class="fw-bold mb-3" style="color: #233876;">Rata-Rata Pengeluaran (Monetary) per Cluster</h6>
                                <div id="clusterMonetaryBarChart" style="min-height: 300px;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- CUSTOMER RFM TABLE -->
                    <h5 class="fw-bold mb-3" style="color: #233876;">Daftar Pelanggan & Hasil Klasifikasi Cluster</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="myTable-ds-cluster">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Recency (R)</th>
                                    <th>Frequency (F)</th>
                                    <th>Monetary (M)</th>
                                    <th>RFM Score</th>
                                    <th>Cluster Persona</th>
                                    <th>Aksi Retensi Otomatis</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($overview['clustering']['customers'] as $cust)
                                <tr>
                                    <td>#{{ $cust['customer_id'] }}</td>
                                    <td class="fw-bold">{{ $cust['nama'] }}</td>
                                    <td>{{ $cust['recency'] }} hari lalu</td>
                                    <td>{{ $cust['frequency'] }} transaksi</td>
                                    <td>Rp {{ number_format($cust['monetary']) }}</td>
                                    <td><span class="badge bg-label-primary">{{ $cust['rfm_score'] }}</span></td>
                                    <td>
                                        @php $cId = $cust['cluster_id']; @endphp
                                        <span class="badge" style="background: {{ $overview['clustering']['clusters'][$cId]['color'] }}; color: #fff;">
                                            {{ $cust['cluster_name'] }}
                                        </span>
                                    </td>
                                    <td class="small fw-semibold text-muted">
                                        {{ $overview['clustering']['clusters'][$cId]['retention_action'] }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- TAB 3: NLP SENTIMENT ANALYTICS -->
                <!-- ========================================== -->
                <div class="tab-pane fade" id="navs-sentiment" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h4 class="mb-1" style="color: #233876; font-weight: 800;">NLP Review Intelligence & Sentiment Analysis</h4>
                            <p class="text-muted mb-0">Ekstraksi Teks Leksikon Bahasa Indonesia, Compound Polarity Scoring, & Deteksi Kepuasan Pelanggan</p>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="badge bg-success fs-6">CSAT: {{ $overview['sentiment']['csat_index'] }}%</span>
                            <span class="badge bg-primary fs-6">Avg Polarity: {{ $overview['sentiment']['average_compound_score'] }}</span>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-lg-5 mb-3">
                            <div class="p-3 border rounded bg-white h-100">
                                <h6 class="fw-bold mb-3" style="color: #233876;">Distribusi Sentimen Ulasan</h6>
                                <div id="sentimentDonutChart" style="min-height: 250px;"></div>
                                <div class="d-flex justify-content-around text-center mt-3">
                                    <div>
                                        <div class="fs-5 fw-bold text-success">{{ $overview['sentiment']['positive_count'] }}</div>
                                        <div class="small text-muted">Positif ({{ $overview['sentiment']['positive_pct'] }}%)</div>
                                    </div>
                                    <div>
                                        <div class="fs-5 fw-bold text-warning">{{ $overview['sentiment']['neutral_count'] }}</div>
                                        <div class="small text-muted">Netral ({{ $overview['sentiment']['neutral_pct'] }}%)</div>
                                    </div>
                                    <div>
                                        <div class="fs-5 fw-bold text-danger">{{ $overview['sentiment']['negative_count'] }}</div>
                                        <div class="small text-muted">Negatif ({{ $overview['sentiment']['negative_pct'] }}%)</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7 mb-3">
                            <div class="p-3 border rounded bg-white h-100">
                                <h6 class="fw-bold mb-3" style="color: #233876;">Kata Kunci Teratas (Word Frequency & NLP Extract)</h6>
                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    @foreach($overview['sentiment']['top_keywords'] as $kw => $count)
                                        <span class="badge bg-label-primary p-2" style="font-size: 0.85rem; border: 1px solid rgba(35, 56, 118, 0.2);">
                                            <strong>{{ $kw }}</strong> <span class="badge bg-primary ms-1">{{ $count }}x</span>
                                        </span>
                                    @endforeach
                                </div>
                                <div class="alert alert-success py-2 px-3 small mb-0">
                                    <strong>Temuan Sentimen:</strong> Pelanggan paling banyak memuji aspek <em>"wangi"</em>, <em>"mewah"</em>, <em>"tahan lama"</em>, dan <em>"original"</em>. Masukan utama adalah perlunya perlindungan ekstra pada tutup botol kemasan spray.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- REVIEWS SENTIMENT TABLE -->
                    <h5 class="fw-bold mb-3" style="color: #233876;">Analisis Sentimen per Review Pelanggan</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="myTable-ds-review">
                            <thead class="table-light">
                                <tr>
                                    <th>Pelanggan</th>
                                    <th>Produk</th>
                                    <th>Rating</th>
                                    <th>Ulasan Teks</th>
                                    <th>Compound Score</th>
                                    <th>Klasifikasi Sentimen</th>
                                    <th>Kata Kunci Terdeteksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($overview['sentiment']['reviews'] as $rev)
                                <tr>
                                    <td class="fw-bold">{{ $rev['nama_pelanggan'] }}</td>
                                    <td>{{ $rev['nama_produk'] }}</td>
                                    <td>
                                        @for($i=1; $i<=5; $i++)
                                            <i class="fa fa-star {{ $i <= $rev['rating'] ? 'text-warning' : 'text-muted' }}" style="font-size: 0.75rem;"></i>
                                        @endfor
                                    </td>
                                    <td>"{{ $rev['raw_text'] }}"</td>
                                    <td class="fw-bold">{{ $rev['compound_score'] }}</td>
                                    <td>
                                        <span class="{{ $rev['badge'] }}">{{ $rev['sentiment'] }}</span>
                                    </td>
                                    <td>
                                        @foreach($rev['positive_keywords'] as $pk)
                                            <span class="badge bg-label-success small">{{ $pk }}</span>
                                        @endforeach
                                        @foreach($rev['negative_keywords'] as $nk)
                                            <span class="badge bg-label-danger small">{{ $nk }}</span>
                                        @endforeach
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- TAB 4: MARKET BASKET ANALYSIS (APRIORI) -->
                <!-- ========================================== -->
                <div class="tab-pane fade" id="navs-apriori" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h4 class="mb-1" style="color: #233876; font-weight: 800;">Market Basket Analysis (Algoritma Apriori)</h4>
                            <p class="text-muted mb-0">Aturan Asosiasi Pembelian Silang (Cross-Selling) | Parameter: Support, Confidence, Lift Ratio</p>
                        </div>
                        <span class="badge bg-primary" style="font-size: 0.85rem;">{{ $overview['market_basket']['rules_count'] }} Aturan Terbentuk</span>
                    </div>

                    <div class="alert alert-primary p-3 mb-4">
                        <div class="d-flex align-items-center">
                            <i class="bx bx-bulb bx-md me-2"></i>
                            <div>
                                <strong>Apa arti Lift Ratio?</strong> Lift > 1.0 menunjukkan bahwa kedua produk memiliki korelasi positif yang kuat saat dibeli bersamaan. Semakin tinggi angka Lift, semakin efektif produk tersebut digabungkan dalam paket bundling diskon.
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Antecedent (Produk Utama A)</th>
                                    <th></th>
                                    <th>Consequent (Produk Terkait B)</th>
                                    <th>Support (%)</th>
                                    <th>Confidence (%)</th>
                                    <th>Lift Ratio</th>
                                    <th>Rekomendasi Bundling / Merchandising</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($overview['market_basket']['all_rules'] as $rule)
                                <tr>
                                    <td class="fw-bold text-primary">{{ $rule['antecedent_name'] }}</td>
                                    <td class="text-center"><i class="bx bx-right-arrow-alt fs-4"></i></td>
                                    <td class="fw-bold text-success">{{ $rule['consequent_name'] }}</td>
                                    <td>{{ $rule['support_percentage'] }}%</td>
                                    <td>{{ $rule['confidence_percentage'] }}%</td>
                                    <td>
                                        <span class="badge bg-{{ $rule['lift'] >= 2.0 ? 'success' : ($rule['lift'] >= 1.25 ? 'primary' : 'warning') }} fs-6">
                                            {{ $rule['lift'] }}x
                                        </span>
                                    </td>
                                    <td class="small">{{ $rule['marketing_recommendation'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- TAB 5: FRAGRANCE SIMILARITY MATRIX -->
                <!-- ========================================== -->
                <div class="tab-pane fade" id="navs-similarity" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h4 class="mb-1" style="color: #233876; font-weight: 800;">Matriks Kemiripan Aroma (Cosine Similarity)</h4>
                            <p class="text-muted mb-0">Vektorisasi Accords (Citrus, Floral, Woody, Fresh, Sweet, Spicy, Oriental) & Cosine Distance</p>
                        </div>
                    </div>

                    <div class="table-responsive mb-4">
                        <table class="table table-bordered table-sm text-center">
                            <thead class="table-light">
                                <tr>
                                    <th style="text-align: left;">Produk Parfum</th>
                                    @foreach($similarityMatrix['products'] as $pId => $pName)
                                        <th style="font-size: 0.75rem; max-width: 110px;">{{ $pName }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($similarityMatrix['matrix'] as $rowId => $row)
                                <tr>
                                    <td style="text-align: left; font-weight: bold; font-size: 0.85rem;">{{ $row['product_name'] }}</td>
                                    @foreach($row['scores'] as $colId => $score)
                                        @php
                                            $val = round($score * 100);
                                            $bg = $val == 100 ? 'rgba(35, 56, 118, 0.15)' : ($val >= 80 ? 'rgba(30, 224, 172, 0.35)' : ($val >= 60 ? 'rgba(255, 171, 0, 0.25)' : 'rgba(0,0,0,0.03)'));
                                        @endphp
                                        <td class="similarity-cell" style="background: {{ $bg }};">
                                            {{ $score }}
                                        </td>
                                    @endforeach
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- TEST SIMILARITY EXPLORER -->
                    <div class="card p-3 bg-light border">
                        <h6 class="fw-bold mb-2" style="color: #233876;"><i class="bx bx-search-alt me-1"></i> Uji Coba Rekomendasi Kesamaan Aroma</h6>
                        <div class="row align-items-center">
                            <div class="col-md-6 mb-2 mb-md-0">
                                <select id="productSimSelect" class="form-select">
                                    @foreach($products as $prod)
                                        <option value="{{ $prod->id }}">{{ $prod->nama_produk }} (#{{ $prod->id }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <button type="button" id="btnTestSim" class="btn btn-primary">
                                    <i class="bx bx-play me-1"></i> Hitung Rekomendasi Serupa
                                </button>
                            </div>
                        </div>
                        <div id="simResultsContainer" class="mt-3 row"></div>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- TAB 6: ANOMALY & CHURN RISK -->
                <!-- ========================================== -->
                <div class="tab-pane fade" id="navs-anomaly" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h4 class="mb-1" style="color: #233876; font-weight: 800;">Deteksi Anomali Transaksi & Estimasi Risiko Churn</h4>
                            <p class="text-muted mb-0">Model: Z-Score Statistical Deviations, IQR Filtering, & Customer Inactivity Probability Decay</p>
                        </div>
                    </div>

                    <!-- ANOMALIES TABLE -->
                    <h5 class="fw-bold mb-3" style="color: #233876;"><i class="bx bx-shield-quarter me-1"></i> Anomali Transaksi Terdeteksi (Z-Score & IQR Outliers)</h5>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode Transaksi</th>
                                    <th>Pelanggan</th>
                                    <th>Tanggal</th>
                                    <th>Total Nilai Transaksi</th>
                                    <th>Z-Score</th>
                                    <th>Tingkat Deviasi</th>
                                    <th>Keterangan Diagnostik</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($overview['anomaly']['anomalies'] as $ano)
                                <tr>
                                    <td class="fw-bold">{{ $ano['kode_transaksi'] }}</td>
                                    <td>{{ $ano['nama_pelanggan'] }}</td>
                                    <td>{{ $ano['tgl_transaksi'] }}</td>
                                    <td class="fw-bold text-primary">Rp {{ number_format($ano['total_pembayaran']) }}</td>
                                    <td><span class="badge bg-label-warning">{{ $ano['z_score'] }}σ</span></td>
                                    <td><span class="badge bg-{{ $ano['severity'] == 'HIGH' ? 'danger' : 'warning' }}">{{ $ano['severity'] }}</span></td>
                                    <td class="small">{{ $ano['reason'] }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Semua transaksi berada dalam batas normal Z-Score (tidak ada anomali mencurigakan).</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- CHURN RISK TABLE -->
                    <h5 class="fw-bold mb-3" style="color: #233876;"><i class="bx bx-user-x me-1"></i> Estimasi Risiko Churn Pelanggan (Inactivity Decay)</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Hari Sejak Transaksi Terakhir</th>
                                    <th>Total Transaksi Historis</th>
                                    <th>Probabilitas Churn P(Churn)</th>
                                    <th>Tingkat Risiko</th>
                                    <th>Rekomendasi Win-Back</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($churnData as $churn)
                                <tr>
                                    <td>#{{ $churn['customer_id'] }}</td>
                                    <td class="fw-bold">{{ $churn['nama'] }}</td>
                                    <td>{{ $churn['days_inactive'] }} hari</td>
                                    <td>{{ $churn['total_transactions'] }}x</td>
                                    <td>
                                        <div class="progress" style="height: 14px;">
                                            <div class="progress-bar {{ $churn['churn_percentage'] > 60 ? 'bg-danger' : ($churn['churn_percentage'] > 35 ? 'bg-warning' : 'bg-success') }}" 
                                                 role="progressbar" style="width: {{ $churn['churn_percentage'] }}%;">
                                                {{ $churn['churn_percentage'] }}%
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="{{ $churn['badge'] }}">{{ $churn['risk_level'] }}</span></td>
                                    <td class="small">
                                        @if($churn['churn_percentage'] >= 70)
                                            Kirimkan kupon diskon 25% melalui WhatsApp untuk memancing pembelian kembali.
                                        @elseif($churn['churn_percentage'] >= 40)
                                            Kirimkan katalog wangi parfum terbaru yang relevan.
                                        @else
                                            Pelanggan aktif dan sehat (tidak perlu intervensi khusus).
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- SCRIPTS FOR APEXCHARTS AND INTERACTIVITY -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    // 1. DATA SCIENCE FORECAST APEXCHART
    const forecastData = @json($overview['forecasting']);

    let histDates = forecastData.historical.map(d => d.display_date);
    let histAmounts = forecastData.historical.map(d => d.amount);

    let foreDates = forecastData.forecast.map(d => d.display_date);
    let foreAmounts = forecastData.forecast.map(d => d.predicted_amount);
    let upperBounds = forecastData.forecast.map(d => d.upper_bound);
    let lowerBounds = forecastData.forecast.map(d => d.lower_bound);

    let allCategories = [...histDates, ...foreDates];
    let actualSeries = [...histAmounts, ...Array(foreDates.length).fill(null)];
    let predictedSeries = [...Array(histDates.length - 1).fill(null), histAmounts[histAmounts.length - 1], ...foreAmounts];
    let upperSeries = [...Array(histDates.length - 1).fill(null), histAmounts[histAmounts.length - 1], ...upperBounds];
    let lowerSeries = [...Array(histDates.length - 1).fill(null), histAmounts[histAmounts.length - 1], ...lowerBounds];

    let optionsForecast = {
        series: [
            { name: "Penjualan Historis", data: actualSeries, type: 'line' },
            { name: "Prediksi AI (Linear + Seasonality)", data: predictedSeries, type: 'line' },
            { name: "Batas Atas (95% CI)", data: upperSeries, type: 'line' },
            { name: "Batas Bawah (95% CI)", data: lowerSeries, type: 'line' }
        ],
        chart: {
            height: 350,
            type: 'line',
            toolbar: { show: true }
        },
        colors: ['#233876', '#1ee0ac', '#8bc34a', '#ff9800'],
        stroke: {
            width: [3, 3, 1.5, 1.5],
            dashArray: [0, 4, 3, 3],
            curve: 'smooth'
        },
        xaxis: {
            categories: allCategories,
            labels: { rotate: -45, rotateAlways: false }
        },
        yaxis: {
            labels: {
                formatter: function (val) {
                    return val ? "Rp " + (val / 1000).toFixed(0) + "k" : "";
                }
            }
        },
        legend: { position: 'top' },
        tooltip: {
            y: {
                formatter: function (val) {
                    return val ? "Rp " + new Intl.NumberFormat('id-ID').format(val) : "-";
                }
            }
        }
    };

    let chartForecast = new ApexCharts(document.querySelector("#salesForecastApexChart"), optionsForecast);
    chartForecast.render();

    // DYNAMIC FORECAST RECALCULATION
    document.getElementById('forecastDaysSelect').addEventListener('change', function () {
        let days = this.value;
        fetch("{{ URL::to('/api/datascience/forecast') }}?days=" + days)
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    let f = res.forecast;
                    let fDates = f.forecast.map(d => d.display_date);
                    let fAmts = f.forecast.map(d => d.predicted_amount);
                    let uAmts = f.forecast.map(d => d.upper_bound);
                    let lAmts = f.forecast.map(d => d.lower_bound);

                    let newCats = [...histDates, ...fDates];
                    let newActual = [...histAmounts, ...Array(fDates.length).fill(null)];
                    let newPred = [...Array(histDates.length - 1).fill(null), histAmounts[histAmounts.length - 1], ...fAmts];
                    let newUp = [...Array(histDates.length - 1).fill(null), histAmounts[histAmounts.length - 1], ...uAmts];
                    let newLow = [...Array(histDates.length - 1).fill(null), histAmounts[histAmounts.length - 1], ...lAmts];

                    chartForecast.updateOptions({
                        xaxis: { categories: newCats },
                        series: [
                            { name: "Penjualan Historis", data: newActual },
                            { name: "Prediksi AI (Linear + Seasonality)", data: newPred },
                            { name: "Batas Atas (95% CI)", data: newUp },
                            { name: "Batas Bawah (95% CI)", data: newLow }
                        ]
                    });

                    document.getElementById('totalProjected').innerText = "Rp " + new Intl.NumberFormat('id-ID').format(f.total_projected_revenue);
                }
            });
    });

    // 2. CLUSTERING DONUT CHART
    const clusterData = @json($overview['clustering']['clusters']);
    let clusterCounts = Object.values(clusterData).map(c => c.count);
    let clusterLabels = Object.values(clusterData).map(c => c.name);
    let clusterColors = Object.values(clusterData).map(c => c.color);

    let optionsCluster = {
        series: clusterCounts,
        labels: clusterLabels,
        colors: clusterColors,
        chart: { type: 'donut', height: 280 },
        legend: { position: 'bottom' }
    };
    new ApexCharts(document.querySelector("#clusterDonutChart"), optionsCluster).render();

    // 3. CLUSTER MONETARY BAR CHART
    let clusterMonetary = Object.values(clusterData).map(c => c.avg_monetary);
    let optionsClusterBar = {
        series: [{ name: 'Rata-rata Spending (Rp)', data: clusterMonetary }],
        chart: { type: 'bar', height: 280 },
        colors: ['#233876'],
        xaxis: { categories: clusterLabels },
        yaxis: {
            labels: {
                formatter: function (v) { return "Rp " + (v / 1000).toFixed(0) + "k"; }
            }
        }
    };
    new ApexCharts(document.querySelector("#clusterMonetaryBarChart"), optionsClusterBar).render();

    // 4. SENTIMENT DONUT CHART
    const sentimentData = @json($overview['sentiment']);
    let optionsSentiment = {
        series: [sentimentData.positive_count, sentimentData.neutral_count, sentimentData.negative_count],
        labels: ['Positif', 'Netral', 'Negatif'],
        colors: ['#1ee0ac', '#ffab00', '#ff3e1d'],
        chart: { type: 'donut', height: 250 },
        legend: { position: 'bottom' }
    };
    new ApexCharts(document.querySelector("#sentimentDonutChart"), optionsSentiment).render();

    // 5. TEST SIMILARITY EXPLORER INTERACTION
    document.getElementById('btnTestSim').addEventListener('click', function () {
        let pId = document.getElementById('productSimSelect').value;
        let container = document.getElementById('simResultsContainer');
        container.innerHTML = '<div class="col-12 text-center py-3"><div class="spinner-border text-primary" role="status"></div></div>';

        fetch("{{ URL::to('/api/datascience/similar') }}/" + pId)
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success' && res.recommendations.length > 0) {
                    let html = '';
                    res.recommendations.forEach(item => {
                        html += `
                            <div class="col-md-3 col-sm-6 mb-3">
                                <div class="card h-100 p-2 text-center border shadow-none">
                                    <div class="badge bg-success mb-2 align-self-center">Kecocokan: ${item.match_percentage}%</div>
                                    <h6 class="fw-bold mb-1 text-primary">${item.nama_produk}</h6>
                                    <div class="text-muted small mb-2">Rp ${new Intl.NumberFormat('id-ID').format(item.harga)}</div>
                                    <div class="d-flex justify-content-center gap-1 flex-wrap">
                                        ${item.top_accords.map(a => `<span class="badge bg-label-info" style="font-size:0.65rem;">${a}</span>`).join('')}
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    container.innerHTML = html;
                } else {
                    container.innerHTML = '<div class="col-12 text-muted">Tidak ada rekomendasi serupa.</div>';
                }
            });
    });
});
</script>

@endsection
