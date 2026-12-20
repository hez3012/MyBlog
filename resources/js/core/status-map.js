export const STATUS_MAP = Object.freeze({
    USER_SAVED: Object.freeze({ title: 'User saved', message: 'The new user has been added to MyBlog.', tone: 'success', status: 201, badge: 'Saved' }),
    USER_UPDATED: Object.freeze({ title: 'User updated', message: 'The user details have been saved.', tone: 'success', status: 200, badge: 'Saved' }),
    USER_DELETED: Object.freeze({ title: 'User moved to trash', message: 'The user can be restored from Trash.', tone: 'success', status: 204, badge: 'Trashed' }),
    USER_RESTORED: Object.freeze({ title: 'User restored', message: 'The user is back in the Users list.', tone: 'success', status: 200, badge: 'Restored' }),
    USER_PURGED: Object.freeze({ title: 'User permanently deleted', message: 'The user, their blogs and comments were removed.', tone: 'success', status: 204, badge: 'Deleted' }),
    BLOG_PUBLISHED: Object.freeze({ title: 'Blog published', message: 'The new blog is now live on MyBlog.', tone: 'success', status: 201, badge: 'Published' }),
    BLOG_UPDATED: Object.freeze({ title: 'Blog updated', message: 'The blog details have been saved.', tone: 'success', status: 200, badge: 'Saved' }),
    BLOG_DELETED: Object.freeze({ title: 'Blog moved to trash', message: 'The blog can be restored from Trash.', tone: 'success', status: 204, badge: 'Trashed' }),
    BLOG_RESTORED: Object.freeze({ title: 'Blog restored', message: 'The blog is back in the Blogs list.', tone: 'success', status: 200, badge: 'Restored' }),
    BLOG_PURGED: Object.freeze({ title: 'Blog permanently deleted', message: 'The blog, its comments and tag links were removed.', tone: 'success', status: 204, badge: 'Deleted' }),
    COMMENT_POSTED: Object.freeze({ title: 'Comment posted', message: 'The comment is now at the top of the list.', tone: 'success', status: 201, badge: 'Posted' }),
    COMMENT_DELETED: Object.freeze({ title: 'Comment deleted', message: 'The comment has been permanently removed.', tone: 'success', status: 204, badge: 'Deleted' }),
    VALIDATION_ERROR: Object.freeze({ title: 'Check your input', message: 'Please review the highlighted fields and try again.', tone: 'warning', status: 400, badge: 'Error 400' }),
    SERVICE_UNAVAILABLE: Object.freeze({ title: 'MyBlog service unavailable', message: 'The MyBlog API did not respond. Make sure the Spring Boot service is running on port 8080, then try again.', tone: 'danger', status: 502, badge: 'Error 502' }),
    SERVICE_ERROR: Object.freeze({ title: 'Something went wrong', message: 'The MyBlog service gave an unexpected reply. Please try again.', tone: 'danger', status: 502, badge: 'Error 502' }),
    INVALID_RESPONSE: Object.freeze({ title: 'Something went wrong', message: 'The MyBlog service gave an unexpected reply. Please try again.', tone: 'danger', status: 502, badge: 'Error 502' }),
    GATEWAY_TIMEOUT: Object.freeze({ title: 'Taking too long', message: 'The MyBlog service did not respond in time. Please try again.', tone: 'warning', status: 504, badge: 'Error 504' }),
    NOT_FOUND: Object.freeze({ title: 'Not found', message: 'The item you are looking for does not exist or was already removed.', tone: 'info', status: 404, badge: 'Error 404' }),
    CONFLICT: Object.freeze({ title: 'That email is already used', message: 'Use a different email address for this user.', tone: 'warning', status: 409, badge: 'Error 409' }),
    SESSION_EXPIRED: Object.freeze({ title: 'Please refresh', message: 'This page has expired. Refresh it and try again.', tone: 'warning', status: 419, badge: 'Error 419' }),
    NETWORK_ERROR: Object.freeze({ title: 'Cannot connect to MyBlog', message: 'Check your connection and whether the application is running, then try again.', tone: 'danger', status: null, badge: 'Offline' }),
    INTERNAL_ERROR: Object.freeze({ title: 'Something went wrong', message: 'MyBlog could not complete that action. Please try again.', tone: 'danger', status: 500, badge: 'Error 500' }),
});

export const FALLBACK_STATUS = Object.freeze({
    title: 'Action not completed',
    message: 'Something prevented that action. Please try again.',
    tone: 'danger',
    status: null,
    badge: 'Error',
});

export function statusView(code, httpStatus = null) {
    if (typeof code === 'string' && STATUS_MAP[code]) {
        return { ...STATUS_MAP[code] };
    }

    const safeStatus = Number.isInteger(httpStatus) && httpStatus >= 400 && httpStatus <= 599
        ? httpStatus
        : null;

    return {
        ...FALLBACK_STATUS,
        status: safeStatus,
        badge: safeStatus ? `Error ${safeStatus}` : FALLBACK_STATUS.badge,
    };
}
