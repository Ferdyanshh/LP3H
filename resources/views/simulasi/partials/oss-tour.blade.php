{{-- Shared Guided Tour (Driver.js) untuk Simulasi NIB OSS --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/driver.js@1.3.1/dist/driver.css">
<style>
    .driver-popover.oss-tour-popover {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        border-radius: 12px;
        border: 1px solid #CBD5E1;
        box-shadow: 0 20px 40px rgba(0, 43, 73, 0.22);
        padding: 18px 20px;
        max-width: 340px;
    }
    .driver-popover.oss-tour-popover .driver-popover-title {
        font-size: 15px;
        font-weight: 800;
        color: #002B49;
        margin-bottom: 6px;
    }
    .driver-popover.oss-tour-popover .driver-popover-description {
        font-size: 13px;
        line-height: 1.55;
        color: #334155;
    }
    .driver-popover.oss-tour-popover .driver-popover-progress-text {
        font-size: 11px;
        font-weight: 700;
        color: #64748B;
    }
    .driver-popover.oss-tour-popover .driver-popover-next-btn {
        background: #005691;
        color: #FFFFFF;
        text-shadow: none;
        border: none;
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 700;
    }
    .driver-popover.oss-tour-popover .driver-popover-next-btn:hover {
        background: #002B49;
    }
    .driver-popover.oss-tour-popover .driver-popover-prev-btn {
        background: #F1F5F9;
        color: #334155;
        text-shadow: none;
        border: 1px solid #CBD5E1;
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 600;
    }
    .driver-popover.oss-tour-popover .driver-popover-close-btn {
        color: #64748B;
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/driver.js@1.3.1/dist/driver.js.iife.js"></script>
<script>
    (function () {
        let activeConfig = null;

        function filterExistingSteps(steps) {
            return (steps || []).filter(function (step) {
                if (!step.element) return true;
                return document.querySelector(step.element) !== null;
            });
        }

        window.startOssTour = function () {
            if (!activeConfig || !window.driver || !window.driver.js) return;
            const steps = filterExistingSteps(activeConfig.steps);
            if (!steps.length) return;

            const driverObj = window.driver.js.driver({
                showProgress: true,
                animate: true,
                allowClose: true,
                overlayOpacity: 0.55,
                popoverClass: 'oss-tour-popover',
                nextBtnText: 'Lanjut &rarr;',
                prevBtnText: '&larr; Kembali',
                doneBtnText: 'Selesai',
                progressText: 'Langkah @{{current}} dari @{{total}}',
                steps: steps,
                onDestroyed: function () {
                    try {
                        localStorage.setItem('oss_tour_done_' + activeConfig.pageKey, '1');
                    } catch (e) {}
                }
            });

            driverObj.drive();
        };

        window.initOssTour = function (pageKey, steps) {
            activeConfig = { pageKey: pageKey, steps: steps };

            let alreadySeen = false;
            try {
                alreadySeen = localStorage.getItem('oss_tour_done_' + pageKey) === '1';
            } catch (e) {}

            if (!alreadySeen) {
                setTimeout(function () {
                    window.startOssTour();
                }, 450);
            }
        };

        window.resetOssTours = function () {
            try {
                Object.keys(localStorage).forEach(function (k) {
                    if (k.indexOf('oss_tour_done_') === 0) {
                        localStorage.removeItem(k);
                    }
                });
            } catch (e) {}
        };
    })();
</script>
