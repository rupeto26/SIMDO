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

    /* ---- Custom confirmation modal (replaces native confirm()) ----
       Any <form data-confirm="..."> is intercepted on submit and routed
       through the shared #modal-confirm-action modal instead of the
       browser-native confirm() dialog (no "site says" chrome, centered in
       the viewport, styled like the rest of the app). Must be wired up
       BEFORE initFormLoadingState()/initPageTransitionLoader() below --
       stopImmediatePropagation() on the first (unconfirmed) submit keeps
       those from reacting to a submission that's actually being blocked
       pending confirmation; the real, confirmed re-submit reaches them
       normally afterwards. */
    function initConfirmModal() {
        var modalEl = document.getElementById('modal-confirm-action');
        if (!modalEl || !window.bootstrap) return;

        var modal = new bootstrap.Modal(modalEl);
        var titleEl = modalEl.querySelector('[data-confirm-title]');
        var messageEl = modalEl.querySelector('[data-confirm-message]');
        var confirmBtn = modalEl.querySelector('[data-confirm-btn]');
        var pendingForm = null;

        document.addEventListener('submit', function (event) {
            var form = event.target;
            if (!form.hasAttribute('data-confirm') || form.dataset.confirmed === 'true') return;

            event.preventDefault();
            event.stopImmediatePropagation();

            pendingForm = form;
            titleEl.textContent = form.getAttribute('data-confirm-title') || 'Konfirmasi Penghapusan';
            messageEl.textContent = form.getAttribute('data-confirm');
            confirmBtn.textContent = form.getAttribute('data-confirm-label') || 'Ya, Hapus';
            modal.show();
        });

        confirmBtn.addEventListener('click', function () {
            modal.hide();
            if (!pendingForm) return;
            pendingForm.dataset.confirmed = 'true';
            pendingForm.requestSubmit();
            pendingForm = null;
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

    /* ---- Per-page selector (components/per-page-selector.blade.php) ----
       Rewrites the current URL's per_page query param and drops "page"
       (a stale page number almost never lines up with a different page
       size), then navigates -- works on any listing page regardless of
       which other query params (search, trashed, status...) it carries. */
    function initPerPageSelector() {
        document.querySelectorAll('[data-per-page-select]').forEach(function (select) {
            select.addEventListener('change', function () {
                var url = new URL(window.location.href);
                url.searchParams.set('per_page', select.value);
                url.searchParams.delete('page');
                window.location.href = url.toString();
            });
        });
    }

    /* ---- Page transition loader ----
       This app does full server-rendered page loads (no SPA router), so the
       only way to show "something is happening" between clicking a link and
       the next page painting is to react to the click/submit itself, on the
       page that's about to be replaced. The bar/overlay never need to be
       hidden by this script -- the browser discards this whole document
       (JS state included) the moment the next page arrives. */
    function initPageTransitionLoader() {
        var overlay = document.getElementById('page-loading-overlay');
        var bar = document.getElementById('page-loading-bar');
        if (!overlay || !bar) return;

        var hideTimer = null;

        function show() {
            overlay.classList.add('is-active');
            bar.classList.add('is-active');

            // Safety net: a link that looks like a normal navigation but
            // actually triggers a file download (Content-Disposition:
            // attachment) never unloads the current page, so the overlay
            // would otherwise stay stuck forever. Auto-hide it if no real
            // navigation happened within a few seconds -- normal page loads
            // are gone (this whole document destroyed) long before this
            // fires, so it never fights a real in-flight transition.
            clearTimeout(hideTimer);
            hideTimer = setTimeout(function () {
                overlay.classList.remove('is-active');
                bar.classList.remove('is-active');
            }, 6000);
        }

        document.addEventListener('click', function (event) {
            var link = event.target.closest('a[href]');
            if (!link) return;
            if (link.target && link.target !== '' && link.target !== '_self') return;
            if (link.hasAttribute('download')) return;
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

            var href = link.getAttribute('href');
            if (!href || href.charAt(0) === '#' || href.indexOf('javascript:') === 0 || href.indexOf('mailto:') === 0) return;

            var url = new URL(link.href, window.location.href);
            if (url.origin !== window.location.origin) return;
            if (url.href === window.location.href) return;

            show();
        });

        document.addEventListener('submit', function (event) {
            if (event.target.hasAttribute('data-no-page-loader')) return;
            show();
        });

        // Restores a bfcache-restored page (browser back/forward) to a
        // non-loading state, since its JS/DOM state was frozen mid-navigation.
        window.addEventListener('pageshow', function () {
            overlay.classList.remove('is-active');
            bar.classList.remove('is-active');
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initFlashToasts();
        initConfirmModal();
        initFormLoadingState();
        initCascadeFeedback();
        initPerPageSelector();
        initPageTransitionLoader();
    });
})();
