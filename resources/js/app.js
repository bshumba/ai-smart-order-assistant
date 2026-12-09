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
    const submit = manualForm.querySelector('[data-manual-submit]');
    const idle = submit.querySelector('.button-idle');
    const loading = submit.querySelector('.button-loading');
    const announcement = manualForm.querySelector('[data-manual-announcement]');
    const catalogueSize = Number(manualForm.dataset.catalogueSize);
    const usedIndexes = new Set(Array.from(rows.children, row => row.dataset.manualRow));
    let nextIndex = 0;
    let submitting = false;

    const formatPrice = value => total.dataset.currency + ' ' + value.toLocaleString(undefined, {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });

    function updateManualFeedback(input, message) {
        const field = input.closest('.field');
        const serverError = field.querySelector('[data-manual-server-error]');
        field.querySelector('[data-manual-feedback]').hidden = !message || Boolean(serverError);
        input.setCustomValidity(message);
        input.setAttribute('aria-invalid', String(Boolean(message || serverError)));
    }

    function updateManualRows() {
        const selections = new Map();
        const products = rows.querySelectorAll('[data-manual-product]');
        products.forEach(product => {
            if (product.value) {
                selections.set(product.value, (selections.get(product.value) ?? 0) + 1);
            }
        });

        let estimate = 0;
        let complete = products.length > 0;
        products.forEach(select => {
            const row = select.closest('[data-manual-row]');
            const product = select.selectedOptions[0];
            const quantity = row.querySelector('[data-manual-quantity]');
            const duplicate = selections.get(select.value) > 1;
            const quantityValid = quantity.valueAsNumber > 0;
            const quantityInvalid = quantity.validity.badInput || (quantity.value !== '' && !quantityValid);
            const price = Number(product.dataset.price);
            const priced = Boolean(product.value) && Number.isFinite(price);
            const line = priced && quantityValid && !duplicate ? price * quantity.valueAsNumber : NaN;

            for (const option of select.options) {
                option.disabled = option.value !== select.value && selections.has(option.value);
            }
            updateManualFeedback(select, duplicate ? 'Choose a product that is not already in the order.' : '');
            updateManualFeedback(quantity, quantityInvalid ? 'Enter a quantity greater than zero.' : '');
            row.querySelector('[data-manual-unit]').textContent = product.dataset.unit || '—';
            row.querySelector('[data-manual-price]').textContent = priced ? formatPrice(price) : '—';
            row.querySelector('[data-manual-stock]').textContent = product.dataset.stock || '—';
            row.querySelector('[data-manual-line]').textContent = Number.isFinite(line) ? formatPrice(line) : '—';

            if (Number.isFinite(line)) {
                estimate += line;
            } else {
                complete = false;
            }
        });

        empty.hidden = catalogueSize === 0 || products.length > 0;
        total.textContent = complete && Number.isFinite(estimate) ? formatPrice(estimate) : '—';
        if (add) add.disabled = submitting || products.length >= catalogueSize;
        submit.disabled = submitting || catalogueSize === 0 || products.length === 0;
    }

    function setManualSubmitting(busy) {
        submitting = busy;
        idle.hidden = busy;
        loading.hidden = !busy;
        announcement.textContent = busy ? 'Creating quotation…' : '';
        updateManualRows();
    }

    add?.addEventListener('click', () => {
        while (usedIndexes.has(String(nextIndex))) {
            nextIndex += 1;
        }
        const index = String(nextIndex);
        usedIndexes.add(index);

        const row = template.content.firstElementChild.cloneNode(true);
        for (const element of row.querySelectorAll('[id], [for], [name], [aria-describedby]')) {
            for (const attribute of element.attributes) {
                if (attribute.value.includes('__index__')) {
                    attribute.value = attribute.value.replaceAll('__index__', index);
                }
            }
        }
        row.dataset.manualRow = index;
        row.querySelector('[data-manual-remove]').hidden = false;
        rows.append(row);
        updateManualRows();
        row.querySelector('[data-manual-product]').focus();
    });

    rows.addEventListener('input', event => {
        const input = event.target.closest('[data-manual-product], [data-manual-quantity]');
        if (!input) return;
        const field = input.closest('.field');
        field.querySelector('[data-manual-server-error]')?.remove();
        input.setAttribute('aria-describedby', field.querySelector('[data-manual-feedback]').id);
        updateManualRows();
    });
    rows.addEventListener('click', event => {
        const remove = event.target.closest('[data-manual-remove]');
        if (!remove || submitting) return;
        remove.closest('[data-manual-row]').remove();
        updateManualRows();
        (add?.disabled === false ? add : manualForm.elements.customer_message).focus();
    });

    rows.querySelectorAll('[data-manual-remove]').forEach(button => { button.hidden = false; });
    updateManualRows();

    manualForm.addEventListener('submit', event => {
        if (submitting || submit.disabled) {
            event.preventDefault();
            return;
        }
        setManualSubmitting(true);
    });

    window.addEventListener('pageshow', () => setManualSubmitting(false));
}
