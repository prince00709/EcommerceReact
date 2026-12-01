import React, { Suspense, lazy } from 'react';
import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom';
import { RequireAuth, RequireUserType } from '../components/guards';
import { PageLoader } from '../components/ui';
import StorefrontLayout from '../layouts/StorefrontLayout';
import AuthLayout from '../layouts/AuthLayout';
import CustomerLayout from '../layouts/CustomerLayout';
import SellerLayout from '../layouts/SellerLayout';
import AdminLayout from '../layouts/AdminLayout';

const HomePage = lazy(() => import('../pages/storefront/HomePage'));
const ProductPage = lazy(() => import('../pages/storefront/ProductPage'));
const {
    SearchPage,
    CategoryPage,
    BrandPage,
    CategoriesPage,
    BrandsPage,
    FlashDealsPage,
    ContactPage,
    TrackOrderPage,
    CmsPage,
    ComparePage,
    BlogPage,
    SmokePage,
} = {
    SearchPage: lazy(() => import('../pages/storefront/CatalogPages').then((m) => ({ default: m.SearchPage }))),
    CategoryPage: lazy(() => import('../pages/storefront/CatalogPages').then((m) => ({ default: m.CategoryPage }))),
    BrandPage: lazy(() => import('../pages/storefront/CatalogPages').then((m) => ({ default: m.BrandPage }))),
    CategoriesPage: lazy(() => import('../pages/storefront/CatalogPages').then((m) => ({ default: m.CategoriesPage }))),
    BrandsPage: lazy(() => import('../pages/storefront/CatalogPages').then((m) => ({ default: m.BrandsPage }))),
    FlashDealsPage: lazy(() => import('../pages/storefront/CatalogPages').then((m) => ({ default: m.FlashDealsPage }))),
    ContactPage: lazy(() => import('../pages/storefront/CatalogPages').then((m) => ({ default: m.ContactPage }))),
    TrackOrderPage: lazy(() => import('../pages/storefront/CatalogPages').then((m) => ({ default: m.TrackOrderPage }))),
    CmsPage: lazy(() => import('../pages/storefront/CatalogPages').then((m) => ({ default: m.CmsPage }))),
    ComparePage: lazy(() => import('../pages/storefront/CatalogPages').then((m) => ({ default: m.ComparePage }))),
    BlogPage: lazy(() => import('../pages/storefront/CatalogPages').then((m) => ({ default: m.BlogPage }))),
    SmokePage: lazy(() => import('../pages/storefront/CatalogPages').then((m) => ({ default: m.SmokePage }))),
};

const CartPage = lazy(() => import('../pages/storefront/CartCheckoutPages').then((m) => ({ default: m.CartPage })));
const CheckoutPage = lazy(() => import('../pages/storefront/CartCheckoutPages').then((m) => ({ default: m.CheckoutPage })));
const OrderConfirmedPage = lazy(() => import('../pages/storefront/CartCheckoutPages').then((m) => ({ default: m.OrderConfirmedPage })));

const CustomerLoginPage = lazy(() => import('../pages/auth/AuthPages').then((m) => ({ default: m.CustomerLoginPage })));
const SellerLoginPage = lazy(() => import('../pages/auth/AuthPages').then((m) => ({ default: m.SellerLoginPage })));
const AdminLoginPage = lazy(() => import('../pages/auth/AuthPages').then((m) => ({ default: m.AdminLoginPage })));
const RegisterPage = lazy(() => import('../pages/auth/AuthPages').then((m) => ({ default: m.RegisterPage })));
const SellerRegisterPage = lazy(() => import('../pages/auth/AuthPages').then((m) => ({ default: m.SellerRegisterPage })));
const ForgotPasswordPage = lazy(() => import('../pages/auth/AuthPages').then((m) => ({ default: m.ForgotPasswordPage })));

const CustomerDashboard = lazy(() => import('../pages/customer/CustomerPages').then((m) => ({ default: m.CustomerDashboard })));
const OrdersPage = lazy(() => import('../pages/customer/CustomerPages').then((m) => ({ default: m.OrdersPage })));
const WishlistPage = lazy(() => import('../pages/customer/CustomerPages').then((m) => ({ default: m.WishlistPage })));
const WalletPage = lazy(() => import('../pages/customer/CustomerPages').then((m) => ({ default: m.WalletPage })));
const AddressesPage = lazy(() => import('../pages/customer/CustomerPages').then((m) => ({ default: m.AddressesPage })));
const SupportTicketsPage = lazy(() => import('../pages/customer/CustomerPages').then((m) => ({ default: m.SupportTicketsPage })));
const ProfilePage = lazy(() => import('../pages/customer/CustomerPages').then((m) => ({ default: m.ProfilePage })));

const SellerDashboard = lazy(() => import('../pages/seller/SellerPages').then((m) => ({ default: m.SellerDashboard })));
const SellerProductsPage = lazy(() => import('../pages/seller/SellerPages').then((m) => ({ default: m.SellerProductsPage })));
const SellerOrdersPage = lazy(() => import('../pages/seller/SellerPages').then((m) => ({ default: m.SellerOrdersPage })));
const SellerShopPage = lazy(() => import('../pages/seller/SellerPages').then((m) => ({ default: m.SellerShopPage })));
const SellerPlaceholder = lazy(() => import('../pages/seller/SellerPages').then((m) => ({ default: m.SellerPlaceholder })));

const AdminDashboard = lazy(() => import('../pages/admin/AdminDashboard'));
const AdminProfilePage = lazy(() => import('../pages/admin/AdminProfilePage'));
const AdminProductsPage = lazy(() => import('../pages/admin/AdminPages').then((m) => ({ default: m.AdminProductsPage })));
const AdminCategoriesPage = lazy(() => import('../pages/admin/AdminPages').then((m) => ({ default: m.AdminCategoriesPage })));
const AdminBrandsPage = lazy(() => import('../pages/admin/AdminPages').then((m) => ({ default: m.AdminBrandsPage })));
const AdminOrdersPage = lazy(() => import('../pages/admin/AdminPages').then((m) => ({ default: m.AdminOrdersPage })));
const AdminOrderShowPage = lazy(() => import('../pages/admin/AdminPages').then((m) => ({ default: m.AdminOrderShowPage })));
const AdminCustomersPage = lazy(() => import('../pages/admin/AdminPages').then((m) => ({ default: m.AdminCustomersPage })));
const AdminSellersPage = lazy(() => import('../pages/admin/AdminPages').then((m) => ({ default: m.AdminSellersPage })));
const AdminMarketingPage = lazy(() => import('../pages/admin/AdminPages').then((m) => ({ default: m.AdminMarketingPage })));
const AdminReportsPage = lazy(() => import('../pages/admin/AdminPages').then((m) => ({ default: m.AdminReportsPage })));
const AdminSettingsPage = lazy(() => import('../pages/admin/AdminPages').then((m) => ({ default: m.AdminSettingsPage })));
const AdminAddonsPage = lazy(() => import('../pages/admin/AdminPages').then((m) => ({ default: m.AdminAddonsPage })));
const AdminPlaceholderPage = lazy(() => import('../pages/admin/AdminPages').then((m) => ({ default: m.AdminPlaceholderPage })));
const ServerStatusPage = lazy(() => import('../pages/admin/SystemPages').then((m) => ({ default: m.ServerStatusPage })));
const SitemapGeneratorPage = lazy(() => import('../pages/admin/SystemPages').then((m) => ({ default: m.SitemapGeneratorPage })));
const AllStaffsPage = lazy(() => import('../pages/admin/StaffPages').then((m) => ({ default: m.AllStaffsPage })));
const StaffRolesPage = lazy(() => import('../pages/admin/StaffPages').then((m) => ({ default: m.StaffRolesPage })));

const LanguagesPage = lazy(() => import('../pages/admin/setup/SetupCorePages').then((m) => ({ default: m.LanguagesPage })));
const LanguageTranslationsPage = lazy(() =>
    import('../pages/admin/setup/SetupCorePages').then((m) => ({ default: m.LanguageTranslationsPage }))
);
const CurrencyPage = lazy(() => import('../pages/admin/setup/SetupCorePages').then((m) => ({ default: m.CurrencyPage })));
const TaxPage = lazy(() => import('../pages/admin/setup/SetupCorePages').then((m) => ({ default: m.TaxPage })));
const PickupPointsPage = lazy(() => import('../pages/admin/setup/SetupCorePages').then((m) => ({ default: m.PickupPointsPage })));
const SmtpSettingsPage = lazy(() => import('../pages/admin/setup/SetupCorePages').then((m) => ({ default: m.SmtpSettingsPage })));
const OrderConfigPage = lazy(() => import('../pages/admin/setup/SetupCorePages').then((m) => ({ default: m.OrderConfigPage })));
const FilesystemPage = lazy(() => import('../pages/admin/setup/SetupCorePages').then((m) => ({ default: m.FilesystemPage })));
const SocialLoginPage = lazy(() => import('../pages/admin/setup/SetupCorePages').then((m) => ({ default: m.SocialLoginPage })));
const FacebookChatPage = lazy(() => import('../pages/admin/setup/SetupCorePages').then((m) => ({ default: m.FacebookChatPage })));
const WhatsappChatPage = lazy(() => import('../pages/admin/setup/SetupCorePages').then((m) => ({ default: m.WhatsappChatPage })));
const FacebookCommentPage = lazy(() => import('../pages/admin/setup/SetupCorePages').then((m) => ({ default: m.FacebookCommentPage })));
const GoogleAnalyticsPage = lazy(() => import('../pages/admin/setup/SetupCorePages').then((m) => ({ default: m.GoogleAnalyticsPage })));
const GoogleRecaptchaPage = lazy(() => import('../pages/admin/setup/SetupCorePages').then((m) => ({ default: m.GoogleRecaptchaPage })));
const GoogleMapPage = lazy(() => import('../pages/admin/setup/SetupCorePages').then((m) => ({ default: m.GoogleMapPage })));
const GoogleFirebasePage = lazy(() => import('../pages/admin/setup/SetupCorePages').then((m) => ({ default: m.GoogleFirebasePage })));
const ShippingMethodPage = lazy(() => import('../pages/admin/setup/SetupCorePages').then((m) => ({ default: m.ShippingMethodPage })));
const ShippingConfigPage = lazy(() => import('../pages/admin/setup/SetupCorePages').then((m) => ({ default: m.ShippingConfigPage })));

const ShippingCountriesPage = lazy(() => import('../pages/admin/setup/SetupShippingPages').then((m) => ({ default: m.ShippingCountriesPage })));
const ShippingStatesPage = lazy(() => import('../pages/admin/setup/SetupShippingPages').then((m) => ({ default: m.ShippingStatesPage })));
const ShippingCitiesPage = lazy(() => import('../pages/admin/setup/SetupShippingPages').then((m) => ({ default: m.ShippingCitiesPage })));
const ShippingAreasPage = lazy(() => import('../pages/admin/setup/SetupShippingPages').then((m) => ({ default: m.ShippingAreasPage })));
const ShippingZonesPage = lazy(() => import('../pages/admin/setup/SetupShippingPages').then((m) => ({ default: m.ShippingZonesPage })));
const ShippingCarriersPage = lazy(() => import('../pages/admin/setup/SetupShippingPages').then((m) => ({ default: m.ShippingCarriersPage })));
const WebsiteAppearancePage = lazy(() => import('../pages/admin/website/WebsiteAppearancePage'));
const WebsitePagesPage = lazy(() => import('../pages/admin/website/WebsitePagesPage'));
const WebsiteHomepagePage = lazy(() =>
    import('../pages/admin/website/WebsiteSetupPages').then((m) => ({ default: m.WebsiteHomepagePage }))
);
const WebsiteAuthLayoutPage = lazy(() =>
    import('../pages/admin/website/WebsiteSetupPages').then((m) => ({ default: m.WebsiteAuthLayoutPage }))
);
const WebsiteHeaderPage = lazy(() => import('../pages/admin/website/WebsiteHeaderPage'));
const WebsiteFooterPage = lazy(() => import('../pages/admin/website/WebsiteFooterPage'));

const RefundsPage = lazy(() => import('../pages/addons/AddonPages').then((m) => ({ default: m.RefundsPage })));

function SuspenseWrap({ children }) {
    return <Suspense fallback={<PageLoader />}>{children}</Suspense>;
}

export default function AppRouter() {
    // Basename supports subdirectory installs (XAMPP /EcomerceReact etc.)
    const basename = (() => {
        const configured = document.querySelector('meta[name="app-basename"]')?.content || '';
        if (configured) return configured;
        const parts = window.location.pathname.split('/').filter(Boolean);
        const reserved = new Set([
            'admin', 'seller', 'users', 'product', 'products', 'category', 'brand', 'cart', 'checkout',
            'dashboard', 'api', 'blog', 'search', 'flash-deals', 'contact', 'compare', 'wallet',
            'wishlists', 'profile', 'addresses', 'app-smoke', 'purchase_history',
        ]);
        if (parts[0] && !reserved.has(parts[0])) {
            return `/${parts[0]}`;
        }
        return '/';
    })();

    return (
        <BrowserRouter basename={basename}>
            <SuspenseWrap>
                <Routes>
                    <Route path="/app-smoke" element={<SmokePage />} />

                    <Route element={<AuthLayout />}>
                        <Route path="/users/login" element={<CustomerLoginPage />} />
                        <Route path="/users/registration" element={<RegisterPage />} />
                        <Route path="/seller/login" element={<SellerLoginPage />} />
                        <Route path="/seller/registration" element={<SellerRegisterPage />} />
                        <Route path="/admin/login" element={<AdminLoginPage />} />
                        <Route path="/password/reset" element={<ForgotPasswordPage />} />
                    </Route>

                    <Route
                        path="/seller"
                        element={
                            <RequireUserType types={['seller']}>
                                <SellerLayout />
                            </RequireUserType>
                        }
                    >
                        <Route index element={<SellerDashboard />} />
                        <Route path="products" element={<SellerProductsPage />} />
                        <Route path="orders" element={<SellerOrdersPage />} />
                        <Route path="shop" element={<SellerShopPage />} />
                        <Route path="money-withdraw-requests" element={<SellerPlaceholder title="Withdraw Requests" />} />
                        <Route path="conversations" element={<SellerPlaceholder title="Conversations" />} />
                    </Route>

                    <Route
                        path="/admin"
                        element={
                            <RequireUserType types={['admin', 'staff']}>
                                <AdminLayout />
                            </RequireUserType>
                        }
                    >
                        <Route index element={<AdminDashboard />} />
                        <Route path="profile" element={<AdminProfilePage />} />
                        <Route path="products" element={<AdminProductsPage />} />
                        <Route path="categories" element={<AdminCategoriesPage />} />
                        <Route path="brands" element={<AdminBrandsPage />} />
                        <Route path="orders" element={<AdminOrdersPage />} />
                        <Route path="orders/:id" element={<AdminOrderShowPage />} />
                        <Route path="customers" element={<AdminCustomersPage />} />
                        <Route path="sellers" element={<AdminSellersPage />} />
                        <Route path="marketing" element={<AdminMarketingPage />} />
                        <Route path="marketing/*" element={<AdminMarketingPage />} />
                        <Route path="reports" element={<AdminReportsPage />} />
                        <Route path="reports/*" element={<AdminReportsPage />} />
                        <Route path="staff" element={<AllStaffsPage />} />
                        <Route path="staff/roles" element={<StaffRolesPage />} />
                        <Route path="settings" element={<AdminSettingsPage />} />
                        <Route path="addons" element={<AdminAddonsPage />} />
                        <Route path="system/server" element={<ServerStatusPage />} />
                        <Route path="system/sitemap" element={<SitemapGeneratorPage />} />
                        <Route path="setup/languages/:id/translations" element={<LanguageTranslationsPage />} />
                        <Route path="setup/languages" element={<LanguagesPage />} />
                        <Route path="setup/currency" element={<CurrencyPage />} />
                        <Route path="setup/tax" element={<TaxPage />} />
                        <Route path="setup/pickup-points" element={<PickupPointsPage />} />
                        <Route path="setup/smtp" element={<SmtpSettingsPage />} />
                        <Route path="setup/order" element={<OrderConfigPage />} />
                        <Route path="setup/filesystem" element={<FilesystemPage />} />
                        <Route path="setup/social-login" element={<SocialLoginPage />} />
                        <Route path="setup/facebook/chat" element={<FacebookChatPage />} />
                        <Route path="setup/whatsapp" element={<WhatsappChatPage />} />
                        <Route path="setup/facebook/comment" element={<FacebookCommentPage />} />
                        <Route path="setup/google/analytics" element={<GoogleAnalyticsPage />} />
                        <Route path="setup/google/recaptcha" element={<GoogleRecaptchaPage />} />
                        <Route path="setup/google/map" element={<GoogleMapPage />} />
                        <Route path="setup/google/firebase" element={<GoogleFirebasePage />} />
                        <Route path="setup/shipping/method" element={<ShippingMethodPage />} />
                        <Route path="setup/shipping/configuration" element={<ShippingConfigPage />} />
                        <Route path="setup/shipping/countries" element={<ShippingCountriesPage />} />
                        <Route path="setup/shipping/states" element={<ShippingStatesPage />} />
                        <Route path="setup/shipping/cities" element={<ShippingCitiesPage />} />
                        <Route path="setup/shipping/areas" element={<ShippingAreasPage />} />
                        <Route path="setup/shipping/divisions" element={<Navigate to="/admin/setup/shipping/method" replace />} />
                        <Route path="setup/shipping/districts" element={<Navigate to="/admin/setup/shipping/method" replace />} />
                        <Route path="setup/shipping/zones" element={<ShippingZonesPage />} />
                        <Route path="setup/shipping/carriers" element={<ShippingCarriersPage />} />
                        <Route path="website/appearance" element={<WebsiteAppearancePage />} />
                        <Route path="website/pages" element={<WebsitePagesPage />} />
                        <Route path="website/homepage" element={<WebsiteHomepagePage />} />
                        <Route path="website/auth-layout" element={<WebsiteAuthLayoutPage />} />
                        <Route path="website/header" element={<WebsiteHeaderPage />} />
                        <Route path="website/footer" element={<WebsiteFooterPage />} />
                        {/* Every other sidenav item stays reachable */}
                        <Route path="*" element={<AdminPlaceholderPage />} />
                    </Route>

                    <Route element={<StorefrontLayout />}>
                        <Route index element={<HomePage />} />
                        <Route path="product/:slug" element={<ProductPage />} />
                        <Route path="search" element={<SearchPage />} />
                        <Route path="category/:slug" element={<CategoryPage />} />
                        <Route path="brand/:slug" element={<BrandPage />} />
                        <Route path="categories" element={<CategoriesPage />} />
                        <Route path="brands" element={<BrandsPage />} />
                        <Route path="flash-deals" element={<FlashDealsPage />} />
                        <Route path="flash-deal/:slug" element={<FlashDealsPage />} />
                        <Route path="cart" element={<CartPage />} />
                        <Route path="checkout" element={<CheckoutPage />} />
                        <Route path="order-confirmed" element={<OrderConfirmedPage />} />
                        <Route path="contact" element={<ContactPage />} />
                        <Route path="track-your-order" element={<TrackOrderPage />} />
                        <Route path="compare" element={<ComparePage />} />
                        <Route path="blog" element={<BlogPage />} />
                        <Route path="blog/:slug" element={<BlogPage />} />
                        <Route path="refund-request" element={<RefundsPage />} />
                        <Route
                            element={
                                <RequireAuth>
                                    <CustomerLayout />
                                </RequireAuth>
                            }
                        >
                            <Route path="dashboard" element={<CustomerDashboard />} />
                            <Route path="purchase_history" element={<OrdersPage />} />
                            <Route path="wishlists" element={<WishlistPage />} />
                            <Route path="wallet" element={<WalletPage />} />
                            <Route path="addresses" element={<AddressesPage />} />
                            <Route path="support_ticket" element={<SupportTicketsPage />} />
                            <Route path="profile" element={<ProfilePage />} />
                        </Route>
                        <Route path=":slug" element={<CmsPage />} />
                    </Route>

                    <Route path="*" element={<Navigate to="/" replace />} />
                </Routes>
            </SuspenseWrap>
        </BrowserRouter>
    );
}
