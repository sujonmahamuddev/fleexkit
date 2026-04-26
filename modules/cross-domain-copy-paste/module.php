<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class FleexKit_Module_Cross_Domain {

    public function __construct() {
        // Inject into the Elementor editor only
        add_action( 'elementor/editor/after_enqueue_scripts', [ $this, 'enqueue_editor_scripts' ] );
    }

    public function enqueue_editor_scripts() {
        $js = <<<'JS'
(function() {
    'use strict';

    // Wait for Elementor to be fully initialised
    window.addEventListener('elementor:init', init);
    // Fallback: try on load too (older Elementor versions)
    window.addEventListener('load', function() {
        if (window.elementor) init();
    });

    function init() {
        if (!window.elementor || !elementor.hooks) return;

        /* ──────────────────────────────────────────────
         *  1.  COPY  — Serialize model → clipboard JSON
         * ────────────────────────────────────────────── */
        elementor.hooks.addFilter('elements/contextMenu/groups', function(groups, element) {

            // ── COPY action ──────────────────────────────
            groups.push({
                name: 'fk_cross_domain',
                actions: [
                    {
                        name: 'fk_copy',
                        title: '⧉ Copy (Cross-Domain)',
                        callback: function() {
                            try {
                                var json = serializeElement(element);
                                writeToClipboard(json, '✅ Copied! Paste on any site using FleexKit.');
                            } catch(e) {
                                toast('❌ Copy failed: ' + e.message);
                            }
                        }
                    },
                    {
                        name: 'fk_paste',
                        title: '⧉ Paste (Cross-Domain)',
                        callback: function() {
                            readFromClipboard(function(text) {
                                pasteElement(text, element);
                            });
                        }
                    }
                ]
            });

            return groups;
        });
    }

    /* ──────────────────────────────────────────────────────
     *  Serialize an element model (widget / section / etc.)
     *  into a clean JSON string
     * ────────────────────────────────────────────────────── */
    function serializeElement(view) {
        var model   = view.model;
        var elType  = model.get('elType');

        var data = {
            _fk_cross_domain: true,          // signature so we can validate on paste
            elType:    elType,
            settings:  deepClone(model.get('settings').toJSON()),
            elements:  serializeChildren( model.get('elements') )
        };

        if (elType === 'widget') {
            data.widgetType = model.get('widgetType');
        }

        return JSON.stringify(data, null, 0);
    }

    /* Recursively serialize child elements */
    function serializeChildren(collection) {
        if (!collection || !collection.models || !collection.models.length) return [];
        return collection.models.map(function(child) {
            var elType = child.get('elType');
            var out = {
                elType:   elType,
                settings: deepClone(child.get('settings').toJSON()),
                elements: serializeChildren(child.get('elements'))
            };
            if (elType === 'widget') {
                out.widgetType = child.get('widgetType');
            }
            return out;
        });
    }

    /* ──────────────────────────────────────────────────────
     *  Paste: read JSON from clipboard → add to canvas
     * ────────────────────────────────────────────────────── */
    function pasteElement(text, targetView) {
        var data;
        try {
            data = JSON.parse(text);
        } catch(e) {
            toast('❌ Clipboard does not contain valid JSON.');
            return;
        }

        // Validate it came from FleexKit
        if (!data || !data._fk_cross_domain || !data.elType) {
            toast('❌ Clipboard data is not a FleexKit copy. Please use "Copy (Cross-Domain)" first.');
            return;
        }

        try {
            // Strip our signature key before feeding to Elementor
            delete data._fk_cross_domain;
            insertElement(data, targetView);
            toast('✅ Pasted successfully!');
        } catch(e) {
            toast('❌ Paste failed: ' + e.message);
            console.error('[FleexKit Cross-Domain Paste]', e);
        }
    }

    /* ──────────────────────────────────────────────────────
     *  Insert serialized element data adjacent to target
     * ────────────────────────────────────────────────────── */
    function insertElement(data, targetView) {
        var model     = targetView.model;
        var container = model.get('parent');           // The parent collection/model
        var index     = container.indexOf(model) + 1; // Insert AFTER the target

        // Elementor's createElementFromData / addChildModel pattern
        var newModel;
        if (elementor.elements && typeof elementor.elements.add === 'function') {
            // Top-level paste (if target is a section/container at root)
            newModel = elementor.elements.add(data, { at: index });
        } else if (container && typeof container.add === 'function') {
            newModel = container.add(data, { at: index });
        }

        // If the parent exposes a createElement helper (newer Elementor)
        if (!newModel && targetView.container) {
            var parentContainer = targetView.container.parent;
            if (parentContainer && parentContainer.model && parentContainer.model.get('elements')) {
                parentContainer.model.get('elements').add(data, { at: index });
            }
        }

        // Mark the document as modified so Save button activates
        elementor.saver.setFlagEditorChange(true);
    }

    /* ──────────────────────────────────────────────────────
     *  Clipboard helpers (Async API with textarea fallback)
     * ────────────────────────────────────────────────────── */
    function writeToClipboard(text, successMsg) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(function() {
                toast(successMsg);
            }).catch(function() {
                fallbackCopy(text, successMsg);
            });
        } else {
            fallbackCopy(text, successMsg);
        }
    }

    function fallbackCopy(text, successMsg) {
        var ta = document.createElement('textarea');
        ta.value = text;
        ta.style.cssText = 'position:fixed;top:-9999px;left:-9999px;opacity:0;';
        document.body.appendChild(ta);
        ta.focus(); ta.select();
        try {
            document.execCommand('copy');
            toast(successMsg);
        } catch(e) {
            toast('❌ Copy failed. Please copy the JSON manually.');
        }
        document.body.removeChild(ta);
    }

    function readFromClipboard(callback) {
        if (navigator.clipboard && navigator.clipboard.readText) {
            navigator.clipboard.readText().then(callback).catch(function(err) {
                // Clipboard read permission denied — show manual paste modal
                showManualPasteModal(callback);
            });
        } else {
            showManualPasteModal(callback);
        }
    }

    /* ──────────────────────────────────────────────────────
     *  Manual paste modal (fallback when clipboard API is
     *  blocked by browser permissions in non-HTTPS / iFrame)
     * ────────────────────────────────────────────────────── */
    function showManualPasteModal(callback) {
        // Remove previous if exists
        var existing = document.getElementById('fk-paste-modal');
        if (existing) existing.remove();

        var overlay = document.createElement('div');
        overlay.id = 'fk-paste-modal';
        overlay.style.cssText = [
            'position:fixed;inset:0;z-index:99999;',
            'background:rgba(0,0,0,0.65);',
            'display:flex;align-items:center;justify-content:center;',
            'backdrop-filter:blur(4px);'
        ].join('');

        overlay.innerHTML = [
            '<div style="background:#1a1a2e;border-radius:16px;padding:32px;width:520px;max-width:95vw;box-shadow:0 25px 60px rgba(0,0,0,0.5);color:#fff;font-family:sans-serif;">',
            '  <h3 style="margin:0 0 8px;font-size:18px;color:#fff;">⧉ Paste FleexKit Element</h3>',
            '  <p style="margin:0 0 18px;font-size:13px;color:#aaa;line-height:1.5;">Your browser blocked automatic clipboard read.<br>Paste the copied JSON below:</p>',
            '  <textarea id="fk-paste-ta" style="width:100%;height:140px;padding:12px;border-radius:8px;border:1px solid #333;background:#0d0d1a;color:#ccc;font-size:12px;resize:vertical;box-sizing:border-box;" placeholder="Paste JSON here…"></textarea>',
            '  <div style="display:flex;gap:10px;margin-top:16px;justify-content:flex-end;">',
            '    <button id="fk-paste-cancel" style="padding:10px 20px;border-radius:8px;border:1px solid #444;background:transparent;color:#aaa;cursor:pointer;font-size:14px;">Cancel</button>',
            '    <button id="fk-paste-confirm" style="padding:10px 24px;border-radius:8px;border:none;background:#6A3DE8;color:#fff;cursor:pointer;font-size:14px;font-weight:600;">Paste Element</button>',
            '  </div>',
            '</div>'
        ].join('');

        document.body.appendChild(overlay);

        document.getElementById('fk-paste-confirm').onclick = function() {
            var val = document.getElementById('fk-paste-ta').value.trim();
            overlay.remove();
            if (val) callback(val);
        };
        document.getElementById('fk-paste-cancel').onclick = function() { overlay.remove(); };
        overlay.addEventListener('click', function(e) { if (e.target === overlay) overlay.remove(); });

        // Focus textarea
        setTimeout(function() {
            var ta = document.getElementById('fk-paste-ta');
            if (ta) ta.focus();
        }, 100);
    }

    /* ──────────────────────────────────────────────────────
     *  Utility: deep clone + toast
     * ────────────────────────────────────────────────────── */
    function deepClone(obj) {
        return JSON.parse(JSON.stringify(obj));
    }

    function toast(msg) {
        if (window.elementor && elementor.notifications && elementor.notifications.showToast) {
            elementor.notifications.showToast({ message: msg });
        } else {
            console.info('[FleexKit]', msg);
        }
    }

})();
JS;

        wp_add_inline_script( 'elementor-editor', $js );
    }
}
