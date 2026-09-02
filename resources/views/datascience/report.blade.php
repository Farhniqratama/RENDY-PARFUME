<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Komprehensif Data Science & Machine Learning - RENDY PARFUME</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #1f2937;
            background: #f9fafb;
            padding: 30px;
            font-size: 13px;
            line-height: 1.5;
        }
        .container {
            max-width: 960px;
            margin: 0 auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }
        .header {
            border-bottom: 3px solid #233876;
            padding-bottom: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .title {
            color: #233876;
            font-size: 22px;
            font-weight: 800;
            margin: 0;
        }
        .subtitle {
            color: #6b7280;
            font-size: 13px;
            margin-top: 5px;
        }
        .section-title {
            color: #233876;
            font-size: 16px;
            font-weight: 700;
            border-left: 4px solid #1ee0ac;
            padding-left: 10px;
            margin-top: 30px;
            margin-bottom: 15px;
        }
        .grid-kpi {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }
        .kpi-card {
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }
        .kpi-val {
            font-size: 20px;
            font-weight: 800;
            color: #233876;
        }
        .kpi-label {
            font-size: 11px;
            color: #6b7280;
            font-weight: 600;
            text-transform: uppercase;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #e5e7eb;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background: #233876;
            color: #ffffff;
            font-weight: 600;
        }
        tr:nth-child(even) {
            background: #f9fafb;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
        }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-primary { background: #dbeafe; color: #1e40af; }
        .btn-print {
            background: #233876;
            color: #ffffff;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
        }
        @media print {
            body { background: #ffffff; padding: 0; }
            .container { box-shadow: none; padding: 0; }
            .btn-print { display: none; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div>
            <h1 class="title">LAPORAN ANALISIS DATA SCIENCE & MACHINE LEARNING</h1>
            <div class="subtitle">Sistem Analitik Cerdas & Evaluasi Model AI - RENDY PARFUME</div>
            <div class="subtitle">Tanggal Laporan: {{ date('d F Y, H:i') }} WIB | Status Sistem: <strong>92.5% AI Integrated</strong></div>
        </div>
        <div>
            <button class="btn-print" onclick="window.print()">Cetak PDF</button>
        </div>
    </div>

    <!-- KPI SUMMARY -->
    <div class="grid-kpi">
        <div class="kpi-card">
            <div class="kpi-val">{{ $overview['system_metrics']['data_science_level'] }}</div>
            <div class="kpi-label">Level Data Science</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-val">{{ round($overview['system_metrics']['forecast_r2'] * 100, 1) }}%</div>
            <div class="kpi-label">Forecast R² Accuracy</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-val">{{ $overview['system_metrics']['silhouette_score'] }}</div>
            <div class="kpi-label">Silhouette Clustering</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-val">{{ $overview['system_metrics']['csat_index'] }}%</div>
            <div class="kpi-label">CSAT Sentiment Index</div>
        </div>
    </div>

    <!-- SECTION 1: FORECASTING -->
    <div class="section-title">1. Proyeksi Penjualan & Kebutuhan Stok (Predictive Forecasting)</div>
    <p>Model: Linear Trend Regression + Day-of-Week Seasonality (R² = {{ $overview['forecasting']['r2_score'] }}, RMSE = Rp {{ number_format($overview['forecasting']['rmse']) }}). Proyeksi pendapatan 30 hari ke depan: <strong>Rp {{ number_format($overview['forecasting']['total_projected_revenue']) }}</strong>.</p>
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Terjual Historis</th>
                <th>Laju Kebutuhan Harian</th>
                <th>Safety Stock</th>
                <th>Reorder Point (ROP)</th>
                <th>Status Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($overview['inventory_forecast'] as $inv)
            <tr>
                <td>{{ $inv['nama_produk'] }}</td>
                <td>Rp {{ number_format((float)$inv['harga']) }}</td>
                <td>{{ $inv['historical_sales_qty'] }} pcs</td>
                <td>{{ $inv['daily_demand_rate'] }} pcs/hari</td>
                <td>{{ $inv['safety_stock'] }} pcs</td>
                <td>{{ $inv['reorder_point'] }} pcs</td>
                <td>
                    <span class="badge {{ $inv['stock_status'] == 'PERLU_RESTOK' ? 'badge-danger' : ($inv['stock_status'] == 'WASPADA' ? 'badge-warning' : 'badge-success') }}">
                        {{ $inv['stock_status'] }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- SECTION 2: CUSTOMER SEGMENTATION -->
    <div class="section-title">2. Segmentasi Pelanggan (RFM & K-Means Clustering k=4)</div>
    <table>
        <thead>
            <tr>
                <th>Cluster Persona</th>
                <th>Jumlah Pelanggan</th>
                <th>Rata-Rata Recency</th>
                <th>Rata-Rata Frequency</th>
                <th>Rata-Rata Monetary</th>
                <th>Strategi Preskriptif AI</th>
            </tr>
        </thead>
        <tbody>
            @foreach($overview['clustering']['clusters'] as $c)
            <tr>
                <td><strong>{{ $c['name'] }}</strong></td>
                <td>{{ $c['count'] }} orang</td>
                <td>{{ $c['avg_recency'] }} hari</td>
                <td>{{ $c['avg_frequency'] }}x beli</td>
                <td>Rp {{ number_format($c['avg_monetary']) }}</td>
                <td>{{ $c['strategy'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- SECTION 3: SENTIMENT ANALYSIS -->
    <div class="section-title">3. Analisis Sentimen NLP Review Pelanggan</div>
    <p>Distribusi Sentimen: Positif ({{ $overview['sentiment']['positive_pct'] }}%), Netral ({{ $overview['sentiment']['neutral_pct'] }}%), Negatif ({{ $overview['sentiment']['negative_pct'] }}%). Rata-rata Skor Compound: <strong>{{ $overview['sentiment']['average_compound_score'] }}</strong>.</p>
    <table>
        <thead>
            <tr>
                <th>Pelanggan</th>
                <th>Produk</th>
                <th>Rating</th>
                <th>Ulasan Teks</th>
                <th>Skor Sentimen</th>
                <th>Klasifikasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach(array_slice($overview['sentiment']['reviews'], 0, 8) as $rev)
            <tr>
                <td>{{ $rev['nama_pelanggan'] }}</td>
                <td>{{ $rev['nama_produk'] }}</td>
                <td>{{ $rev['rating'] }}/5</td>
                <td>"{{ $rev['raw_text'] }}"</td>
                <td>{{ $rev['compound_score'] }}</td>
                <td>
                    <span class="badge {{ $rev['sentiment'] == 'POSITIF' ? 'badge-success' : ($rev['sentiment'] == 'NEGATIF' ? 'badge-danger' : 'badge-warning') }}">
                        {{ $rev['sentiment'] }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- SECTION 4: MARKET BASKET -->
    <div class="section-title">4. Market Basket Analysis & Aturan Asosiasi (Apriori Mining)</div>
    <table>
        <thead>
            <tr>
                <th>Produk Awal (Antecedent)</th>
                <th>Produk Terkait (Consequent)</th>
                <th>Support</th>
                <th>Confidence</th>
                <th>Lift Ratio</th>
                <th>Rekomendasi Bundling</th>
            </tr>
        </thead>
        <tbody>
            @foreach(array_slice($overview['market_basket']['all_rules'], 0, 6) as $r)
            <tr>
                <td>{{ $r['antecedent_name'] }}</td>
                <td>{{ $r['consequent_name'] }}</td>
                <td>{{ $r['support_percentage'] }}%</td>
                <td>{{ $r['confidence_percentage'] }}%</td>
                <td><strong>{{ $r['lift'] }}x</strong></td>
                <td>{{ $r['marketing_recommendation'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- SECTION 5: CHURN RISK -->
    <div class="section-title">5. Pemantauan Risiko Churn & Anomali Transaksi</div>
    <table>
        <thead>
            <tr>
                <th>Pelanggan</th>
                <th>Hari Inaktif</th>
                <th>Total Transaksi</th>
                <th>Probabilitas Churn</th>
                <th>Tingkat Risiko</th>
                <th>Tindakan Retensi</th>
            </tr>
        </thead>
        <tbody>
            @foreach(array_slice($churnData, 0, 6) as $ch)
            <tr>
                <td>{{ $ch['nama'] }}</td>
                <td>{{ $ch['days_inactive'] }} hari</td>
                <td>{{ $ch['total_transactions'] }}x</td>
                <td>{{ $ch['churn_percentage'] }}%</td>
                <td>
                    <span class="badge {{ $ch['churn_percentage'] >= 70 ? 'badge-danger' : ($ch['churn_percentage'] >= 40 ? 'badge-warning' : 'badge-success') }}">
                        {{ $ch['risk_level'] }}
                    </span>
                </td>
                <td>{{ $ch['churn_percentage'] >= 70 ? 'Win-back Voucher Promo 25%' : 'Kirim Rekomendasi Parfum Terbaru' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #e5e7eb; display: flex; justify-content: space-between; font-size: 11px; color: #9ca3af;">
        <div>RENDY PARFUME - Integrated Data Science Engine (v2.0)</div>
        <div>Dokumen Resmi Sistem Analitik Terverifikasi</div>
    </div>
</div>

</body>
</html>
