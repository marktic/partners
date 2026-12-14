import Sortable from 'sortablejs';

export default class SiteEditorManager {
    constructor(root) {
        this.root = root;
        this.initModal();
        this.saved = this.snapshot();
        this.sortables = [this.sortable(root, '[data-category]', '.category-handle')];
        for (const grid of root.querySelectorAll('.partner-items')) {
            this.sortables.push(this.sortable(grid, '[data-item]', '.item-handle', 'partner-items'));
        }
    }

    initModal() {
        this.root.closest('section').addEventListener('click', event => {
            const button = event.target.closest('[data-bs-toggle="modalForm"]');
            if (!button) return;
            const modal = window.jQuery(button.dataset.bsTarget);
            modal.find('.modal-title').text(button.textContent.trim());
            modal.data('modalFormReloadOnHidden', !this.root.contains(button));
        });
    }

    sortable(container, draggable, handle, group) {
        return Sortable.create(container, {
            animation: 150,
            draggable,
            handle,
            group,
            onEnd: () => this.saveOrder()
        });
    }

    snapshot() {
        return JSON.stringify(Array.from(this.root.querySelectorAll('[data-category]'), category => ({
            id: Number(category.dataset.category),
            items: Array.from(category.querySelectorAll('[data-item]'), item => Number(item.dataset.item))
        })));
    }

    async saveOrder() {
        const order = this.snapshot();
        if (order === this.saved) return;

        this.sortables.forEach(sortable => sortable.option('disabled', true));
        try {
            const response = await fetch(this.root.dataset.orderUrl, {
                method: 'POST',
                headers: {'X-Requested-With': 'XMLHttpRequest'},
                body: new URLSearchParams({order})
            });
            if (!response.ok || !(await response.json()).saved) {
                throw new Error(this.root.dataset.error);
            }
            this.saved = order;
        } catch {
            window.alert(this.root.dataset.error);
            window.location.reload();
        } finally {
            this.sortables.forEach(sortable => sortable.option('disabled', false));
        }
    }
}
