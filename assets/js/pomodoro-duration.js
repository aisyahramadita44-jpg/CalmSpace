(() => {
    'use strict';

    const picker = document.getElementById('pomodoroDurationPicker');
    if (!picker) return;

    const presets = Array.from(picker.querySelectorAll('.pomodoro-preset'));
    const customBtn = document.getElementById('pomodoroCustomBtn');
    const customPanel = document.getElementById('pomodoroCustomPanel');
    const customInput = document.getElementById('pomodoroCustomInput');
    const applyCustomBtn = document.getElementById('pomodoroApplyCustomBtn');

    const timerDisplay = document.getElementById('timerDisplay');
    const timerStatus = document.getElementById('timerStatus');
    const focusModeBtn = document.getElementById('focusModeBtn');
    const breakModeBtn = document.getElementById('breakModeBtn');
    const startBtn = document.getElementById('startTimer');
    const resetBtn = document.getElementById('resetTimer');
    const finishBtn = document.getElementById('finishTimer');

    const PRESET_VALUES = [25, 30, 60];
    let focusMinutes = 25;
    let breakMinutes = 5;
    let currentMode = 'focus';
    let remainingSeconds = focusMinutes * 60;
    let intervalId = null;
    let isRunning = false;

    function formatClock(totalSec) {
        const safeSec = Math.max(0, Number(totalSec) || 0);
        const mins = Math.floor(safeSec / 60);
        const secs = safeSec % 60;
        return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
    }

    function stopInterval() {
        if (intervalId !== null) {
            clearInterval(intervalId);
            intervalId = null;
        }
        isRunning = false;
        if (startBtn) {
            startBtn.textContent = currentMode === 'focus' ? '▶ Mulai Sesi Fokus' : '▶ Mulai Istirahat';
        }
    }

    function renderModeAndTimer() {
        if (focusModeBtn) {
            focusModeBtn.textContent = `◉ Fokus (${focusMinutes}m)`;
            focusModeBtn.classList.toggle('selected', currentMode === 'focus');
        }
        if (breakModeBtn) {
            breakModeBtn.textContent = `☕ Istirahat (${breakMinutes}m)`;
            breakModeBtn.classList.toggle('selected', currentMode === 'break');
        }
        if (timerDisplay) {
            timerDisplay.textContent = formatClock(remainingSeconds);
        }
        if (timerStatus && !isRunning) {
            timerStatus.textContent = currentMode === 'focus' ? '🧠 WAKTU FOKUS SIAP' : '☕ WAKTU ISTIRAHAT SIAP';
        }
    }

    function setFocusDuration(mins, isCustom) {
        stopInterval();
        focusMinutes = mins;
        window.calmSpaceFocusMinutes = mins;
        currentMode = 'focus';
        remainingSeconds = focusMinutes * 60;

        presets.forEach((btn) => {
            btn.classList.toggle('active', !isCustom && Number(btn.dataset.minutes) === mins);
        });
        if (customBtn) {
            customBtn.classList.toggle('active', Boolean(isCustom));
        }

        renderModeAndTimer();
    }

    presets.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (customPanel) customPanel.hidden = true;
            setFocusDuration(Number(btn.dataset.minutes), false);
        });
    });

    if (customBtn && customPanel) {
        customBtn.addEventListener('click', () => {
            customPanel.hidden = !customPanel.hidden;
            if (!customPanel.hidden && customInput) {
                customInput.value = String(focusMinutes);
                customInput.focus();
            }
        });
    }

    function applyCustom() {
        if (!customInput) return;
        const val = parseInt(customInput.value, 10);
        if (!Number.isFinite(val) || val < 1 || val > 240) {
            customInput.focus();
            return;
        }
        if (customPanel) customPanel.hidden = true;
        setFocusDuration(val, !PRESET_VALUES.includes(val));
    }

    if (applyCustomBtn) {
        applyCustomBtn.addEventListener('click', applyCustom);
    }
    if (customInput) {
        customInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                applyCustom();
            }
        });
    }

    if (focusModeBtn) {
        focusModeBtn.addEventListener('click', (e) => {
            e.stopImmediatePropagation();
            stopInterval();
            currentMode = 'focus';
            remainingSeconds = focusMinutes * 60;
            renderModeAndTimer();
        }, true);
    }

    if (breakModeBtn) {
        breakModeBtn.addEventListener('click', (e) => {
            e.stopImmediatePropagation();
            stopInterval();
            currentMode = 'break';
            remainingSeconds = breakMinutes * 60;
            renderModeAndTimer();
        }, true);
    }

    if (startBtn) {
        startBtn.addEventListener('click', (e) => {
            e.stopImmediatePropagation();
            if (isRunning) {
                stopInterval();
                return;
            }
            if (remainingSeconds <= 0) {
                remainingSeconds = (currentMode === 'focus' ? focusMinutes : breakMinutes) * 60;
            }
            isRunning = true;
            startBtn.textContent = '❚❚ Jeda';
            if (timerStatus) {
                timerStatus.textContent = currentMode === 'focus' ? '🧠 SEDANG FOKUS...' : '☕ SEDANG ISTIRAHAT...';
            }
            intervalId = setInterval(() => {
                remainingSeconds -= 1;
                if (timerDisplay) {
                    timerDisplay.textContent = formatClock(remainingSeconds);
                }
                if (remainingSeconds <= 0) {
                    stopInterval();
                    if (timerStatus) {
                        timerStatus.textContent = currentMode === 'focus' ? '✓ SESI FOKUS SELESAI' : '✓ WAKTU ISTIRAHAT SELESAI';
                    }
                }
            }, 1000);
        }, true);
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', (e) => {
            e.stopImmediatePropagation();
            stopInterval();
            remainingSeconds = (currentMode === 'focus' ? focusMinutes : breakMinutes) * 60;
            renderModeAndTimer();
        }, true);
    }

    if (finishBtn) {
        finishBtn.addEventListener('click', (e) => {
            e.stopImmediatePropagation();
            stopInterval();
            remainingSeconds = 0;
            if (timerDisplay) {
                timerDisplay.textContent = '00:00';
            }
            if (timerStatus) {
                timerStatus.textContent = currentMode === 'focus' ? '✓ SESI FOKUS SELESAI' : '✓ WAKTU ISTIRAHAT SELESAI';
            }
        }, true);
    }

    renderModeAndTimer();
})();
