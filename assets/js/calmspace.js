(() => {
    'use strict';

    const STORAGE_KEY = 'calmspace_tools_v1';

    // Gunakan tanggal lokal perangkat, bukan UTC, agar reset harian sesuai waktu Indonesia.
    const now = new Date();
    const today = [
        now.getFullYear(),
        String(now.getMonth() + 1).padStart(2, '0'),
        String(now.getDate()).padStart(2, '0')
    ].join('-');

    let saved = {};
    try {
        saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
    } catch (error) {
        console.warn('CalmSpace: data lokal tidak dapat dibaca.', error);
    }

    if (!saved || typeof saved !== 'object' || saved.date !== today) {
        saved = { date: today, tasks: [], water: 0, detox: false };
    }

    if (!Array.isArray(saved.tasks)) saved.tasks = [];
    if (!Number.isFinite(Number(saved.water))) saved.water = 0;
    saved.water = Math.max(0, Math.min(8, Number(saved.water)));
    saved.detox = Boolean(saved.detox);

    function persist() {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(saved));
        } catch (error) {
            console.warn('CalmSpace: data tidak dapat disimpan di browser.', error);
        }
    }

    function byId(id) {
        return document.getElementById(id);
    }

    // 1. SMART TASK PLANNER
    const taskForm = byId('calmTaskForm');
    const taskInput = byId('calmTaskInput');
    const taskList = byId('calmTaskList');

    function renderTasks() {
        if (!taskList) return;

        taskList.replaceChildren();

        if (saved.tasks.length === 0) {
            const empty = document.createElement('li');
            empty.className = 'task-empty';
            empty.textContent = 'Belum ada tugas. Tambahkan kegiatanmu!';
            taskList.appendChild(empty);
            return;
        }

        saved.tasks.forEach((task, index) => {
            const li = document.createElement('li');
            if (task.done) li.classList.add('task-done');

            const check = document.createElement('input');
            check.type = 'checkbox';
            check.checked = Boolean(task.done);
            check.setAttribute('aria-label', 'Tandai tugas selesai');
            check.addEventListener('change', () => {
                saved.tasks[index].done = check.checked;
                persist();
                renderTasks();
            });

            const label = document.createElement('span');
            label.textContent = task.text;

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'task-delete';
            remove.textContent = '×';
            remove.setAttribute('aria-label', 'Hapus tugas');
            remove.addEventListener('click', () => {
                saved.tasks.splice(index, 1);
                persist();
                renderTasks();
            });

            li.append(check, label, remove);
            taskList.appendChild(li);
        });
    }

    if (taskForm && taskInput && taskList) {
        taskForm.addEventListener('submit', (event) => {
            event.preventDefault();
            const value = taskInput.value.trim();
            if (!value) {
                taskInput.focus();
                return;
            }

            saved.tasks.push({ text: value, done: false });
            persist();
            renderTasks();
            taskInput.value = '';
            taskInput.focus();
        });
        renderTasks();
    } else {
        console.warn('CalmSpace: elemen Smart Task Planner tidak ditemukan.');
    }

    // 2. HYDRATION REMINDER
    const waterCount = byId('waterCount');
    const waterProgress = byId('waterProgress');
    const addWater = byId('addWater');
    const resetWater = byId('resetWater');

    function renderWater() {
        saved.water = Math.max(0, Math.min(8, Number(saved.water) || 0));
        if (waterCount) waterCount.textContent = String(saved.water);
        if (waterProgress) waterProgress.style.width = `${saved.water / 8 * 100}%`;
        if (addWater) addWater.disabled = saved.water >= 8;
    }

    if (addWater) {
        addWater.addEventListener('click', () => {
            saved.water = Math.min(8, saved.water + 1);
            persist();
            renderWater();
        });
    }
    if (resetWater) {
        resetWater.addEventListener('click', () => {
            saved.water = 0;
            persist();
            renderWater();
        });
    }
    renderWater();

    // 3. DIGITAL DETOX CHALLENGE
    const detoxStatus = byId('detoxStatus');
    const detoxButton = byId('detoxComplete');

    function renderDetox() {
        if (detoxStatus) {
            detoxStatus.textContent = saved.detox
                ? '✓ Tantangan ditandai selesai. Kerja bagus!'
                : 'Tantangan belum ditandai selesai hari ini.';
        }
        if (detoxButton) {
            detoxButton.textContent = saved.detox
                ? 'Batalkan tanda selesai'
                : 'Saya sudah mencoba';
            detoxButton.setAttribute('aria-pressed', String(saved.detox));
        }
    }

    if (detoxButton) {
        detoxButton.addEventListener('click', () => {
            saved.detox = !saved.detox;
            persist();
            renderDetox();
        });
    }
    renderDetox();

    // 4. WELLNESS ACHIEVEMENT & INSIGHT
    const toolsRoot = document.querySelector('.calm-tools-section');
    if (toolsRoot) {
        const achievementStates = [
            ['focusAchievement', toolsRoot.dataset.focusDone === '1'],
            ['eyeAchievement', toolsRoot.dataset.eyeDone === '1'],
            ['balanceAchievement', toolsRoot.dataset.balanceDone === '1']
        ];

        achievementStates.forEach(([id, done]) => {
            const element = byId(id);
            if (!element) return;
            element.textContent = done ? '✓ Tercapai' : 'Belum tercapai';
            if (done) element.classList.add('unlocked');
        });

        const insight = byId('insightMessage');
        if (insight && toolsRoot.dataset.insightMessage) {
            insight.textContent = toolsRoot.dataset.insightMessage;
        }
    } else {
        console.warn('CalmSpace: bagian .calm-tools-section tidak ditemukan.');
    }

    // 5. RELAX SOUND MIXER: arahkan ke kontrol suara yang tersedia di halaman.
    document.querySelectorAll('[data-scroll-sound]').forEach((button) => {
        button.addEventListener('click', () => {
            const sound = button.getAttribute('data-scroll-sound');
            const target = document.querySelector(
                `.sound-btn[data-sound="${CSS.escape(sound)}"]`
            );

            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                target.focus({ preventScroll: true });
                target.click();
            } else {
                console.warn(`CalmSpace: tombol suara "${sound}" tidak ditemukan.`);
            }
        });
    });

    console.info('CalmSpace Tools berhasil dimuat.');
})();
