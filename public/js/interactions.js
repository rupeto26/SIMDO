(function () {
    'use strict';

    var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---- Flash-message toasts (success/error/info) ---- */
    function initFlashToasts() {
        var payloadEl = document.getElementById('flash-toasts');
        if (!payloadEl || !window.bootstrap) return;

        var messages;
        try {
            messages = JSON.parse(payloadEl.textContent || '[]');
        } catch (e) {
            return;
        }
        if (!messages.length) return;

        var stack = document.getElementById('toast-stack');
        if (!stack) return;

        var variants = {
            success: { icon: 'bi-check-circle-fill', bg: 'text-bg-success' },
            error: { icon: 'bi-exclamation-triangle-fill', bg: 'text-bg-danger' },
            info: { icon: 'bi-info-circle-fill', bg: 'text-bg-primary' },
        };

        messages.forEach(function (msg, index) {
            var variant = variants[msg.type] || variants.info;
            var el = document.createElement('div');
            el.className = 'toast align-items-center border-0 ' + variant.bg;
            el.setAttribute('role', 'alert');
            el.innerHTML =
                '<div class="d-flex">' +
                    '<div class="toast-body"><i class="bi ' + variant.icon + ' me-2"></i>' + msg.text + '</div>' +
                    '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>' +
                '</div>';
            stack.appendChild(el);

            var toast = new bootstrap.Toast(el, { delay: 5000 });
            el.addEventListener('hidden.bs.toast', function () {
                el.remove();
            });

            setTimeout(function () { toast.show(); }, prefersReducedMotion ? 0 : index * 120);
        });
    }

    /* ---- Submit-button loading state (per-form, works for the many
       small per-row forms used across master-data tables) ---- */
    function initFormLoadingState() {
        document.addEventListener('submit', function (event) {
            var form = event.target;
            if (form.hasAttribute('data-no-loading')) return;

            var submitter = event.submitter || form.querySelector('button[type="submit"]');
            if (!submitter || submitter.classList.contains('is-loading')) return;

            submitter.dataset.originalHtml = submitter.innerHTML;
            submitter.classList.add('is-loading');
            submitter.disabled = true;
            submitter.innerHTML = '<span class="btn-spinner"></span>' + submitter.textContent.trim();
        });
    }

    /* ---- Cascade dropdown fade/loading feedback ---- */
    function initCascadeFeedback() {
        var form = document.getElementById('generate-form');
        if (!form) return;

        form.addEventListener('change', function (event) {
            var changedName = event.target.name;
            if (!changedName) return;
            var match = changedName.match(/\[([^\[\]]+)\]$/);
            if (!match) return;

            var scope = event.target.closest('[data-row]') || form;
            var children = scope.querySelectorAll('[data-cascade-parent="' + match[1] + '"]');
            children.forEach(function (child) {
                child.classList.remove('is-populated');
                child.classList.add('is-loading');
            });
        });

        // Fires after the existing cascade fetch (in create.blade.php) finishes
        // and re-enables the select -- observe the "disabled" attribute flip.
        var observer = new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                if (mutation.attributeName !== 'disabled') return;
                var el = mutation.target;
                if (!el.matches('[data-cascade-parent]') || el.disabled) return;
                el.classList.remove('is-loading');
                el.classList.add('is-populated');
            });
        });

        form.querySelectorAll('[data-cascade-parent]').forEach(function (el) {
            observer.observe(el, { attributes: true });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initFlashToasts();
        initFormLoadingState();
        initCascadeFeedback();
    });
})();
