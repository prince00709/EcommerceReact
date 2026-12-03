export function resolvePublicUrl(url) {
    if (!url || typeof url !== 'string') return '';
    const trimmed = url.trim();
    if (!trimmed) return '';
    if (/^(https?:)?\/\//i.test(trimmed) || trimmed.startsWith('blob:') || trimmed.startsWith('data:')) {
        return trimmed;
    }
    let path = trimmed.replace(/^\/+/, '');
    if (path.startsWith('public/')) path = path.slice(7);
    const basenameMeta = document.head.querySelector('meta[name="app-basename"]');
    const appUrlMeta = document.head.querySelector('meta[name="app-url"]');
    let base = (basenameMeta?.content || '').trim().replace(/\/$/, '');
    if (!base && appUrlMeta?.content) {
        try {
            const pathname = new URL(appUrlMeta.content).pathname.replace(/\/$/, '');
            base = pathname && pathname !== '/' ? pathname : '';
        } catch {
            base = '';
        }
    }
    return `${base}/public/${path}`.replace(/([^:]\/)\/+/g, '$1');
}
