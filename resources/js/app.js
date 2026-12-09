const root = document.documentElement;
const systemTheme = matchMedia('(prefers-color-scheme: dark)');
const themePicker = document.querySelector('.theme-picker');

if (themePicker) {
    const themeSummary = themePicker.querySelector('summary');
    const themeOptions = themePicker.querySelectorAll('[data-theme-option]');

    function applyTheme(preference) {
        root.dataset.themePreference = preference;
        root.dataset.theme = preference === 'system' ? (systemTheme.matches ? 'dark' : 'light') : preference;
        themeOptions.forEach(option => {
            option.setAttribute('aria-pressed', String(option.dataset.themeOption === preference));
        });
        themeSummary.setAttribute('aria-label', 'Appearance (' + preference + ')');
    }

    applyTheme(root.dataset.themePreference ?? 'system');

    themePicker.addEventListener('click', event => {
        const option = event.target.closest('[data-theme-option]');
        if (!option) return;

        const preference = option.dataset.themeOption;
        applyTheme(preference);
        try {
            localStorage.setItem('order-assistant-theme', preference);
        } catch {}
        themePicker.open = false;
        themeSummary.focus();
    });

    themePicker.addEventListener('keydown', event => {
        if (event.key !== 'Escape' || !themePicker.open) return;
        event.stopPropagation();
        themePicker.open = false;
        themeSummary.focus();
    });

    document.addEventListener('pointerdown', event => {
        if (!themePicker.contains(event.target)) themePicker.open = false;
    });

    systemTheme.addEventListener('change', () => {
        if (root.dataset.themePreference === 'system') applyTheme('system');
    });
}

const sidebarToggle = document.querySelector('[data-sidebar-toggle]');

if (sidebarToggle) {
    function updateSidebarToggle() {
        const collapsed = root.dataset.sidebar === 'collapsed';
        sidebarToggle.setAttribute('aria-expanded', String(!collapsed));
        sidebarToggle.setAttribute('aria-label', collapsed ? 'Expand sidebar' : 'Collapse sidebar');
    }

    updateSidebarToggle();

    sidebarToggle.addEventListener('click', () => {
        root.dataset.sidebar = root.dataset.sidebar === 'collapsed' ? 'expanded' : 'collapsed';
        updateSidebarToggle();
        try {
            localStorage.setItem('order-assistant-sidebar', root.dataset.sidebar);
        } catch {}
    });
}

const drawerToggle = document.querySelector('[data-drawer-toggle]');
const drawer = document.getElementById('mobile-sidebar');

if (drawerToggle && drawer) {
    drawerToggle.addEventListener('click', () => drawer.showModal());
    drawer.addEventListener('click', event => {
        if (event.target === drawer && event.clientX > drawer.getBoundingClientRect().right) drawer.close();
    });
    drawer.addEventListener('close', () => drawerToggle.focus());
    matchMedia('(max-width: 900px)').addEventListener('change', event => {
        if (!event.matches && drawer.open) drawer.close();
    });
}

const orderForm = document.querySelector('[data-order-form]');

if (orderForm) {
    const message = orderForm.elements.customer_message;
    const count = orderForm.querySelector('[data-message-count]');
    const clear = orderForm.querySelector('[data-message-clear]');
    const submit = orderForm.querySelector('#submit-button');
    const retry = document.querySelector('button[form="order-form"]');
    const idle = submit.querySelector('.button-idle');
    const loading = submit.querySelector('.button-loading');
    const announcement = orderForm.querySelector('[data-order-announcement]');
    let submitting = false;

    function updateMessage() {
        const length = Array.from(message.value).length;
        count.textContent = length.toLocaleString() + ' / 5,000 characters';
        clear.hidden = length === 0;
        message.setCustomValidity(length > 5000 ? 'Use 5,000 characters or fewer.' : '');
    }

    function setSubmitting(busy) {
        submitting = busy;
        submit.disabled = busy;
        if (retry) retry.disabled = busy;
        idle.hidden = busy;
        loading.hidden = !busy;
        announcement.textContent = busy ? 'Extracting order…' : '';
    }

    count.hidden = false;
    updateMessage();
    message.addEventListener('input', updateMessage);

    document.querySelectorAll('[data-message-example]').forEach(button => {
        button.disabled = false;
        button.addEventListener('click', () => {
            message.value = button.dataset.messageExample;
            updateMessage();
            message.focus();
        });
    });

    clear.addEventListener('click', () => {
        message.value = '';
        updateMessage();
        message.focus();
    });

    orderForm.addEventListener('submit', event => {
        if (submitting) {
            event.preventDefault();
            return;
        }
        setSubmitting(true);
    });

    window.addEventListener('pageshow', () => {
        setSubmitting(false);
        updateMessage();
    });
}

const confirmDialog = document.getElementById('deactivate-product');

if (confirmDialog) {
    let pendingForm;
    let confirmedForm;
    let trigger;

    document.querySelectorAll('[data-confirm-product]').forEach(form => {
        form.addEventListener('submit', event => {
            if (confirmedForm === form) return;

            event.preventDefault();
            if (confirmDialog.open) return;
            pendingForm = form;
            trigger = event.submitter ?? form.querySelector('button');
            confirmDialog.returnValue = 'cancel';
            confirmDialog.querySelector('[data-confirm-name]').textContent = form.dataset.confirmProduct;
            confirmDialog.showModal();
        });
    });

    confirmDialog.addEventListener('close', () => {
        if (confirmDialog.returnValue === 'confirm' && pendingForm) {
            confirmedForm = pendingForm;
            confirmedForm.requestSubmit();
            trigger.disabled = true;
        } else {
            trigger?.focus();
        }
        pendingForm = undefined;
        trigger = undefined;
    });

    window.addEventListener('pageshow', () => {
        confirmedForm?.querySelector('button').removeAttribute('disabled');
        confirmedForm = undefined;
    });
}

document.querySelectorAll('[data-print]').forEach(button => {
    button.addEventListener('click', () => window.print());
});

const manualForm = document.querySelector('[data-manual-form]');

if (manualForm) {
    const add = manualForm.querySelector('[data-manual-add]');
    const rows = manualForm.querySelector('[data-manual-rows]');
    const template = manualForm.querySelector('[data-manual-template]');
    const empty = manualForm.querySelector('[data-manual-empty]');
    const total = manualForm.querySelector('[data-manual-total]');
    let nextRowId = 0;

    const formatPrice = value => total.dataset.currency + ' ' + value.toLocaleString(undefined, {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });

    function updateManualEstimate() {
        let estimate = 0;
        let hasPricedItem = false;
        let complete = true;

        rows.querySelectorAll('[data-manual-row]').forEach(row => {
            const product = row.querySelector('[data-manual-product]').selectedOptions[0];
            const quantity = row.querySelector('[data-manual-quantity]');
            const error = row.querySelector('[data-manual-error]');
            const price = product.dataset.price ? Number(product.dataset.price) : NaN;
            const validQuantity = quantity.validity.valid && quantity.valueAsNumber > 0;
            const invalid = quantity.validity.badInput || (quantity.value !== '' && !validQuantity);
            const priced = Boolean(product.value) && Number.isFinite(price);
            const line = priced && validQuantity ? price * quantity.valueAsNumber : NaN;

            error.hidden = !invalid;
            quantity.setAttribute('aria-invalid', String(invalid));
            row.querySelector('[data-manual-unit]').textContent = product.dataset.unit || '—';
            row.querySelector('[data-manual-price]').textContent = priced ? formatPrice(price) : '—';
            row.querySelector('[data-manual-stock]').textContent = product.dataset.stock || '—';
            row.querySelector('[data-manual-line]').textContent = Number.isFinite(line) ? formatPrice(line) : '—';

            if (Number.isFinite(line)) {
                estimate += line;
                hasPricedItem = true;
            } else {
                complete = false;
            }
        });

        empty.hidden = rows.childElementCount > 0;
        total.textContent = complete && hasPricedItem ? formatPrice(estimate) : '—';
    }

    add.disabled = false;
    add.addEventListener('click', () => {
        const row = template.content.firstElementChild.cloneNode(true);
        const product = row.querySelector('[data-manual-product]');
        const quantity = row.querySelector('[data-manual-quantity]');
        const error = row.querySelector('[data-manual-error]');
        nextRowId += 1;
        product.id = 'manual-product-' + nextRowId;
        quantity.id = 'manual-quantity-' + nextRowId;
        error.id = 'manual-quantity-error-' + nextRowId;
        row.querySelector('[data-manual-product-label]').htmlFor = product.id;
        row.querySelector('[data-manual-quantity-label]').htmlFor = quantity.id;
        quantity.setAttribute('aria-describedby', error.id);
        rows.append(row);
        product.focus();
        updateManualEstimate();
    });

    rows.addEventListener('input', updateManualEstimate);
    rows.addEventListener('change', updateManualEstimate);
    rows.addEventListener('click', event => {
        const remove = event.target.closest('[data-manual-remove]');
        if (!remove) return;
        remove.closest('[data-manual-row]').remove();
        add.focus();
        updateManualEstimate();
    });

    manualForm.addEventListener('submit', event => event.preventDefault());
}
