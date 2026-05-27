@extends('chiensi.layouts.app')

@section('content')
    <div class="map-main-container" id="full-map-component">
        <!-- Thanh công cụ (Header Toolbar) -->
        <div class="map-tactical-header">
            <div class="header-left">
                <a href="{{ route('chiensi.map.index') }}" class="btn-tactical-back" title="Quay lại danh sách">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div class="title-box">
                    <span class="status-indicator"></span>
                    <h1 class="map-title">{{ $mapData['title'] }}</h1>
                    <div class="map-subtitle">
                        <i class="fas fa-map-marker-alt me-1 text-warning"></i> Hệ thống tham quan thực tế ảo 360°
                    </div>
                </div>
            </div>

            <div class="header-right">
                <!-- Thông báo nhắc nhở (Lưu ý) -->
                <div class="fullscreen-tip d-none d-md-flex" id="screen-tip">
                    <i class="fas fa-lightbulb me-2 text-warning"></i>
                    <span>Mẹo: Nhấn <b>Toàn màn hình</b> để quan sát rõ nhất</span>
                </div>

                <div class="action-group">
                    <button class="btn-action-map bg-gold text-dark ms-2" id="fs-btn" onclick="toggleFullScreen()">
                        <i class="fas fa-expand-arrows-alt me-2"></i><b>TOÀN MÀN HÌNH</b>
                    </button>
                </div>
            </div>
        </div>

        <!-- Cửa sổ hiển thị Iframe -->
        <div class="iframe-viewport">
            <!-- Loader -->
            <div id="loader" class="map-loader">
                <div class="military-spinner"></div>
                <p class="mt-3 text-gold fw-bold tracking-widest">ĐANG KHỞI TẠO KHÔNG GIAN 3D...</p>
            </div>

            <!-- CSS Clipping Area -->
            <div class="iframe-clipper">
                <iframe id="yoolife-iframe" src="{{ $mapData['url'] }}"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </div>

    <style>
        :root {
            --army-dark: #0d210d;
            --army-green: #1a3a1a;
            --gold: #b89d5f;
            --gold-bright: #e3c379;
        }

        .map-main-container {
            background: #000;
            height: 100vh;
            width: 100%;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Tactical Header */
        .map-tactical-header {
            height: 70px;
            background: linear-gradient(to right, #081208, #1a3a1a);
            border-bottom: 2px solid var(--gold);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(0,0,0,0.5);
        }

        .header-left, .header-right { display: flex; align-items: center; }

        .btn-tactical-back {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(184,157,95,0.3);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-tactical-back:hover { background: var(--gold); color: var(--army-dark); }

        .title-box { margin-left: 15px; position: relative; }
        .status-indicator {
            position: absolute; left: -12px; top: 8px;
            width: 6px; height: 6px; background: #2ecc71; border-radius: 50%;
            box-shadow: 0 0 8px #2ecc71; animation: blink 1.5s infinite;
        }
        .map-title { color: white; font-size: 1.1rem; font-weight: 800; margin: 0; text-transform: uppercase; letter-spacing: 0.5px; }
        .map-subtitle { font-size: 0.75rem; color: rgba(255,255,255,0.5); }

        /* Fullscreen Tip */
        .fullscreen-tip {
            background: rgba(184, 157, 95, 0.15);
            border: 1px solid var(--gold);
            padding: 6px 15px;
            border-radius: 50px;
            font-size: 0.8rem;
            color: white;
            margin-right: 20px;
            animation: pulse-gold 2s infinite;
        }

        /* Action Buttons */
        .btn-action-map {
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 0.85rem;
            transition: 0.3s;
            border: 1px solid transparent;
            display: flex; align-items: center;
        }
        .border-gold { border: 1px solid var(--gold); color: var(--gold); background: transparent; }
        .border-gold:hover { background: rgba(184,157,95,0.1); }
        .bg-gold { background: var(--gold); border-color: var(--gold); }
        .bg-gold:hover { background: var(--gold-bright); transform: translateY(-2px); }

        /* Viewport & Clipping */
        .iframe-viewport {
            flex-grow: 1;
            position: relative;
            overflow: hidden;
            background: #000;
        }

        .iframe-clipper {
            position: absolute;
            top: -50px; /* Bắt đầu cắt header YooLife */
            left: -200px; /* Bắt đầu cắt sidebar YooLife */
            width: calc(100% + 180px); /* Bù lại phần âm bên trái và phải */
            height: calc(100% + 100px); /* Bù lại phần âm bên trên và dưới */
        }

        #yoolife-iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* Loader Military Style */
        .map-loader {
            position: absolute; inset: 0; background: var(--army-dark);
            display: flex; flex-direction: column; align-items: center; justify-content: center; z-index: 50;
        }
        .military-spinner {
            width: 50px; height: 50px;
            border: 3px solid rgba(184,157,95,0.2);
            border-top: 3px solid var(--gold);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0.3; } }
        @keyframes pulse-gold {
            0% { box-shadow: 0 0 0 0 rgba(184, 157, 95, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(184, 157, 95, 0); }
            100% { box-shadow: 0 0 0 0 rgba(184, 157, 95, 0); }
        }

        .tracking-widest { letter-spacing: 3px; }
        .text-gold { color: var(--gold); }
    </style>

    <script>
        const iframe = document.getElementById('yoolife-iframe');
        const loader = document.getElementById('loader');
        const tip = document.getElementById('screen-tip');

        // Ẩn loader khi tải xong
        iframe.onload = () => {
            loader.style.fadeOut = "slow";
            setTimeout(() => { loader.style.display = 'none'; }, 500);
            
            // Ẩn thông báo mẹo sau 10 giây để khỏi vướng
            setTimeout(() => { tip.style.opacity = '0'; tip.style.transition = '1s'; }, 10000);
        };

        function toggleFullScreen() {
            const elem = document.getElementById("full-map-component");
            const fsBtn = document.getElementById("fs-btn");

            if (!document.fullscreenElement) {
                if (elem.requestFullscreen) {
                    elem.requestFullscreen();
                } else if (elem.webkitRequestFullscreen) {
                    elem.webkitRequestFullscreen();
                } else if (elem.msRequestFullscreen) {
                    elem.msRequestFullscreen();
                }
                fsBtn.innerHTML = '<i class="fas fa-compress-arrows-alt me-2"></i><b>THOÁT</b>';
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                }
                fsBtn.innerHTML = '<i class="fas fa-expand-arrows-alt me-2"></i><b>TOÀN MÀN HÌNH</b>';
            }
        }
        
        // Theo dõi sự kiện thay đổi fullscreen để cập nhật nút
        document.addEventListener('fullscreenchange', () => {
            const fsBtn = document.getElementById("fs-btn");
            if (!document.fullscreenElement) {
                fsBtn.innerHTML = '<i class="fas fa-expand-arrows-alt me-2"></i><b>TOÀN MÀN HÌNH</b>';
            }
        });
    </script>
@endsection