@extends('chiensi.layouts.app')

@section('content')
    <div class="song-detail-wrapper py-4">
        <div class="container">
            <div class="row g-4">
                <!-- PHẦN DANH MỤC: TỐI ƯU GỌN GÀNG -->
                <div class="col-lg-4 col-xl-3">
                    <div class="playlist-sidebar shadow-sm">
                        <div class="playlist-header-modern">
                            <i class="fas fa-list-ul me-2"></i>
                            <span>DANH MỤC BÀI HÁT</span>
                        </div>
                        <div class="playlist-scroll-area">
                            @foreach ($allSongs as $index => $s)
                                <a href="{{ route('chiensi.songs.show', $s->id) }}"
                                    class="playlist-item-modern {{ $s->id == $song->id ? 'active' : '' }}">
                                    <div class="item-index">{{ sprintf('%02d', $index + 1) }}</div>
                                    <div class="item-details">
                                        <div class="item-title-modern">{{ $s->title }}</div>
                                        <div class="item-sub">Bài quy định</div>
                                    </div>
                                    @if ($s->id == $song->id)
                                        <div class="playing-wave">
                                            <span></span><span></span><span></span>
                                        </div>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- PHẦN TRÌNH PHÁT NHẠC -->
                <div class="col-lg-8 col-xl-9">
                    <div class="main-player-card">
                        <div class="player-hero-section"
                            style="background-image: linear-gradient(to bottom, rgba(45, 70, 40, 0.8), #1a2a16), url('{{ $song->image_path ? asset('storage/' . $song->image_path) : asset('assets/img/default-army.jpg') }}');">

                            <div class="text-center pt-5">
                                <span class="badge-number">BÀI SỐ {{ $song->order_index }}</span>
                                <h1 class="song-title-display">{{ $song->title }}</h1>
                                <p class="song-subtitle">Hành khúc Quân đội nhân dân Việt Nam</p>
                            </div>

                            <div class="disk-container">
                                <div class="vinyl-record {{ $song->audio_path ? '' : 'disabled' }}" id="vinyl-disk">
                                    <img src="{{ $song->image_path ? asset('storage/' . $song->image_path) : asset('assets/img/default-army.jpg') }}"
                                        alt="cover">
                                    <div class="center-hole"></div>
                                </div>
                            </div>

                            @if ($song->audio_path)
                                <audio id="main-audio" preload="auto">
                                    <source src="{{ asset('storage/' . $song->audio_path) }}" type="audio/mpeg">
                                </audio>

                                <div class="player-controls-group">
                                    <!-- Progress Bar Fixed -->
                                    <div class="progress-area-container mb-4">
                                        <div class="time-display" id="current-time">00:00</div>
                                        <div class="progress-bar-clickable" id="progress-container">
                                            <div class="progress-rail"></div>
                                            <div class="progress-fill" id="progress-bar">
                                                <div class="progress-knob"></div>
                                            </div>
                                        </div>
                                        <div class="time-display" id="total-duration">00:00</div>
                                    </div>

                                    <div class="buttons-row">
                                        <div class="vol-control">
                                            <button id="mute-btn" class="ctrl-btn-small"><i
                                                    class="fas fa-volume-up"></i></button>
                                            <input type="range" id="volume-slider" min="0" max="1"
                                                step="0.05" value="0.8" class="vol-slider">
                                        </div>

                                        <div class="main-actions">
                                            <button id="loop-btn" class="ctrl-btn-small" title="Lặp lại"><i
                                                    class="fas fa-redo"></i></button>
                                            <button id="play-pause" class="btn-main-play">
                                                <i class="fas fa-play"></i>
                                            </button>
                                            <button id="stop-btn" class="ctrl-btn-small"><i
                                                    class="fas fa-stop"></i></button>
                                        </div>

                                        <button id="btn-show-effects" class="ctrl-btn-small"><i
                                                class="fas fa-magic"></i></button>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Soundboard -->
                        <div class="sound-effects-panel" id="effects-panel">
                            <button onclick="playSFX('vothay')" class="sfx-pill">👏 Vỗ tay</button>
                            <button onclick="playSFX('trong')" class="sfx-pill">🥁 Tiếng trống</button>
                            <button onclick="playSFX('coihieu')" class="sfx-pill">🎺 Còi hiệu</button>
                            <audio id="sfx-vothay" src="https://www.myinstants.com/media/sounds/applause-7.mp3"></audio>
                            <audio id="sfx-trong"
                                src="https://www.myinstants.com/media/sounds/marching-drum-loop.mp3"></audio>
                            <audio id="sfx-coihieu" src="https://www.myinstants.com/media/sounds/bugle-call.mp3"></audio>
                        </div>

                        <!-- Lyrics -->
                        <div class="lyrics-section">
                            <div class="lyrics-title">
                                <span>LỜI BÀI HÁT</span>
                            </div>
                            <div class="lyrics-content">
                                {!! $song->lyrics !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        :root {
            --army-green: #2d4628;
            --army-dark: #1a2a16;
            --gold-primary: #d4af37;
            --gold-light: #f1d592;
            --text-gray: #a0a0a0;
        }

        body {
            background-color: #f0f2f0;
        }

        /* Sidebar Playlist */
        .playlist-sidebar {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            position: sticky;
            top: 20px;
        }

        .playlist-header-modern {
            background: var(--army-green);
            color: white;
            padding: 15px 20px;
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }

        .playlist-scroll-area {
            max-height: 600px;
            overflow-y: auto;
        }

        .playlist-item-modern {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            text-decoration: none;
            color: #333;
            border-bottom: 1px solid #eee;
            transition: 0.2s;
        }

        .playlist-item-modern:hover {
            background: #f8fdf8;
            color: var(--army-green);
        }

        .playlist-item-modern.active {
            background: #f0f4ef;
            border-left: 4px solid var(--army-green);
        }

        .item-index {
            font-weight: 700;
            color: #ccc;
            margin-right: 15px;
            width: 25px;
        }

        .playlist-item-modern.active .item-index {
            color: var(--army-green);
        }

        .item-title-modern {
            font-size: 0.9rem;
            font-weight: 600;
            line-height: 1.2;
        }

        .item-sub {
            font-size: 0.75rem;
            color: #888;
        }

        /* Playing Wave Animation */
        .playing-wave {
            display: flex;
            align-items: flex-end;
            gap: 2px;
            height: 12px;
            margin-left: auto;
        }

        .playing-wave span {
            width: 3px;
            background: var(--army-green);
            animation: wave 1s infinite alternate;
        }

        .playing-wave span:nth-child(2) {
            animation-delay: 0.2s;
        }

        .playing-wave span:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes wave {
            from {
                height: 3px;
            }

            to {
                height: 12px;
            }
        }

        /* Main Player Card */
        .main-player-card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .player-hero-section {
            background-size: cover;
            background-position: center;
            padding: 30px;
            position: relative;
            color: white;
        }

        .badge-number {
            background: var(--gold-primary);
            color: var(--army-dark);
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 800;
            font-size: 0.75rem;
        }

        .song-title-display {
            font-weight: 800;
            text-transform: uppercase;
            margin-top: 10px;
            font-size: 2.2rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }

        /* Vinyl Disk */
        .disk-container {
            display: flex;
            justify-content: center;
            margin: 30px 0;
        }

        .vinyl-record {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            border: 8px solid #333;
            position: relative;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.4);
            animation: rotate 6s linear infinite;
            animation-play-state: paused;
        }

        .vinyl-record.playing {
            animation-play-state: running;
        }

        .vinyl-record img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }

        .center-hole {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 40px;
            height: 40px;
            background: #1a1a1a;
            border-radius: 50%;
            border: 4px solid rgba(255, 255, 255, 0.1);
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        /* Progress Bar (FIXED) */
        .progress-area-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .progress-bar-clickable {
            flex-grow: 1;
            height: 20px;
            display: flex;
            align-items: center;
            cursor: pointer;
            position: relative;
        }

        .progress-rail {
            width: 100%;
            height: 6px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            position: absolute;
        }

        .progress-fill {
            height: 6px;
            background: var(--gold-primary);
            border-radius: 10px;
            position: relative;
            width: 0%;
            pointer-events: none;
        }

        .progress-knob {
            width: 14px;
            height: 14px;
            background: white;
            border-radius: 50%;
            position: absolute;
            right: -7px;
            top: -4px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
        }

        .time-display {
            font-size: 0.8rem;
            font-family: monospace;
            min-width: 40px;
        }

        /* Controls */
        .buttons-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .btn-main-play {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            border: none;
            background: var(--gold-primary);
            color: var(--army-dark);
            font-size: 1.5rem;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);
        }

        .btn-main-play:hover {
            transform: scale(1.05);
            background: var(--gold-light);
        }

        .ctrl-btn-small {
            background: transparent;
            border: none;
            color: white;
            opacity: 0.8;
            font-size: 1.1rem;
            transition: 0.2s;
        }

        .ctrl-btn-small:hover {
            opacity: 1;
            color: var(--gold-primary);
        }

        .ctrl-btn-small.active {
            color: var(--gold-primary);
            opacity: 1;
        }

        .vol-slider {
            width: 80px;
            accent-color: var(--gold-primary);
        }

        /* Effects & Lyrics */
        .sound-effects-panel {
            background: #f8f9fa;
            padding: 15px;
            display: none;
            justify-content: center;
            gap: 10px;
            border-bottom: 1px solid #eee;
        }

        .sfx-pill {
            border: 1px solid #ddd;
            background: #fff;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            transition: 0.2s;
        }

        .sfx-pill:hover {
            background: var(--army-green);
            color: white;
        }

        .lyrics-section {
            padding: 40px;
            text-align: center;
        }

        .lyrics-title {
            margin-bottom: 30px;
            border-bottom: 1px solid #eee;
            height: 10px;
        }

        .lyrics-title span {
            background: #fff;
            padding: 0 20px;
            color: var(--gold-primary);
            font-weight: 800;
            letter-spacing: 2px;
        }

        .lyrics-content {
            font-size: 1.15rem;
            line-height: 2;
            color: #444;
            white-space: pre-line;
        }

        @media (max-width: 768px) {
            .song-title-display {
                font-size: 1.5rem;
            }

            .vol-control {
                display: none;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const audio = document.getElementById('main-audio');
            const playPauseBtn = document.getElementById('play-pause');
            const progressContainer = document.getElementById('progress-container');
            const progressBar = document.getElementById('progress-bar');
            const vinyl = document.getElementById('vinyl-disk');
            const volumeSlider = document.getElementById('volume-slider');
            const muteBtn = document.getElementById('mute-btn');
            const loopBtn = document.getElementById('loop-btn');
            const stopBtn = document.getElementById('stop-btn');
            const effectsBtn = document.getElementById('btn-show-effects');
            const effectsPanel = document.getElementById('effects-panel');

            // Play/Pause logic
            playPauseBtn.addEventListener('click', () => {
                if (audio.paused) {
                    audio.play();
                    playPauseBtn.innerHTML = '<i class="fas fa-pause"></i>';
                    vinyl.classList.add('playing');
                } else {
                    audio.pause();
                    playPauseBtn.innerHTML = '<i class="fas fa-play"></i>';
                    vinyl.classList.remove('playing');
                }
            });

            // Stop logic
            stopBtn.addEventListener('click', () => {
                audio.pause();
                audio.currentTime = 0;
                playPauseBtn.innerHTML = '<i class="fas fa-play"></i>';
                vinyl.classList.remove('playing');
            });

            // Progress bar logic (SỬA LỖI CLICK)
            audio.addEventListener('timeupdate', () => {
                const percent = (audio.currentTime / audio.duration) * 100;
                progressBar.style.width = `${percent}%`;
                document.getElementById('current-time').innerText = formatTime(audio.currentTime);
            });

            audio.addEventListener('loadedmetadata', () => {
                document.getElementById('total-duration').innerText = formatTime(audio.duration);
            });

            // Hàm xử lý click thanh tiến trình chính xác
            progressContainer.addEventListener('click', function(e) {
                // Lấy tọa độ và độ rộng của container
                const rect = progressContainer.getBoundingClientRect();
                const offsetX = e.clientX - rect.left; // Vị trí click so với lề trái của container
                const width = rect.width;
                const percentage = offsetX / width;

                // Gán giá trị mới cho audio
                audio.currentTime = percentage * audio.duration;
            });

            // Volume & Loop
            volumeSlider.addEventListener('input', (e) => {
                audio.volume = e.target.value;
                muteBtn.innerHTML = audio.volume == 0 ? '<i class="fas fa-volume-mute"></i>' :
                    '<i class="fas fa-volume-up"></i>';
            });

            loopBtn.addEventListener('click', () => {
                audio.loop = !audio.loop;
                loopBtn.classList.toggle('active');
            });

            effectsBtn.addEventListener('click', () => {
                effectsPanel.style.display = (effectsPanel.style.display === 'flex') ? 'none' : 'flex';
            });

            function formatTime(seconds) {
                if (isNaN(seconds)) return "00:00";
                let min = Math.floor(seconds / 60);
                let sec = Math.floor(seconds % 60);
                return `${min < 10 ? '0'+min : min}:${sec < 10 ? '0'+sec : sec}`;
            }
        });

        function playSFX(type) {
            const sfx = document.getElementById('sfx-' + type);
            sfx.currentTime = 0;
            sfx.volume = 0.4;
            sfx.play();
        }
    </script>
@endsection
