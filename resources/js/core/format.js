const DASH = '—';
const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

export function formatDate(value) {
    if (typeof value !== 'string') {
        return DASH;
    }

    const match = /^(\d{4})-(\d{2})-(\d{2})/.exec(value.trim());

    if (!match) {
        return DASH;
    }

    const year = Number(match[1]);
    const month = Number(match[2]);
    const day = Number(match[3]);
    const date = new Date(Date.UTC(year, month - 1, day));

    if (
        Number.isNaN(date.getTime())
        || date.getUTCFullYear() !== year
        || date.getUTCMonth() !== month - 1
        || date.getUTCDate() !== day
    ) {
        return DASH;
    }

    return `${MONTHS[month - 1]} ${day}, ${year}`;
}

export function formatRelative(value, now = Date.now()) {
    if (typeof value !== 'string' || value.trim() === '') {
        return DASH;
    }

    const time = new Date(value.trim()).getTime();

    if (Number.isNaN(time)) {
        return DASH;
    }

    const seconds = Math.max(0, Math.floor((now - time) / 1000));

    if (seconds < 45) {
        return 'just now';
    }

    const minutes = Math.floor(seconds / 60);

    if (minutes < 60) {
        return `${minutes} minute${minutes === 1 ? '' : 's'} ago`;
    }

    const hours = Math.floor(minutes / 60);

    if (hours < 24) {
        return `${hours} hour${hours === 1 ? '' : 's'} ago`;
    }

    const days = Math.floor(hours / 24);

    if (days < 30) {
        return `${days} day${days === 1 ? '' : 's'} ago`;
    }

    const months = Math.floor(days / 30);

    if (months < 12) {
        return `${months} month${months === 1 ? '' : 's'} ago`;
    }

    const years = Math.floor(days / 365);

    return `${years} year${years === 1 ? '' : 's'} ago`;
}

export function truncate(value, limit = 90) {
    if (typeof value !== 'string') {
        return '';
    }

    const text = value.replace(/\s+/g, ' ').trim();

    if (text.length <= limit) {
        return text;
    }

    const cut = text.slice(0, Math.max(1, limit - 1));
    const lastSpace = cut.lastIndexOf(' ');
    const base = lastSpace > limit * 0.6 ? cut.slice(0, lastSpace) : cut;

    return `${base.trimEnd()}…`;
}

export function formatCount(value) {
    if (value === null || value === undefined || value === '' || typeof value === 'boolean') {
        return DASH;
    }

    const count = typeof value === 'number' ? value : Number(value);

    if (!Number.isFinite(count)) {
        return DASH;
    }

    return new Intl.NumberFormat('en-US', { maximumFractionDigits: 0 }).format(count);
}

export function pluralize(count, singular, plural = `${singular}s`) {
    const number = Number.isFinite(Number(count)) ? Number(count) : 0;

    return `${formatCount(number)} ${number === 1 ? singular : plural}`;
}

export function commentsHeading(count) {
    const number = Number.isFinite(Number(count)) ? Number(count) : 0;

    return `Comments (${number})`;
}
