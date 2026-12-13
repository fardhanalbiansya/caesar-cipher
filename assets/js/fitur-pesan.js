(() => {
    'use strict';

    const toggle = document.getElementById('message-tools-toggle');
    const form = document.querySelector('.cipher-form');
    const feedback = document.getElementById('cipher-feedback');

    if (!toggle || !form) return;

    const textField = form.querySelector('[name="teks"]');
    const keyField = form.querySelector('[name="kunci"]');
    const actionField = form.querySelector('[name="aksi"]');
    const historyStorageKey = 'adhan-code-caesar-message-history-v1';
    const historyLimit = 20;
    let sessionHistory = [];

    const menu = document.createElement('dialog');
    menu.id = 'message-tools-menu';
    menu.className = 'message-tools-menu';
    menu.setAttribute('aria-label', 'Fitur pesan');

    const actions = [
        ['history', 'Riwayat'],
        ['random', 'Teks Acak']
    ];

    actions.forEach(([action, label]) => {
        const button = document.createElement('button');
        button.className = 'message-tool-action';
        button.type = 'button';
        button.dataset.messageTool = action;
        button.textContent = label;
        menu.append(button);
    });

    document.body.append(menu);

    const liveStatus = document.createElement('span');
    liveStatus.className = 'message-tools-live';
    liveStatus.setAttribute('role', 'status');
    liveStatus.setAttribute('aria-live', 'polite');
    toggle.parentElement.append(liveStatus);

    const announce = (message) => {
        liveStatus.textContent = '';
        window.setTimeout(() => {
            liveStatus.textContent = message;
        }, 20);
    };

    const closeMenu = (restoreFocus = false) => {
        if (menu.open) menu.close();
        document.body.classList.remove('message-tools-modal-open');
        toggle.setAttribute('aria-expanded', 'false');
        if (restoreFocus) toggle.focus();
    };

    const openMenu = () => {
        menu.showModal();
        document.body.classList.add('message-tools-modal-open');
        toggle.setAttribute('aria-expanded', 'true');
        const buttonBounds = toggle.getBoundingClientRect();
        const menuBounds = menu.getBoundingClientRect();
        const edgeGap = 16;
        const left = Math.max(edgeGap, Math.min(buttonBounds.left, window.innerWidth - menuBounds.width - edgeGap));
        let top = buttonBounds.bottom + 8;
        if (top + menuBounds.height > window.innerHeight - edgeGap) {
            top = Math.max(edgeGap, buttonBounds.top - menuBounds.height - 8);
        }
        menu.style.left = `${left}px`;
        menu.style.top = `${top}px`;
        menu.querySelector('button')?.focus();
    };

    toggle.addEventListener('click', () => {
        if (!menu.open) openMenu();
        else closeMenu();
    });

    menu.addEventListener('click', (event) => {
        if (event.target === menu) closeMenu(true);
    });

    menu.addEventListener('cancel', (event) => {
        event.preventDefault();
        closeMenu(true);
    });

    const fillForm = ({ text, key, action }) => {
        textField.value = text;
        if (key !== undefined) keyField.value = String(key);
        if (action) {
            actionField.value = action;
            actionField.dispatchEvent(new Event('change', { bubbles: true }));
        }
        textField.dispatchEvent(new Event('input', { bubbles: true }));
        textField.focus();
    };

    const randomWords = [
        'pesan', 'rahasia', 'belajar', 'sandi', 'huruf', 'bergeser', 'kunci', 'angka',
        'enkripsi', 'dekripsi', 'caesar', 'mencoba', 'cerita', 'teman', 'buku', 'pagi',
        'malam', 'komputer', 'digital', 'teknologi', 'informasi', 'praktik', 'sederhana'
    ];

    const makeRandomText = () => {
        const wordCount = 5 + Math.floor(Math.random() * 5);
        const words = Array.from({ length: wordCount }, () => (
            randomWords[Math.floor(Math.random() * randomWords.length)]
        ));
        words[0] = words[0][0].toUpperCase() + words[0].slice(1);
        return `${words.join(' ')}.`;
    };

    const isValidEntry = (entry) => entry
        && typeof entry.text === 'string'
        && typeof entry.result === 'string'
        && (entry.action === 'enkripsi' || entry.action === 'dekripsi')
        && Number.isInteger(Number(entry.key))
        && Number(entry.key) >= 1
        && Number(entry.key) <= 25;

    const readHistory = () => {
        try {
            const saved = window.localStorage.getItem(historyStorageKey);
            if (!saved) return sessionHistory;
            const entries = JSON.parse(saved);
            return Array.isArray(entries) ? entries.filter(isValidEntry).slice(0, historyLimit) : [];
        } catch (error) {
            return sessionHistory;
        }
    };

    const writeHistory = (entries) => {
        sessionHistory = entries;
        try {
            window.localStorage.setItem(historyStorageKey, JSON.stringify(entries));
            return true;
        } catch (error) {
            return false;
        }
    };

    const historyDialog = document.createElement('dialog');
    let historyFocusTarget = toggle;
    historyDialog.className = 'message-history-dialog';
    historyDialog.setAttribute('aria-labelledby', 'message-history-title');
    historyDialog.innerHTML = `
        <div class="message-history-inner">
            <div class="message-history-heading">
                <h2 id="message-history-title">Riwayat Pesan</h2>
                <button class="message-history-close" type="button" aria-label="Tutup riwayat">&times;</button>
            </div>
            <p class="message-history-note">Riwayat tersimpan di browser ini saja.</p>
            <div class="message-history-list" aria-live="polite"></div>
            <div class="message-history-footer">
                <button class="message-history-clear" type="button">Hapus semua riwayat</button>
            </div>
        </div>`;
    document.body.append(historyDialog);

    const clearHistoryDialog = document.createElement('dialog');
    clearHistoryDialog.className = 'message-history-confirm-dialog';
    clearHistoryDialog.setAttribute('aria-label', 'Konfirmasi hapus riwayat');
    clearHistoryDialog.innerHTML = `
        <div class="message-history-confirm-inner">
            <p id="message-history-confirm-message">Yakin ingin menghapus semua riwayat? Tindakan ini tidak dapat dibatalkan.</p>
            <div class="message-history-confirm-actions">
                <button class="message-history-cancel-clear" type="button">Batal</button>
                <button class="message-history-confirm-clear" type="button">Ya, hapus</button>
            </div>
        </div>`;
    clearHistoryDialog.setAttribute('aria-describedby', 'message-history-confirm-message');
    document.body.append(clearHistoryDialog);

    const historyList = historyDialog.querySelector('.message-history-list');
    const clearHistoryButton = historyDialog.querySelector('.message-history-clear');
    const cancelClearHistoryButton = clearHistoryDialog.querySelector('.message-history-cancel-clear');
    const confirmClearHistoryButton = clearHistoryDialog.querySelector('.message-history-confirm-clear');

    const formatTimestamp = (value) => {
        const date = new Date(value);
        if (Number.isNaN(date.getTime())) return '';
        return new Intl.DateTimeFormat('id-ID', {
            dateStyle: 'medium',
            timeStyle: 'short'
        }).format(date);
    };

    const renderHistory = () => {
        const entries = readHistory();
        historyList.replaceChildren();
        clearHistoryButton.hidden = entries.length === 0;

        if (entries.length === 0) {
            const empty = document.createElement('p');
            empty.className = 'message-history-empty';
            empty.textContent = 'Belum ada pesan yang diproses. Hasil yang berhasil diproses akan muncul di sini.';
            historyList.append(empty);
            return;
        }

        entries.forEach((entry) => {
            const item = document.createElement('article');
            item.className = 'message-history-item';

            const meta = document.createElement('div');
            meta.className = 'message-history-meta';
            const mode = document.createElement('strong');
            mode.textContent = `${entry.action === 'enkripsi' ? 'Enkripsi' : 'Dekripsi'} · Kunci ${entry.key}`;
            const timestamp = document.createElement('span');
            timestamp.textContent = formatTimestamp(entry.createdAt);
            meta.append(mode, timestamp);

            const inputPreview = document.createElement('p');
            inputPreview.className = 'message-history-preview';
            const inputLabel = document.createElement('strong');
            inputLabel.textContent = 'Pesan: ';
            inputPreview.append(inputLabel, document.createTextNode(entry.text));

            const resultPreview = document.createElement('p');
            resultPreview.className = 'message-history-preview';
            const resultLabel = document.createElement('strong');
            resultLabel.textContent = 'Hasil: ';
            resultPreview.append(resultLabel, document.createTextNode(entry.result));

            const useButton = document.createElement('button');
            useButton.className = 'message-history-use';
            useButton.type = 'button';
            useButton.textContent = 'Gunakan lagi';
            useButton.addEventListener('click', () => {
                fillForm(entry);
                historyFocusTarget = textField;
                historyDialog.close();
                announce('Pesan dari riwayat dimasukkan ke formulir.');
            });

            item.append(meta, inputPreview, resultPreview, useButton);
            historyList.append(item);
        });
    };

    const openHistory = () => {
        renderHistory();
        document.body.classList.add('message-history-open');
        historyDialog.showModal();
        historyDialog.querySelector('.message-history-close').focus();
    };

    historyDialog.querySelector('.message-history-close').addEventListener('click', () => historyDialog.close());
    historyDialog.addEventListener('close', () => {
        document.body.classList.remove('message-history-open');
        historyFocusTarget.focus();
        historyFocusTarget = toggle;
    });
    historyDialog.addEventListener('click', (event) => {
        if (event.target === historyDialog) historyDialog.close();
    });

    clearHistoryButton.addEventListener('click', () => {
        historyDialog.classList.add('is-confirming-clear');
        clearHistoryDialog.showModal();
        cancelClearHistoryButton.focus();
    });

    cancelClearHistoryButton.addEventListener('click', () => {
        clearHistoryDialog.close();
    });

    confirmClearHistoryButton.addEventListener('click', () => {
        try {
            window.localStorage.removeItem(historyStorageKey);
        } catch (error) {
            // The in-memory list is still cleared when browser storage is unavailable.
        }
        sessionHistory = [];
        renderHistory();
        clearHistoryDialog.close();
        announce('Riwayat pesan telah dihapus.');
    });

    clearHistoryDialog.addEventListener('close', () => {
        historyDialog.classList.remove('is-confirming-clear');
        if (readHistory().length > 0) {
            clearHistoryButton.focus();
        } else {
            historyDialog.querySelector('.message-history-close').focus();
        }
    });

    menu.addEventListener('click', (event) => {
        const source = event.target instanceof Element ? event.target : null;
        const button = source?.closest('[data-message-tool]');
        if (!button) return;

        const action = button.dataset.messageTool;
        closeMenu();

        if (action === 'random') {
            fillForm({ text: makeRandomText(), key: keyField.value || 3 });
            announce('Teks acak siap diproses.');
        } else if (action === 'history') {
            openHistory();
        }
    });

    const recordCurrentSuccess = () => {
        if (!feedback) return;
        const success = feedback.querySelector('.status-success');
        const result = success?.querySelector('.cipher-result');
        if (!success || !result || success === recordCurrentSuccess.lastSuccess) return;

        recordCurrentSuccess.lastSuccess = success;
        const entry = {
            text: textField.value,
            result: result.textContent || '',
            key: Number(keyField.value),
            action: actionField.value,
            createdAt: new Date().toISOString()
        };

        if (!isValidEntry(entry)) return;
        const entries = [entry, ...readHistory()].slice(0, historyLimit);
        writeHistory(entries);
    };

    if (feedback) {
        new MutationObserver(recordCurrentSuccess).observe(feedback, { childList: true, subtree: true });
        recordCurrentSuccess();
    }
})();
