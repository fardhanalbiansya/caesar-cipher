(() => {
    'use strict';

    const picker = document.querySelector('[data-action-picker]');
    const select = picker?.querySelector('select[name="aksi"]');
    const label = document.getElementById('aksi-label');
    const trigger = document.getElementById('aksi-trigger');
    const currentValue = document.getElementById('aksi-current');
    const listbox = document.getElementById('aksi-options');
    const options = Array.from(listbox?.querySelectorAll('[role="option"]') || []);

    if (!picker || !select || !label || !trigger || !currentValue || !listbox || options.length === 0) return;

    let activeIndex = 0;

    const selectedIndex = () => Math.max(0, options.findIndex((option) => option.dataset.value === select.value));

    const updateValue = () => {
        const selectedOption = select.options[select.selectedIndex];
        currentValue.textContent = selectedOption?.textContent.trim() || 'Pilih aksi';
        options.forEach((option) => {
            option.setAttribute('aria-selected', String(option.dataset.value === select.value));
        });
        activeIndex = selectedIndex();
    };

    const setActiveOption = (index) => {
        activeIndex = (index + options.length) % options.length;
        options.forEach((option, optionIndex) => {
            option.classList.toggle('is-active', optionIndex === activeIndex);
        });
        trigger.setAttribute('aria-activedescendant', options[activeIndex].id);
        options[activeIndex].scrollIntoView({ block: 'nearest' });
    };

    const close = (restoreFocus = false) => {
        listbox.hidden = true;
        picker.classList.remove('is-open');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.removeAttribute('aria-activedescendant');
        options.forEach((option) => option.classList.remove('is-active'));
        if (restoreFocus) trigger.focus({ preventScroll: true });
    };

    const open = () => {
        listbox.hidden = false;
        picker.classList.add('is-open');
        trigger.setAttribute('aria-expanded', 'true');
        setActiveOption(selectedIndex());
    };

    const choose = (option) => {
        if (!option) return;
        select.value = option.dataset.value;
        updateValue();
        select.dispatchEvent(new Event('change', { bubbles: true }));
        close(true);
    };

    label.htmlFor = trigger.id;
    select.tabIndex = -1;
    select.setAttribute('aria-hidden', 'true');
    trigger.hidden = false;
    picker.classList.add('is-enhanced');
    updateValue();

    select.addEventListener('change', updateValue);

    trigger.addEventListener('click', () => {
        if (listbox.hidden) open();
        else close();
    });

    trigger.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            if (listbox.hidden) open();
            else setActiveOption(activeIndex + (event.key === 'ArrowDown' ? 1 : -1));
        } else if (event.key === 'Home' || event.key === 'End') {
            event.preventDefault();
            if (listbox.hidden) open();
            setActiveOption(event.key === 'Home' ? 0 : options.length - 1);
        } else if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            if (listbox.hidden) open();
            else choose(options[activeIndex]);
        } else if (event.key === 'Escape' && !listbox.hidden) {
            event.preventDefault();
            close(true);
        } else if (event.key === 'Tab' && !listbox.hidden) {
            close();
        } else if (event.key.length === 1 && /[a-z]/i.test(event.key)) {
            const match = options.find((option) => option.textContent.trim().toLowerCase().startsWith(event.key.toLowerCase()));
            if (match) choose(match);
        }
    });

    options.forEach((option, index) => {
        option.addEventListener('pointermove', () => setActiveOption(index));
        option.addEventListener('click', () => choose(option));
    });

    document.addEventListener('pointerdown', (event) => {
        if (!picker.contains(event.target)) close();
    });

    select.form?.addEventListener('reset', () => requestAnimationFrame(updateValue));
    select.form?.addEventListener('submit', () => close());
})();
