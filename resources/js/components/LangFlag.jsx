import React, { useState } from 'react';
import { languageFlagUrl } from '../utils/languageFlag';

export default function LangFlag({ code, alt = '', size = 18, className = '' }) {
    const [failed, setFailed] = useState(false);
    if (!code || failed) {
        return (
            <span
                className={`lang-flag lang-flag-fallback ${className}`.trim()}
                style={{ width: size, height: Math.round(size * 0.72) }}
                aria-hidden="true"
            >
                {(code || '?').slice(0, 2).toUpperCase()}
            </span>
        );
    }
    return (
        <img
            src={languageFlagUrl(code)}
            alt={alt || code}
            className={`lang-flag ${className}`.trim()}
            width={size}
            height={Math.round(size * 0.72)}
            loading="lazy"
            onError={() => setFailed(true)}
        />
    );
}
