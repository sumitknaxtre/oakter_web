import './password-toggle.js';

function initAdminCustomerDialog() {
    const dialog = document.getElementById('admin-customer-dialog');

    if (!dialog) {
        return;
    }

    const body = dialog.querySelector('[data-customer-dialog-body]');
    const subtitle = dialog.querySelector('[data-customer-dialog-subtitle]');

    document.querySelectorAll('[data-customer-dialog-target]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const template = document.getElementById(trigger.getAttribute('data-customer-dialog-target'));

            if (!template || !body) {
                return;
            }

            body.replaceChildren(template.content.cloneNode(true));

            if (subtitle) {
                subtitle.textContent = trigger.getAttribute('data-order-label') ?? '';
            }

            dialog.showModal();
        });
    });

    dialog.querySelectorAll('[data-customer-dialog-close]').forEach((control) => {
        control.addEventListener('click', () => dialog.close());
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
}

initAdminCustomerDialog();

function initAdminBillingFieldsToggle() {
    const toggle = document.querySelector('[data-billing-same-toggle]');
    const billingFields = document.querySelector('[data-billing-fields]');

    if (!toggle || !billingFields) {
        return;
    }

    const syncBillingFields = () => {
        const hidden = toggle.checked;
        billingFields.hidden = hidden;
        billingFields.querySelectorAll('input').forEach((input) => {
            if (! input.name.startsWith('billing_') || input.name === 'billing_address_line2') {
                return;
            }

            input.toggleAttribute('required', ! hidden);
        });
    };

    toggle.addEventListener('change', syncBillingFields);
    syncBillingFields();
}

function initDealerLinkToggles() {
    document.querySelectorAll('[data-dealer-link-toggle]').forEach((checkbox) => {
        const targetSelector = checkbox.getAttribute('data-dealer-link-toggle');
        const target = targetSelector ? document.querySelector(targetSelector) : null;

        if (! target) {
            return;
        }

        const sync = () => {
            target.hidden = ! checkbox.checked;
        };

        checkbox.addEventListener('change', sync);
        sync();
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initAdminBillingFieldsToggle();
    initDealerLinkToggles();
});
