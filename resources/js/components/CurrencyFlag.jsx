import React, { useState } from 'react';
import { currencyFlagUrl } from '../utils/currencyFlag';

export default function CurrencyFlag({ code, symbol = '', alt = '', size = 22, className = '' }) {
    const [failed, setFailed] = useState(false);
    if (!code || failed) {
        return (
            <span
                className={`currency-flag currency-flag-fallback ${className}`.trim()}
                style={{ width: size, height: size }}
                aria-hidden="true"
                title={code || ''}
            >
                {(symbol || code || '?').toString().slice(0, 2)}
            </span>
        );
    }
    return (
        <img
            src={currencyFlagUrl(code)}
            alt={alt || code}
            className={`currency-flag ${className}`.trim()}
            width={size}
            height={Math.round(size * 0.72)}
            loading="lazy"
            onError={() => setFailed(true)}
        />
    );
}
