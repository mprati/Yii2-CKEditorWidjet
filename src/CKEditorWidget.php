<?php
namespace lmprati\yii2_ckeditor5;

use yii\base\Widget;
use yii\helpers\Html;
use yii\base\InvalidConfigException;

class CKEditorWidget extends Widget
{
    public $model;
    public $attribute;
    public $value;
    public $options = [];
    public $pluginOptions = [];
    public $readOnly = false;
    public $licenseKey = 'GPL'; // Replace with commercial key if needed
    
    public function init()
    {
        parent::init();
        // Set default ID if not provided
        if (!isset($this->options['id'])) {
            $this->options['id'] = $this->attribute ? 'ckeditor-' . $this->attribute : $this->getId();
        }
        // Merge default options
        $this->options = array_merge([
            'class' => 'form-control'
        ], $this->options);
        // Validate configuration
        if ($this->model && !$this->attribute) {
            throw new InvalidConfigException('The "attribute" property must be set when "model" is provided.');
        }
    }
    
    public function run()
    {
        // Register CKEditorAsset
        $view = $this->getView();
        CKEditorAsset::register($view);
        
        // Sanitize the ID for JavaScript variable names
        $sanitizedId = preg_replace('/[^a-zA-Z0-9_]/', '_', $this->options['id']);
        
        // Render textarea
        if ($this->model && $this->attribute) {
            $textarea = Html::activeTextarea($this->model, $this->attribute, $this->options);
        } else {
            $name = isset($this->options['name']) ? $this->options['name'] : 'ckeditor_' . $this->options['id'];
            $value = $this->value ?? '';
            $textarea = Html::textarea($name, $value, $this->options);
        }

        // Prepare read-only config
        $readOnlyJs = $this->readOnly ? 'true' : 'false';
        $toolbarDisplay = $this->readOnly ? 'none' : 'block';
        
        // Register JavaScript
        $js = <<<JS
        console.log('Loading CKEditor for element #{$this->options['id']} at ' + new Date());
        
        // Debug CKEDITOR global
        console.log('CKEDITOR defined:', typeof CKEDITOR !== 'undefined');
        if (typeof CKEDITOR !== 'undefined') {
            console.log('Available CKEDITOR exports:', Object.keys(CKEDITOR));
            console.log('ClassicEditor defined:', typeof CKEDITOR.ClassicEditor !== 'undefined');
            console.log('Essentials defined:', typeof CKEDITOR.Essentials !== 'undefined');
            console.log('Paragraph defined:', typeof CKEDITOR.Paragraph !== 'undefined');
            console.log('Plugin defined:', typeof CKEDITOR.Plugin !== 'undefined');
            console.log('ButtonView defined:', typeof CKEDITOR.ButtonView !== 'undefined');
        }
        
        // Debug DOM element and content
        const targetElement = document.querySelector('#{$this->options['id']}');
        console.log('Target element #{$this->options['id']}:', targetElement);
        if (targetElement) {
            console.log('Textarea content:', targetElement.value);
        } else {
            console.error('Target element #{$this->options['id']} not found in DOM');
        }
        
        class DataTagsPlugin extends CKEDITOR.Plugin {
            static get requires() {
                return [];
            }

            init() {
                const editor = this.editor;

                editor.commands.add('openDataTagsModal', {
                    execute: function() {
                        if (!editor._savedRange) {
                            const selection = editor.model.document.selection;
                            editor.model.change(function(writer) {
                                editor._savedRange = selection.getFirstRange();
                            });
                        }
                        document.dispatchEvent(new CustomEvent('openDataTagsModal', { detail: { editor } }));
                    }
                });

                editor.ui.componentFactory.add('dataTags', function(locale) {
                    const button = new CKEDITOR.ButtonView(locale);
                    button.set({
                        label: 'Data Tags',
                        withText: true,
                        tooltip: true
                    });
                    button.on('execute', function() {
                        editor._savedRange = null;
                        editor.execute('openDataTagsModal');
                    });
                    return button;
                });
            }
        }
        
        function initializeCKEditor_{$sanitizedId}(attempt = 1, maxAttempts = 5) {
            let editorInstance_{$sanitizedId} = null;
            let isCKEditorInitializing_{$sanitizedId} = false;
            
            if (isCKEditorInitializing_{$sanitizedId}) {
                console.warn('CKEditor initialization for {$this->options['id']} already in progress. Skipping.');
                return;
            }
            isCKEditorInitializing_{$sanitizedId} = true;
            
            if (typeof CKEDITOR === 'undefined' || typeof CKEDITOR.ClassicEditor === 'undefined') {
                if (attempt < maxAttempts) {
                    console.warn('CKEDITOR or ClassicEditor not loaded yet for #{$this->options['id']}, retrying (' + attempt + '/' + maxAttempts + ')');
                    setTimeout(function() {
                        initializeCKEditor_{$sanitizedId}(attempt + 1, maxAttempts);
                    }, 1000);
                    return;
                }
                console.error('CKEDITOR or ClassicEditor not loaded after ' + maxAttempts + ' attempts. Ensure /admin/assets/7280e540/ckeditor5.umd.js is correctly loaded.');
                isCKEditorInitializing_{$sanitizedId} = false;
                return;
            }
            
            console.log('CKEDITOR and ClassicEditor found, initializing editor for #{$this->options['id']}');
            try {
                console.log('Starting CKEditor creation for #{$this->options['id']}');
                CKEDITOR.ClassicEditor
                    .create(document.querySelector('#{$this->options['id']}'), {
                        licenseKey: '{$this->licenseKey}',
                        plugins: [
                            CKEDITOR.Essentials,
                            CKEDITOR.Paragraph,
                            CKEDITOR.Bold,
                            CKEDITOR.Italic,
                            CKEDITOR.Underline,
                            CKEDITOR.Strikethrough,
                            CKEDITOR.Subscript,
                            CKEDITOR.Superscript,
                            CKEDITOR.Alignment,
                            CKEDITOR.Indent, 
                            CKEDITOR.IndentBlock,
                            CKEDITOR.FindAndReplace,
                            CKEDITOR.RemoveFormat,
                            CKEDITOR.FontFamily,
                            CKEDITOR.FontSize,
                            CKEDITOR.FontColor,
                            CKEDITOR.FontBackgroundColor,
                            CKEDITOR.List,
                            CKEDITOR.Table,
                            CKEDITOR.TableProperties,
                            CKEDITOR.TableCellProperties,
                            CKEDITOR.TableColumnResize,
                            CKEDITOR.PageBreak,
                            CKEDITOR.HorizontalLine,
                            CKEDITOR.SourceEditing,
                            DataTagsPlugin // Reference existing DataTagsPlugin
                        ],
                        toolbar: [
                            'undo', 'redo', '|', 'findAndReplace', 'removeFormat', '|',
                            'fontFamily', 'fontSize', 'fontColor', 'fontBackgroundColor', '|',
                            'outdent', 'indent','alignment:left', 'alignment:right', 'alignment:center', 'alignment:justify', '|',
                            'bold', 'italic', 'underline', 'strikethrough', 'subscript', 'superscript', '|',
                            'bulletedList', 'numberedList', 'horizontalLine', '|',
                            'insertTable', 'tableColumn', 'tableRow', 'mergeTableCells', '|',
                            'tableProperties', 'tableCellProperties', '|',
                            'pageBreak', 'dataTags', '|',
                            'sourceEditing'
                        ],
                        indentBlock: {
                            offset: 40, // Indentation step in pixels
                            unit: 'px'
                        },
                        fontFamily: {
                            options: ['default', 'Arial', 'Times New Roman', 'Courier New'],
                            supportAllValues: true
                        },
                        fontSize: {
                            options: [8, 9, 10, 11, 12, 13, 14, 16, 18, 20, 24, 36, 48]
                        },
                        fontColor: {
                            colors: [
                                { color: '#000000', label: 'Black' },
                                { color: '#FF0000', label: 'Red' },
                                { color: '#0000FF', label: 'Blue' },
                                { color: '#FFFF00', label: 'Yellow' }
                            ]
                        },
                        fontBackgroundColor: {
                            colors: [
                                { color: '#FFFF99', label: 'Highlight' },
                                { color: '#FF0000', label: 'Red' },
                                { color: '#0000FF', label: 'Blue' }
                            ]
                        },
                        extraAllowedContent: {
                            span: {
                                classes: ['highlight-text']
                            }
                        },
                        disallowedContent: 'span(*)[style]; font *[style]{font*,*color}',
                        pasteFilter: 'p b i u a[href]; ul ol li; table tr td th; hr; sup sub; strong em; span(highlight-text)'
                    })
                    .then(editor => {
                        editorInstance_{$sanitizedId} = editor;
                        window.ckeditorInstances = window.ckeditorInstances || {}; // Add this line
                        window.ckeditorInstances['{$this->options['id']}'] = editor; // Add this line
                        console.log('CKEditor 5 initialized successfully for {$this->options['id']}');
                        console.log('Editor instance:', editorInstance_{$sanitizedId});
                        console.log('Editor content:', editor.getData());
                        console.log('Editable element:', editor.editing.view.document.getRoot());
                        console.log('Is editable:', editor.isReadOnly);
                        console.log('DataTags command available:', !!editor.commands.get('openDataTagsModal'));
                        // Add clipboard transformation to strip styles from data tags
        //                 editor.plugins.get('ClipboardPipeline').on('inputTransformation', (evt, data) => {
        //                     let content = data.dataValue;
        //                     content = content.replace(/<span[^>]*>(.*?\{\{[^}]*\}\}.*?)<\/span>/gi, '$1');
        //                     content = content.replace(/<font[^>]*>(.*?\{\{[^}]*\}\}.*?)<\/font>/gi, '$1');
        //                     data.dataValue = content;
        //                     console.log('Clipboard pipeline configured for tag cleaning');
        //                 });

                        // Apply read-only mode if requested
                        if ({$readOnlyJs}) {
                            editor.enableReadOnlyMode('view-only');
                            // Hide toolbar completely
                            const toolbarEl = editor.ui.view.toolbar.element;
                            if (toolbarEl) {
                                toolbarEl.style.display = '{$toolbarDisplay}';
                            }
                            // Make it look like plain text (optional but recommended)
                            editor.editing.view.document.getRoot().addClass('ck-read-only-plain');
                        }
        
                        console.log('CKEditor initialized. Read-only:', editor.isReadOnly);
                    })
                    .catch(error => {
                        console.error('Error initializing CKEditor 5 for {$this->options['id']}:', error);
                        console.error('Error details:', JSON.stringify(error, null, 2));
                        isCKEditorInitializing_{$sanitizedId} = false;
                    });
            } catch (e) {
                console.error('Exception during CKEditor initialization for {$this->options['id']}:', e);
                console.error('Exception details:', JSON.stringify(e, null, 2));
                isCKEditorInitializing_{$sanitizedId} = false;
            }
        }
        
        // Initial attempt to initialize
        console.log('Attempting to initialize CKEditor for #{$this->options['id']}');
        initializeCKEditor_{$sanitizedId}();
        JS;
        
        $view->registerJs($js, \yii\web\View::POS_READY);
                
        return $textarea;
    }
}
?>