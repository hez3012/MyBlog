import { initFeedback } from './core/feedback.js';
import { refreshIcons } from './core/icons.js';
import { initSidebar } from './core/sidebar.js';
import { initToasts } from './core/toast.js';
import { initTooltips } from './core/tooltip.js';
import { initBlogDetail } from './pages/blog-detail.js';
import { initBlogsIndex } from './pages/blogs-index.js';
import { initTrash } from './pages/trash.js';
import { initUserForm } from './pages/user-form.js';
import { initUsersIndex } from './pages/users-index.js';

function init() {
    refreshIcons();
    initSidebar();
    initToasts();
    initFeedback();
    initTooltips();

    const page = document.body.dataset.page;

    if (page === 'users-index') {
        initUsersIndex();
    }

    if (page === 'user-form') {
        initUserForm();
    }

    if (page === 'blogs-index') {
        initBlogsIndex();
    }

    if (page === 'blog-detail') {
        initBlogDetail();
    }

    if (page === 'trash') {
        initTrash();
    }

    if (page === 'blog-form') {
        import('./pages/blog-form.js')
            .then(({ initBlogForm }) => initBlogForm())
            .catch(() => {
                const status = document.querySelector('[data-load-status]');

                if (status) {
                    status.hidden = false;
                }
            });
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
} else {
    init();
}
