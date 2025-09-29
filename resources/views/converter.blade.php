<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Emas Modern</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #d4af37;
            --primary-dark: #b8860b;
            --secondary: #1a1a1a;
            --accent: #f8f9fa;
            --text: #333;
            --text-light: #777;
            --card-bg: #ffffff;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --radius: 16px;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #fef9e7 0%, #fdf6e3 100%);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            padding: 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .logo-icon {
            font-size: 2.5rem;
            color: var(--primary);
        }

        h1 {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 1.1rem;
            color: var(--text-light);
            max-width: 600px;
            margin: 0 auto;
        }

        .gold-price-card {
            background: var(--card-bg);
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
            text-align: center;
            border-top: 4px solid var(--primary);
            position: relative;
            overflow: hidden;
        }

        .gold-price-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark), var(--primary));
        }

        .price-label {
            font-size: 1rem;
            color: var(--text-light);
            margin-bottom: 5px;
        }

        .price-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-dark);
        }

        .card {
            background: var(--card-bg);
            border-radius: var(--radius);
            padding: 30px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
            transition: var(--transition);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            color: var(--secondary);
            font-size: 1.3rem;
        }

        .card-title i {
            color: var(--primary);
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--secondary);
        }

        .input-container {
            position: relative;
        }

        input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
            transition: var(--transition);
            background-color: var(--accent);
        }

        input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
        }

        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
        }

        .helper-text {
            font-size: 0.85rem;
            color: var(--text-light);
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(184, 134, 11, 0.3);
        }

        .btn:active {
            transform: translateY(-1px);
        }

        .result-card {
            background: linear-gradient(135deg, #fff9e6 0%, #fff4d6 100%);
            border-radius: var(--radius);
            padding: 30px;
            box-shadow: var(--shadow);
            margin-top: 30px;
            border-left: 5px solid var(--primary);
            animation: fadeIn 0.5s ease-in-out;
        }

        .result-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            color: var(--primary-dark);
        }

        .result-list {
            list-style: none;
        }

        .result-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
        }

        .result-item:last-child {
            border-bottom: none;
        }

        .result-label {
            font-weight: 600;
            color: var(--secondary);
        }

        .result-value {
            font-weight: 700;
            color: var(--primary-dark);
        }

        .tips-card {
            background: var(--card-bg);
            border-radius: var(--radius);
            padding: 25px;
            box-shadow: var(--shadow);
            margin-top: 30px;
        }

        .tips-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            color: var(--secondary);
        }

        .tips-list {
            list-style: none;
        }

        .tips-item {
            padding: 10px 0;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .tips-item i {
            color: var(--primary);
            margin-top: 3px;
        }

        .charts-section {
            margin-top: 40px;
        }

        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .chart-card {
            background: var(--card-bg);
            border-radius: var(--radius);
            padding: 25px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            text-align: center;
            border-top: 4px solid var(--primary);
        }

        .chart-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .chart-icon {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 15px;
        }

        .chart-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--secondary);
        }

        .chart-description {
            font-size: 0.9rem;
            color: var(--text-light);
            margin-bottom: 20px;
        }

        .chart-link {
            display: inline-block;
            padding: 10px 20px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: var(--transition);
        }

        .chart-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(184, 134, 11, 0.3);
        }

        footer {
            text-align: center;
            margin-top: 50px;
            padding: 20px;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 10px;
        }

        .footer-links a {
            color: var(--primary);
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            h1 {
                font-size: 2rem;
            }
            
            .card {
                padding: 20px;
            }
            
            .price-value {
                font-size: 1.5rem;
            }
            
            .charts-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .header {
                margin-bottom: 20px;
            }
            
            h1 {
                font-size: 1.8rem;
            }
            
            .logo {
                flex-direction: column;
                gap: 5px;
            }
            
            .footer-links {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="logo">
                <i class="fas fa-coins logo-icon"></i>
                <h1>Kalkulator Emas</h1>
            </div>
            <p class="subtitle">
                Konversi antara <span class="highlight">Mayam</span>, <span class="highlight">Gram</span>, 
                dan <span class="highlight">Rupiah</span> berdasarkan harga emas terbaru
            </p>
        </header>

        <div class="gold-price-card">
            <div class="price-label">Harga Emas Hari Ini</div>
            <div class="price-value">Rp 1,250,000 / gram</div>
        </div>

        <div class="card">
            <h2 class="card-title"><i class="fas fa-calculator"></i> Kalkulator Konversi</h2>
            <form id="conversion-form">
                <div class="form-group">
                    <label for="mayam">Jumlah Mayam</label>
                    <div class="input-container">
                        <input type="number" id="mayam" step="0.01" placeholder="Contoh: 1.5">
                        <span class="input-icon"><i class="fas fa-balance-scale"></i></span>
                    </div>
                    <div class="helper-text">
                        <i class="fas fa-info-circle"></i> 1 Mayam ≈ 3.33 gram emas
                    </div>
                </div>

                <div class="form-group">
                    <label for="rupiah">Nominal Rupiah</label>
                    <div class="input-container">
                        <input type="number" id="rupiah" step="1000" placeholder="Contoh: 5,000,000">
                        <span class="input-icon"><i class="fas fa-money-bill-wave"></i></span>
                    </div>
                    <div class="helper-text">
                        <i class="fas fa-info-circle"></i> Hitung berapa gram/mayam emas yang bisa dibeli
                    </div>
                </div>

                <button type="submit" class="btn">
                    <i class="fas fa-calculator"></i> Hitung Konversi
                </button>
            </form>
        </div>

        <div class="result-card" id="result-section" style="display: none;">
            <h2 class="result-title"><i class="fas fa-chart-bar"></i> Hasil Konversi</h2>
            <ul class="result-list" id="result-list">
                <!-- Results will be populated by JavaScript -->
            </ul>
        </div>

        <div class="tips-card">
            <h2 class="tips-title"><i class="fas fa-lightbulb"></i> Panduan Penggunaan</h2>
            <ul class="tips-list">
                <li class="tips-item">
                    <i class="fas fa-chevron-right"></i>
                    <span>Masukkan nilai di kolom <strong>Mayam</strong> untuk mengetahui setara gram & rupiahnya</span>
                </li>
                <li class="tips-item">
                    <i class="fas fa-chevron-right"></i>
                    <span>Masukkan <strong>Rupiah</strong> untuk mengetahui berapa gram/mayam yang bisa dibeli</span>
                </li>
                <li class="tips-item">
                    <i class="fas fa-chevron-right"></i>
                    <span>Hasil akan otomatis menyesuaikan berdasarkan harga emas hari ini</span>
                </li>
            </ul>
        </div>

        <div class="charts-section">
            <h2 class="card-title"><i class="fas fa-chart-line"></i> Grafik Harga Emas Real-time</h2>
            <p style="margin-bottom: 20px; color: var(--text-light);">Pantau pergerakan harga emas terkini melalui platform berikut:</p>
            
            <div class="charts-grid">
                <div class="chart-card">
                    <div class="chart-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h3 class="chart-title">Gold Price Live</h3>
                    <p class="chart-description">Grafik harga emas internasional dengan update real-time</p>
                    <a href="https://www.goldprice.org/" target="_blank" class="chart-link">Kunjungi Situs</a>
                </div>
                
                <div class="chart-card">
                    <div class="chart-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3 class="chart-title">Investing.com</h3>
                    <p class="chart-description">Analisis teknikal dan grafik harga emas terlengkap</p>
                    <a href="https://www.investing.com/commodities/gold" target="_blank" class="chart-link">Kunjungi Situs</a>
                </div>
                
                <div class="chart-card">
                    <div class="chart-icon">
                        <i class="fas fa-coins"></i>
                    </div>
                    <h3 class="chart-title">Kitco</h3>
                    <p class="chart-description">Grafik emas dengan berbagai timeframe dan analisis</p>
                    <a href="https://www.kitco.com/charts/livegold.html" target="_blank" class="chart-link">Kunjungi Situs</a>
                </div>
                
                <div class="chart-card">
                    <div class="chart-icon">
                        <i class="fas fa-landmark"></i>
                    </div>
                    <h3 class="chart-title">Bloomberg</h3>
                    <p class="chart-description">Data harga emas dari Bloomberg Markets</p>
                    <a href="https://www.bloomberg.com/markets/commodities" target="_blank" class="chart-link">Kunjungi Situs</a>
                </div>
                
                <div class="chart-card">
                    <div class="chart-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <h3 class="chart-title">XE Currency</h3>
                    <p class="chart-description">Grafik harga emas dan konversi mata uang</p>
                    <a href="https://www.xe.com/currencycharts/?from=XAU&to=USD" target="_blank" class="chart-link">Kunjungi Situs</a>
                </div>
                
                <div class="chart-card">
                    <div class="chart-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3 class="chart-title">Aplikasi Logam Mulia</h3>
                    <p class="chart-description">Grafik harga emas Antam dan update harian</p>
                    <a href="https://harga-emas.org/" target="_blank" class="chart-link">Kunjungi Situs</a>
                </div>
            </div>
        </div>

        <footer>
            <p>&copy; 2025 Kalkulator Emas. Dibuat dengan <i class="fas fa-heart" style="color: #e74c3c;"></i> untuk para Mahar .</p>
            <div class="footer-links">
                <a href="https://linkedin.com/in/almuhayatsyah" target="_blank"><i class="fab fa-linkedin"></i> LinkedIn</a>
                <a href="https://github.com/almuhayatsyah" target="_blank"><i class="fab fa-github"></i> GitHub</a>
                <a href="mailto:contact@example.com"><i class="fas fa-envelope"></i> Kontak</a>
            </div>
            <p style="margin-top: 15px; font-size: 0.8rem;">Developer by Almuhayatsyah</p>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('conversion-form');
            const resultSection = document.getElementById('result-section');
            const resultList = document.getElementById('result-list');
            
            // Harga emas per gram (dalam Rupiah)
            const goldPricePerGram = 1250000;
            // Konversi mayam ke gram
            const mayamToGram = 3.33;
            
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const mayamValue = parseFloat(document.getElementById('mayam').value) || 0;
                const rupiahValue = parseFloat(document.getElementById('rupiah').value) || 0;
                
                let results = [];
                
                if (mayamValue > 0) {
                    // Konversi dari mayam ke gram dan rupiah
                    const grams = mayamValue * mayamToGram;
                    const price = grams * goldPricePerGram;
                    
                    results.push({
                        label: 'Berat Emas',
                        value: `${grams.toFixed(2)} gram`
                    });
                    
                    results.push({
                        label: 'Setara dengan',
                        value: `${mayamValue} mayam`
                    });
                    
                    results.push({
                        label: 'Perkiraan Harga',
                        value: `Rp ${price.toLocaleString('id-ID')}`
                    });
                    
                    document.getElementById('rupiah').value = '';
                } else if (rupiahValue > 0) {
                    // Konversi dari rupiah ke gram dan mayam
                    const grams = rupiahValue / goldPricePerGram;
                    const mayam = grams / mayamToGram;
                    
                    results.push({
                        label: 'Berat Emas',
                        value: `${grams.toFixed(2)} gram`
                    });
                    
                    results.push({
                        label: 'Setara dengan',
                        value: `${mayam.toFixed(2)} mayam`
                    });
                    
                    results.push({
                        label: 'Nominal Rupiah',
                        value: `Rp ${rupiahValue.toLocaleString('id-ID')}`
                    });
                    
                    document.getElementById('mayam').value = '';
                } else {
                    alert('Masukkan salah satu nilai (Mayam atau Rupiah) untuk menghitung konversi.');
                    return;
                }
                
                // Tampilkan hasil
                resultList.innerHTML = '';
                results.forEach(result => {
                    const li = document.createElement('li');
                    li.className = 'result-item';
                    li.innerHTML = `
                        <span class="result-label">${result.label}</span>
                        <span class="result-value">${result.value}</span>
                    `;
                    resultList.appendChild(li);
                });
                
                resultSection.style.display = 'block';
            });
        });
    </script>
</body>
</html>