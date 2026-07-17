<?php
session_start();

if(isset($_SESSION['username'])){
    if($_SESSION['role'] == "admin"){
        header("Location: admin/dashboard.php");
        exit();
    }

    if($_SESSION['role'] == "petugas"){
        header("Location: petugas/dashboard.php");
        exit();
    }

    if($_SESSION['role'] == "warga"){
        header("Location: warga/dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            color: #102a43;
        }

        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 0 2rem;
        }

        .hero-card {
            width: 100%;
            max-width: none;
            background: #ffffff;
            border-radius: 1.4rem;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.18);
            overflow: hidden;
            border: 1px solid rgba(226, 232, 240, 0.75);
            animation: fadeInUp 0.8s ease-out;
        }

        .hero-grid {
            display: grid;
            gap: 0;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (min-width: 992px) {
            .hero-grid {
                grid-template-columns: 1fr 0.85fr;
            }
        }

        .hero-info {
            padding: 3rem 2.5rem;
            position: relative;
            overflow: hidden;
        }

        .hero-info::before,
        .hero-info::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            opacity: 0.24;
        }

        .hero-info::before {
            width: 160px;
            height: 160px;
            background: rgba(59, 130, 246, 0.12);
            top: -40px;
            right: -40px;
        }

        .hero-info::after {
            width: 120px;
            height: 120px;
            background: rgba(14, 165, 233, 0.10);
            bottom: -30px;
            left: -20px;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            font-size: 0.88rem;
            font-weight: 700;
            color: #0f766e;
            margin-bottom: 1rem;
        }

        .hero-title {
            margin: 0;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 900;
            line-height: 1.02;
            color: #0f172a;
            margin-bottom: 1.2rem;
        }

        .hero-text {
            color: #475569;
            font-size: 1.05rem;
            line-height: 1.8;
            max-width: 680px;
            margin-bottom: 2rem;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .hero-actions .btn {
            min-width: 160px;
            border-radius: 1rem;
            padding: 0.95rem 1.4rem;
            font-size: 0.97rem;
            font-weight: 700;
        }

        .hero-actions .btn-primary {
            background: linear-gradient(135deg, #0f766e, #2563eb);
            border: none;
            color: #fff;
        }

        .hero-actions .btn-outline-light {
            border-color: rgba(15, 23, 42, 0.12);
            color: #334155;
        }

        .hero-actions .btn-primary:hover {
            transform: translateY(-1px);
        }

        .hero-actions .btn-outline-light:hover {
            background: rgba(15, 23, 42, 0.04);
        }

        .hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-top: 1.75rem;
        }

        .hero-meta-item {
            background: rgba(59, 130, 246, 0.08);
            color: #1d4ed8;
            border-radius: 999px;
            padding: 0.65rem 1rem;
            font-size: 0.9rem;
            font-weight: 700;
        }

        .hero-blocks {
            padding: 2rem 1.6rem 2rem 1.6rem;
            background: #f8fafc;
            display: grid;
            gap: 1.2rem;
        }

        .weather-grid {
            display: flex;
            gap: 1rem;
            overflow-x: auto;
            padding-bottom: 0.75rem;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
        }

        .weather-grid::-webkit-scrollbar {
            height: 10px;
        }

        .weather-grid::-webkit-scrollbar-thumb {
            background: rgba(37, 99, 235, 0.35);
            border-radius: 999px;
        }

        .weather-card {
            background: linear-gradient(180deg, #ffffff 0%, #e5f3ff 100%);
            border-radius: 1.5rem;
            padding: 1.4rem 1.3rem;
            box-shadow: 0 16px 35px rgba(15, 23, 42, 0.09);
            border: 1px solid rgba(148, 163, 184, 0.16);
            display: grid;
            gap: 0.65rem;
            min-height: 200px;
            min-width: 220px;
            flex: 0 0 220px;
            scroll-snap-align: start;
            animation: fadeIn 0.8s ease-out;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .weather-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.16);
        }

        @media (max-width: 991px) {
            .hero-section {
                padding: 2rem 1rem;
                min-height: auto;
            }

            .hero-card {
                border-radius: 1.4rem;
            }

            .hero-info {
                padding: 2rem 1.8rem;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .hero-text {
                font-size: 1rem;
            }

            .hero-actions .btn {
                min-width: auto;
                width: 100%;
            }

            .hero-meta {
                flex-direction: column;
                align-items: stretch;
            }

            .hero-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 767px) {
            .weather-grid {
                grid-template-columns: 1fr;
            }

            .news-grid {
                grid-template-columns: 1fr;
            }

            .hero-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        .weather-card.header {
            padding-bottom: 1rem;
        }

        .weather-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.8rem;
        }

        .weather-city {
            font-size: 1rem;
            font-weight: 800;
            color: #0f172a;
        }

        .weather-time {
            font-size: 0.85rem;
            color: #475569;
        }

        .weather-temp {
            font-size: 2.25rem;
            font-weight: 900;
            color: #1d4ed8;
        }

        .weather-desc {
            color: #334155;
            font-size: 0.95rem;
            font-weight: 600;
            margin-top: 0.25rem;
        }

        .weather-icon {
            font-size: 2.6rem;
            line-height: 1;
        }

        .weather-loading {
            color: #64748b;
            font-size: 0.95rem;
        }

        .news-section {
            padding: 2rem;
            background: #ffffff;
            border-top: 1px solid rgba(148, 163, 184, 0.14);
        }

        .news-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .news-header h2 {
            margin: 0;
            font-size: 1.5rem;
            color: #0f172a;
        }

        .news-header a {
            font-size: 0.95rem;
            text-decoration: none;
            color: #2563eb;
            font-weight: 700;
        }

        .news-grid {
            display: grid;
            gap: 1rem;
        }

        @media (min-width: 768px) {
            .news-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 767px) {
            .weather-card {
                min-width: 240px;
            }
        }

        .news-card {
            background: linear-gradient(145deg, #eef2ff, #ffffff);
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 1.4rem;
            padding: 1.4rem;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            animation: fadeInUp 0.9s ease-out;
        }

        .news-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.14);
        }

        .news-card h3 {
            margin: 0 0 0.8rem;
            font-size: 1.08rem;
            color: #0f172a;
        }

        .news-card p {
            margin: 0 0 1rem;
            color: #475569;
            line-height: 1.7;
        }

        .news-link {
            color: #2563eb;
            font-weight: 700;
            text-decoration: none;
        }

        .news-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="hero-section">
    <div class="hero-card">
        <div class="hero-grid">
            <div class="hero-info">
                <span class="hero-label">Dashboard Utama</span>
                <h1 class="hero-title">Mitigasi Kebencanaan untuk Semua</h1>
                <p class="hero-text">Terus tingkatkan kesiapsiagaan dan pantau informasi cuaca serta bencana secara real-time. Login untuk melihat dashboard khusus role Anda.</p>
                <div class="hero-actions">
                    <a href="login.php" class="btn btn-primary">Masuk ke Login</a>
                    <a href="bencana_bmkg.php" class="btn btn-outline-light">Lihat Data BMKG</a>
                </div>
                <div class="hero-meta" style="margin-top:2rem;">
                    <div class="hero-meta-item">Akses petugas dan masyarakat</div>
                    <div class="hero-meta-item">Informasi real-time</div>
                </div>
            </div>
            <div class="hero-blocks">
                <div class="weather-grid" id="weatherGrid">
                    <div class="weather-card weather-loading">Memuat data cuaca...</div>
                </div>
            </div>
        </div>
        <div class="news-section">
            <div class="news-header">
                <h2>Berita Bencana Terbaru</h2>
                <a href="https://www.bnpb.go.id/" target="_blank">Lihat semua berita</a>
            </div>
            <div class="news-grid">
                <div class="news-card">
                    <h3>Tanah longsor di Garut setelah hujan lebat</h3>
                    <p>Hujan deras menyebabkan longsor di kawasan pegunungan Garut pagi ini. Tim evakuasi dikerahkan untuk memastikan warga aman.</p>
                    <a href="https://bnpb.go.id/" target="_blank" class="news-link">Baca selengkapnya</a>
                </div>
                <div class="news-card">
                    <h3>Waspada gelombang tinggi di pesisir selatan Jawa</h3>
                    <p>BMKG mengeluarkan peringatan gelombang tinggi untuk pesisir selatan Jawa. Nelayan dihimbau tidak berlayar sementara.</p>
                    <a href="https://www.bmkg.go.id/" target="_blank" class="news-link">Baca selengkapnya</a>
                </div>
                <div class="news-card">
                    <h3>Potensi banjir di Jakarta akibat hujan lebat</h3>
                    <p>Panduan kesiapsiagaan banjir dibagikan untuk warga Jakarta. Siapkan peralatan dan siaga di titik evakuasi.</p>
                    <a href="https://www.bnpb.go.id/" target="_blank" class="news-link">Baca selengkapnya</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const cityData = [
        { name: 'Jakarta', lat: -6.2088, lon: 106.8456, timezone: 'Asia/Jakarta' },
        { name: 'Bandung', lat: -6.9175, lon: 107.6191, timezone: 'Asia/Jakarta' },
        { name: 'Yogyakarta', lat: -7.7956, lon: 110.3695, timezone: 'Asia/Jakarta' },
        { name: 'Surabaya', lat: -7.2575, lon: 112.7521, timezone: 'Asia/Jakarta' },
        { name: 'Denpasar', lat: -8.6500, lon: 115.2167, timezone: 'Asia/Makassar' },
        { name: 'Medan', lat: 3.5952, lon: 98.6722, timezone: 'Asia/Jakarta' }
    ];

    const weatherGrid = document.getElementById('weatherGrid');

    const weatherIconMap = {
        0: '☀️',
        1: '🌤️',
        2: '⛅',
        3: '☁️',
        45: '🌫️',
        48: '🌫️',
        51: '🌦️',
        53: '🌦️',
        55: '🌧️',
        56: '🌧️',
        57: '🌧️',
        61: '🌧️',
        63: '🌧️',
        65: '🌧️',
        66: '🌧️',
        67: '🌧️',
        71: '🌨️',
        73: '🌨️',
        75: '🌨️',
        77: '🌨️',
        80: '🌧️',
        81: '🌧️',
        82: '🌧️',
        85: '🌨️',
        86: '🌨️',
        95: '⛈️',
        96: '⛈️',
        99: '⛈️'
    };

    const weatherDescriptionMap = {
        0: 'Cerah',
        1: 'Cerah berawan',
        2: 'Berawan',
        3: 'Tertutup awan',
        45: 'Kabut',
        48: 'Kabut es',
        51: 'Hujan gerimis ringan',
        53: 'Hujan gerimis sedang',
        55: 'Hujan gerimis lebat',
        56: 'Hujan es gerimis ringan',
        57: 'Hujan es gerimis lebat',
        61: 'Hujan ringan',
        63: 'Hujan sedang',
        65: 'Hujan lebat',
        66: 'Hujan es ringan',
        67: 'Hujan es lebat',
        71: 'Salju ringan',
        73: 'Salju sedang',
        75: 'Salju lebat',
        77: 'Butiran es',
        80: 'Hujan lokal ringan',
        81: 'Hujan lokal sedang',
        82: 'Hujan lokal lebat',
        85: 'Salju lokal ringan',
        86: 'Salju lokal lebat',
        95: 'Badai dengan petir',
        96: 'Badai es ringan',
        99: 'Badai es lebat'
    };

    function formatTime(timeString) {
        const date = new Date(timeString);
        return date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    }

    async function fetchWeather(city) {
        const url = `https://api.open-meteo.com/v1/forecast?latitude=${city.lat}&longitude=${city.lon}&current_weather=true&timezone=${city.timezone}`;
        const response = await fetch(url);
        if (!response.ok) {
            throw new Error('Gagal memuat cuaca');
        }
        return response.json();
    }

    function createWeatherCard(city, data) {
        const icon = weatherIconMap[data.weathercode] || '🌤️';
        return `
            <div class="weather-card">
                <div class="weather-top">
                    <div>
                        <div class="weather-city">${city.name}</div>
                        <div class="weather-time">${formatTime(data.time)} ${city.timezone === 'Asia/Makassar' ? 'WITA' : 'WIB'}</div>
                    </div>
                    <div class="weather-icon">${icon}</div>
                </div>
                <div class="weather-temp">${Math.round(data.temperature)}°C</div>
                <div class="weather-desc">${data.weathercode_description || 'Data cuaca'}</div>
            </div>
        `;
    }

    async function loadWeather() {
        const cards = await Promise.all(cityData.map(async city => {
            try {
                const result = await fetchWeather(city);
                return createWeatherCard(city, {
                    time: result.current_weather.time,
                    temperature: result.current_weather.temperature,
                    weathercode: result.current_weather.weathercode,
                    weathercode_description: weatherDescriptionMap[result.current_weather.weathercode] || 'Cuaca saat ini'
                });
            } catch (error) {
                return `
                    <div class="weather-card">
                        <div class="weather-city">${city.name}</div>
                        <div class="weather-time">--</div>
                        <div class="weather-temp">--</div>
                        <div class="weather-desc">Tidak dapat memuat data</div>
                    </div>
                `;
            }
        }));

        weatherGrid.innerHTML = cards.join('');
    }

    loadWeather();
</script>
</body>
</html>