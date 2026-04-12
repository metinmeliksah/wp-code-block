/**
 * WP Code Block — Frontend (kopyalama, Prism.js)
 */
(function () {
    'use strict';

    /**
     * Kodu panoya kopyala
     */
    function copyCode(targetId) {
        var codeEl = document.getElementById(targetId);
        if (!codeEl) return;

        var rawCode = codeEl.textContent || codeEl.innerText;

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(rawCode).then(function () {
                showCopiedFeedback(codeEl);
            }).catch(function () {
                fallbackCopy(rawCode, codeEl);
            });
        } else {
            fallbackCopy(rawCode, codeEl);
        }
    }

    /**
     * Eski tarayıcılar için fallback kopyalama
     */
    function fallbackCopy(text, codeEl) {
        var textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();

        try {
            document.execCommand('copy');
            showCopiedFeedback(codeEl);
        } catch (err) {
            console.error('Kopyalama başarısız:', err);
        }

        document.body.removeChild(textarea);
    }

    /**
     * Kopyalandı geri bildirimi göster
     */
    function showCopiedFeedback(codeEl) {
        var container = codeEl.closest('.mce-code-window, .mce-console-window');
        if (!container) return;

        var btn = container.querySelector('.mce-copy-btn');
        if (!btn) return;

        var copyIcon = btn.querySelector('.mce-icon-copy');
        var checkIcon = btn.querySelector('.mce-icon-check');
        var textSpan = btn.querySelector('.mce-copy-text');

        btn.classList.add('copied');

        if (copyIcon) copyIcon.style.display = 'none';
        if (checkIcon) checkIcon.style.display = 'inline';
        if (textSpan) {
            textSpan.textContent = (typeof mceData !== 'undefined' && mceData.copiedText) ? mceData.copiedText : 'Kopyalandı!';
        }

        setTimeout(function () {
            btn.classList.remove('copied');
            if (copyIcon) copyIcon.style.display = 'inline';
            if (checkIcon) checkIcon.style.display = 'none';
            if (textSpan) {
                textSpan.textContent = (typeof mceData !== 'undefined' && mceData.copyText) ? mceData.copyText : 'Kopyala';
            }
        }, 2000);
    }

    /**
     * Kopyala butonlarını başlat
     */
    function initCopyButtons() {
        var buttons = document.querySelectorAll('.mce-copy-btn');
        buttons.forEach(function (btn) {
            if (btn.dataset.mceInit) return;
            btn.dataset.mceInit = 'true';

            btn.addEventListener('click', function (e) {
                e.preventDefault();
                var targetId = this.getAttribute('data-target');
                if (targetId) {
                    copyCode(targetId);
                }
            });
        });
    }

    /**
     * Prism.js highlighting'i başlat
     */
    function initHighlighting() {
        if (typeof Prism !== 'undefined') {
            Prism.highlightAll();
            refreshLineNumbers();
        }
    }

    /**
     * Prism line number gutter yüksekliğini tekrar hesapla.
     * Bazı temalarda font/padding override edildiğinde son satırlar kayabiliyor.
     */
    /**
     * Prism ile aynı satır sayımı: sondaki tek başına \n yeni satır sayılmaz.
     */
    function countPrismLines(text) {
        if (text == null || text.length === 0) {
            return 1;
        }
        var re = /\n(?!$)/g;
        var m = text.match(re);
        return m ? m.length + 1 : 1;
    }

    function refreshLineNumbers() {
        var blocks = document.querySelectorAll('.mce-code-window pre.line-numbers');
        blocks.forEach(function (block) {
            syncLineNumbersRows(block);

            if (
                typeof Prism !== 'undefined' &&
                Prism.plugins &&
                Prism.plugins.lineNumbers &&
                typeof Prism.plugins.lineNumbers.resize === 'function'
            ) {
                Prism.plugins.lineNumbers.resize(block);
            }
        });
    }

    /**
     * Satır numarası satır sayısını gerçek kod satırlarıyla senkronize et.
     * Bazı tema/CSS kombinasyonlarında Prism satır sonlarını eksik üretebiliyor.
     */
    function syncLineNumbersRows(preEl) {
        if (!preEl) return;

        var codeEl = preEl.querySelector('code');
        if (!codeEl) return;

        var text = codeEl.textContent || '';
        var lineCount = countPrismLines(text.replace(/\r\n/g, '\n').replace(/\r/g, '\n'));

        var rows = codeEl.querySelector('.line-numbers-rows');
        if (!rows) {
            rows = document.createElement('span');
            rows.setAttribute('aria-hidden', 'true');
            rows.className = 'line-numbers-rows';
            codeEl.appendChild(rows);
        }

        if (rows.children.length !== lineCount) {
            rows.innerHTML = new Array(lineCount + 1).join('<span></span>');
        }

        if (preEl.hasAttribute('data-start')) {
            var start = parseInt(preEl.getAttribute('data-start'), 10);
            if (!isNaN(start)) {
                preEl.style.counterReset = 'linenumber ' + (start - 1);
            }
        } else {
            preEl.style.counterReset = 'linenumber';
        }
    }

    /**
     * DOM hazır olduğunda başlat
     */
    function init() {
        initCopyButtons();
        initHighlighting();

        // Fontlar geç yüklendiğinde satır numaralarını yeniden hizala.
        window.setTimeout(refreshLineNumbers, 50);
        window.setTimeout(refreshLineNumbers, 300);
        if (typeof document !== 'undefined' && document.fonts && document.fonts.ready) {
            document.fonts.ready.then(function () {
                refreshLineNumbers();
            }).catch(function () {});
        }
    }

    // DOM yüklendikten sonra çalıştır
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    window.addEventListener('load', refreshLineNumbers);
    window.addEventListener('resize', function () {
        window.requestAnimationFrame(refreshLineNumbers);
    });

    // MutationObserver ile dinamik içerikleri de yakala (AJAX, SPA vs.)
    if (typeof MutationObserver !== 'undefined') {
        var observer = new MutationObserver(function (mutations) {
            var hasNewBlocks = false;
            mutations.forEach(function (mutation) {
                if (mutation.addedNodes.length > 0) {
                    mutation.addedNodes.forEach(function (node) {
                        if (node.nodeType === 1 && (
                            node.classList && (
                                node.classList.contains('mce-code-window') ||
                                node.classList.contains('mce-console-window')
                            ) || node.querySelector && node.querySelector('.mce-code-window, .mce-console-window')
                        )) {
                            hasNewBlocks = true;
                        }
                    });
                }
            });
            if (hasNewBlocks) {
                initCopyButtons();
                initHighlighting();
                refreshLineNumbers();
            }
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }

})();
