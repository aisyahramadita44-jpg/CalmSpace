<?php
require 'config/koneksi.php';

$pageTitle = 'AI Self-Care Coach';

// Mengambil mood terbaru
$latest = null;

$moods = mysqli_query(
    $conn,
    "SELECT mood, stress_level
     FROM mood_entries
     ORDER BY created_at DESC
     LIMIT 1"
);

if ($moods) {
    $latest = mysqli_fetch_assoc($moods);
}

require 'includes/header.php';
?>

<link rel="stylesheet" href="assets/css/coach.css">

<section class="coach-page">

    <div class="coach-intro">
        <div>
            <span class="coach-eyebrow">CALMSPACE PERSONAL COMPANION</span>
            <h1>Ruang Cerita &amp; Self-Care</h1>
            <p>
                Ceritakan apa yang sedang kamu rasakan.
                Kita bisa mencari langkah kecil yang terasa nyaman, satu per satu.
            </p>
        </div>

        <div class="coach-status">
            <span></span> Siap menemanimu
        </div>
    </div>

    <section class="chat-shell" aria-label="Percakapan CalmSpace">

        <aside class="chat-sidebar">

            <div class="assistant-profile">
                <div class="assistant-avatar">✿</div>
                <div>
                    <strong>CalmSpace AI</strong>
                    <small><span class="online-dot"></span> Self-care companion</small>
                </div>
            </div>

            <div class="sidebar-divider"></div>

            <p class="sidebar-label">MULAI DARI SINI</p>

            <button class="suggestion-chip" type="button"
                data-prompt="Aku sedang merasa stres. Bisa bantu aku menenangkan pikiran?">
                <span>☁</span> Aku sedang stres
            </button>

            <button class="suggestion-chip" type="button"
                data-prompt="Akhir-akhir ini aku merasa lelah. Apa yang bisa kulakukan?">
                <span>☾</span> Aku merasa lelah
            </button>

            <button class="suggestion-chip" type="button"
                data-prompt="Aku sulit fokus dan mudah terdistraksi. Ada saran?">
                <span>✧</span> Aku sulit fokus
            </button>

            <button class="suggestion-chip" type="button"
                data-prompt="Aku ingin merasa lebih tenang. Bisa temani aku sebentar?">
                <span>♡</span> Aku ingin lebih tenang
            </button>

            <div class="sidebar-note">
                <span class="note-icon">🌿</span>
                <strong>Pelan-pelan saja.</strong>
                <p>
                    Kamu tidak harus menyelesaikan semuanya sekaligus.
                    Mulai dari satu hal kecil juga berarti.
                </p>
            </div>

            <?php if ($latest): ?>
                <div class="latest-mood">
                    <span class="sidebar-label">CATATAN MOOD TERAKHIR</span>
                    <strong>
                        <?= htmlspecialchars((string)$latest['mood'], ENT_QUOTES, 'UTF-8') ?>
                    </strong>
                    <small>
                        Tingkat stres: <?= (int)$latest['stress_level'] ?>/10
                    </small>
                </div>
            <?php endif; ?>

        </aside>

        <div class="chat-main">

            <header class="chat-topbar">

                <div class="mobile-assistant">
                    <div class="mini-avatar">✿</div>
                    <div>
                        <strong>CalmSpace AI</strong>
                        <small><span class="online-dot"></span> Siap mendengarkan</small>
                    </div>
                </div>

                <div class="chat-topbar-actions">
                    <span class="privacy-label">◈ Percakapan tidak disimpan</span>

                    <button type="button" class="clear-chat" id="clearChat">
                        ↻ <span>Chat baru</span>
                    </button>
                </div>

            </header>

            <div class="chat-messages" id="chatMessages"
                aria-live="polite" aria-label="Pesan percakapan">

                <div class="message-row assistant-row">
                    <div class="message-avatar">✿</div>

                    <div class="message-content">
                        <span class="sender-name">
                            CalmSpace AI <time>Baru saja</time>
                        </span>

                        <div class="message-bubble">
                            <p>Halo! Selamat datang di ruang cerita CalmSpace. 🌿</p>
                            <p>
                                Aku bisa membantu kamu mengeksplorasi perasaan,
                                mencari cara menghadapi hari yang terasa berat,
                                atau sekadar berdiskusi tentang kebiasaan sehat.
                            </p>
                            <p>Apa yang sedang ada di pikiranmu hari ini?</p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="typing-row" id="typingRow" hidden>
                <div class="message-avatar">✿</div>
                <div class="typing-bubble">
                    <i></i><i></i><i></i>
                    <span>CalmSpace sedang menyusun respons...</span>
                </div>
            </div>

            <div class="quick-prompts">
                <button type="button"
                    data-prompt="Bantu aku membuat rutinitas self-care sederhana.">
                    Rutinitas self-care
                </button>

                <button type="button"
                    data-prompt="Bagaimana cara mengelola stres karena tugas sekolah?">
                    Stres sekolah
                </button>

                <button type="button"
                    data-prompt="Beri aku latihan relaksasi singkat.">
                    Latihan relaksasi
                </button>
            </div>

            <form class="chat-composer" id="chatForm">

                <button class="voice-button" type="button" id="voiceInput"
                    title="Gunakan input suara" aria-label="Gunakan input suara">
                    🎙
                </button>

                <label class="sr-only" for="chatInput">
                    Tulis pesan untuk CalmSpace
                </label>

                <textarea id="chatInput" rows="1" maxlength="1000"
                    placeholder="Ceritakan apa yang sedang kamu rasakan..."
                    required></textarea>

                <button class="send-button" type="submit" id="sendButton">
                    ➤
                </button>

            </form>

            <div class="composer-footer">
                <span id="voiceStatus">
                    Tekan 🎙 untuk berbicara · Pesan suara dikirim otomatis
                </span>
                <span>Ruang aman untuk bercerita</span>
            </div>

            <p class="disclaimer">
                CalmSpace adalah pendamping self-care, bukan layanan diagnosis
                atau pengganti psikolog/konselor. Hindari membagikan informasi
                pribadi yang sensitif.
            </p>

        </div>
    </section>
</section>

<script src="assets/js/coach.js" defer></script>

<?php require 'includes/footer.php'; ?>
