import SiteEditorManager from './admin/site-editor-manager.js';

function init() {
    const root = document.getElementById('partner-categories');
    if (root?.dataset.orderUrl) {
        new SiteEditorManager(root);
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, {once: true});
} else {
    init();
}
