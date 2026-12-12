<!-- TOOLS INOVASI CALMSPACE -->
<section class="calm-tools-section" id="calmTools"
    data-focus-done="<?= $todayFocus > 0 ? '1' : '0' ?>"
    data-eye-done="<?= $todayBreaks > 0 ? '1' : '0' ?>"
    data-balance-done="<?= $wellnessScore >= 80 ? '1' : '0' ?>"
    data-insight-message="<?= htmlspecialchars($insightMessage, ENT_QUOTES, 'UTF-8') ?>">
    <div class="calm-tools-heading">
        <div>
            <span class="eyebrow">TOOLS INOVASI CALMSPACE</span>
            <h2>Ruang Kebiasaan Sehat</h2>
            <p class="muted">Bangun rutinitas kecil untuk menjaga fokus dan keseimbangan digital.</p>
        </div>
        <span class="tools-badge">6 WELLNESS TOOLS</span>
    </div>

    <div class="calm-tools-grid">
        <!-- SMART TASK PLANNER -->
        <article class="calm-tool-card task-tool">
            <div class="tool-card-top">
                <span class="tool-symbol">✓</span>
                <span class="tool-kicker">PRODUKTIVITAS</span>
            </div>
            <h3>Smart Task Planner</h3>
            <p>Catat kegiatan penting dan tandai tugas yang sudah selesai.</p>
            <form id="calmTaskForm" class="tool-inline-form">
                <input type="text" id="calmTaskInput" maxlength="80" placeholder="Contoh: Mengerjakan tugas..." aria-label="Tulis tugas">
                <button type="submit" class="tool-action">Tambah</button>
            </form>
            <ul id="calmTaskList" class="calm-task-list">
                <li class="task-empty">Belum ada tugas. Tambahkan kegiatanmu!</li>
            </ul>
            <small class="tool-footnote">Daftar tugas tersimpan di browser perangkat ini.</small>
        </article>

        <!-- WELLNESS ACHIEVEMENT -->
        <article class="calm-tool-card achievement-tool">
            <div class="tool-card-top">
                <span class="tool-symbol">★</span>
                <span class="tool-kicker">APRESIASI DIRI</span>
            </div>
            <h3>Wellness Achievement</h3>
            <p>Apresiasi langkah kecil yang sudah kamu lakukan hari ini.</p>
            <div class="achievement-list">
                <div><span class="achievement-medal">◉</span><span><b>Focus Starter</b><small>Selesaikan satu sesi fokus</small></span><em id="focusAchievement">Belum tercapai</em></div>
                <div><span class="achievement-medal">◎</span><span><b>Eye Care</b><small>Istirahatkan mata hari ini</small></span><em id="eyeAchievement">Belum tercapai</em></div>
                <div><span class="achievement-medal">♥</span><span><b>Digital Balance</b><small>Raih skor keseimbangan 80+</small></span><em id="balanceAchievement">Belum tercapai</em></div>
            </div>
        </article>

        <!-- HYDRATION REMINDER -->
        <article class="calm-tool-card hydration-tool">
            <div class="tool-card-top">
                <span class="tool-symbol">≈</span>
                <span class="tool-kicker">KEBIASAAN SEHAT</span>
            </div>
            <h3>Hydration Reminder</h3>
            <p>Catat gelas air yang sudah kamu minum hari ini.</p>
            <div class="water-counter">
                <strong id="waterCount">0</strong><span> / 8 gelas</span>
            </div>
            <div class="water-track"><div id="waterProgress"></div></div>
            <div class="water-actions">
                <button type="button" class="tool-action" id="addWater">+ Tambah 1 gelas</button>
                <button type="button" class="tool-secondary" id="resetWater">Reset</button>
            </div>
            <small class="tool-footnote">Target dapat disesuaikan dengan kebutuhan masing-masing.</small>
        </article>

        <!-- WEEKLY WELLNESS INSIGHT -->
        <article class="calm-tool-card insight-tool">
            <div class="tool-card-top">
                <span class="tool-symbol">↗</span>
                <span class="tool-kicker">RINGKASAN HARI INI</span>
            </div>
            <h3>Wellness Insight</h3>
            <p>Ringkasan berdasarkan data yang tersedia di dashboard hari ini.</p>
            <div class="insight-stats">
                <div><span>Waktu fokus</span><b><?= (int)$todayFocus ?> menit</b></div>
                <div><span>Istirahat mata</span><b><?= (int)$todayBreaks ?> kali</b></div>
                <div><span>Skor digital</span><b><?= (int)$wellnessScore ?>/100</b></div>
            </div>
            <div class="insight-message" id="insightMessage">Terus bangun kebiasaan digital yang seimbang. Setiap langkah kecil berarti!</div>
            <small class="tool-footnote">Ini ringkasan harian, bukan perbandingan data mingguan.</small>
        </article>

        <!-- DIGITAL DETOX CHALLENGE -->
        <article class="calm-tool-card detox-tool">
            <div class="tool-card-top">
                <span class="tool-symbol">⌁</span>
                <span class="tool-kicker">TANTANGAN HARIAN</span>
            </div>
            <h3>Digital Detox Challenge</h3>
            <p>Coba luangkan waktu sejenak dari layar dan lakukan aktivitas offline.</p>
            <div class="detox-challenge">
                <span class="detox-time">15 MENIT</span>
                <b>Screen-free moment</b>
                <small>Letakkan perangkat dan pilih aktivitas santai, seperti membaca atau merapikan meja.</small>
            </div>
            <button type="button" class="tool-action" id="detoxComplete">Saya sudah mencoba</button>
            <p class="detox-status" id="detoxStatus" aria-live="polite">Tantangan belum ditandai selesai hari ini.</p>
        </article>

        <!-- RELAX SOUND MIXER -->
        <article class="calm-tool-card sound-mixer-tool">
            <div class="tool-card-top">
                <span class="tool-symbol">♫</span>
                <span class="tool-kicker">SUASANA RELAKSASI</span>
            </div>
            <h3>Relax Sound Mixer</h3>
            <p>Gunakan pilihan suara latar yang sudah tersedia di bagian Suara Latar.</p>
            <div class="mixer-presets">
                <button type="button" class="mixer-preset" data-scroll-sound="rain">☔ Hujan</button>
                <button type="button" class="mixer-preset" data-scroll-sound="wave">≋ Ombak</button>
                <button type="button" class="mixer-preset" data-scroll-sound="tone">♫ Nada</button>
            </div>
            <small class="tool-footnote">Pilih preset untuk menuju kontrol suara latar di atas.</small>
        </article>
    </div>
</section>
