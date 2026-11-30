/** Which shipping sidenav items show for each scope + method */
const BASE_BY_SCOPE = {
    international: [
        'Select Shipping Method',
        'Shipping Configuration',
        'Shipping Countries',
        'Shipping States',
        'Shipping Cities',
        'Shipping Areas',
    ],
    single_country: [
        'Select Shipping Method',
        'Shipping Configuration',
        'Shipping States',
        'Shipping Cities',
        'Shipping Areas',
    ],
};

const SHIPPING_LABELS = [
    'Select Shipping Method',
    'Shipping Configuration',
    'Shipping Countries',
    'Shipping States',
    'Shipping Cities',
    'Shipping Areas',
    'Shipping Zones',
    'Shipping Carrier',
];

function allowedLabels(shipping) {
    const scope = shipping?.shipping_scope === 'single_country' ? 'single_country' : 'international';
    const type = shipping?.shipping_type || 'flat_rate';
    const labels = [...(BASE_BY_SCOPE[scope] || BASE_BY_SCOPE.international)];

    // Zone wise → manage zones (cost on zone)
    // Carrier wise → manage zones (optional) + carriers (zone prices if zones exist)
    if (type === 'zone_wise_shipping' || type === 'carrier_wise_shipping') {
        labels.push('Shipping Zones');
    }
    if (type === 'carrier_wise_shipping') {
        labels.push('Shipping Carrier');
    }

    return new Set(labels);
}

export const SHIPPING_MENU_SCOPES = {
    international: [...BASE_BY_SCOPE.international, 'Shipping Zones', 'Shipping Carrier'],
    single_country: [...BASE_BY_SCOPE.single_country, 'Shipping Zones', 'Shipping Carrier'],
};

export function filterShippingMenuChildren(children, shipping) {
    const allowed = allowedLabels(shipping);
    return (children || []).filter((item) => allowed.has(item.label));
}

export function applyShippingMenuFilter(menu, shipping) {
    // Always filter — never expose Zones/Carrier for flat_rate while shipping is loading/null
    const allowed = allowedLabels(
        shipping || { shipping_type: 'flat_rate', shipping_scope: 'international' }
    );
    return (menu || []).map((item) => {
        if (item.label !== 'Setup & Configurations' || !item.children?.length) return item;
        return {
            ...item,
            children: item.children.filter((child) => {
                const isShipping =
                    child.path?.includes('/setup/shipping/') || SHIPPING_LABELS.includes(child.label);
                if (!isShipping) return true;
                return allowed.has(child.label);
            }),
        };
    });
}
