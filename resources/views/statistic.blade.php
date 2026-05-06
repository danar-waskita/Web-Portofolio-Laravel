@extends('layouts.main')
@section('title', 'Statistic & Telemetry')

@section('content')
<style>
    /* CSS Khusus untuk Peta Sirkuit Interaktif */
    .circuit-container {
        position: relative;
        width: 100%;
        max-width: 900px; 
        margin: 0 auto;
        border: 2px solid #333;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }

    .circuit-image {
        width: 100%;
        height: auto;
        display: block;
        filter: brightness(0.8) contrast(1.1); 
    }

    /* Titik Interaktif (Hotspots) */
    .hotspot {
        position: absolute;
        width: 16px;
        height: 16px;
        background-color: #00ff00;
        border-radius: 50%;
        transform: translate(-50%, -50%);
        cursor: crosshair;
        z-index: 10;
        box-shadow: 0 0 15px #00ff00;
    }
    
    .hotspot::after {
        content: '';
        position: absolute;
        top: -6px; left: -6px; right: -6px; bottom: -6px;
        border: 2px solid #00ff00;
        border-radius: 50%;
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(0.8); opacity: 1; }
        100% { transform: scale(1.8); opacity: 0; }
    }

    /* Kotak Data (Tooltip) Default - Rata Tengah */
    .hotspot-data {
        position: absolute;
        bottom: 25px;
        left: 50%;
        transform: translateX(-50%) translateY(10px);
        background: rgba(0, 0, 0, 0.9);
        border: 1px solid #FFFF00;
        color: #fff;
        padding: 15px;
        border-radius: 8px;
        width: 240px;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        pointer-events: none;
        font-family: 'Courier New', Courier, monospace;
        z-index: 20;
    }

    .hotspot:hover .hotspot-data {
        opacity: 1;
        visibility: visible;
        transform: translateX(-50%) translateY(0);
    }

    /* --- SOLUSI: Class Pintar untuk Titik di Pinggir Layar --- */
    
    /* Untuk titik di pinggir KANAN (Kotak mekar ke kiri) */
    .hotspot-data.position-right {
        left: auto;
        right: -15px; /* Jangkar di kanan */
        transform: translateY(10px); 
    }
    .hotspot:hover .hotspot-data.position-right {
        transform: translateY(0);
    }

    /* Untuk titik di pinggir KIRI (Kotak mekar ke kanan) */
    .hotspot-data.position-left {
        left: -15px; /* Jangkar di kiri */
        transform: translateY(10px);
    }
    .hotspot:hover .hotspot-data.position-left {
        transform: translateY(0);
    }
    /* -------------------------------------------------------- */

    .data-title { color: #FFFF00; font-weight: bold; border-bottom: 1px solid #555; padding-bottom: 5px; margin-bottom: 10px; font-size: 14px;}
    .data-row { display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 5px; }
    .data-val { color: #00ff00; font-weight: bold; }
</style>

<section class="about-section py-5">
    <div class="container">
        <h2 class="section-title text-center">Statistic & Telemetry</h2>
        <p class="about-desc text-center mb-4">Valentino Rossi's statistics and simulated performance data</p>
        
        <!-- Bagian Asli: Gambar & Teks -->
        <div class="row align-items-center mb-5 pb-4 border-bottom">
            <div class="col-md-6 text-center">
                <img src="{{ asset('assets/images/rossi2004.jpeg') }}" class="img-fluid rounded shadow-sm" style="max-height: 400px;" alt="Valentino Rossi Action">
            </div>
            <div class="col-md-6">
                <h2>The Doctor</h2>
                <p>Valentino Rossi, one of the most legendary motorcycle racers in MotoGP history, born on February 16, 1979, in Tavullia, Italy, is known as "The Doctor" for his charisma, aggressive riding style, and unique celebrations. He has won nine World Championship titles, seven of which were in the premier class (MotoGP/500cc), successfully winning titles with three different manufacturers—Aprilia, Honda, and Yamaha—a rare feat. Rossi's career peak occurred in the early to mid-2000s, where he demonstrated his dominance in the premier class. After securing his first 500cc World Championship with Honda in 2001 and sweeping the titles in 2002 and 2003 in the early MotoGP era, he made a crucial decision. The biggest moment of his career was in 2004 when he moved to Yamaha and immediately won the title, beginning his golden period. This dominance continued with the title in 2005, and after a difficult time in 2006-2007, he bounced back to reclaim the World Champion crown in 2008 and 2009.</p>
            </div>
        </div>

        <!-- HMI Telemetry Dashboard -->
        <div class="row justify-content-center mt-4 mb-5">
            <div class="col-12 text-center mb-4">
                <h3 class="font-weight-bold" style="color: #212529;">Mugello Circuit Telemetry</h3>
                <p class="text-muted">Simulasi pembacaan instrumen pada zona pengereman San Donato.</p>
            </div>

            <div class="col-12 mb-4">
                <div class="row text-center text-white" style="font-family: 'Courier New', Courier, monospace;">
                    <div class="col-md-4 mb-3">
                        <div class="p-4 rounded shadow" style="background-color: #1a1a1a; border-top: 4px solid #00ff00;">
                            <h5 class="text-uppercase text-muted mb-2" style="letter-spacing: 2px; font-size: 0.9rem;">Top Speed</h5>
                            <h1 class="display-4 font-weight-bold mb-0" style="color: #00ff00;">347</h1>
                            <small>KM/H</small>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="p-4 rounded shadow" style="background-color: #1a1a1a; border-top: 4px solid #FFFF00;">
                            <h5 class="text-uppercase text-muted mb-2" style="letter-spacing: 2px; font-size: 0.9rem;">Max Lean Angle</h5>
                            <h1 class="display-4 font-weight-bold mb-0" style="color: #FFFF00;">62&deg;</h1>
                            <small>DEGREES</small>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="p-4 rounded shadow" style="background-color: #1a1a1a; border-top: 4px solid #ff3333;">
                            <h5 class="text-uppercase text-muted mb-2" style="letter-spacing: 2px; font-size: 0.9rem;">Braking Power</h5>
                            <h1 class="display-4 font-weight-bold mb-0" style="color: #ff3333;">1.5</h1>
                            <small>G-FORCE</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-10 mt-3">
                <div class="p-4 rounded shadow" style="background-color: #1a1a1a;">
                    <h5 class="text-white mb-3 text-center" style="font-family: 'Courier New', Courier, monospace;">Speed Drop Trace (Corner Entry)</h5>
                    <canvas id="telemetryChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Peta Sirkuit Satelit Interaktif -->
        <div class="row justify-content-center mt-5 pt-4 border-top">
            <div class="col-12 text-center mb-4">
                <h3 class="font-weight-bold" style="color: #212529;">Interactive Sector Map</h3>
                <p class="text-muted">Arahkan kursor ke titik hijau pada lintasan untuk melihat data telemetri.</p>
            </div>

            <div class="col-12 text-center">
                <div class="circuit-container">
                    
                    <!-- Gambar Satelit -->
                    <img src="{{ asset('assets/images/mugello.jpg') }}" alt="Mugello Satellite Map" class="circuit-image">

                    <!-- Titik 1: San Donato (Kanan) -> Pakai position-right -->
                    <div class="hotspot" style="left: 91%; top: 50%;">
                        <div class="hotspot-data position-right">
                            <div class="data-title">Turn 1: San Donato</div>
                            <div class="data-row"><span>Action:</span> <span class="data-val text-danger">Hard Braking</span></div>
                            <div class="data-row"><span>Entry Speed:</span> <span class="data-val">347 km/h</span></div>
                            <div class="data-row"><span>Apex Speed:</span> <span class="data-val">88 km/h</span></div>
                            <div class="data-row"><span>Gear:</span> <span class="data-val">2nd Gear</span></div>
                        </div>
                    </div>

                    <!-- Titik 2: Casanova-Savelli (Tengah) -> Pakai bawaan (tengah) -->
                    <div class="hotspot" style="left: 30%; top: 63%;">
                        <div class="hotspot-data">
                            <div class="data-title">T6-T7: Casanova-Savelli</div>
                            <div class="data-row"><span>Action:</span> <span class="data-val text-warning">Quick Transition</span></div>
                            <div class="data-row"><span>Speed:</span> <span class="data-val">160 km/h</span></div>
                            <div class="data-row"><span>Lean Angle:</span> <span class="data-val">58&deg; (L to R)</span></div>
                            <div class="data-row"><span>Gear:</span> <span class="data-val">3rd Gear</span></div>
                        </div>
                    </div>

                    <!-- Titik 3: Arrabbiata 1 & 2 (Kiri Ekstrem) -> Pakai position-left -->
                    <div class="hotspot" style="left: 7%; top: 48%;">
                        <div class="hotspot-data position-left">
                            <div class="data-title">T8-T9: Arrabbiata 1 & 2</div>
                            <div class="data-row"><span>Action:</span> <span class="data-val" style="color: #00aaff;">High-Speed Corner</span></div>
                            <div class="data-row"><span>Speed:</span> <span class="data-val">210 km/h</span></div>
                            <div class="data-row"><span>G-Force:</span> <span class="data-val">1.3 G Lateral</span></div>
                            <div class="data-row"><span>Gear:</span> <span class="data-val">4th Gear</span></div>
                        </div>
                    </div>

                    <!-- Titik 4: Bucine (Kiri) -> Pakai position-left -->
                    <div class="hotspot" style="left: 14.5%; top: 49%;">
                        <div class="hotspot-data position-left">
                            <div class="data-title">Turn 15: Bucine</div>
                            <div class="data-row"><span>Action:</span> <span class="data-val text-warning">Exit Acceleration</span></div>
                            <div class="data-row"><span>Exit Speed:</span> <span class="data-val">140 km/h -> 300+</span></div>
                            <div class="data-row"><span>Traction:</span> <span class="data-val">High Slide</span></div>
                            <div class="data-row"><span>Gear:</span> <span class="data-val">3rd to 6th Gear</span></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</section>
@endsection

@push('scripts')
<script>
    $(function() {
        // Skrip Chart.js
        const ctxTelemetry = document.getElementById('telemetryChart').getContext('2d');
        const distanceLabels = ['300m', '250m', '200m', '150m', '100m', '50m', 'Apex'];
        const speedData = [347, 340, 280, 190, 120, 95, 88];

        new Chart(ctxTelemetry, {
            type: 'line',
            data: {
                labels: distanceLabels,
                datasets: [{
                    label: 'Speed (KM/H)',
                    data: speedData,
                    borderColor: '#FFFF00',
                    backgroundColor: 'rgba(255, 255, 0, 0.1)',
                    borderWidth: 3,
                    pointBackgroundColor: '#ff3333',
                    pointBorderColor: '#fff',
                    pointRadius: 5,
                    pointHoverRadius: 8,
                    fill: true,
                    tension: 0.4 
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { grid: { color: '#333' }, ticks: { color: '#ccc' }, suggestedMin: 50, suggestedMax: 360 },
                    x: { grid: { color: '#333' }, ticks: { color: '#ccc' } }
                }
            }
        });
    });
</script>
@endpush