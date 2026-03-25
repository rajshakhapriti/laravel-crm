import axios from 'axios';

axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

const csrfToken = document.querySelector('meta[name="csrf-token"]');

if (csrfToken) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken.getAttribute('content');
}

const bindAjaxForm = (formId, statusId) => {
    const form = document.getElementById(formId);
    const statusNode = document.getElementById(statusId);

    if (!form || !statusNode) {
        return;
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const formData = new FormData(form);
        document.querySelectorAll('[data-error-for]').forEach((node) => {
            node.textContent = '';
        });

        if (!form.reportValidity()) {
            statusNode.textContent = 'Please complete the required fields.';
            return;
        }

        statusNode.textContent = 'Saving...';

        try {
            const response = await axios.post(form.action, formData, {
                headers: {
                    'Content-Type': 'multipart/form-data',
                },
            });

            statusNode.textContent = response.data.message;
            window.location.reload();
        } catch (error) {
            if (error.response?.status === 422) {
                const validationErrors = error.response.data.errors ?? {};

                Object.entries(validationErrors).forEach(([field, messages]) => {
                    const target = document.querySelector(`[data-error-for="${field}"]`);

                    if (target) {
                        target.textContent = messages[0];
                    }
                });

                statusNode.textContent = 'Validation failed. Please review the highlighted fields.';
                return;
            }

            statusNode.textContent = error.response?.data?.message ?? 'Request failed.';
        }
    });
};

const bindDeleteButtons = () => {
    document.querySelectorAll('.delete-contact-button').forEach((button) => {
        button.addEventListener('click', async () => {
            const url = button.dataset.url;

            if (!url || !window.confirm('Delete this contact?')) {
                return;
            }

            try {
                await axios.delete(url);
                window.location.reload();
            } catch (error) {
                window.alert(error.response?.data?.message ?? 'Unable to delete the contact.');
            }
        });
    });
};

bindAjaxForm('contact-form', 'contact-form-status');
bindAjaxForm('merge-form', 'merge-form-status');
bindDeleteButtons();
