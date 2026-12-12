<!-- FOKUS DAN SUARA LATAR -->
<section class="workspace-grid">

    <div class="panel focus-panel">

        <div class="panel-heading">
            <div>
                <span class="eyebrow">METODE POMODORO 2.0</span>
                <h2>Sesi Fokus &amp; Istirahat Terjadwal</h2>
            </div>

            <div class="mode-switch">
                <button class="selected" data-mode="focus" id="focusModeBtn">
                    ◉ Fokus (25m)
                </button>

                <button data-mode="break" id="breakModeBtn">
                    ☕ Istirahat (5m)
                </button>
            </div>
        </div>

        <div class="timer-area">

            <span class="status-label" id="timerStatus">
                🧠 WAKTU FOKUS SIAP
            </span>

            <div class="timer" id="timerDisplay">
                25:00
            </div>

            <p class="muted" id="timerHint">
                Atur napas, singkirkan distraksi,
                dan mulai satu tugas.
            </p>

            <!-- OPSI DURASI FOKUS (PILIHAN & CUSTOM) -->
            <div class="pomodoro-duration-picker" id="pomodoroDurationPicker" aria-label="Pilih durasi fokus">
                <button type="button" class="btn-soft pomodoro-preset active" data-minutes="25">25m</button>
                <button type="button" class="btn-soft pomodoro-preset" data-minutes="30">30m</button>
                <button type="button" class="btn-soft pomodoro-preset" data-minutes="60">1 Jam</button>
                <button type="button" class="btn-soft" id="pomodoroCustomBtn">Custom</button>
            </div>

            <div class="pomodoro-custom-panel" id="pomodoroCustomPanel" hidden>
                <input type="number" id="pomodoroCustomInput" min="1" max="240" step="1" placeholder="Menit (1-240)" aria-label="Durasi custom dalam menit">
                <button type="button" class="btn-primary-custom" id="pomodoroApplyCustomBtn">Terapkan</button>
            </div>

            <div class="timer-actions">

                <button class="btn-primary-custom" id="startTimer">
                    ▶ Mulai Sesi Fokus
                </button>

                <button class="btn-soft" id="resetTimer">
                    ↶ Reset
                </button>

                <button class="btn-outline-green" id="finishTimer">
                    ▸ Simulasi Selesai Sesi
                </button>

            </div>
        </div>
    </div>


    <!-- SUARA LATAR -->
    <aside class="panel sound-panel">

        <h3>🎧 Suara Latar Sintetis (Web Audio API)</h3>

        <p class="muted">
            Suara penenang pikiran dibuat langsung
            oleh browser tanpa file MP3.
        </p>

        <div class="sound-item">
            <span class="sound-icon rain">☔</span>

            <div>
                <b>Suara Hujan Tenang</b>
                <small>Pink noise frekuensi rendah</small>
            </div>

            <button class="btn-soft sound-btn" data-sound="rain">
                Putar
            </button>
        </div>

        <div class="sound-item">
            <span class="sound-icon wave">≋</span>

            <div>
                <b>Ombak Lautan</b>
                <small>Modulasi gelombang lembut</small>
            </div>

            <button class="btn-soft sound-btn" data-sound="wave">
                Putar
            </button>
        </div>

        <div class="sound-item">
            <span class="sound-icon tone">♫</span>

            <div>
                <b>Nada Relaksasi</b>
                <small>Nada lembut untuk menemani fokus</small>
            </div>

            <button class="btn-soft sound-btn" data-sound="tone">
                Putar
            </button>
        </div>

        <label class="volume-label">
            Volume Suara Latar
            <span id="volumeValue">50%</span>
        </label>

        <input
            type="range"
            id="volume"
            min="0"
            max="100"
            value="50"
            class="form-range"
        >

    </aside>

</section>
