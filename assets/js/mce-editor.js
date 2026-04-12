/**
 * WP Code Block by Metin Melikşah — Gutenberg blokları
 */
(function (blocks, element, blockEditor, components, i18n, data) {
    'use strict';

    var el = element.createElement;
    var Fragment = element.Fragment;
    var InspectorControls = blockEditor.InspectorControls;
    var useBlockProps = blockEditor.useBlockProps;
    var PanelBody = components.PanelBody;
    var SelectControl = components.SelectControl;
    var ToggleControl = components.ToggleControl;
    var TextControl = components.TextControl;
    var RangeControl = components.RangeControl;
    var ToolbarGroup = components.ToolbarGroup;
    var ToolbarButton = components.ToolbarButton;
    var BlockControls = blockEditor.BlockControls;
    var __ = i18n.__;

    // Dil listesini al
    var languages = (typeof mceEditorData !== 'undefined' && mceEditorData.languages) ? mceEditorData.languages : [
        { value: 'javascript', label: 'JavaScript' },
        { value: 'python', label: 'Python' },
        { value: 'java', label: 'Java' },
        { value: 'csharp', label: 'C#' },
        { value: 'php', label: 'PHP' },
        { value: 'sql', label: 'SQL' },
        { value: 'html', label: 'HTML' },
        { value: 'css', label: 'CSS' },
        { value: 'bash', label: 'Bash' },
    ];

    // =============================================
    // KOD BLOĞU
    // =============================================
    blocks.registerBlockType('meliksah/code-block', {
        title: __('Kod Bloğu', 'wp-code-block'),
        description: __('WP Code Block by Metin Melikşah — Sözdizimi renklendirmeli kod bloğu.', 'wp-code-block'),
        icon: el('svg', { width: 24, height: 24, viewBox: '0 0 24 24', fill: 'none', stroke: 'currentColor', strokeWidth: '2' },
            el('polyline', { points: '16 18 22 12 16 6' }),
            el('polyline', { points: '8 6 2 12 8 18' })
        ),
        category: 'formatting',
        keywords: [
            __('kod', 'wp-code-block'),
            __('code', 'wp-code-block'),
            __('syntax', 'wp-code-block'),
            __('programlama', 'wp-code-block'),
            __('wp code block', 'wp-code-block'),
        ],
        supports: {
            html: false,
            className: true,
            align: ['wide', 'full'],
        },
        attributes: {
            code: {
                type: 'string',
                default: '',
            },
            language: {
                type: 'string',
                default: 'javascript',
            },
            showLineNumbers: {
                type: 'boolean',
                default: true,
            },
            fileName: {
                type: 'string',
                default: '',
            },
            maxWidth: {
                type: 'number',
                default: 750,
            },
        },

        edit: function (props) {
            var attributes = props.attributes;
            var setAttributes = props.setAttributes;
            var blockProps = useBlockProps();

            // Dil etiketini bul
            var langLabel = 'CODE';
            for (var i = 0; i < languages.length; i++) {
                if (languages[i].value === attributes.language) {
                    langLabel = languages[i].label;
                    break;
                }
            }

            // Textarea'da Tab tuşu desteği
            function handleKeyDown(e) {
                if (e.key === 'Tab') {
                    e.preventDefault();
                    var target = e.target;
                    var start = target.selectionStart;
                    var end = target.selectionEnd;
                    var value = target.value;

                    if (e.shiftKey) {
                        // Shift+Tab: Girintiyi azalt
                        var lineStart = value.lastIndexOf('\n', start - 1) + 1;
                        var lineText = value.substring(lineStart, start);
                        if (lineText.startsWith('    ')) {
                            target.value = value.substring(0, lineStart) + value.substring(lineStart + 4);
                            target.selectionStart = target.selectionEnd = start - 4;
                            setAttributes({ code: target.value });
                        } else if (lineText.startsWith('\t')) {
                            target.value = value.substring(0, lineStart) + value.substring(lineStart + 1);
                            target.selectionStart = target.selectionEnd = start - 1;
                            setAttributes({ code: target.value });
                        }
                    } else {
                        // Tab: 4 boşluk ekle
                        target.value = value.substring(0, start) + '    ' + value.substring(end);
                        target.selectionStart = target.selectionEnd = start + 4;
                        setAttributes({ code: target.value });
                    }
                }
            }

            return el(Fragment, null,
                // Inspector (Sağ panel) kontrolleri
                el(InspectorControls, null,
                    el(PanelBody, {
                        title: __('Kod Ayarları', 'wp-code-block'),
                        initialOpen: true,
                    },
                        el(SelectControl, {
                            label: __('Programlama Dili', 'wp-code-block'),
                            value: attributes.language,
                            options: languages,
                            onChange: function (val) { setAttributes({ language: val }); },
                        }),
                        el(ToggleControl, {
                            label: __('Satır Numaraları', 'wp-code-block'),
                            checked: attributes.showLineNumbers,
                            onChange: function (val) { setAttributes({ showLineNumbers: val }); },
                        }),
                        el(TextControl, {
                            label: __('Dosya Adı', 'wp-code-block'),
                            value: attributes.fileName,
                            onChange: function (val) { setAttributes({ fileName: val }); },
                            placeholder: 'örn: Main.java',
                            help: __('İsteğe bağlı. Toolbar\'da gösterilir.', 'wp-code-block'),
                        }),
                        el(RangeControl, {
                            label: __('Maksimum Genişlik (px)', 'wp-code-block'),
                            value: attributes.maxWidth,
                            onChange: function (val) { setAttributes({ maxWidth: val }); },
                            min: 300,
                            max: 1200,
                            step: 50,
                        })
                    )
                ),

                // Blok içeriği
                el('div', Object.assign({}, blockProps, { className: 'mce-editor-code-block' }),
                    // Başlık çubuğu
                    el('div', { className: 'mce-editor-block-header' },
                        el('span', { className: 'mce-block-icon' }, '< >'),
                        el('span', { className: 'mce-block-title' },
                            attributes.fileName || __('Kod Bloğu', 'wp-code-block')
                        ),
                        el('span', { className: 'mce-block-lang-badge' }, langLabel)
                    ),
                    // Kod textarea
                    el('textarea', {
                        className: 'mce-editor-textarea',
                        value: attributes.code,
                        onChange: function (e) { setAttributes({ code: e.target.value }); },
                        onKeyDown: handleKeyDown,
                        placeholder: __('Kodunuzu buraya yazın...', 'wp-code-block'),
                        spellCheck: false,
                        'data-gramm': 'false',
                        rows: 8,
                    }),
                    // Alt bilgi çubuğu
                    el('div', { className: 'mce-editor-block-info' },
                        el('span', null, langLabel),
                        attributes.showLineNumbers ? el('span', null, '📐 ' + __('Satır No', 'wp-code-block')) : null,
                        el('span', null, (attributes.code.split('\n').length) + ' ' + __('satır', 'wp-code-block'))
                    )
                )
            );
        },

        save: function () {
            // Server-side render kullanıyoruz
            return null;
        },
    });


    // =============================================
    // KONSOL ÇIKTISI BLOĞU
    // =============================================
    blocks.registerBlockType('meliksah/console-output', {
        title: __('Konsol Çıktısı', 'wp-code-block'),
        description: __('WP Code Block by Metin Melikşah — Terminal veya konsol çıktısı.', 'wp-code-block'),
        icon: el('svg', { width: 24, height: 24, viewBox: '0 0 24 24', fill: 'none', stroke: 'currentColor', strokeWidth: '2' },
            el('polyline', { points: '4 17 10 11 4 5' }),
            el('line', { x1: '12', y1: '19', x2: '20', y2: '19' })
        ),
        category: 'formatting',
        keywords: [
            __('konsol', 'wp-code-block'),
            __('console', 'wp-code-block'),
            __('terminal', 'wp-code-block'),
            __('çıktı', 'wp-code-block'),
            __('output', 'wp-code-block'),
        ],
        supports: {
            html: false,
            className: true,
            align: ['wide', 'full'],
        },
        attributes: {
            output: {
                type: 'string',
                default: '',
            },
            title: {
                type: 'string',
                default: 'Console Output',
            },
            maxWidth: {
                type: 'number',
                default: 750,
            },
        },

        edit: function (props) {
            var attributes = props.attributes;
            var setAttributes = props.setAttributes;
            var blockProps = useBlockProps();

            return el(Fragment, null,
                // Inspector kontrolleri
                el(InspectorControls, null,
                    el(PanelBody, {
                        title: __('Çıktı Ayarları', 'wp-code-block'),
                        initialOpen: true,
                    },
                        el(TextControl, {
                            label: __('Başlık', 'wp-code-block'),
                            value: attributes.title,
                            onChange: function (val) { setAttributes({ title: val }); },
                            placeholder: 'Console Output',
                        }),
                        el(RangeControl, {
                            label: __('Maksimum Genişlik (px)', 'wp-code-block'),
                            value: attributes.maxWidth,
                            onChange: function (val) { setAttributes({ maxWidth: val }); },
                            min: 300,
                            max: 1200,
                            step: 50,
                        })
                    )
                ),

                // Blok içeriği
                el('div', Object.assign({}, blockProps, { className: 'mce-editor-console-block' }),
                    // Başlık çubuğu
                    el('div', { className: 'mce-editor-block-header', style: { background: '#eaf5ea' } },
                        el('span', { className: 'mce-block-icon', style: { color: '#116329' } }, '▶'),
                        el('span', { className: 'mce-block-title' }, attributes.title || __('Konsol Çıktısı', 'wp-code-block')),
                        el('span', {
                            className: 'mce-block-lang-badge',
                            style: { background: '#dafbe1', color: '#116329' },
                        }, 'OUTPUT')
                    ),
                    // Çıktı textarea
                    el('textarea', {
                        className: 'mce-editor-console-textarea',
                        value: attributes.output,
                        onChange: function (e) { setAttributes({ output: e.target.value }); },
                        placeholder: __('Program çıktısını buraya yazın...', 'wp-code-block'),
                        spellCheck: false,
                        rows: 4,
                    }),
                    // Alt bilgi çubuğu
                    el('div', { className: 'mce-editor-block-info' },
                        el('span', null, '▶ ' + (attributes.title || 'Console Output')),
                        el('span', null, (attributes.output.split('\n').length) + ' ' + __('satır', 'wp-code-block'))
                    )
                )
            );
        },

        save: function () {
            // Server-side render kullanıyoruz
            return null;
        },
    });

})(
    window.wp.blocks,
    window.wp.element,
    window.wp.blockEditor,
    window.wp.components,
    window.wp.i18n,
    window.wp.data
);
