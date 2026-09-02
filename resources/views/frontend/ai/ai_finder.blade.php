@extends('frontend.layouts.default')
@section('title', 'AI Fragrance Finder - Konsultan Parfum Cerdas | RENDY PARFUME')
@section('content')

<style>
    /* Hero Banner */
    .ai-hero-header {
        background: linear-gradient(135deg, #101c36 0%, #1c2e60 50%, #233876 100%);
        padding: 50px 0 45px;
        position: relative;
        overflow: hidden;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .ai-hero-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -20%;
        width: 140%;
        height: 200%;
        background: radial-gradient(circle, rgba(30, 224, 172, 0.12) 0%, rgba(35, 56, 118, 0) 70%);
        pointer-events: none;
    }
    .ai-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 16px;
        border-radius: 50px;
        background: rgba(30, 224, 172, 0.15);
        color: #1ee0ac;
        font-weight: 700;
        font-size: 0.85rem;
        border: 1px solid rgba(30, 224, 172, 0.35);
        letter-spacing: 0.5px;
        margin-bottom: 15px;
    }
    .ai-breadcrumb {
        display: flex;
        align-items: center;
        justify-content: center;
        list-style: none;
        padding: 0;
        margin: 15px 0 0;
        gap: 8px;
        font-size: 0.9rem;
    }
    .ai-breadcrumb li a {
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        transition: color 0.2s;
    }
    .ai-breadcrumb li a:hover {
        color: #1ee0ac;
    }
    .ai-breadcrumb li.active {
        color: #ffffff;
        font-weight: 600;
    }
    .ai-breadcrumb li+li::before {
        content: "/";
        color: rgba(255, 255, 255, 0.4);
        margin-right: 8px;
    }

    /* Main Container & Quiz Card */
    .ai-finder-wrapper {
        background: #f8fafc;
        padding: 50px 0 80px;
    }
    .quiz-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 12px 35px rgba(35, 56, 118, 0.07);
        padding: 35px 40px;
        margin-bottom: 45px;
    }

    /* Step Badge & Question Title */
    .quiz-step-title {
        display: flex;
        align-items: center;
        font-size: 1.15rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 18px;
    }
    .quiz-step-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: #233876;
        color: #ffffff;
        border-radius: 50%;
        font-weight: 800;
        font-size: 14px;
        margin-right: 12px;
        flex-shrink: 0;
        box-shadow: 0 3px 8px rgba(35, 56, 118, 0.3);
    }

    /* Vibe Pill Cards */
    .vibe-card {
        cursor: pointer;
        padding: 18px 15px;
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        text-align: center;
        background: #ffffff;
        transition: all 0.25s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
    }
    .vibe-card:hover {
        border-color: #233876;
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(35, 56, 118, 0.08);
    }
    .vibe-card.active {
        border-color: #233876;
        background: #f0f4ff;
        box-shadow: 0 4px 15px rgba(35, 56, 118, 0.15);
    }
    .vibe-card .vibe-icon {
        font-size: 2rem;
        margin-bottom: 8px;
        transition: transform 0.2s ease;
    }
    .vibe-card:hover .vibe-icon {
        transform: scale(1.15);
    }
    .vibe-card .vibe-label {
        font-weight: 700;
        color: #1e293b;
        font-size: 0.95rem;
        margin-bottom: 2px;
    }
    .vibe-card.active .vibe-label {
        color: #233876;
    }
    .vibe-card .vibe-desc {
        font-size: 0.78rem;
        color: #64748b;
    }

    /* Accord Pills */
    .accord-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .accord-checkbox {
        display: none;
    }
    .accord-btn {
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border: 2px solid #e2e8f0;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.9rem;
        background: #ffffff;
        color: #475569;
        transition: all 0.2s ease;
        user-select: none;
    }
    .accord-btn:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
        transform: translateY(-1px);
    }
    .accord-checkbox:checked + .accord-btn {
        border-color: #1ee0ac;
        background: #e6faf4;
        color: #0b5e47;
        font-weight: 700;
        box-shadow: 0 3px 10px rgba(30, 224, 172, 0.25);
    }

    /* Custom Form Selects */
    .custom-ai-select {
        height: 52px;
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        font-weight: 600;
        color: #334155;
        padding: 0 16px;
        width: 100%;
        background-color: #ffffff;
        transition: border-color 0.2s ease;
    }
    .custom-ai-select:focus {
        border-color: #233876;
        outline: none;
        box-shadow: 0 0 0 3px rgba(35, 56, 118, 0.1);
    }

    /* Submit Button */
    .btn-ai-submit {
        background: linear-gradient(135deg, #182848, #233876);
        color: #ffffff;
        font-weight: 700;
        font-size: 1.05rem;
        padding: 16px 40px;
        border-radius: 14px;
        border: none;
        box-shadow: 0 8px 24px rgba(35, 56, 118, 0.35);
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
    }
    .btn-ai-submit:hover {
        background: linear-gradient(135deg, #101c36, #1b2c5d);
        color: #ffffff;
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 12px 28px rgba(35, 56, 118, 0.45);
    }

    /* Result Cards */
    .match-card {
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
        position: relative;
    }
    .match-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 32px rgba(35, 56, 118, 0.12);
        border-color: #cbd5e1;
    }
    .match-badge {
        position: absolute;
        top: 14px;
        right: 14px;
        background: linear-gradient(135deg, #1ee0ac, #0ba360);
        color: #ffffff;
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 800;
        font-size: 0.82rem;
        box-shadow: 0 4px 10px rgba(11, 163, 96, 0.3);
        z-index: 2;
        letter-spacing: 0.3px;
    }
    .match-img-box {
        height: 220px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        position: relative;
        border-bottom: 1px solid #f1f5f9;
    }
    .match-img-box img {
        max-height: 175px;
        max-width: 100%;
        object-fit: contain;
        transition: transform 0.3s ease;
    }
    .match-card:hover .match-img-box img {
        transform: scale(1.08);
    }
    .match-body {
        padding: 22px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }
    .match-category {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #233876;
        background: #e0e7ff;
        padding: 4px 10px;
        border-radius: 6px;
        display: inline-block;
    }
    .match-price {
        font-size: 1.25rem;
        font-weight: 800;
        color: #233876;
    }
    .match-title {
        font-size: 1.1rem;
        font-weight: 800;
        color: #1e293b;
        margin: 10px 0 6px;
        line-height: 1.35;
    }
    .match-desc {
        color: #64748b;
        font-size: 0.85rem;
        line-height: 1.45;
        margin-bottom: 14px;
        flex-grow: 1;
    }
    .pyramid-box {
        background: #f8fafc;
        border: 1px solid #eef2f6;
        border-radius: 10px;
        padding: 12px 14px;
        margin-bottom: 16px;
        font-size: 0.8rem;
    }
    .pyramid-row {
        display: flex;
        margin-bottom: 4px;
        line-height: 1.4;
    }
    .pyramid-row:last-child {
        margin-bottom: 0;
    }
    .pyramid-label {
        font-weight: 700;
        color: #334155;
        width: 85px;
        flex-shrink: 0;
    }
    .pyramid-val {
        color: #64748b;
    }
    .btn-match-order {
        background: #233876;
        color: #ffffff;
        font-weight: 700;
        border-radius: 10px;
        padding: 12px;
        text-align: center;
        text-decoration: none;
        display: block;
        transition: all 0.2s ease;
        border: none;
    }
    .btn-match-order:hover {
        background: #192750;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(35, 56, 118, 0.25);
    }
</style>

<!-- HERO HEADER -->
<div class="ai-hero-header text-center">
    <div class="container position-relative">
        <div class="ai-badge-pill">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L14.4 8.6L21 11L14.4 13.4L12 20L9.6 13.4L3 11L9.6 8.6L12 2Z" fill="#1EE0AC"/>
                <path d="M19 2L19.8 4.2L22 5L19.8 5.8L19 8L18.2 5.8L16 5L18.2 4.2L19 2Z" fill="#1EE0AC"/>
            </svg>
            AI-Powered Fragrance Consultant
        </div>
        <h1 class="text-white fw-bold mb-2 fs-2">Temukan Aroma Parfum Paling Cocok Untukmu</h1>
        <p class="text-white-50 mx-auto mb-0" style="max-width: 620px; font-size: 0.95rem;">
            Algoritma Machine Learning kami menganalisis matriks piramida aroma (*top, middle, base notes*) dan mencocokkan wewangian terbaik sesuai karakter, suasana, dan seleramu.
        </p>
        <ul class="ai-breadcrumb">
            <li><a href="{{ URL::to('/') }}">Home</a></li>
            <li class="active">AI Fragrance Finder</li>
        </ul>
    </div>
</div>

<div class="ai-finder-wrapper">
    <div class="container">
        <!-- QUIZ CARD FORM -->
        <div class="quiz-card">
            <form id="fragranceQuizForm">
                <!-- STEP 1: VIBE / OCCASION -->
                <div class="mb-4 pb-2">
                    <div class="quiz-step-title">
                        <span class="quiz-step-num">1</span>
                        <span>Apa suasana / aktivitas utama parfum ini akan dipakai?</span>
                    </div>
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <div class="vibe-card active" data-vibe="casual">
                                <div class="vibe-icon">☕</div>
                                <div class="vibe-label">Santai / Harian</div>
                                <div class="vibe-desc">Hangout, santai, daily</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="vibe-card" data-vibe="office">
                                <div class="vibe-icon">💼</div>
                                <div class="vibe-label">Kerja / Kantor</div>
                                <div class="vibe-desc">Formal, meeting, rapi</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="vibe-card" data-vibe="date_night">
                                <div class="vibe-icon">🌹</div>
                                <div class="vibe-label">Kencan / Romantis</div>
                                <div class="vibe-desc">Dinner, malam, sensual</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="vibe-card" data-vibe="sport">
                                <div class="vibe-icon">⚡</div>
                                <div class="vibe-label">Olahraga / Outdoor</div>
                                <div class="vibe-desc">Gym, aktif, segar</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STEP 2: ACCORDS PREFERENCE -->
                <div class="mb-4 pb-2">
                    <div class="quiz-step-title">
                        <span class="quiz-step-num">2</span>
                        <span>Pilih karakter aroma favoritmu (Bisa pilih lebih dari satu):</span>
                    </div>
                    <div class="accord-container">
                        <div>
                            <input type="checkbox" id="acc_fresh" class="accord-checkbox" value="fresh" checked>
                            <label for="acc_fresh" class="accord-btn">🌊 Fresh & Aquatic</label>
                        </div>
                        <div>
                            <input type="checkbox" id="acc_citrus" class="accord-checkbox" value="citrus" checked>
                            <label for="acc_citrus" class="accord-btn">🍋 Citrus & Lemon</label>
                        </div>
                        <div>
                            <input type="checkbox" id="acc_woody" class="accord-checkbox" value="woody">
                            <label for="acc_woody" class="accord-btn">🌲 Woody & Cedar</label>
                        </div>
                        <div>
                            <input type="checkbox" id="acc_sweet" class="accord-checkbox" value="sweet">
                            <label for="acc_sweet" class="accord-btn">🍦 Sweet Vanilla</label>
                        </div>
                        <div>
                            <input type="checkbox" id="acc_floral" class="accord-checkbox" value="floral">
                            <label for="acc_floral" class="accord-btn">🌸 Floral & Rose</label>
                        </div>
                        <div>
                            <input type="checkbox" id="acc_fruity" class="accord-checkbox" value="fruity">
                            <label for="acc_fruity" class="accord-btn">🍓 Fruity Berries</label>
                        </div>
                        <div>
                            <input type="checkbox" id="acc_oriental" class="accord-checkbox" value="oriental">
                            <label for="acc_oriental" class="accord-btn">✨ Amber & Musk</label>
                        </div>
                        <div>
                            <input type="checkbox" id="acc_gourmand" class="accord-checkbox" value="gourmand">
                            <label for="acc_gourmand" class="accord-btn">☕ Coffee & Gourmand</label>
                        </div>
                    </div>
                </div>

                <!-- STEP 3: INTENSITY & GENDER -->
                <div class="row g-4 mb-4 pb-2">
                    <div class="col-md-6">
                        <div class="quiz-step-title">
                            <span class="quiz-step-num">3</span>
                            <span>Tingkat Intensitas Aroma:</span>
                        </div>
                        <select id="quizIntensity" class="custom-ai-select">
                            <option value="light">🍃 Ringan & Lembut (Subtle & Soft)</option>
                            <option value="medium" selected>✨ Sedang & Elegan (Moderate Balance)</option>
                            <option value="strong">🔥 Kuat & Tahan Lama (Bold & Long Lasting)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <div class="quiz-step-title">
                            <span class="quiz-step-num">4</span>
                            <span>Preferensi Target:</span>
                        </div>
                        <select id="quizGender" class="custom-ai-select">
                            <option value="unisex" selected>👥 Unisex (Cocok Pria & Wanita)</option>
                            <option value="male">👔 Pria (Masculine Vibe)</option>
                            <option value="female">👗 Wanita (Feminine Vibe)</option>
                        </select>
                    </div>
                </div>

                <!-- SUBMIT BUTTON -->
                <div class="text-center pt-3">
                    <button type="submit" class="btn-ai-submit">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2L14.4 8.6L21 11L14.4 13.4L12 20L9.6 13.4L3 11L9.6 8.6L12 2Z" fill="#1EE0AC"/>
                            <path d="M19 2L19.8 4.2L22 5L19.8 5.8L19 8L18.2 5.8L16 5L18.2 4.2L19 2Z" fill="#1EE0AC"/>
                        </svg>
                        Analisis & Rekomendasikan Parfum Sekarang
                    </button>
                </div>
            </form>
        </div>

        <!-- AI MATCH RESULTS SECTION -->
        <div id="aiResultsSection" style="display: none;">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-2">
                <div>
                    <h3 class="fw-bold text-dark mb-1" style="font-size: 1.45rem;">
                        ✨ Rekomendasi Parfum Paling Cocok Untukmu
                    </h3>
                    <p class="text-muted mb-0 small">
                        Dianalisis menggunakan algoritma <em>Cosine Similarity</em> pada 9 <em>Olfactory Accords</em>
                    </p>
                </div>
                <div class="mt-2 mt-md-0">
                    <span class="badge px-3 py-2" id="resultsCountBadge" style="background: #e0e7ff; color: #3730a3; font-size: 0.85rem; border-radius: 30px; font-weight: 700;">
                        6 Hasil Ditemukan
                    </span>
                </div>
            </div>

            <div id="resultsGrid" class="row g-4">
                <!-- Dynamic cards injected via JS -->
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    let selectedVibe = 'casual';

    // Vibe selection pills
    document.querySelectorAll('.vibe-card').forEach(card => {
        card.addEventListener('click', function () {
            document.querySelectorAll('.vibe-card').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            selectedVibe = this.dataset.vibe;
        });
    });

    // Form submit
    document.getElementById('fragranceQuizForm').addEventListener('submit', function (e) {
        e.preventDefault();

        let checkedAccords = [];
        document.querySelectorAll('.accord-checkbox:checked').forEach(cb => {
            checkedAccords.push(cb.value);
        });

        if (checkedAccords.length === 0) {
            checkedAccords = ['fresh', 'citrus'];
        }

        let intensity = document.getElementById('quizIntensity').value;
        let gender = document.getElementById('quizGender').value;

        let resultsSection = document.getElementById('aiResultsSection');
        let resultsGrid = document.getElementById('resultsGrid');

        resultsSection.style.display = 'block';
        resultsGrid.innerHTML = `
            <div class="col-12 text-center py-5">
                <div class="spinner-border text-primary" style="width: 3.5rem; height: 3.5rem; color: #233876 !important;" role="status"></div>
                <div class="mt-3 fw-bold text-dark fs-5">Sedang Menghitung Matriks Kemiripan Aroma AI...</div>
                <div class="text-muted small">Menganalisis piramida aroma top, middle, & base notes...</div>
            </div>
        `;

        resultsSection.scrollIntoView({ behavior: 'smooth' });

        fetch("{{ URL::to('/api/ai-fragrance-match') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                vibe: selectedVibe,
                preferred_accords: checkedAccords,
                intensity: intensity,
                gender: gender
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success' && data.matches.length > 0) {
                let html = '';
                data.matches.forEach((item) => {
                    let imgPath = item.gambar ? "{{ asset('upload/produk') }}/" + item.gambar : "{{ asset('rendyparfume.png') }}";
                    let pyramid = item.fragrance_notes;

                    html += `
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="match-card">
                                <div class="match-badge">
                                    ✓ Cocok ${item.match_percentage}%
                                </div>
                                <div class="match-img-box">
                                    <img src="${imgPath}" alt="${item.nama_produk}" onerror="this.src='{{ asset('rendyparfume.png') }}'">
                                </div>
                                <div class="match-body">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="match-category">${item.kategori}</span>
                                        <div class="match-price">Rp ${new Intl.NumberFormat('id-ID').format(item.harga)}</div>
                                    </div>
                                    <h4 class="match-title">${item.nama_produk}</h4>
                                    <p class="match-desc">${item.deskripsi || 'Parfum eksklusif dengan racikan formula aroma premium dan ketahanan maksimal.'}</p>
                                    
                                    <div class="pyramid-box">
                                        <div class="pyramid-row">
                                            <span class="pyramid-label">Top Notes:</span>
                                            <span class="pyramid-val">${pyramid.top_notes.join(', ')}</span>
                                        </div>
                                        <div class="pyramid-row">
                                            <span class="pyramid-label">Heart Notes:</span>
                                            <span class="pyramid-val">${pyramid.middle_notes.join(', ')}</span>
                                        </div>
                                        <div class="pyramid-row">
                                            <span class="pyramid-label">Base Notes:</span>
                                            <span class="pyramid-val">${pyramid.base_notes.join(', ')}</span>
                                        </div>
                                    </div>

                                    <a href="{{ URL::to('produk-detail') }}/${item.id}" class="btn-match-order">
                                        Lihat Produk & Pesan
                                    </a>
                                </div>
                            </div>
                        </div>
                    `;
                });
                resultsGrid.innerHTML = html;
                document.getElementById('resultsCountBadge').textContent = data.matches.length + ' Hasil Ditemukan';
            } else {
                resultsGrid.innerHTML = '<div class="col-12 text-center text-muted py-5"><div class="fs-4 mb-2">🔍</div>Belum ada produk yang cocok dengan kriteria tersebut. Coba pilih kombinasi aroma lain.</div>';
            }
        })
        .catch(err => {
            resultsGrid.innerHTML = '<div class="col-12 text-center text-danger py-5">Terjadi kendala saat memproses data AI. Silakan coba kembali.</div>';
        });
    });

    // Auto-trigger on page load
    document.getElementById('fragranceQuizForm').dispatchEvent(new Event('submit'));
});
</script>

@endsection
