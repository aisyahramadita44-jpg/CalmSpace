(function () {
    'use strict';

    const chatMessages = document.getElementById('chatMessages');
    const chatForm = document.getElementById('chatForm');
    const chatInput = document.getElementById('chatInput');
    const typingRow = document.getElementById('typingRow');
    const voiceButton = document.getElementById('voiceInput');
    const voiceStatus = document.getElementById('voiceStatus');
    const sendButton = document.getElementById('sendButton');
    const clearButton = document.getElementById('clearChat');

    // Hentikan jika halaman bukan halaman Coach.
    if (!chatMessages || !chatForm || !chatInput) {
        return;
    }

    const conversationHistory = [];

    let activeSpeakButton = null;
    let recognition = null;
    let isListening = false;
    let autoSendAfterVoice = false;
    let pendingRequest = false;

    // Menampilkan pesan.
    function addMessage(text, sender) {
        const row = document.createElement('div');
        row.className = 'message-row ' +
            (sender === 'user' ? 'user-row' : 'assistant-row');

        const avatar = document.createElement('div');
        avatar.className = 'message-avatar';
        avatar.textContent = sender === 'user' ? '☺' : '✿';

        const content = document.createElement('div');
        content.className = 'message-content';

        const name = document.createElement('span');
        name.className = 'sender-name';
        name.textContent = sender === 'user' ? 'Kamu' : 'CalmSpace AI';

        const time = document.createElement('time');
        time.textContent = ' · ' + new Date().toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit'
        });

        name.appendChild(time);

        const bubble = document.createElement('div');
        bubble.className = 'message-bubble';

        String(text)
            .replace(/\r\n/g, '\n')
            .replace(/\r/g, '\n')
            .split(/\n{2,}/)
            .filter(function (paragraph) {
                return paragraph.trim() !== '';
            })
            .forEach(function (paragraph) {
                const p = document.createElement('p');
                p.textContent = paragraph;
                bubble.appendChild(p);
            });

        content.append(name, bubble);

        // Tombol Dengarkan untuk jawaban AI.
        if (sender !== 'user' && 'speechSynthesis' in window) {
            const speakButton = document.createElement('button');

            speakButton.type = 'button';
            speakButton.className = 'speak-button';
            speakButton.textContent = '🔊 Dengarkan';

            speakButton.addEventListener('click', function () {
                if (
                    activeSpeakButton === speakButton &&
                    window.speechSynthesis.speaking
                ) {
                    window.speechSynthesis.cancel();
                    speakButton.textContent = '🔊 Dengarkan';
                    activeSpeakButton = null;
                } else {
                    speakText(String(text), speakButton);
                }
            });

            content.appendChild(speakButton);
        }

        row.append(avatar, content);
        chatMessages.appendChild(row);

        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // Membacakan jawaban AI.
    function speakText(text, button) {
        if (!('speechSynthesis' in window)) {
            voiceStatus.textContent =
                'Browser tidak mendukung fitur suara.';
            return;
        }

        window.speechSynthesis.cancel();

        if (activeSpeakButton) {
            activeSpeakButton.textContent = '🔊 Dengarkan';
        }

        const utterance = new SpeechSynthesisUtterance(text);

        utterance.lang = 'id-ID';
        utterance.rate = 0.95;
        utterance.pitch = 1;

        activeSpeakButton = button;
        button.textContent = '■ Hentikan suara';

        utterance.onend = function () {
            button.textContent = '🔊 Dengarkan';
            activeSpeakButton = null;
        };

        utterance.onerror = function () {
            button.textContent = '🔊 Dengarkan';
            activeSpeakButton = null;
            voiceStatus.textContent = 'Suara jawaban tidak dapat diputar.';
        };

        window.speechSynthesis.speak(utterance);
    }

    // Meminta jawaban dari ai_reply.php.
    async function requestAIReply(message) {
        const response = await fetch('ai_reply.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                message: message,
                history: conversationHistory.slice(-10)
            })
        });

        const data = await response.json().catch(function () {
            return {};
        });

        if (!response.ok || !data.reply) {
            throw new Error(
                data.error ||
                'CalmSpace AI belum dapat menjawab. Pastikan Ollama aktif.'
            );
        }

        return data.reply;
    }

    // Mengirim pesan ke AI.
    async function sendMessage(text) {
        const message = String(text || '').trim();

        if (!message || pendingRequest) {
            return;
        }

        pendingRequest = true;

        addMessage(message, 'user');

        conversationHistory.push({
            role: 'user',
            content: message
        });

        chatInput.value = '';
        chatInput.style.height = 'auto';

        sendButton.disabled = true;
        voiceButton.disabled = true;
        typingRow.hidden = false;

        try {
            const reply = await requestAIReply(message);

            typingRow.hidden = true;
            addMessage(reply, 'assistant');

            conversationHistory.push({
                role: 'assistant',
                content: reply
            });

            if (conversationHistory.length > 12) {
                conversationHistory.splice(
                    0,
                    conversationHistory.length - 12
                );
            }

            voiceStatus.textContent =
                '✓ CalmSpace AI sudah membalas.';

        } catch (error) {
            typingRow.hidden = true;

            addMessage(
                'Maaf, CalmSpace AI belum dapat terhubung. ' +
                error.message,
                'assistant'
            );

            voiceStatus.textContent =
                'Periksa apakah Ollama sedang berjalan di laptop.';

        } finally {
            pendingRequest = false;
            sendButton.disabled = false;
            voiceButton.disabled = false;
            chatInput.focus();
        }
    }

    // Form kirim pesan.
    chatForm.addEventListener('submit', function (event) {
        event.preventDefault();
        sendMessage(chatInput.value);
    });

    // Enter untuk mengirim pesan.
    chatInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            chatForm.requestSubmit();
        }
    });

    // Tinggi textarea otomatis.
    chatInput.addEventListener('input', function () {
        this.style.height = 'auto';
        this.style.height =
            Math.min(this.scrollHeight, 120) + 'px';
    });

    // Tombol prompt pilihan.
    document.querySelectorAll('[data-prompt]').forEach(function (button) {
        button.addEventListener('click', function () {
            sendMessage(button.getAttribute('data-prompt') || '');
        });
    });

    // Memulai chat baru.
    if (clearButton) {
        clearButton.addEventListener('click', function () {
            if (pendingRequest) {
                voiceStatus.textContent =
                    'Tunggu sampai jawaban AI selesai.';
                return;
            }

            if ('speechSynthesis' in window) {
                window.speechSynthesis.cancel();
            }

            if (activeSpeakButton) {
                activeSpeakButton.textContent = '🔊 Dengarkan';
                activeSpeakButton = null;
            }

            conversationHistory.length = 0;
            chatMessages.innerHTML = '';

            addMessage(
                'Halo kembali! Ini awal percakapan baru. Apa yang ingin kamu ceritakan hari ini?',
                'assistant'
            );

            voiceStatus.textContent =
                'Percakapan baru dimulai.';
        });
    }

    // ==========================
    // INPUT SUARA / MICROPHONE
    // ==========================

    const SpeechRecognition =
        window.SpeechRecognition ||
        window.webkitSpeechRecognition;

    function setMicState(listening) {
        isListening = listening;

        voiceButton.classList.toggle('listening', listening);
        voiceButton.textContent = listening ? '■' : '🎙';

        voiceButton.setAttribute(
            'aria-label',
            listening ? 'Hentikan input suara' : 'Mulai input suara'
        );
    }

    if (SpeechRecognition) {
        recognition = new SpeechRecognition();

        recognition.lang = 'id-ID';
        recognition.continuous = false;
        recognition.interimResults = true;
        recognition.maxAlternatives = 1;

        recognition.onstart = function () {
            setMicState(true);

            voiceStatus.textContent =
                '🎙 Sedang mendengarkan... silakan berbicara.';
        };

        recognition.onresult = function (event) {
            let finalTranscript = '';
            let interimTranscript = '';

            for (
                let i = event.resultIndex;
                i < event.results.length;
                i++
            ) {
                const transcript =
                    event.results[i][0].transcript;

                if (event.results[i].isFinal) {
                    finalTranscript += transcript;
                } else {
                    interimTranscript += transcript;
                }
            }

            if (finalTranscript.trim()) {
                const current = chatInput.value.trim();

                chatInput.value =
                    (current ? current + ' ' : '') +
                    finalTranscript.trim();

                chatInput.dispatchEvent(
                    new Event('input', { bubbles: true })
                );

                autoSendAfterVoice = true;

                voiceStatus.textContent =
                    '✓ Suara terdeteksi. Menyiapkan balasan otomatis...';

            } else if (interimTranscript) {
                voiceStatus.textContent =
                    'Mengenali: ' + interimTranscript;
            }
        };

        recognition.onerror = function (event) {
            const messages = {
                'not-allowed':
                    'Izin mikrofon ditolak. Izinkan mikrofon di pengaturan situs.',
                'service-not-allowed':
                    'Layanan pengenalan suara diblokir browser.',
                'no-speech':
                    'Suara belum terdengar. Coba berbicara lagi.',
                'audio-capture':
                    'Mikrofon tidak ditemukan. Periksa perangkat input.',
                'network':
                    'Pengenalan suara membutuhkan koneksi internet.',
                'aborted':
                    'Perekaman suara dihentikan.'
            };

            autoSendAfterVoice = false;

            voiceStatus.textContent =
                messages[event.error] ||
                'Mikrofon bermasalah: ' + event.error;

            setMicState(false);
        };

        recognition.onend = function () {
            setMicState(false);

            if (autoSendAfterVoice) {
                autoSendAfterVoice = false;

                const spokenMessage = chatInput.value.trim();

                if (spokenMessage) {
                    sendMessage(spokenMessage);
                }
            }
        };

        voiceButton.addEventListener('click', async function () {
            if (isListening) {
                recognition.stop();
                return;
            }

            if (pendingRequest) {
                voiceStatus.textContent =
                    'Tunggu sampai jawaban AI selesai.';
                return;
            }

            if (
                !navigator.mediaDevices ||
                !navigator.mediaDevices.getUserMedia
            ) {
                voiceStatus.textContent =
                    'Browser tidak menyediakan akses mikrofon. Gunakan localhost.';
                return;
            }

            voiceButton.disabled = true;

            voiceStatus.textContent =
                'Memeriksa izin mikrofon...';

            let audioStream = null;

            try {
                audioStream =
                    await navigator.mediaDevices.getUserMedia({
                        audio: true
                    });

                audioStream.getTracks().forEach(function (track) {
                    track.stop();
                });

                audioStream = null;

                autoSendAfterVoice = false;
                recognition.start();

            } catch (error) {
                if (audioStream) {
                    audioStream.getTracks().forEach(function (track) {
                        track.stop();
                    });
                }

                const errors = {
                    'NotAllowedError':
                        'Izin mikrofon belum diberikan. Izinkan mikrofon di pengaturan situs.',
                    'NotFoundError':
                        'Mikrofon tidak ditemukan. Periksa perangkat input Windows.',
                    'NotReadableError':
                        'Mikrofon sedang digunakan aplikasi lain.',
                    'SecurityError':
                        'Akses mikrofon diblokir. Gunakan localhost atau HTTPS.'
                };

                voiceStatus.textContent =
                    errors[error.name] ||
                    'Mikrofon gagal diaktifkan: ' + error.message;

            } finally {
                voiceButton.disabled = false;
            }
        });

    } else {
        voiceButton.disabled = true;

        voiceStatus.textContent =
            'Gunakan Chrome atau Microsoft Edge terbaru untuk input suara.';
    }

    // Membersihkan fitur suara saat halaman ditutup.
    window.addEventListener('beforeunload', function () {
        if (recognition && isListening) {
            recognition.abort();
        }

        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
        }
    });

})();
