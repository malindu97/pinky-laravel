/**
 * FilePond Initialization Script
 * Automatically initializes FilePond on all elements with class 'filepond'
 * 
 * Usage: Add class 'filepond' to any file input element
 * Optional data attributes:
 * - data-max-size: Maximum file size (default: '2MB')
 * - data-accept: Accepted file types (default: 'image/*')
 * - data-preview-height: Image preview height (default: 200)
 * - data-required: Whether field is required (default: false)
 */

(function() {
    'use strict';

    // Wait for DOM to be ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initFilePond);
    } else {
        initFilePond();
    }

    function initFilePond() {
        // Check if FilePond is loaded
        if (typeof FilePond === 'undefined') {
            console.warn('FilePond is not loaded. Make sure to include FilePond CSS and JS files.');
            return;
        }

        // Register plugins if available
        if (typeof FilePondPluginImagePreview !== 'undefined') {
            FilePond.registerPlugin(FilePondPluginImagePreview);
        }
        if (typeof FilePondPluginFileValidateSize !== 'undefined') {
            FilePond.registerPlugin(FilePondPluginFileValidateSize);
        }
        if (typeof FilePondPluginFileValidateType !== 'undefined') {
            FilePond.registerPlugin(FilePondPluginFileValidateType);
        }

        // Find all file inputs with class 'filepond'
        const fileInputs = document.querySelectorAll('input.filepond[type="file"]');
        
        fileInputs.forEach(function(input) {
            // Store original input name and required status before FilePond transforms it
            const inputName = input.name;
            const isRequired = input.hasAttribute('required') || input.getAttribute('data-required') === 'true';
            
            // Get configuration from data attributes or use defaults
            const maxSize = input.getAttribute('data-max-size') || '2MB';
            const accept = input.getAttribute('data-accept') || 'image/*';
            const previewHeight = parseInt(input.getAttribute('data-preview-height')) || 200;
            
            // Default configuration
            const config = {
                labelIdle: 'Drag & Drop your image or <span class="filepond--label-action">Browse</span>',
                acceptedFileTypes: accept.split(',').map(type => type.trim()),
                maxFileSize: maxSize,
                imagePreviewHeight: previewHeight,
                stylePanelLayout: 'compact circle',
                styleLoadIndicatorPosition: 'center bottom',
                styleProgressIndicatorPosition: 'right bottom',
                styleButtonRemoveItemPosition: 'left bottom',
                styleButtonProcessItemPosition: 'right bottom',
                allowMultiple: false,
                required: isRequired,
                // Don't use server processing - handle files locally
                server: null,
                // Ensure files are included in form submission
                instantUpload: false,
                // Store the input name for later reference
                name: inputName
            };

            // Store metadata before FilePond transforms the input
            const originalInput = input;
            const form = input.closest('form');

            // Initialize FilePond on this input
            const pond = FilePond.create(input, config);

            // Store reference and metadata on the pond's root element
            // FilePond creates a root element, we'll store data there
            setTimeout(function() {
                const pondRoot = pond.element || input.parentElement;
                if (pondRoot) {
                    pondRoot.filepondInstance = pond;
                    pondRoot._inputName = inputName;
                    pondRoot._isRequired = isRequired;
                }
            }, 100);
            
            // Also store on the original input if it still exists
            if (input && input.parentNode) {
            input.filepondInstance = pond;
                input._inputName = inputName;
                input._isRequired = isRequired;
            }
            
            // Ensure files are synced back to the input before form submission
            if (form && !form._filepondHandlerAdded) {
                form._filepondHandlerAdded = true;
                form.addEventListener('submit', function(e) {
                    // Find all FilePond instances
                    const ponds = [];
                    const allElements = form.querySelectorAll('*');
                    
                    allElements.forEach(function(el) {
                        if (el.filepondInstance) {
                            ponds.push({
                                pond: el.filepondInstance,
                                name: el._inputName || el.getAttribute('name') || '',
                                required: el._isRequired !== undefined ? el._isRequired : false
                            });
                        }
                    });
                    
                    let hasError = false;
                    
                    ponds.forEach(function(item) {
                        const files = item.pond.getFiles();
                        
                        // Validate required fields
                        if (item.required && files.length === 0) {
                            hasError = true;
                            alert('Please select a file for ' + item.name);
                            e.preventDefault();
                            return false;
                        }
                        
                        // Sync files to form
                        if (files.length > 0) {
                            let fileInput = form.querySelector('input[name="' + item.name + '"]');
                            
                            if (!fileInput) {
                                fileInput = document.createElement('input');
                                fileInput.type = 'file';
                                fileInput.name = item.name;
                                fileInput.style.display = 'none';
                                form.appendChild(fileInput);
                            }
                            
                            try {
                                const dataTransfer = new DataTransfer();
                                files.forEach(function(fileItem) {
                                    if (fileItem.file instanceof File) {
                                        dataTransfer.items.add(fileItem.file);
                                    }
                                });
                                fileInput.files = dataTransfer.files;
                            } catch (err) {
                                console.error('FilePond sync error:', err);
                            }
                        }
                    });
                    
                    if (hasError) {
                        e.preventDefault();
                        return false;
                    }
                }, false);
            }
        });
    }

    // Re-initialize FilePond when new content is loaded (for dynamic content)
    if (typeof MutationObserver !== 'undefined') {
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.addedNodes.length) {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType === 1) { // Element node
                            const newFileInputs = node.querySelectorAll ? node.querySelectorAll('input.filepond[type="file"]') : [];
                            if (newFileInputs.length > 0) {
                                // Re-initialize for new elements
                                setTimeout(initFilePond, 100);
                            }
                        }
                    });
                }
            });
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }
})();

