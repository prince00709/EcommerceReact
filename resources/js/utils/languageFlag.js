import { appBasePath } from '../bootstrap';

/** Resolve flag image URL for a language/country code (matches Blade static_asset flags). */
export function languageFlagUrl(code) {
    const safe = String(code || 'en')
        .trim()
        .toLowerCase()
        .replace(/[^a-z0-9_-]/g, '');
    const base = (appBasePath || '').replace(/\/$/, '');
    return `${base}/public/assets/img/flags/${safe || 'en'}.png`;
}
