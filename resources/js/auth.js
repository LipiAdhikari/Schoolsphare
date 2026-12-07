/**
 * Authentication experience enhancements.
 *
 * Kept intentionally small and dependency free:
 * - password visibility toggles
 * - submit loading state (prevents accidental double submits)
 *
 * All behaviour is progressive: every auth form works without JavaScript.
 */

const initPasswordToggles = () => {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const input = document.getElementById(button.dataset.target);

        if (!input) {
            return;
        }

        const eye = button.querySelector('[data-eye]');
        const eyeOff = button.querySelector('[data-eye-off]');

        button.addEventListener('click', () => {
            const reveal = input.type === 'password';

            input.type = reveal ? 'text' : 'password';
            button.setAttribute('aria-pressed', reveal ? 'true' : 'false');
            button.setAttribute('aria-label', reveal ? 'Hide password' : 'Show password');

            if (eye) {
                eye.classList.toggle('hidden', reveal);
            }

            if (eyeOff) {
                eyeOff.classList.toggle('hidden', !reveal);
            }

            input.focus({ preventScroll: true });
        });
    });
};

const initLoadingStates = () => {
    document.querySelectorAll('form[data-auth-form]').forEach((form) => {
        form.addEventListener('submit', () => {
            if (form.dataset.submitting === 'true') {
                return;
            }

            form.dataset.submitting = 'true';
            form.setAttribute('aria-busy', 'true');

            form.querySelectorAll('[data-auth-submit]').forEach((button) => {
                button.disabled = true;

                const spinner = button.querySelector('[data-submit-spinner]');
                const label = button.querySelector('[data-submit-label]');

                if (spinner) {
                    spinner.classList.remove('hidden');
                }

                if (label && label.dataset.loadingLabel) {
                    label.textContent = label.dataset.loadingLabel;
                }
            });

            // Safety net: if navigation never happens (e.g. a dropped
            // connection), let the user try again instead of staying stuck.
            window.setTimeout(() => {
                if (!form.isConnected) {
                    return;
                }

                form.dataset.submitting = 'false';
                form.removeAttribute('aria-busy');

                form.querySelectorAll('[data-auth-submit]').forEach((button) => {
                    button.disabled = false;
                });
            }, 15000);
        });
    });
};

const initAuth = () => {
    initPasswordToggles();
    initLoadingStates();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAuth, { once: true });
} else {
    initAuth();
}
