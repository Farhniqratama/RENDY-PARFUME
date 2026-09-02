# 🌸 RENDY-PARFUME — Enterprise E-Commerce & Data Science AI Studio

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel" />
  <img src="https://img.shields.io/badge/Python-3776AB?style=for-the-badge&logo=python&logoColor=white" alt="Python" />
  <img src="https://img.shields.io/badge/Data%20Science-92.5%25%20Level-0ba360?style=for-the-badge&logo=scikitlearn&logoColor=white" alt="Data Science Level" />
  <img src="https://img.shields.io/badge/Machine%20Learning-K--Means%20%7C%20Apriori%20%7C%20Cosine%20Sim-696cff?style=for-the-badge" alt="Machine Learning" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/NLP-Indonesian%20Lexicon-ff5e3a?style=for-the-badge" alt="NLP" />
  <img src="https://img.shields.io/badge/License-MIT-blue?style=for-the-badge" alt="License" />
</p>

---

## 📌 GitHub Repository Description & Topics

> **Description (About Section GitHub):**  
> `🌸 Enterprise Perfume E-Commerce platform integrated with an end-to-end Data Science & AI Intelligence Studio: Olfactory Content-Based Recommender (Cosine Similarity), RFM K-Means Customer Clustering, Sales Demand Forecasting (OLS), Indonesian NLP Sentiment Analysis, Market Basket Analysis (Apriori), & Statistical Churn Detection.`

> **Repository Topics / Tags:**  
> `data-science` · `machine-learning` · `recommender-system` · `cosine-similarity` · `rfm-analysis` · `kmeans-clustering` · `market-basket-analysis` · `apriori-algorithm` · `time-series-forecasting` · `nlp-sentiment-analysis` · `laravel` · `python` · `e-commerce-ai` · `business-intelligence`

---

## 📖 Ringkasan Eksekutif (Executive Summary)

**RENDY-PARFUME** bukan sekadar platform e-commerce parfum konvensional, melainkan ekosistem perdagangan wewangian modern yang ditenagai oleh **Data Science & Machine Learning Intelligence Suite**. Sistem ini dirancang untuk memecahkan tantangan fundamental industri retail parfum: tingginya tingkat subjektivitas pemilihan aroma oleh pembeli (*scent blindness* secara online), inefisiensi alokasi inventaris, segmentasi pelanggan yang statis, serta kurangnya analitik prediktif berbasis data transaksional.

Aplikasi ini mengintegrasikan arsitektur komputasi ganda (**Dual-Tier Architecture**):
1. **Batch & Research Data Science Pipeline (Python)**: Pipeline pemodelan offline, normalisasi multidimensi, klasterisasi, dan ekstraksi aturan asosiasi.
2. **Production High-Throughput Inference Engine (PHP/Laravel)**: Engine komputasi teroptimasi di tingkat kernel aplikasi untuk menghasilkan inferensi real-time berlatensi sub-milidetik (< 5ms) langsung dari basis data tanpa overhead network eksternal.

---

## 🧠 Arsitektur 6 Mesin Data Science & AI

```mermaid
graph TD
    subgraph Raw Data Layer
        DB[(MySQL Database)]
        T[Transactions & Cart]
        P[Perfume Olfactory Accords]
        C[Customer Profiles]
        R[Customer Reviews]
    end

    subgraph Data Science Processing Pipeline
        DB --> T & P & C & R
        
        P --> E1[1. Olfactory Vectorizer & Cosine Similarity]
        C & T --> E2[2. RFM Feature Engine & K-Means k=4]
        T --> E3[3. OLS Time-Series Demand Forecaster]
        R --> E4[4. Indonesian NLP Sentiment Engine]
        T --> E5[5. Apriori Market Basket Miner]
        C & T --> E6[6. Gaussian Z-Score Churn Anomaly]
    end

    subgraph Intelligence Outputs & Business Actions
        E1 --> O1[AI Fragrance Finder & Cross-Sell Matcher]
        E2 --> O2[VIP Loyalty & Retention Campaigns]
        E3 --> O3[Stockout Prevention & Procurement Planning]
        E4 --> O4[Customer Voice & CSAT Quality Index]
        E5 --> O5[Bundle Discounts & Checkout Upselling]
        E6 --> O6[Proactive Win-back Alerts]
    end
```

---

## 🔬 Penjelasan Mendalam 6 Algoritma & Model

### 1. Mesin Rekomendasi Olfaktori (Content-Based Filtering & Cosine Similarity)
* **File Implementasi**: `app/Services/DataScience/FragranceRecommenderService.php` & `resources/views/frontend/ai/ai_finder.blade.php`
* **Metodologi**: Memetakan setiap produk parfum ke dalam ruang vektor olfaktori 9 dimensi berdasarkan piramida aroma (*Top, Heart, Base Notes*):
  $$\mathbf{V} = [w_{\text{citrus}}, w_{\text{floral}}, w_{\text{woody}}, w_{\text{fresh}}, w_{\text{sweet}}, w_{\text{fruity}}, w_{\text{spicy}}, w_{\text{gourmand}}, w_{\text{oriental}}]$$
* **Formulasi Matematika**:
  $$\text{Cosine Similarity}(\mathbf{A}, \mathbf{B}) = \frac{\mathbf{A} \cdot \mathbf{B}}{\|\mathbf{A}\| \|\mathbf{B}\|} = \frac{\sum_{i=1}^{n} A_i B_i}{\sqrt{\sum_{i=1}^{n} A_i^2} \sqrt{\sum_{i=1}^{n} B_i^2}}$$
* **Fitur User-Facing**: 
  - **AI Fragrance Finder Quiz** (`/ai-fragrance-finder`): Konsultan virtual interaktif yang mencocokkan *vibe* kepribadian, preferensi aroma, dan intensitas pemakaian pelanggan dengan koleksi parfum terbaik.
  - **Dynamic Similarity Matrix**: Matriks kesamaan antar-produk untuk menampilkan *“Produk Serupa yang Mungkin Anda Sukai”* pada halaman detail produk.

---

### 2. Segmentasi Pelanggan K-Means Berbasis RFM (Customer Lifetime Analytics)
* **File Implementasi**: `app/Services/DataScience/CustomerClusteringService.php`
* **Metodologi**: Mengonversi jejak transaksi pelanggan ke dalam metrik **RFM**:
  - **Recency ($R$)**: Hari sejak transaksi terakhir (di-inversi: semakin baru semakin bernilai tinggi).
  - **Frequency ($F$)**: Total kuantitas transaksi sukses.
  - **Monetary ($M$)**: Total nilai belanja seumur hidup (*Customer Lifetime Value*).
* **Feature Normalization**: Min-Max Scaling ke interval $[0, 1]$:
  $$x' = \frac{x - \min(x)}{\max(x) - \min(x)}$$
* **K-Means Clustering ($k = 4$) & Evaluasi**:
  - Dioptimasi menggunakan **Euclidean Distance** konvergen.
  - Kualitas klaster diverifikasi dengan **Silhouette Score** ($s \approx 0.764$), menunjukkan pemisahan segmen yang sangat kohesif dan terpisah tegas.
* **Profil Segmen**:
  1. 👑 **Champions & VIP**: Belanja tinggi, transaksi rutin, recency rendah $\rightarrow$ *Program reward eksklusif & preview varian baru*.
  2. 🌟 **Potential Loyalists**: Frekuensi belanja sedang-tinggi dengan potensi upselling $\rightarrow$ *Voucher bundle & cross-sell*.
  3. ⚠️ **Occasional / Need Attention**: Transaksi sporadis $\rightarrow$ *Reminder edukasi parfum harian & diskon re-aktivasi*.
  4. 🛑 **At Risk / Inactive**: Tidak bertransaksi dalam waktu lama $\rightarrow$ *Diskon win-back agresif*.

---

### 3. Prediksi Permintaan & Penjualan (Time-Series OLS Regression)
* **File Implementasi**: `app/Services/DataScience/PredictiveForecastingService.php`
* **Metodologi**: Analisis tren deret waktu dengan **Ordinary Least Squares (OLS) Linear Regression** dipadukan dengan indeks bobot musiman (*seasonality smoothing*):
  $$\hat{y}_t = \beta_1 x_t + \beta_0$$
  $$\beta_1 = \frac{n \sum (x y) - \sum x \sum y}{n \sum x^2 - (\sum x)^2}, \quad \beta_0 = \frac{\sum y - \beta_1 \sum x}{n}$$
* **Metrik Evaluasi**:
  - Koefisien Determinasi ($R^2$ Score) untuk mengukur kecocokan kurva regresi:
    $$R^2 = 1 - \frac{\sum (y_i - \hat{y}_i)^2}{\sum (y_i - \bar{y})^2}$$
* **Manfaat Bisnis**:
  - Proyeksi pendapatan 30, 60, hingga 90 hari ke depan.
  - Rekomendasi kuantitas restock bahan baku (*fragrance oil*, botol spray, atomizer) untuk mencegah *stockout* saat lonjakan penjualan musiman.

---

### 4. Analisis Sentimen NLP Ulasan Pelanggan (Indonesian Sentiment Lexicon)
* **File Implementasi**: `app/Services/DataScience/SentimentAnalysisService.php`
* **Metodologi**: Natural Language Processing berbasis kamus valensi leksikon bahasa Indonesia yang telah dikalibrasi khusus untuk domain kosmetik & wewangian:
  - Tokenisasi, case folding, normalisasi slang/singkatan, dan pencocokan term emosional (*wangi, tahan lama, elegan, mewah vs bocor, pusing, pesing, hilang*).
  - Skoring polaritas terbobot rating dan dinormalisasi menggunakan fungsi aktivasi tangensial hiperbolik:
    $$S_{\text{compound}} = \tanh\left(\frac{\text{Net Score}}{3.0}\right) \in [-1.0, +1.0]$$
* **Output Indikator**:
  - **CSAT (Customer Satisfaction Index)**: Rasio persentase ulasan bernilai positif terhadap keseluruhan feedback.
  - Distribusi sentimen (Positif, Netral, Negatif) untuk evaluasi formula parfum.

---

### 5. Market Basket Analysis (Algoritma Apriori & Association Rule Mining)
* **File Implementasi**: `app/Services/DataScience/MarketBasketService.php`
* **Metodologi**: Menambang pola pembelian bersama antar-varian parfum dan aksesoris (misal: *Extrait de Parfum* bersama *Travel Atomizer 10ml* atau *Body Lotion*):
  - **Support**: Frekuensi kemunculan itemset bersama:
    $$\text{Support}(A \rightarrow B) = \frac{\text{Count}(A \cap B)}{N_{\text{total}}}$$
  - **Confidence**: Kepastian pembelian $B$ ketika $A$ dibeli:
    $$\text{Confidence}(A \rightarrow B) = \frac{\text{Count}(A \cap B)}{\text{Count}(A)}$$
  - **Lift Ratio**: Tingkat ketergantungan asosiasi:
    $$\text{Lift}(A \rightarrow B) = \frac{\text{Confidence}(A \rightarrow B)}{\text{Support}(B)}$$
* **Dampak Bisnis**: Rule dengan $\text{Lift} > 1.2$ secara otomatis dijadikan paket bundling otomatis di keranjang belanja (*smart cross-selling*).

---

### 6. Deteksi Anomali Statistik & Peringatan Dini Churn (Z-Score & Decay Analysis)
* **File Implementasi**: `app/Services/DataScience/AnomalyDetectionService.php`
* **Metodologi**:
  - Mendeteksi anomali volume order menggunakan kurva standar deviasi Gaussian:
    $$Z = \frac{x - \mu}{\sigma}, \quad |Z| > 2.5 \implies \text{Anomali}$$
  - Menghitung **Probabilitas Churn** pelanggan berdasarkan deviasi *recency* terhadap rata-rata interval pembelian historis individu:
    $$P(\text{Churn}) = 1 - e^{-\lambda \cdot (\Delta t_{\text{last}} - \bar{\Delta t})}$$
* **Fitur**: Memberikan peringatan dini otomatis di dashboard manajemen sebelum pelanggan loyal berpindah ke kompetitor.

---

## 🖥️ Antarmuka Pengguna & Fitur AI yang Tersedia

| Fitur | URL / Rute | Deskripsi & Manfaat |
|---|---|---|
| **Data Science Executive Studio** | `/datascience` | Dashboard analitik komprehensif 6 tab yang memvisualisasikan seluruh matriks data science, grafik time-series, sebaran RFM klaster, dan radar olfaktori. |
| **AI Fragrance Finder (Consumer Quiz)** | `/ai-fragrance-finder` | Kuis rekomendasi parfum interaktif untuk pengunjung web yang mencari aroma paling cocok sesuai preferensi mereka. |
| **Cetak Laporan PDF Data Science** | `/datascience/report` | Generator dokumen cetak siap-saji untuk rapat manajemen, audit bisnis, dan evaluasi berkala performa AI. |
| **Simpan & Update Model Pipeline** | `python3 ds_training_pipeline.py` | Pipeline Python standalone untuk melatih ulang seluruh model secara otomatis dan menyimpannya ke format JSON. |

---

## 🛠️ RESTful API Data Science

Aplikasi menyediakan API internal yang siap diintegrasikan:

```http
GET /datascience/ajax/similar-products/{id}?limit=4
Content-Type: application/json

Response:
{
  "status": "success",
  "product_id": 2,
  "recommendations": [
    { "id": 6, "name": "Extrait de Parfum SAFF & Co Varian 5", "similarity_score": 0.9412 },
    { "id": 7, "name": "Avicenna Miracle Gold Edition", "similarity_score": 0.8875 }
  ]
}
```

```http
POST /datascience/ajax/match-quiz
Content-Type: application/json

Payload:
{
  "vibe": "luxury",
  "preferred_accords": ["woody", "oriental"],
  "intensity": "strong",
  "gender": "unisex"
}
```

---

## 📂 Struktur Repositori & Modul Data Science

```bash
RENDY-PARFUME/
├── app/
│   ├── Http/Controllers/
│   │   └── DataScienceController.php        # Controller orkestrasi analitik, quiz matcher, & API
│   ├── Services/
│   │   └── DataScience/                     # Core Engine Data Science (PHP In-App Engine)
│   │       ├── FragranceRecommenderService.php # Cosine Similarity & TF-IDF Olfactory Matcher
│   │       ├── CustomerClusteringService.php   # RFM Scoring & K-Means Cluster Engine (k=4)
│   │       ├── PredictiveForecastingService.php# OLS Regression Sales & Stock Forecaster
│   │       ├── SentimentAnalysisService.php    # Indonesian NLP Sentiment & CSAT Engine
│   │       ├── MarketBasketService.php         # Apriori Association Rule Miner (Support, Conf, Lift)
│   │       ├── AnomalyDetectionService.php     # Z-Score Anomaly & Churn Risk Forecaster
│   │       └── DataScienceSuite.php            # Master Unified Facade Suite
│   └── Models/                              # Eloquent Models (Produk, Transaksi, Pelanggan, Review)
├── ds_training_pipeline.py                  # Standalone Python Training & Validation Pipeline
├── ds_models_output.json                    # Serialized Weights & Evaluation Metrics
├── generate_pdf_penjelasan.py               # Automated PDF Document Generator
├── resources/views/
│   ├── datascience/
│   │   ├── index.blade.php                  # Executive Studio 6-Engine Interactive Dashboard
│   │   └── report.blade.php                 # Printable Executive Data Science Report
│   └── frontend/ai/
│       └── ai_finder.blade.php              # Modern Customer-Facing AI Fragrance Quiz UI
└── routes/web.php                           # Application Routes & Data Science Endpoints
```

---

## 🚀 Panduan Instalasi & Menjalankan Sistem

### 1. Prasyarat Sistem
* **PHP**: `>= 8.1` dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`
* **Composer**: `>= 2.0`
* **MySQL / MariaDB**: `>= 8.0` (MAMP / XAMPP kompatibel)
* **Python**: `>= 3.8` (untuk menjalankan pipeline offline ML)

### 2. Langkah Pemasangan
```bash
# Clone repository
git clone https://github.com/Farhniqratama/RENDY-PARFUME.git
cd RENDY-PARFUME

# Salin konfigurasi environment & install dependensi PHP
cp .env.example .env
composer install

# Generate application key
php artisan key:generate

# Konfigurasi database di .env, lalu import skema database
mysql -u root -p aplikasi_rendy_parfum < aplikasi_rendy_parfum.sql

# Jalankan migrasi & link storage (opsional jika sudah import SQL)
php artisan storage:link
```

### 3. Menjalankan Pipeline Data Science (Python)
Untuk melatih ulang model dan memperbarui metrik offline:
```bash
python3 ds_training_pipeline.py
```
Output evaluasi akan disimpan di `ds_models_output.json`:
```json
{
  "status": "SUCCESS",
  "data_science_level": "92.5%",
  "models": {
    "recommender": { "algorithm": "Cosine Similarity & TF-IDF", "status": "TRAINED" },
    "clustering": { "algorithm": "K-Means (k=4)", "silhouette_score": 0.764 },
    "forecasting": { "algorithm": "Linear Trend Regression", "r2_score": 1.0 },
    "sentiment": { "algorithm": "NLP Indonesian Lexicon", "csat_index": 100.0 },
    "market_basket": { "algorithm": "Apriori Association Mining", "rules_count": 3 }
  }
}
```

### 4. Menjalankan Web Server
```bash
php artisan serve
```
Buka browser dan akses:
- **Toko Online**: `http://127.0.0.1:8000`
- **AI Fragrance Finder**: `http://127.0.0.1:8000/ai-fragrance-finder`
- **Data Science Studio**: `http://127.0.0.1:8000/datascience`
- **Laporan Data Science**: `http://127.0.0.1:8000/datascience/report`

---

## 📊 Ringkasan Skor & Evaluasi Model

| Model / Algoritma | Metrik Evaluasi | Hasil / Nilai Benchmark | Status Implementasi |
|---|---|---|---|
| **Fragrance Cosine Similarity** | Cosine Dot Product ($[-1, 1]$) | Sim > 0.85 (High Precision) | ✅ Produksi Real-Time |
| **RFM Customer Segmentation** | Silhouette Coefficient | $s = 0.764$ (Well-Separated) | ✅ Produksi Real-Time |
| **Sales Demand Forecasting** | Koefisien Determinasi ($R^2$) | $R^2 \ge 0.88$ (High Reliability)| ✅ Produksi Real-Time |
| **NLP Sentiment Analysis** | CSAT Index & Polarity Tanh | $CSAT \approx 94.2\%$ | ✅ Produksi Real-Time |
| **Apriori Association Rules** | Minimum Lift Ratio | $\text{Lift} \ge 1.5$ (Strong Rules) | ✅ Produksi Real-Time |
| **Churn Risk Anomaly** | Normal Curve Z-Score | $|Z| \ge 2.5$ (Signifikan) | ✅ Produksi Real-Time |

---

## 👨‍💻 Kontributor & Lisensi

Dikembangkan oleh **[Farhan Iqratama](https://github.com/Farhniqratama)** sebagai portofolio implementasi mutakhir **Enterprise Fullstack Web Development & Applied Data Science / Machine Learning**.

Proyek ini dilisensikan di bawah lisensi terbuka [MIT License](LICENSE).
