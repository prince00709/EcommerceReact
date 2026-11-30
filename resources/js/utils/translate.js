/** Match Laravel translate() lang_key normalization. */
export function toLangKey(key) {
    return String(key || '')
        .toLowerCase()
        .replace(/ /g, '_')
        .replace(/[^a-z0-9_]/g, '');
}

export function translateKey(key, localeMap = {}, fallbackMap = {}) {
    const k = toLangKey(key);
    if (Object.prototype.hasOwnProperty.call(localeMap, k) && localeMap[k] != null && String(localeMap[k]).trim() !== '') {
        return String(localeMap[k]).trim();
    }
    if (Object.prototype.hasOwnProperty.call(fallbackMap, k) && fallbackMap[k] != null && String(fallbackMap[k]).trim() !== '') {
        return String(fallbackMap[k]).trim();
    }
    return key;
}
