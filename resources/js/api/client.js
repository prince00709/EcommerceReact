import axiosClient from '../bootstrap';

export const spa = {
    csrf: () => axiosClient.get('/api/spa/csrf'),
    bootstrap: () => axiosClient.get('/api/spa/bootstrap'),
    login: (payload) => axiosClient.post('/api/spa/auth/login', payload),
    register: (payload) => axiosClient.post('/api/spa/auth/register', payload),
    me: () => axiosClient.get('/api/spa/auth/me'),
    logout: () => axiosClient.post('/api/spa/auth/logout'),
    updateProfile: (formData) =>
        axiosClient.post('/api/spa/auth/profile', formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
        }),
    home: () => axiosClient.get('/api/spa/home'),
    header: () => axiosClient.get('/api/spa/header'),
    footer: () => axiosClient.get('/api/spa/footer'),
    page: (slug) => axiosClient.get(`/api/spa/pages/${slug}`),
    contact: (payload) => axiosClient.post('/api/spa/contact', payload),
    subscribe: (payload) => axiosClient.post('/api/spa/subscribe', payload),
    trackOrder: (params) => axiosClient.get('/api/spa/track-order', { params }),
    compare: () => axiosClient.get('/api/spa/compare'),
    compareAdd: (id) => axiosClient.post('/api/spa/compare/add', { id }),
    setLocale: (code) => axiosClient.post('/api/spa/locale', { code }),
    translations: (locale) => axiosClient.get('/api/spa/translations', { params: locale ? { locale } : undefined }),
    setCurrency: (id) => axiosClient.post('/api/spa/currency', { id }),
};

export const v2 = {
    products: (params) => axiosClient.get('/api/v2/products', { params }),
    product: (slug, userId = 0) => axiosClient.get(`/api/v2/products/${slug}/${userId}`),
    search: (params) => axiosClient.get('/api/v2/products/search', { params }),
    categoryProducts: (slug, params) => axiosClient.get(`/api/v2/products/category/${slug}`, { params }),
    brandProducts: (slug, params) => axiosClient.get(`/api/v2/products/brand/${slug}`, { params }),
    featured: () => axiosClient.get('/api/v2/products/featured'),
    todaysDeal: () => axiosClient.get('/api/v2/products/todays-deal'),
    bestSeller: () => axiosClient.get('/api/v2/products/best-seller'),
    categories: () => axiosClient.get('/api/v2/categories'),
    brands: () => axiosClient.get('/api/v2/brands'),
    carts: (params) => axiosClient.get('/api/v2/carts', { params }),
    addToCart: (payload) => axiosClient.post('/api/v2/carts/add', payload),
    cartProcess: (payload) => axiosClient.post('/api/v2/carts/process', payload),
    cartSummary: (params) => axiosClient.get('/api/v2/cart-summary', { params }),
    applyCoupon: (payload) => axiosClient.post('/api/v2/coupon-apply', payload),
    removeCoupon: (payload) => axiosClient.post('/api/v2/coupon-remove', payload),
    orderStore: (payload) => axiosClient.post('/api/v2/order/store', payload),
    purchaseHistory: (params) => axiosClient.get('/api/v2/purchase-history', { params }),
    wishlists: () => axiosClient.get('/api/v2/wishlists'),
    wallet: () => axiosClient.get('/api/v2/wallet/balance'),
    addresses: () => axiosClient.get('/api/v2/user/shipping/address'),
    profile: () => axiosClient.get('/api/v2/profile/counters'),
    shops: (params) => axiosClient.get('/api/v2/shops', { params }),
    flashDeals: () => axiosClient.get('/api/v2/flash-deals'),
    blogs: (params) => axiosClient.get('/api/v2/blog-list', { params }),
    paymentTypes: (params) => axiosClient.get('/api/v2/payment-types', { params }),
};

export const sellerApi = {
    dashboard: () => axiosClient.get('/api/v2/seller/dashboard'),
    products: (params) => axiosClient.get('/api/v2/seller/products', { params }),
    orders: (params) => axiosClient.get('/api/v2/seller/orders', { params }),
    shop: () => axiosClient.get('/api/v2/seller/shop'),
};

export const adminApi = {
    dashboard: () => axiosClient.get('/api/admin/dashboard'),
    products: (params) => axiosClient.get('/api/admin/products', { params }),
    product: (id) => axiosClient.get(`/api/admin/products/${id}`),
    productStatus: (id, payload) => axiosClient.post(`/api/admin/products/${id}/status`, payload),
    categories: (params) => axiosClient.get('/api/admin/categories', { params }),
    brands: (params) => axiosClient.get('/api/admin/brands', { params }),
    orders: (params) => axiosClient.get('/api/admin/orders', { params }),
    order: (id) => axiosClient.get(`/api/admin/orders/${id}`),
    orderUpdate: (id, payload) => axiosClient.post(`/api/admin/orders/${id}`, payload),
    customers: (params) => axiosClient.get('/api/admin/customers', { params }),
    sellers: (params) => axiosClient.get('/api/admin/sellers', { params }),
    coupons: () => axiosClient.get('/api/admin/marketing/coupons'),
    flashDeals: () => axiosClient.get('/api/admin/marketing/flash-deals'),
    staff: (params) => axiosClient.get('/api/admin/staff', { params }),
    staffCreate: (payload) => axiosClient.post('/api/admin/staff', payload),
    staffUpdate: (id, payload) => axiosClient.put(`/api/admin/staff/${id}`, payload),
    staffDelete: (id) => axiosClient.delete(`/api/admin/staff/${id}`),
    roles: () => axiosClient.get('/api/admin/roles'),
    role: (id) => axiosClient.get(`/api/admin/roles/${id}`),
    roleCreate: (payload) => axiosClient.post('/api/admin/roles', payload),
    roleUpdate: (id, payload) => axiosClient.put(`/api/admin/roles/${id}`, payload),
    roleDelete: (id) => axiosClient.delete(`/api/admin/roles/${id}`),
    permissionsGrouped: () => axiosClient.get('/api/admin/permissions/grouped'),
    reports: () => axiosClient.get('/api/admin/reports'),
    settings: (params) => axiosClient.get('/api/admin/settings', { params }),
    settingsUpdate: (payload) => axiosClient.post('/api/admin/settings', payload),
    serverStatus: () => axiosClient.get('/api/admin/system/server-status'),
    sitemapList: () => axiosClient.get('/api/admin/system/sitemap'),
    sitemapGenerate: () => axiosClient.post('/api/admin/system/sitemap/generate'),
    sitemapDelete: (file_name) => axiosClient.post('/api/admin/system/sitemap/delete', { file_name }),
    sitemapDownloadUrl: (file_name) =>
        `${axiosClient.defaults.baseURL || ''}/api/admin/system/sitemap/download?file_name=${encodeURIComponent(file_name)}`,

    setupLanguages: (params) => axiosClient.get('/api/admin/setup/languages', { params }),
    setupLanguageCreate: (payload) => axiosClient.post('/api/admin/setup/languages', payload),
    setupLanguageUpdate: (id, payload) => axiosClient.put(`/api/admin/setup/languages/${id}`, payload),
    setupLanguageDelete: (id) => axiosClient.delete(`/api/admin/setup/languages/${id}`),
    setupLanguageStatus: (id, payload) => axiosClient.post(`/api/admin/setup/languages/${id}/status`, payload),
    setupLanguageRtl: (id, payload) => axiosClient.post(`/api/admin/setup/languages/${id}/rtl`, payload),
    setupDefaultLanguage: (payload) => axiosClient.post('/api/admin/setup/languages/default', payload),
    setupLanguageTranslations: (id, params) => axiosClient.get(`/api/admin/setup/languages/${id}/translations`, { params }),
    setupLanguageTranslationsSave: (id, payload) => axiosClient.post(`/api/admin/setup/languages/${id}/translations`, payload),
    setupLanguageTranslationsGoogle: (id) => axiosClient.post(`/api/admin/setup/languages/${id}/translations/google`),
    setupLanguageTranslationsSync: (id) => axiosClient.post(`/api/admin/setup/languages/${id}/translations/sync`),
    setupLanguageTranslationsExportArb: (id) =>
        axiosClient.get(`/api/admin/setup/languages/${id}/translations/export-arb`, { responseType: 'blob' }),

    setupCurrencies: (params) => axiosClient.get('/api/admin/setup/currencies', { params }),
    setupCurrencyCreate: (payload) => axiosClient.post('/api/admin/setup/currencies', payload),
    setupCurrencyUpdate: (id, payload) => axiosClient.put(`/api/admin/setup/currencies/${id}`, payload),
    setupCurrencyStatus: (id, payload) => axiosClient.post(`/api/admin/setup/currencies/${id}/status`, payload),
    setupCurrencySettingsUpdate: (payload) => axiosClient.post('/api/admin/setup/currencies/settings', payload),

    setupTaxes: (params) => axiosClient.get('/api/admin/setup/taxes', { params }),
    setupTaxCreate: (payload) => axiosClient.post('/api/admin/setup/taxes', payload),
    setupTaxUpdate: (id, payload) => axiosClient.put(`/api/admin/setup/taxes/${id}`, payload),
    setupTaxDelete: (id) => axiosClient.delete(`/api/admin/setup/taxes/${id}`),
    setupTaxStatus: (id, payload) => axiosClient.post(`/api/admin/setup/taxes/${id}/status`, payload),

    setupPickupPoints: (params) => axiosClient.get('/api/admin/setup/pickup-points', { params }),
    setupPickupPointCreate: (payload) => axiosClient.post('/api/admin/setup/pickup-points', payload),
    setupPickupPointUpdate: (id, payload) => axiosClient.put(`/api/admin/setup/pickup-points/${id}`, payload),
    setupPickupPointDelete: (id) => axiosClient.delete(`/api/admin/setup/pickup-points/${id}`),

    setupSmtp: () => axiosClient.get('/api/admin/setup/smtp'),
    setupSmtpUpdate: (payload) => axiosClient.post('/api/admin/setup/smtp', payload),
    setupSmtpTest: (payload) => axiosClient.post('/api/admin/setup/smtp/test', payload),

    setupOrderConfig: () => axiosClient.get('/api/admin/setup/order-config'),
    setupOrderConfigUpdate: (payload) => axiosClient.post('/api/admin/setup/order-config', payload),

    setupFilesystem: () => axiosClient.get('/api/admin/setup/filesystem'),
    setupFilesystemUpdate: (payload) => axiosClient.post('/api/admin/setup/filesystem', payload),

    setupSocialLogin: () => axiosClient.get('/api/admin/setup/social-login'),
    setupSocialLoginUpdate: (payload) => axiosClient.post('/api/admin/setup/social-login', payload),

    setupFacebookChat: () => axiosClient.get('/api/admin/setup/facebook-chat'),
    setupFacebookChatUpdate: (payload) => axiosClient.post('/api/admin/setup/facebook-chat', payload),

    setupWhatsapp: () => axiosClient.get('/api/admin/setup/whatsapp'),
    setupWhatsappUpdate: (payload) => axiosClient.post('/api/admin/setup/whatsapp', payload),

    setupFacebookComment: () => axiosClient.get('/api/admin/setup/facebook-comment'),
    setupFacebookCommentUpdate: (payload) => axiosClient.post('/api/admin/setup/facebook-comment', payload),

    setupGoogleAnalytics: () => axiosClient.get('/api/admin/setup/google-analytics'),
    setupGoogleAnalyticsUpdate: (payload) => axiosClient.post('/api/admin/setup/google-analytics', payload),

    setupGoogleRecaptcha: () => axiosClient.get('/api/admin/setup/google-recaptcha'),
    setupGoogleRecaptchaUpdate: (payload) => axiosClient.post('/api/admin/setup/google-recaptcha', payload),

    setupGoogleMap: () => axiosClient.get('/api/admin/setup/google-map'),
    setupGoogleMapUpdate: (payload) => axiosClient.post('/api/admin/setup/google-map', payload),

    setupGoogleFirebase: () => axiosClient.get('/api/admin/setup/google-firebase'),
    setupGoogleFirebaseUpdate: (payload) => axiosClient.post('/api/admin/setup/google-firebase', payload),

    setupShippingMethod: () => axiosClient.get('/api/admin/setup/shipping-method'),
    setupShippingMethodUpdate: (payload) => axiosClient.post('/api/admin/setup/shipping-method', payload),

    setupShippingConfig: () => axiosClient.get('/api/admin/setup/shipping-config'),
    setupShippingConfigUpdate: (payload) => axiosClient.post('/api/admin/setup/shipping-config', payload),

    setupCountries: (params) => axiosClient.get('/api/admin/setup/countries', { params }),
    setupCountryStatus: (id, payload) => axiosClient.post(`/api/admin/setup/countries/${id}/status`, payload),
    setupCountriesBulkStatus: (payload) => axiosClient.post('/api/admin/setup/countries/bulk-status', payload),

    setupStates: (params) => axiosClient.get('/api/admin/setup/states', { params }),
    setupStateCreate: (payload) => axiosClient.post('/api/admin/setup/states', payload),
    setupStateUpdate: (id, payload) => axiosClient.put(`/api/admin/setup/states/${id}`, payload),
    setupStateDelete: (id) => axiosClient.delete(`/api/admin/setup/states/${id}`),
    setupStateStatus: (id, payload) => axiosClient.post(`/api/admin/setup/states/${id}/status`, payload),
    setupStatesBulkStatus: (payload) => axiosClient.post('/api/admin/setup/states/bulk-status', payload),

    setupCities: (params) => axiosClient.get('/api/admin/setup/cities', { params }),
    setupCityCreate: (payload) => axiosClient.post('/api/admin/setup/cities', payload),
    setupCityUpdate: (id, payload) => axiosClient.put(`/api/admin/setup/cities/${id}`, payload),
    setupCityDelete: (id) => axiosClient.delete(`/api/admin/setup/cities/${id}`),
    setupCityStatus: (id, payload) => axiosClient.post(`/api/admin/setup/cities/${id}/status`, payload),
    setupCitiesBulkStatus: (payload) => axiosClient.post('/api/admin/setup/cities/bulk-status', payload),
    setupCitiesBulkCost: (payload) => axiosClient.post('/api/admin/setup/cities/bulk-cost', payload),

    setupAreas: (params) => axiosClient.get('/api/admin/setup/areas', { params }),
    setupAreaCreate: (payload) => axiosClient.post('/api/admin/setup/areas', payload),
    setupAreaUpdate: (id, payload) => axiosClient.put(`/api/admin/setup/areas/${id}`, payload),
    setupAreaDelete: (id) => axiosClient.delete(`/api/admin/setup/areas/${id}`),
    setupAreaStatus: (id, payload) => axiosClient.post(`/api/admin/setup/areas/${id}/status`, payload),
    setupAreasBulkStatus: (payload) => axiosClient.post('/api/admin/setup/areas/bulk-status', payload),
    setupAreasBulkCost: (payload) => axiosClient.post('/api/admin/setup/areas/bulk-cost', payload),

    setupDivisions: (params) => axiosClient.get('/api/admin/setup/divisions', { params }),
    setupDivisionCreate: (payload) => axiosClient.post('/api/admin/setup/divisions', payload),
    setupDivisionUpdate: (id, payload) => axiosClient.put(`/api/admin/setup/divisions/${id}`, payload),
    setupDivisionDelete: (id) => axiosClient.delete(`/api/admin/setup/divisions/${id}`),
    setupDivisionStatus: (id, payload) => axiosClient.post(`/api/admin/setup/divisions/${id}/status`, payload),

    setupDistricts: (params) => axiosClient.get('/api/admin/setup/districts', { params }),
    setupDistrictCreate: (payload) => axiosClient.post('/api/admin/setup/districts', payload),
    setupDistrictUpdate: (id, payload) => axiosClient.put(`/api/admin/setup/districts/${id}`, payload),
    setupDistrictDelete: (id) => axiosClient.delete(`/api/admin/setup/districts/${id}`),

    setupZones: (params) => axiosClient.get('/api/admin/setup/zones', { params }),
    setupZoneCreate: (payload) => axiosClient.post('/api/admin/setup/zones', payload),
    setupZoneUpdate: (id, payload) => axiosClient.put(`/api/admin/setup/zones/${id}`, payload),
    setupZoneDelete: (id) => axiosClient.delete(`/api/admin/setup/zones/${id}`),
    setupZoneStatus: (id, payload) => axiosClient.post(`/api/admin/setup/zones/${id}/status`, payload),

    setupCarriers: (params) => axiosClient.get('/api/admin/setup/carriers', { params }),
    setupCarrierCreate: (payload) => axiosClient.post('/api/admin/setup/carriers', payload),
    setupCarrierUpdate: (id, payload) => axiosClient.put(`/api/admin/setup/carriers/${id}`, payload),
    setupCarrierDelete: (id) => axiosClient.delete(`/api/admin/setup/carriers/${id}`),
    setupCarrierStatus: (id, payload) => axiosClient.post(`/api/admin/setup/carriers/${id}/status`, payload),
    setupCarriersBulkStatus: (payload) => axiosClient.post('/api/admin/setup/carriers/bulk-status', payload),

    mediaUpload: (formData) => axiosClient.post('/api/admin/media', formData),
    mediaResolve: (ids) => axiosClient.get('/api/admin/media/resolve', { params: { ids } }),

    websiteAppearance: () => axiosClient.get('/api/admin/website/appearance'),
    websiteAppearanceUpdate: (payload) => axiosClient.post('/api/admin/website/appearance', payload),

    websiteHomepage: () => axiosClient.get('/api/admin/website/homepage'),
    websiteHomepageUpdate: (payload) => axiosClient.post('/api/admin/website/homepage', payload),
    websiteAuthLayout: () => axiosClient.get('/api/admin/website/auth-layout'),
    websiteAuthLayoutUpdate: (payload) => axiosClient.post('/api/admin/website/auth-layout', payload),
    websiteHeader: (params) => axiosClient.get('/api/admin/website/header', { params }),
    websiteHeaderUpdate: (payload) => axiosClient.post('/api/admin/website/header', payload),
    websiteFooter: (params) => axiosClient.get('/api/admin/website/footer', { params }),
    websiteFooterUpdate: (payload) => axiosClient.post('/api/admin/website/footer', payload),

    websitePages: () => axiosClient.get('/api/admin/website/pages'),
    websitePage: (id) => axiosClient.get(`/api/admin/website/pages/${id}`),
    websitePageCreate: (payload) => axiosClient.post('/api/admin/website/pages', payload),
    websitePageUpdate: (id, payload) => axiosClient.put(`/api/admin/website/pages/${id}`, payload),
    websitePageDelete: (id) => axiosClient.delete(`/api/admin/website/pages/${id}`),
};

export default axiosClient;
