/**
 * assets/js/main.js
 * Complete frontend logic:
 *   - Desktop: vertical tab switching + Swiper content↔image sync
 *   - Mobile:  accordion open/close + Swiper inside each panel
 *
 * Dependencies: jQuery 3, Swiper 11, window.DL_TABS (set by index.php)
 */

(function ($) {
    'use strict';

    /* ── Constants ──────────────────────────────────────────── */
    const BP_DESKTOP = 992;   // px — Bootstrap lg breakpoint
    const isDesktop  = () => window.innerWidth >= BP_DESKTOP;

    /* ── Swiper registry  { [tabId]: { content, image, mobile } } */
    const sw = {};

    /* ─────────────────────────────────────────────────────────
     * getTabIds()
     * Read tab IDs from the server-rendered DL_TABS global.
     * ──────────────────────────────────────────────────────── */
    function getTabIds() {
        return (window.DL_TABS || []).map(t => t.id);
    }

    /* ─────────────────────────────────────────────────────────
     * initContentSwiper(tabId)
     * Column 2: content swiper with pagination dots.
     * Column 3: image swiper (no nav, no pagination — controlled by col 2).
     * They share a Swiper controller for perfect 1:1 sync.
     * ──────────────────────────────────────────────────────── */
    function initContentSwiper(tabId) {
        if (sw[tabId] && sw[tabId].content) return;  // already done

        const imageSw = new Swiper('#swiper-image-' + tabId, {
            effect:         'fade',
            fadeEffect:     { crossFade: true },
            allowTouchMove: false,
            simulateTouch:  false,
            speed:          550,
            loop:           false,
            observer:       true,
            observeParents: true,
        });

        const contentSw = new Swiper('#swiper-content-' + tabId, {
            speed:      500,
            loop:       false,
            pagination: {
                el:        '#pagination-content-' + tabId,
                clickable: true,
            },
            keyboard: { enabled: true, onlyInViewport: true },
            a11y:     { enabled: true },
            observer:       true,
            observeParents: true,
        });

        // Sync: content → image
        contentSw.on('slideChange', function () {
            imageSw.slideTo(contentSw.activeIndex, 550, false);
        });

        sw[tabId] = sw[tabId] || {};
        sw[tabId].content = contentSw;
        sw[tabId].image   = imageSw;
    }

    /* ─────────────────────────────────────────────────────────
     * initMobileSwiper(tabId)
     * Accordion-embedded swiper with bg-image slides.
     * Called lazily when a panel opens.
     * ──────────────────────────────────────────────────────── */
    function initMobileSwiper(tabId) {
        if (sw[tabId] && sw[tabId].mobile) return;

        const mobileSw = new Swiper('#swiper-mobile-' + tabId, {
            speed:      400,
            loop:       false,
            pagination: {
                el:        '#swiper-mobile-' + tabId + ' .swiper-pagination',
                clickable: true,
            },
            a11y: { enabled: true },
            observer:       true,
            observeParents: true,
        });

        sw[tabId] = sw[tabId] || {};
        sw[tabId].mobile = mobileSw;
    }

    /* ─────────────────────────────────────────────────────────
     * activateDesktopTab(tabId)
     * Switch active tab, show matching panels, init/reset swipers.
     * ──────────────────────────────────────────────────────── */
    function activateDesktopTab(tabId) {
        // Update tab triggers
        $('.dl-tab')
            .removeClass('dl-tab--active')
            .attr('aria-selected', 'false')
            .attr('tabindex', '-1');

        $('#tab-trigger-' + tabId)
            .addClass('dl-tab--active')
            .attr('aria-selected', 'true')
            .attr('tabindex', '0');

        // Show matching content panel
        $('.dl-tab-panel').removeClass('dl-tab-panel--active');
        $('.dl-tab-panel[data-tab-id="' + tabId + '"]').addClass('dl-tab-panel--active');

        // Show matching image set
        $('.dl-tab-images').removeClass('dl-tab-images--active');
        $('.dl-tab-images[data-tab-id="' + tabId + '"]').addClass('dl-tab-images--active');

        // Init (lazy) then update layout and reset to first slide
        initContentSwiper(tabId);
        if (sw[tabId] && sw[tabId].content) {
            sw[tabId].content.update();
            sw[tabId].content.slideTo(0, 0, false);
        }
        if (sw[tabId] && sw[tabId].image) {
            sw[tabId].image.update();
            sw[tabId].image.slideTo(0, 0, false);
        }
    }

    /* ─────────────────────────────────────────────────────────
     * toggleAccordion(tabId)
     * Open or collapse an accordion panel on mobile.
     * ──────────────────────────────────────────────────────── */
    function toggleAccordion(tabId) {
        const $panel  = $('#accordion-panel-' + tabId);
        const isOpen  = $panel.hasClass('dl-accordion-panel--open');

        // Close all panels
        $('.dl-accordion-panel')
            .removeClass('dl-accordion-panel--open')
            .attr('aria-hidden', 'true');
        $('.dl-tab').removeClass('dl-tab--active');

        if (!isOpen) {
            $panel.addClass('dl-accordion-panel--open').attr('aria-hidden', 'false');
            $('#tab-trigger-' + tabId).addClass('dl-tab--active');
            initMobileSwiper(tabId);
            // After CSS transition, update Swiper layout
            setTimeout(function () {
                if (sw[tabId] && sw[tabId].mobile) sw[tabId].mobile.update();
            }, 320);
        }
    }

    /* ─────────────────────────────────────────────────────────
     * bindTabClicks()
     * ──────────────────────────────────────────────────────── */
    function bindTabClicks() {
        $(document).on('click', '.dl-tab', function (e) {
            const tabId = $(this).data('tab-id');
            if (!tabId) return;

            if (isDesktop()) {
                activateDesktopTab(tabId);
            } else {
                // Ignore clicks originating inside an already-open panel
                if ($(e.target).closest('.dl-accordion-panel').length) return;
                toggleAccordion(tabId);
            }
        });

        // Keyboard: Enter / Space activate tab
        $(document).on('keydown', '.dl-tab', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                $(this).trigger('click');
            }
            // Arrow-key navigation between tabs (desktop ARIA pattern)
            if (isDesktop()) {
                const $tabs = $('.dl-tab');
                const idx   = $tabs.index(this);
                if (e.key === 'ArrowDown' && idx < $tabs.length - 1) {
                    e.preventDefault();
                    $tabs.eq(idx + 1).focus().trigger('click');
                }
                if (e.key === 'ArrowUp' && idx > 0) {
                    e.preventDefault();
                    $tabs.eq(idx - 1).focus().trigger('click');
                }
            }
        });
    }

    /* ─────────────────────────────────────────────────────────
     * handleResize()
     * Re-run init logic when crossing the breakpoint.
     * ──────────────────────────────────────────────────────── */
    let _prevDesktop = isDesktop();

    function handleResize() {
        const nowDesktop = isDesktop();
        if (nowDesktop === _prevDesktop) return;
        _prevDesktop = nowDesktop;

        if (nowDesktop) {
            // Crossed into desktop: activate first tab
            const firstId = getTabIds()[0];
            if (firstId) activateDesktopTab(firstId);
        } else {
            // Crossed into mobile: ensure first accordion is open
            const firstId = getTabIds()[0];
            if (firstId) {
                const $panel = $('#accordion-panel-' + firstId);
                if (!$panel.hasClass('dl-accordion-panel--open')) {
                    $panel.addClass('dl-accordion-panel--open').attr('aria-hidden', 'false');
                    $('#tab-trigger-' + firstId).addClass('dl-tab--active');
                    initMobileSwiper(firstId);
                }
            }
        }
    }

    /* ─────────────────────────────────────────────────────────
     * init()
     * ──────────────────────────────────────────────────────── */
    function init() {
        bindTabClicks();

        const ids = getTabIds();
        if (!ids.length) return;

        if (isDesktop()) {
            activateDesktopTab(ids[0]);
        } else {
            // Open first accordion
            $('#accordion-panel-' + ids[0])
                .addClass('dl-accordion-panel--open')
                .attr('aria-hidden', 'false');
            $('#tab-trigger-' + ids[0]).addClass('dl-tab--active');
            initMobileSwiper(ids[0]);
        }

        // Debounced resize handler
        let _rsTimer;
        $(window).on('resize', function () {
            clearTimeout(_rsTimer);
            _rsTimer = setTimeout(handleResize, 200);
        });
    }

    $(document).ready(init);

}(jQuery));
