import './bootstrap';

const nav = document.querySelector('[data-side-nav]');
const overlay = document.querySelector('[data-nav-overlay]');
const openNav = document.querySelector('[data-open-nav]');

function setNav(open) {
    nav?.classList.toggle('is-open', open);
    overlay?.classList.toggle('is-open', open);
    document.body.style.overflow = open ? 'hidden' : '';
}

openNav?.addEventListener('click', () => setNav(true));
overlay?.addEventListener('click', () => setNav(false));

document.querySelectorAll('[data-drawer-open]').forEach((btn) => {
    btn.addEventListener('click', () => {
        document.getElementById(btn.dataset.drawerOpen)?.classList.add('is-open');
        overlay?.classList.add('is-open');
    });
});

document.querySelectorAll('[data-drawer-close]').forEach((btn) => {
    btn.addEventListener('click', () => {
        btn.closest('.drawer')?.classList.remove('is-open');
        overlay?.classList.remove('is-open');
    });
});

overlay?.addEventListener('click', () => {
    document.querySelectorAll('.drawer.is-open').forEach((el) => el.classList.remove('is-open'));
    setNav(false);
});

document.querySelectorAll('[data-faq]').forEach((item) => {
    const btn = item.querySelector('button');
    const panel = item.querySelector('[data-faq-panel]');
    btn?.addEventListener('click', () => {
        const open = item.classList.toggle('is-open');
        if (panel) panel.hidden = !open;
    });
});

document.querySelectorAll('[data-tabs]').forEach((root) => {
    const buttons = root.querySelectorAll('[data-tab]');
    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const value = button.dataset.tab;
            buttons.forEach((b) => b.classList.toggle('is-active', b === button));
            root.querySelectorAll('[data-tab-panel]').forEach((panel) => {
                panel.hidden = panel.dataset.tabPanel !== value && value !== 'all';
                if (value === 'all') panel.hidden = false;
            });
        });
    });
});

document.querySelectorAll('form .chip').forEach((chip) => {
    chip.addEventListener('click', () => {
        const input = chip.querySelector('input[type="radio"]');
        if (!input) return;
        const name = input.name;
        chip.parentElement.querySelectorAll('.chip').forEach((el) => {
            const radio = el.querySelector(`input[name="${name}"]`);
            if (radio) el.classList.toggle('is-active', radio === input);
        });
    });
});

document.querySelectorAll('[data-qty]').forEach((wrap) => {
    const input = wrap.querySelector('input');
    wrap.querySelector('[data-minus]')?.addEventListener('click', () => {
        input.value = Math.max(1, Number(input.value) - 1);
    });
    wrap.querySelector('[data-plus]')?.addEventListener('click', () => {
        input.value = Number(input.value) + 1;
    });
});
