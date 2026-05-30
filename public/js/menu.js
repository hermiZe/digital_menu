
// ── LANGUAGE ──
let currentLang = 'en';

function setLang(lang, btn) {
    currentLang = lang;

    document.querySelectorAll('.lang-btn').forEach(b =>
        b.classList.remove('active'));
    btn.classList.add('active');

    document.querySelectorAll('[data-en]').forEach(el => {
        if (el.tagName === 'INPUT') {
            el.placeholder = el.getAttribute('data-placeholder-' + lang) ||
                el.getAttribute('data-placeholder-en');
        } else if (el.tagName === 'OPTION') {
            el.textContent = el.getAttribute('data-' + lang) ||
                el.getAttribute('data-en');
        } else {
            el.textContent = el.getAttribute('data-' + lang) ||
                el.getAttribute('data-en');
        }
    });
}

// ── MODAL ──
function openModal() {
    document.getElementById('modalOverlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('modalOverlay').classList.remove('open');
    document.body.style.overflow = '';
}

function closeModalOutside(e) {
    if (e.target === document.getElementById('modalOverlay')) {
        closeModal();
    }
}

// ── TABS ──
let currentTab = 'all';

function switchTab(tabId, btn) {
    document.querySelectorAll('[id^="tab-"]').forEach(el =>
        el.style.display = 'none');
    document.getElementById('tab-' + tabId).style.display = 'block';

    document.querySelectorAll('.tab-btn').forEach(b =>
        b.classList.remove('active'));
    btn.classList.add('active');

    currentTab = tabId;
    applyFilters();
}

// ── VIEW TOGGLE ──
let currentView = 'grid';

function setView(view, btn) {
    currentView = view;

    document.querySelectorAll('.view-btn').forEach(b =>
        b.classList.remove('active'));
    btn.classList.add('active');

    // In active tab, show the right containers
    const activeTab = document.getElementById('tab-' + currentTab);
    if (!activeTab) return;

    const containers = activeTab.querySelectorAll('[data-view-target]');
    containers.forEach((container, i) => {
        // Each section has 2 containers: index 0 = grid, index 1 = list
        // We alternate: even = grid, odd = list
        const isGrid = container.classList.contains('grid-view');
        const isList = container.classList.contains('list-view');

        if (view === 'grid') {
            container.style.display = isGrid ? '' : 'none';
        } else {
            container.style.display = isList ? '' : 'none';
        }
    });
}

// ── BUDGET FILTER ──
let currentBudget = '';

function setBudget(budget, btn) {
    currentBudget = budget;
    document.querySelectorAll('.budget-btn').forEach(b =>
        b.classList.remove('active'));
    btn.classList.add('active');
    applyFilters();
}

// ── SEARCH + FILTERS ──
let searchTimer;

document.getElementById('searchInput')?.addEventListener('input', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(applyFilters, 200);
});

document.getElementById('priceSort')?.addEventListener('change', applyFilters);

function applyFilters() {
    const query = (document.getElementById('searchInput')?.value || '')
        .toLowerCase().trim();
    const sort = document.getElementById('priceSort')?.value || '';

    const activeTab = document.getElementById('tab-' + currentTab);
    if (!activeTab) return;

    const cards = Array.from(
        activeTab.querySelectorAll('.menu-item-card')
    );

    let visible = 0;

    cards.forEach(card => {
        const name = card.dataset.name || '';
        const price = parseFloat(card.dataset.price) || 0;

        const matchSearch = !query || name.includes(query);

        let matchBudget = true;
        if (currentBudget === '200') matchBudget = price < 200;
        if (currentBudget === '500') matchBudget = price < 500;
        if (currentBudget === '1000') matchBudget = price < 1000;
        if (currentBudget === '2000') matchBudget = price < 2000;
        if (currentBudget === '2000+') matchBudget = price >= 2000;

        const show = matchSearch && matchBudget;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    // No results message
    const noResults = document.getElementById('noResults');
    if (noResults) {
        noResults.classList.toggle('show',
            visible === 0 && (query !== '' || currentBudget !== ''));
    }

    // Price sort — sort within each container
    if (sort) {
        const containers = activeTab.querySelectorAll(
            '.grid-view, .list-view'
        );
        containers.forEach(container => {
            const visibleCards = Array.from(
                container.querySelectorAll('.menu-item-card')
            ).filter(c => c.style.display !== 'none');

            visibleCards.sort((a, b) => {
                const pa = parseFloat(a.dataset.price) || 0;
                const pb = parseFloat(b.dataset.price) || 0;
                return sort === 'asc' ? pa - pb : pb - pa;
            });

            visibleCards.forEach(c => container.appendChild(c));
        });
    }
}

