<style>
    #lf-confirm-modal[hidden] {
        display: none !important;
    }

    #lf-confirm-modal {
        position: fixed;
        inset: 0;
        z-index: 30000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        font-family: Arial, sans-serif;
    }

    #lf-confirm-modal .lf-modal-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(25, 18, 35, .58);
        backdrop-filter: blur(2px);
    }

    #lf-confirm-modal .lf-modal-card {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 430px;
        padding: 25px;
        border: 1px solid #eee8f2;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 18px 55px rgba(20, 12, 30, .22);
        animation: lfModalEnter .18s ease-out;
    }

    #lf-confirm-modal .lf-modal-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        margin-bottom: 16px;
        border-radius: 50%;
        background: #f2edf8;
        color: #5c328b;
        font-size: 24px;
        font-weight: 700;
    }

    #lf-confirm-modal .lf-modal-title {
        margin: 0 0 9px;
        color: #30283a;
        font-size: 18px;
        font-weight: 700;
        line-height: 1.4;
    }

    #lf-confirm-modal .lf-modal-message {
        margin: 0;
        color: #62596b;
        font-size: 14px;
        line-height: 1.65;
        overflow-wrap: anywhere;
    }

    #lf-confirm-modal .lf-modal-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 24px;
    }

    #lf-confirm-modal .lf-modal-button {
        min-width: 90px;
        min-height: 39px;
        padding: 9px 15px;
        border: 1px solid #ddd6e5;
        border-radius: 7px;
        background: #f4f1f7;
        color: #393142;
        font: 600 13px Arial, sans-serif;
        cursor: pointer;
    }

    #lf-confirm-modal .lf-modal-button-primary {
        border-color: #4b2d73;
        background: #4b2d73;
        color: #fff;
    }

    #lf-confirm-modal .lf-modal-button-primary:hover {
        border-color: #62408b;
        background: #62408b;
    }

    #lf-confirm-modal .lf-modal-button:hover:not(.lf-modal-button-primary) {
        background: #ebe6f0;
    }

    #lf-confirm-modal .lf-modal-button:focus-visible {
        outline: 3px solid rgba(112, 64, 165, .25);
        outline-offset: 2px;
    }

    body.lf-modal-open {
        overflow: hidden !important;
    }

    @keyframes lfModalEnter {
        from { opacity: 0; transform: translateY(8px) scale(.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    @media(max-width:480px) {
        #lf-confirm-modal {
            padding: 15px;
        }

        #lf-confirm-modal .lf-modal-card {
            padding: 21px 18px;
        }

        #lf-confirm-modal .lf-modal-actions {
            flex-direction: column-reverse;
        }

        #lf-confirm-modal .lf-modal-button {
            width: 100%;
        }
    }

    @media(prefers-reduced-motion:reduce) {
        #lf-confirm-modal .lf-modal-card {
            animation: none;
        }
    }
</style>

<div id="lf-confirm-modal" hidden>
    <div class="lf-modal-backdrop" data-lf-modal-close></div>

    <section
        class="lf-modal-card"
        role="dialog"
        aria-modal="true"
        aria-labelledby="lf-modal-title"
        aria-describedby="lf-modal-message"
    >
        <div class="lf-modal-icon" aria-hidden="true">!</div>

        <h2 class="lf-modal-title" id="lf-modal-title">
            Konfirmasi Tindakan
        </h2>

        <p class="lf-modal-message" id="lf-modal-message"></p>

        <div class="lf-modal-actions">
            <button
                type="button"
                class="lf-modal-button"
                id="lf-modal-cancel"
            >Batal</button>

            <button
                type="button"
                class="lf-modal-button lf-modal-button-primary"
                id="lf-modal-confirm"
            >Lanjutkan</button>
        </div>
    </section>
</div>

<script id="lf-global-confirmation-modal">
(function () {
    'use strict';

    if (window.LFModal) return;

    const modal = document.getElementById('lf-confirm-modal');
    if (!modal) return;

    const title = document.getElementById('lf-modal-title');
    const message = document.getElementById('lf-modal-message');
    const cancelButton = document.getElementById('lf-modal-cancel');
    const confirmButton = document.getElementById('lf-modal-confirm');
    const icon = modal.querySelector('.lf-modal-icon');

    const bypassForms = new WeakSet();

    let resolver = null;
    let previousFocus = null;
    let confirmationMode = false;

    function closeModal(result) {
        if (modal.hidden) return;

        modal.hidden = true;
        document.body.classList.remove('lf-modal-open');

        const callback = resolver;
        resolver = null;

        if (callback) callback(result);

        if (previousFocus && typeof previousFocus.focus === 'function') {
            previousFocus.focus();
        }

        previousFocus = null;
    }

    function openModal(text, isConfirmation) {
        if (resolver) {
            closeModal(false);
        }

        confirmationMode = isConfirmation;
        previousFocus = document.activeElement;

        title.textContent = isConfirmation
            ? 'Konfirmasi Tindakan'
            : 'Pemberitahuan';

        message.textContent = String(text || '');

        icon.textContent = isConfirmation ? '?' : 'i';

        cancelButton.hidden = !isConfirmation;
        confirmButton.hidden = !isConfirmation;

        if (!isConfirmation) {
            cancelButton.textContent = 'Tutup';
            cancelButton.hidden = false;
        } else {
            cancelButton.textContent = 'Batal';
        }

        modal.hidden = false;
        document.body.classList.add('lf-modal-open');

        window.requestAnimationFrame(function () {
            if (isConfirmation) {
                cancelButton.focus();
            } else {
                cancelButton.focus();
            }
        });

        return new Promise(function (resolve) {
            resolver = resolve;
        });
    }

    cancelButton.addEventListener('click', function () {
        closeModal(false);
    });

    confirmButton.addEventListener('click', function () {
        closeModal(true);
    });

    modal.addEventListener('click', function (event) {
        if (event.target.matches('[data-lf-modal-close]')) {
            closeModal(false);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (modal.hidden) return;

        if (event.key === 'Escape') {
            event.preventDefault();
            closeModal(false);
            return;
        }

        if (event.key === 'Tab') {
            const focusable = [cancelButton, confirmButton]
                .filter(function (button) {
                    return !button.hidden;
                });

            if (!focusable.length) return;

            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });

    window.LFModal = {
        confirm: function (text) {
            return openModal(text, true);
        },

        alert: function (text) {
            return openModal(text, false);
        }
    };

    /*
     * Menangani form biasa maupun tombol yang terhubung
     * ke form melalui atribut form="...".
     */
    document.addEventListener('submit', function (event) {
        const form = event.target;

        if (!(form instanceof HTMLFormElement)) return;

        if (bypassForms.has(form)) {
            bypassForms.delete(form);
            return;
        }

        const submitter = event.submitter;

        const confirmationText =
            (submitter && submitter.getAttribute('data-confirm')) ||
            form.getAttribute('data-confirm');

        if (!confirmationText) return;

        event.preventDefault();
        event.stopImmediatePropagation();

        window.LFModal.confirm(confirmationText).then(function (accepted) {
            if (!accepted) return;

            bypassForms.add(form);

            if (submitter && submitter.form === form) {
                form.requestSubmit(submitter);
            } else {
                form.requestSubmit();
            }
        });
    }, true);
})();
</script>