/**
 * Full admin sidenav — mirrors resources/views/backend/inc/admin_sidenav.blade.php
 * (POS, Digital, Preorder, Notes, Auction, Wholesale, Delivery Boy, Classified,
 *  Affiliate, Club Point, and Pickup Point Orders removed.)
 */
export const adminMenu = [
    { label: 'Dashboard', path: '/admin', icon: 'dashboard' },
    {
        label: 'Products',
        icon: 'products',
        children: [
            { label: 'Add New product', path: '/admin/products/create', icon: 'add' },
            { label: 'Group Products', path: '/admin/products/groups', icon: 'group' },
            { label: 'All Products', path: '/admin/products', icon: 'list' },
            { label: 'In House Products', path: '/admin/products/inhouse', icon: 'house' },
            { label: 'Seller Products', path: '/admin/products/seller/physical', icon: 'sellers' },
            { label: 'Bulk Import', path: '/admin/products/bulk-import', icon: 'import' },
            { label: 'Bulk Export', path: '/admin/products/bulk-export', icon: 'export' },
            { label: 'Meta Catalog Feed', path: '/admin/products/meta-catalog', icon: 'feed' },
            { label: 'Category', path: '/admin/categories', icon: 'category' },
            { label: 'Group Product Category', path: '/admin/categories/group', icon: 'group' },
            { label: 'Category Based Discount', path: '/admin/categories/discount', icon: 'discount' },
            {
                label: 'Brand',
                icon: 'brand',
                children: [
                    { label: 'All Brands', path: '/admin/brands', icon: 'list' },
                    { label: 'Brand Bulk Import', path: '/admin/brands/bulk-import', icon: 'import' },
                ],
            },
            { label: 'Attribute', path: '/admin/attributes', icon: 'attribute' },
            { label: 'Colors', path: '/admin/colors', icon: 'color' },
            {
                label: 'Size Guide',
                icon: 'size',
                children: [
                    { label: 'Size Chart', path: '/admin/size-charts', icon: 'ruler' },
                    { label: 'Measurement Points', path: '/admin/measurement-points', icon: 'ruler' },
                ],
            },
            { label: 'Warranty', path: '/admin/warranties', icon: 'warranty' },
            { label: 'Product Reviews', path: '/admin/reviews', icon: 'review' },
        ],
    },
    {
        label: 'Sales',
        icon: 'sales',
        children: [
            { label: 'All Orders', path: '/admin/orders', icon: 'orders' },
            { label: 'Inhouse orders', path: '/admin/orders/inhouse', icon: 'house' },
            { label: 'Seller Orders', path: '/admin/orders/seller', icon: 'sellers' },
            { label: 'Unpaid Orders', path: '/admin/orders/unpaid', icon: 'unpaid' },
        ],
    },
    {
        label: 'Refunds',
        icon: 'refunds',
        children: [
            { label: 'Refund Requests', path: '/admin/refunds', icon: 'refunds' },
            { label: 'Approved Refunds', path: '/admin/refunds/approved', icon: 'check' },
            { label: 'Rejected Refunds', path: '/admin/refunds/rejected', icon: 'close' },
            { label: 'Refund Configuration', path: '/admin/refunds/configuration', icon: 'config' },
            { label: 'Category Based Refund', path: '/admin/refunds/category', icon: 'category' },
        ],
    },
    {
        label: 'Customers',
        icon: 'customers',
        children: [{ label: 'Customer list', path: '/admin/customers', icon: 'list' }],
    },
    {
        label: 'Sellers',
        icon: 'sellers',
        children: [
            { label: 'All Seller', path: '/admin/sellers', icon: 'list' },
            { label: 'Applied Seller', path: '/admin/sellers/pending', icon: 'unpaid' },
            { label: 'Seller Rating & Followers', path: '/admin/sellers/ratings', icon: 'rating' },
            { label: 'Payouts', path: '/admin/sellers/payouts', icon: 'payout' },
            { label: 'Payout Requests', path: '/admin/sellers/payout-requests', icon: 'wallet' },
            { label: 'Seller Commission', path: '/admin/sellers/commission', icon: 'commission' },
            { label: 'Seller Based Commission', path: '/admin/sellers/commission/seller-based', icon: 'commission' },
            { label: 'Category Based Commission', path: '/admin/sellers/commission/category', icon: 'category' },
            { label: 'Seller Packages', path: '/admin/sellers/packages', icon: 'package' },
            { label: 'Seller Verification Form', path: '/admin/sellers/verification-form', icon: 'form' },
        ],
    },
    { label: 'Uploaded Files', path: '/admin/uploaded-files', icon: 'uploads' },
    {
        label: 'Reports',
        icon: 'reports',
        children: [
            { label: 'Earning Report', path: '/admin/reports/earning', icon: 'chart' },
            { label: 'In House Product Sale', path: '/admin/reports/inhouse-sale', icon: 'house' },
            { label: 'Seller Products Sale', path: '/admin/reports/seller-sale', icon: 'sellers' },
            { label: 'Products Stock', path: '/admin/reports/stock', icon: 'stock' },
            { label: 'Products wishlist', path: '/admin/reports/wishlist', icon: 'wishlist' },
            { label: 'User Searches', path: '/admin/reports/searches', icon: 'search' },
            { label: 'Commission History', path: '/admin/reports/commission', icon: 'commission' },
            { label: 'Wallet Recharge History', path: '/admin/reports/wallet', icon: 'wallet' },
        ],
    },
    {
        label: 'Blog System',
        icon: 'blog',
        children: [
            { label: 'All Posts', path: '/admin/blog', icon: 'post' },
            { label: 'Categories', path: '/admin/blog/categories', icon: 'category' },
        ],
    },
    {
        label: 'Marketing',
        icon: 'marketing',
        children: [
            { label: 'Flash deals', path: '/admin/marketing/flash-deals', icon: 'flash' },
            { label: 'Dynamic Pop-up', path: '/admin/marketing/popups', icon: 'popup' },
            { label: 'Custom Alert', path: '/admin/marketing/alerts', icon: 'alert' },
            {
                label: 'Email Templates',
                icon: 'email',
                children: [
                    { label: 'Admin Templates', path: '/admin/marketing/email-templates/admin', icon: 'template' },
                    { label: 'Seller Templates', path: '/admin/marketing/email-templates/seller', icon: 'template' },
                    { label: 'Customer Templates', path: '/admin/marketing/email-templates/customer', icon: 'template' },
                    { label: 'Common Templates', path: '/admin/marketing/email-templates/common', icon: 'template' },
                ],
            },
            { label: 'Newsletters', path: '/admin/marketing/newsletters', icon: 'newsletter' },
            {
                label: 'Notification',
                icon: 'bell',
                children: [
                    { label: 'Settings', path: '/admin/marketing/notifications/settings', icon: 'config' },
                    { label: 'Notification Types', path: '/admin/marketing/notifications/types', icon: 'list' },
                    { label: 'Custom Notification', path: '/admin/marketing/notifications/custom', icon: 'bell' },
                    { label: 'Custom Notification History', path: '/admin/marketing/notifications/history', icon: 'list' },
                ],
            },
            { label: 'Bulk SMS', path: '/admin/marketing/bulk-sms', icon: 'sms' },
            { label: 'Subscribers', path: '/admin/marketing/subscribers', icon: 'subscribers' },
            { label: 'Coupon', path: '/admin/marketing/coupons', icon: 'coupon' },
        ],
    },
    {
        label: 'Support',
        icon: 'support',
        children: [
            { label: 'Ticket', path: '/admin/support/tickets', icon: 'ticket' },
            { label: 'Product Conversations', path: '/admin/support/conversations', icon: 'chat' },
            { label: 'Product Queries', path: '/admin/support/queries', icon: 'query' },
            { label: 'Contacts', path: '/admin/support/contacts', icon: 'contact' },
        ],
    },
    {
        label: 'OTP System',
        icon: 'otp',
        children: [
            { label: 'OTP Login Configuration', path: '/admin/otp/login', icon: 'phone' },
            { label: 'OTP Configurations', path: '/admin/otp/config', icon: 'config' },
            { label: 'SMS Templates', path: '/admin/otp/sms-templates', icon: 'template' },
        ],
    },
    {
        label: 'Payment Gateways',
        icon: 'payments',
        children: [
            { label: 'Payment Methods', path: '/admin/payments/methods', icon: 'creditCard' },
            { label: 'Cybersource Payment Gateway', path: '/admin/payments/cybersource', icon: 'creditCard' },
            { label: 'Asian Payment Gateway', path: '/admin/payments/asian', icon: 'globe' },
            { label: 'African Payment Gateway', path: '/admin/payments/african', icon: 'globe' },
            {
                label: 'Offline Payment System',
                icon: 'offline',
                children: [
                    { label: 'Manual Payment Methods', path: '/admin/payments/offline/methods', icon: 'list' },
                    { label: 'Offline Payment Orders', path: '/admin/payments/offline/orders', icon: 'orders' },
                    { label: 'Offline Wallet Recharge', path: '/admin/payments/offline/wallet', icon: 'wallet' },
                    { label: 'Offline Seller Package Payments', path: '/admin/payments/offline/seller-packages', icon: 'package' },
                ],
            },
        ],
    },
    {
        label: 'Website Setup',
        icon: 'website',
        children: [
            { label: 'Homepage Settings', path: '/admin/website/homepage', icon: 'home' },
            { label: 'Authentication Layout & Settings', path: '/admin/website/auth-layout', icon: 'layout' },
            {
                label: 'Element',
                icon: 'element',
                children: [{ label: 'All Elements', path: '/admin/website/elements', icon: 'list' }],
            },
            { label: 'Header Settings', path: '/admin/website/header', icon: 'header' },
            { label: 'Footer', path: '/admin/website/footer', icon: 'footer' },
            { label: 'Pages', path: '/admin/website/pages', icon: 'page' },
            { label: 'Appearance', path: '/admin/website/appearance', icon: 'appearance' },
        ],
    },
    {
        label: 'Setup & Configurations',
        icon: 'settings',
        children: [
            { label: 'Languages', path: '/admin/setup/languages', icon: 'language' },
            { label: 'Currency', path: '/admin/setup/currency', icon: 'currency' },
            { label: 'Vat & TAX', path: '/admin/setup/tax', icon: 'tax' },
            { label: 'SMTP Settings', path: '/admin/setup/smtp', icon: 'mail' },
            { label: 'Order Configuration', path: '/admin/setup/order', icon: 'order' },
            { label: 'File System & Cache', path: '/admin/setup/filesystem', icon: 'folder' },
            { label: 'Social Media Logins', path: '/admin/setup/social-login', icon: 'social' },
            {
                label: 'Facebook',
                icon: 'facebook',
                children: [
                    { label: 'Facebook Chat', path: '/admin/setup/facebook/chat', icon: 'chat' },
                    { label: 'WhatsApp Chat', path: '/admin/setup/whatsapp', icon: 'whatsapp' },
                    { label: 'Facebook Comment', path: '/admin/setup/facebook/comment', icon: 'post' },
                ],
            },
            {
                label: 'Google',
                icon: 'google',
                children: [
                    { label: 'Analytics Tools', path: '/admin/setup/google/analytics', icon: 'analytics' },
                    { label: 'Google reCAPTCHA', path: '/admin/setup/google/recaptcha', icon: 'recaptcha' },
                    { label: 'Google Map', path: '/admin/setup/google/map', icon: 'map' },
                    { label: 'Google Firebase', path: '/admin/setup/google/firebase', icon: 'firebase' },
                ],
            },
            { label: 'Select Shipping Method', path: '/admin/setup/shipping/method', icon: 'shipping' },
            { label: 'Shipping Configuration', path: '/admin/setup/shipping/configuration', icon: 'config' },
            { label: 'Shipping Countries', path: '/admin/setup/shipping/countries', icon: 'globe' },
            { label: 'Shipping States', path: '/admin/setup/shipping/states', icon: 'map' },
            { label: 'Shipping Cities', path: '/admin/setup/shipping/cities', icon: 'city' },
            { label: 'Shipping Areas', path: '/admin/setup/shipping/areas', icon: 'zone' },
            { label: 'Shipping Divisions', path: '/admin/setup/shipping/divisions', icon: 'map' },
            { label: 'Shipping District', path: '/admin/setup/shipping/districts', icon: 'zone' },
            { label: 'Shipping Zones', path: '/admin/setup/shipping/zones', icon: 'zone' },
            { label: 'Shipping Carrier', path: '/admin/setup/shipping/carriers', icon: 'truck' },
        ],
    },
    {
        label: 'Staffs',
        icon: 'staff',
        children: [
            { label: 'All staffs', path: '/admin/staff', icon: 'users' },
            { label: 'Staff permissions', path: '/admin/staff/roles', icon: 'shield' },
        ],
    },
    {
        label: 'System',
        icon: 'system',
        children: [
            { label: 'Server status', path: '/admin/system/server', icon: 'server' },
            { label: 'Sitemap Generator', path: '/admin/system/sitemap', icon: 'sitemap' },
        ],
    },
];

export default adminMenu;
