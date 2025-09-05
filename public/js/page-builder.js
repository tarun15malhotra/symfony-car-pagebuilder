/**
 * Page Builder JavaScript
 * Handles drag-and-drop functionality and block management
 */

let currentEditingBlock = null;
let pageBlocks = [];
let sortableCanvas = null;
let sortablePalette = null;

/**
 * Initialize the page builder
 */
function initializePageBuilder() {
    // Initialize sortable for the palette items
    const paletteElements = document.querySelectorAll('.block-palette');
    paletteElements.forEach(palette => {
        new Sortable(palette, {
            group: {
                name: 'shared',
                pull: 'clone',
                put: false
            },
            animation: 150,
            sort: false,
            onEnd: function(evt) {
                // Reset the palette item position
                evt.item.style.transform = '';
            }
        });
    });

    // Initialize sortable for the canvas
    const canvasContainer = document.getElementById('canvas-container');
    sortableCanvas = new Sortable(canvasContainer, {
        group: 'shared',
        animation: 150,
        ghostClass: 'sortable-ghost',
        dragClass: 'sortable-drag',
        onAdd: function(evt) {
            const blockType = evt.item.dataset.blockType;
            const newBlock = createBlockElement(blockType);
            evt.item.replaceWith(newBlock);
            updateEmptyCanvasState();
        },
        onUpdate: function(evt) {
            updateBlockPositions();
        }
    });

    // Add event listeners
    document.addEventListener('click', handleBlockActions);
}

/**
 * Load existing blocks from the server
 */
async function loadExistingBlocks() {
    try {
        const response = await fetch(`/admin/page/${window.pageId}/blocks`);
        const data = await response.json();
        
        if (data.blocks && data.blocks.length > 0) {
            const canvasContainer = document.getElementById('canvas-container');
            canvasContainer.innerHTML = '';
            
            data.blocks.forEach(block => {
                const blockElement = createBlockElement(block.type, block);
                canvasContainer.appendChild(blockElement);
            });
            
            pageBlocks = data.blocks;
            updateEmptyCanvasState();
        }
    } catch (error) {
        console.error('Error loading blocks:', error);
    }
}

/**
 * Create a block element for the canvas
 */
function createBlockElement(blockType, blockData = null) {
    const blockId = blockData?.id || `block-${Date.now()}`;
    const blockDiv = document.createElement('div');
    blockDiv.className = 'canvas-block';
    blockDiv.dataset.blockId = blockId;
    blockDiv.dataset.blockType = blockType;
    
    // Add block controls
    const controls = document.createElement('div');
    controls.className = 'block-controls';
    controls.innerHTML = `
        <button class="btn btn-sm btn-outline-primary" onclick="editBlock('${blockId}')" title="Settings">
            <i class="bi bi-gear"></i>
        </button>
        <button class="btn btn-sm btn-outline-secondary" onclick="duplicateBlock('${blockId}')" title="Duplicate">
            <i class="bi bi-copy"></i>
        </button>
        <button class="btn btn-sm btn-outline-danger" onclick="removeBlock('${blockId}')" title="Delete">
            <i class="bi bi-trash"></i>
        </button>
    `;
    blockDiv.appendChild(controls);
    
    // Add block content preview
    const content = document.createElement('div');
    content.className = 'block-content';
    content.innerHTML = getBlockPreview(blockType, blockData?.data);
    blockDiv.appendChild(content);
    
    // Store block data
    if (!blockData) {
        const newBlock = {
            id: blockId,
            type: blockType,
            data: getDefaultBlockData(blockType),
            position: pageBlocks.length,
            isVisible: true
        };
        pageBlocks.push(newBlock);
    }
    
    return blockDiv;
}

/**
 * Get block preview HTML
 */
function getBlockPreview(blockType, data) {
    const blockLabels = {
        'header': '🔝 Header Navigation',
        'hero_banner': '🖼️ Hero Banner',
        'gallery': '🎨 Car Gallery',
        'footer': '📍 Footer',
        'contact_form': '📧 Contact Form',
        'demo_request_form': '🚗 Demo Request Form',
        'newsletter_form': '📨 Newsletter Subscription',
        'text': '📝 Text Content',
        'image': '🖼️ Single Image',
        'button': '🔘 Call to Action Button',
        'spacer': '↕️ Spacer',
        'divider': '➖ Divider'
    };
    
    let preview = `<h5>${blockLabels[blockType] || blockType}</h5>`;
    
    if (data) {
        switch(blockType) {
            case 'hero_banner':
                preview += `<p class="mb-0 text-muted">${data.title || 'Hero section with background image'}</p>`;
                break;
            case 'text':
                preview += `<p class="mb-0 text-muted">${data.title || 'Text content block'}</p>`;
                break;
            case 'button':
                preview += `<p class="mb-0 text-muted">Button: ${data.text || 'Click here'}</p>`;
                break;
            case 'gallery':
                preview += `<p class="mb-0 text-muted">${data.images?.length || 6} images</p>`;
                break;
            default:
                preview += `<p class="mb-0 text-muted">Configure this block in settings</p>`;
        }
    }
    
    return preview;
}

/**
 * Get default data for a block type
 */
function getDefaultBlockData(blockType) {
    const carImages = [
        'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=1920&h=1080&fit=crop',
        'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=1920&h=1080&fit=crop',
        'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=1920&h=1080&fit=crop',
        'https://images.unsplash.com/photo-1542362567-b07e54358753?w=1920&h=1080&fit=crop',
        'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=1920&h=1080&fit=crop',
        'https://images.unsplash.com/photo-1555652736-e92021d28a10?w=1920&h=1080&fit=crop'
    ];
    
    switch(blockType) {
        case 'hero_banner':
            return {
                title: 'Welcome to Our Car Showroom',
                subtitle: 'Discover the perfect vehicle for your lifestyle',
                backgroundImage: carImages[0],
                buttonText: 'Explore Collection',
                buttonLink: '#gallery',
                height: 500,
                overlayOpacity: 0.5
            };
        case 'gallery':
            return {
                title: 'Our Car Collection',
                images: carImages
            };
        case 'text':
            return {
                title: 'About Our Cars',
                content: '<p>Experience luxury and performance with our carefully curated collection of premium vehicles.</p>'
            };
        case 'button':
            return {
                text: 'Learn More',
                link: '#',
                style: 'primary',
                size: 'lg',
                alignment: 'center'
            };
        case 'contact_form':
            return {
                title: 'Get in Touch',
                buttonText: 'Send Message'
            };
        case 'demo_request_form':
            return {
                title: 'Schedule a Test Drive',
                buttonText: 'Book Now'
            };
        case 'newsletter_form':
            return {
                title: 'Stay Updated',
                description: 'Get the latest car news and exclusive offers',
                buttonText: 'Subscribe'
            };
        case 'header':
            return {
                brandName: 'Car Showcase',
                links: [
                    {label: 'Home', url: '#'},
                    {label: 'Gallery', url: '#gallery'},
                    {label: 'About', url: '#about'},
                    {label: 'Contact', url: '#contact'}
                ]
            };
        case 'footer':
            return {
                companyName: 'Car Page Builder',
                companyDescription: 'Your premium car showcase platform'
            };
        case 'spacer':
            return {
                height: 50
            };
        case 'divider':
            return {
                color: '#dee2e6'
            };
        default:
            return {};
    }
}

/**
 * Edit block settings
 */
function editBlock(blockId) {
    const block = pageBlocks.find(b => b.id === blockId);
    if (!block) return;
    
    currentEditingBlock = block;
    const modal = new bootstrap.Modal(document.getElementById('blockSettingsModal'));
    
    // Load block settings form
    const settingsContent = document.getElementById('blockSettingsContent');
    settingsContent.innerHTML = getBlockSettingsForm(block.type, block.data);
    
    modal.show();
}

/**
 * Get block settings form HTML
 */
function getBlockSettingsForm(blockType, data) {
    let formHtml = '<form id="blockSettingsForm">';
    
    switch(blockType) {
        case 'hero_banner':
            formHtml += `
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" class="form-control" name="title" value="${data.title || ''}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Subtitle</label>
                    <input type="text" class="form-control" name="subtitle" value="${data.subtitle || ''}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Background Image URL</label>
                    <input type="url" class="form-control" name="backgroundImage" value="${data.backgroundImage || ''}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Button Text</label>
                    <input type="text" class="form-control" name="buttonText" value="${data.buttonText || ''}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Button Link</label>
                    <input type="text" class="form-control" name="buttonLink" value="${data.buttonLink || '#'}">
                </div>
            `;
            break;
            
        case 'text':
            formHtml += `
                <div class="mb-3">
                    <label class="form-label">Title (optional)</label>
                    <input type="text" class="form-control" name="title" value="${data.title || ''}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Content (HTML supported)</label>
                    <textarea class="form-control" name="content" rows="6">${data.content || ''}</textarea>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" name="centerAlign" ${data.centerAlign ? 'checked' : ''}>
                    <label class="form-check-label">Center align content</label>
                </div>
            `;
            break;
            
        case 'button':
            formHtml += `
                <div class="mb-3">
                    <label class="form-label">Button Text</label>
                    <input type="text" class="form-control" name="text" value="${data.text || ''}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Button Link</label>
                    <input type="text" class="form-control" name="link" value="${data.link || '#'}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Button Style</label>
                    <select class="form-select" name="style">
                        <option value="primary" ${data.style === 'primary' ? 'selected' : ''}>Primary</option>
                        <option value="secondary" ${data.style === 'secondary' ? 'selected' : ''}>Secondary</option>
                        <option value="success" ${data.style === 'success' ? 'selected' : ''}>Success</option>
                        <option value="danger" ${data.style === 'danger' ? 'selected' : ''}>Danger</option>
                        <option value="warning" ${data.style === 'warning' ? 'selected' : ''}>Warning</option>
                        <option value="info" ${data.style === 'info' ? 'selected' : ''}>Info</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Button Size</label>
                    <select class="form-select" name="size">
                        <option value="sm" ${data.size === 'sm' ? 'selected' : ''}>Small</option>
                        <option value="md" ${data.size === 'md' ? 'selected' : ''}>Medium</option>
                        <option value="lg" ${data.size === 'lg' ? 'selected' : ''}>Large</option>
                    </select>
                </div>
            `;
            break;
            
        case 'image':
            formHtml += `
                <div class="mb-3">
                    <label class="form-label">Image URL</label>
                    <input type="url" class="form-control" name="imageUrl" value="${data.imageUrl || ''}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Alt Text</label>
                    <input type="text" class="form-control" name="altText" value="${data.altText || ''}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Caption (optional)</label>
                    <input type="text" class="form-control" name="caption" value="${data.caption || ''}">
                </div>
            `;
            break;
            
        case 'spacer':
            formHtml += `
                <div class="mb-3">
                    <label class="form-label">Height (pixels)</label>
                    <input type="number" class="form-control" name="height" value="${data.height || 50}" min="10" max="500">
                </div>
            `;
            break;
            
        case 'gallery':
            formHtml += `
                <div class="mb-3">
                    <label class="form-label">Gallery Title</label>
                    <input type="text" class="form-control" name="title" value="${data.title || ''}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Subtitle (optional)</label>
                    <input type="text" class="form-control" name="subtitle" value="${data.subtitle || ''}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Images (one URL per line)</label>
                    <textarea class="form-control" name="images" rows="6" placeholder="https://example.com/image1.jpg&#10;https://example.com/image2.jpg">${data.images ? data.images.join('\n') : ''}</textarea>
                    <small class="text-muted">Enter image URLs, one per line</small>
                </div>
            `;
            break;
            
        case 'header':
            formHtml += `
                <div class="mb-3">
                    <label class="form-label">Brand Name</label>
                    <input type="text" class="form-control" name="brandName" value="${data.brandName || 'Car Page Builder'}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Logo URL (optional)</label>
                    <input type="url" class="form-control" name="logo" value="${data.logo || ''}" placeholder="Leave empty to use icon">
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" name="showAuthLinks" ${data.showAuthLinks !== false ? 'checked' : ''}>
                    <label class="form-check-label">Show Login/Logout Links</label>
                </div>
            `;
            break;
            
        case 'footer':
            formHtml += `
                <div class="mb-3">
                    <label class="form-label">Company Name</label>
                    <input type="text" class="form-control" name="companyName" value="${data.companyName || 'Car Page Builder'}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Company Description</label>
                    <textarea class="form-control" name="companyDescription" rows="2">${data.companyDescription || ''}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="tel" class="form-control" name="phone" value="${data.phone || ''}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" value="${data.email || ''}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <input type="text" class="form-control" name="address" value="${data.address || ''}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Copyright Text</label>
                    <input type="text" class="form-control" name="copyright" value="${data.copyright || '© 2024 Car Page Builder. All rights reserved.'}">
                </div>
            `;
            break;
            
        case 'contact_form':
            formHtml += `
                <div class="mb-3">
                    <label class="form-label">Form Title</label>
                    <input type="text" class="form-control" name="title" value="${data.title || 'Contact Us'}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description (optional)</label>
                    <input type="text" class="form-control" name="description" value="${data.description || ''}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Submit Button Text</label>
                    <input type="text" class="form-control" name="buttonText" value="${data.buttonText || 'Send Message'}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Background Color (optional)</label>
                    <select class="form-select" name="backgroundColor">
                        <option value="">Default</option>
                        <option value="light" ${data.backgroundColor === 'light' ? 'selected' : ''}>Light</option>
                        <option value="white" ${data.backgroundColor === 'white' ? 'selected' : ''}>White</option>
                        <option value="secondary" ${data.backgroundColor === 'secondary' ? 'selected' : ''}>Gray</option>
                    </select>
                </div>
            `;
            break;
            
        case 'demo_request_form':
            formHtml += `
                <div class="mb-3">
                    <label class="form-label">Form Title</label>
                    <input type="text" class="form-control" name="title" value="${data.title || 'Request a Test Drive'}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description (optional)</label>
                    <input type="text" class="form-control" name="description" value="${data.description || ''}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Submit Button Text</label>
                    <input type="text" class="form-control" name="buttonText" value="${data.buttonText || 'Schedule Test Drive'}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Car Models (one per line)</label>
                    <textarea class="form-control" name="carModels" rows="5" placeholder="BMW M5&#10;Mercedes S-Class&#10;Porsche 911">${data.carModels ? data.carModels.join('\n') : 'Sedan\nSUV\nSports Car\nElectric Vehicle\nLuxury Car'}</textarea>
                </div>
            `;
            break;
            
        case 'newsletter_form':
            formHtml += `
                <div class="mb-3">
                    <label class="form-label">Form Title</label>
                    <input type="text" class="form-control" name="title" value="${data.title || 'Stay Updated'}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <input type="text" class="form-control" name="description" value="${data.description || 'Subscribe to our newsletter for the latest car news'}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Button Text</label>
                    <input type="text" class="form-control" name="buttonText" value="${data.buttonText || 'Subscribe'}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Placeholder Text</label>
                    <input type="text" class="form-control" name="placeholder" value="${data.placeholder || 'Enter your email address'}">
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" name="showBenefits" ${data.showBenefits !== false ? 'checked' : ''}>
                    <label class="form-check-label">Show subscription benefits</label>
                </div>
            `;
            break;
            
        case 'divider':
            formHtml += `
                <div class="mb-3">
                    <label class="form-label">Divider Color</label>
                    <input type="color" class="form-control form-control-color" name="color" value="${data.color || '#dee2e6'}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Margin (spacing) in pixels</label>
                    <input type="number" class="form-control" name="margin" value="${data.margin || 16}" min="0" max="100">
                </div>
            `;
            break;
            
        default:
            formHtml += '<p class="text-muted">No settings available for this block type.</p>';
    }
    
    formHtml += '</form>';
    return formHtml;
}

/**
 * Save block settings
 */
function saveBlockSettings() {
    if (!currentEditingBlock) return;
    
    const form = document.getElementById('blockSettingsForm');
    const formData = new FormData(form);
    const newData = {};
    
    // Convert FormData to object
    for (let [key, value] of formData.entries()) {
        if (form.elements[key].type === 'checkbox') {
            newData[key] = form.elements[key].checked;
        } else {
            newData[key] = value;
        }
    }
    
    // Update block data
    currentEditingBlock.data = { ...currentEditingBlock.data, ...newData };
    
    // Update preview
    const blockElement = document.querySelector(`[data-block-id="${currentEditingBlock.id}"]`);
    if (blockElement) {
        const content = blockElement.querySelector('.block-content');
        content.innerHTML = getBlockPreview(currentEditingBlock.type, currentEditingBlock.data);
    }
    
    // Close modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('blockSettingsModal'));
    modal.hide();
}

/**
 * Remove a block
 */
function removeBlock(blockId) {
    Swal.fire({
        title: 'Remove Block?',
        text: 'Are you sure you want to remove this block?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Yes, remove it'
    }).then((result) => {
        if (result.isConfirmed) {
            const blockElement = document.querySelector(`[data-block-id="${blockId}"]`);
            if (blockElement) {
                blockElement.remove();
                pageBlocks = pageBlocks.filter(b => b.id !== blockId);
                updateEmptyCanvasState();
            }
        }
    });
}

/**
 * Duplicate a block
 */
function duplicateBlock(blockId) {
    const block = pageBlocks.find(b => b.id === blockId);
    if (!block) return;
    
    const newBlock = {
        ...block,
        id: `block-${Date.now()}`,
        data: { ...block.data }
    };
    
    const blockElement = document.querySelector(`[data-block-id="${blockId}"]`);
    const newBlockElement = createBlockElement(newBlock.type, newBlock);
    blockElement.insertAdjacentElement('afterend', newBlockElement);
    
    pageBlocks.push(newBlock);
    updateBlockPositions();
}

/**
 * Update block positions based on DOM order
 */
function updateBlockPositions() {
    const blockElements = document.querySelectorAll('.canvas-block');
    blockElements.forEach((element, index) => {
        const blockId = element.dataset.blockId;
        const block = pageBlocks.find(b => b.id === blockId);
        if (block) {
            block.position = index;
        }
    });
    
    // Sort pageBlocks by position
    pageBlocks.sort((a, b) => a.position - b.position);
}

/**
 * Update empty canvas state
 */
function updateEmptyCanvasState() {
    const canvasContainer = document.getElementById('canvas-container');
    const hasBlocks = canvasContainer.querySelector('.canvas-block');
    
    if (!hasBlocks) {
        const emptyState = canvasContainer.querySelector('.empty-canvas');
        if (!emptyState) {
            canvasContainer.innerHTML = `
                <div class="empty-canvas">
                    <div>
                        <i class="bi bi-plus-circle" style="font-size: 3rem;"></i>
                        <h5 class="mt-3">Start Building Your Page</h5>
                        <p>Drag and drop components from the sidebar to get started</p>
                    </div>
                </div>
            `;
        }
    } else {
        const emptyState = canvasContainer.querySelector('.empty-canvas');
        if (emptyState) {
            emptyState.remove();
        }
    }
}

/**
 * Save page blocks to server
 */
async function savePageBlocks() {
    try {
        const response = await fetch(`/admin/page/${window.pageId}/blocks/save`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                blocks: pageBlocks,
                changeNote: 'Updated page blocks via builder'
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            Swal.fire({
                icon: 'success',
                title: 'Saved!',
                text: 'Page blocks have been saved successfully.',
                timer: 2000,
                showConfirmButton: false
            });
        } else {
            throw new Error(result.message || 'Failed to save');
        }
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to save page blocks. Please try again.'
        });
        console.error('Error saving blocks:', error);
    }
}

/**
 * Publish the page
 */
async function publishPage() {
    try {
        // Save blocks first
        await savePageBlocks();
        
        const response = await fetch(`/admin/page/${window.pageId}/publish`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            Swal.fire({
                icon: 'success',
                title: 'Published!',
                text: 'Page has been published successfully.',
                confirmButtonText: 'View Page'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open(`/${pageSlug}`, '_blank');
                }
            });
        }
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to publish page. Please try again.'
        });
        console.error('Error publishing page:', error);
    }
}

/**
 * Preview the page
 */
function previewPage() {
    savePageBlocks().then(() => {
        window.open(`/admin/page/${window.pageId}/preview`, '_blank');
    });
}

/**
 * Show version history
 */
function showVersions() {
    Swal.fire({
        title: 'Version History',
        text: 'Version history feature coming soon!',
        icon: 'info'
    });
}

/**
 * Handle block actions via event delegation
 */
function handleBlockActions(e) {
    if (e.target.closest('[onclick]')) {
        // Action buttons are handled by inline onclick
        return;
    }
}
