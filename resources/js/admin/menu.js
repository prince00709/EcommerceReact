/**
 * Full admin sidenav — mirrors resources/views/backend/inc/admin_sidenav.blade.php
 * Every menu / submenu from the Laravel admin is listed here.
 */
export const adminMenu = [
    { label: 'Dashboard', path: '/admin', icon: 'dashboard' },
    {
        label: 'POS System',
        icon: 'pos',
        children: [
            { label: 'POS Manager', path: '/admin/pos' },
            { label: 'POS Configuration', path: '/admin/pos/configuration' },
        ],
    },
    {
        label: 'Products',
        icon: 'products',
        children: [
            { label: 'Add New product', path: '/admin/products/create' },
            { label: 'Group Products', path: '/admin/products/groups' },
            { label: 'All Products', path: '/admin/products' },
            { label: 'In House Products', path: '/admin/products/inhouse' },
            { label: 'Digital Products', path: '/admin/products/digital' },
            {
                label: 'Seller Product',
                children: [
                    { label: 'Physical Products', path: '/admin/products/seller/physical' },
                    { label: 'Digital Products', path: '/admin/products/seller/digital' },
                ],
            },
            { label: 'Bulk Import', path: '/admin/products/bulk-import' },
            { label: 'Bulk Export', path: '/admin/products/bulk-export' },
            { label: 'Meta Catalog Feed', path: '/admin/products/meta-catalog' },
            { label: 'Category', path: '/admin/categories' },
            { label: 'Group Product Category', path: '/admin/categories/group' },
            { label: 'Category Based Discount', path: '/admin/categories/discount' },
            {
                label: 'Brand',
                children: [
                    { label: 'All Brands', path: '/admin/brands' },
                    { label: 'Brand Bulk Import', path: '/admin/brands/bulk-import' },
                ],
            },
            { label: 'Attribute', path: '/admin/attributes' },
            { label: 'Colors', path: '/admin/colors' },
            {
                label: 'Size Guide',
                children: [
                    { label: 'Size Chart', path: '/admin/size-charts' },
                    { label: 'Measurement Points', path: '/admin/measurement-points' },
                ],
            },
            { label: 'Warranty', path: '/admin/warranties' },
            { label: 'Product Reviews', path: '/admin/reviews' },
        ],
    },
    {
        label: 'Preorder',
        icon: 'preorder',
        children: [
            { label: 'Dashboard', path: '/admin/preorder' },
            { label: 'Add New Preorder products', path: '/admin/preorder/products/create' },
            { label: 'Preorder Products', path: '/admin/preorder/products' },
            {
                label: 'Orders (Preorder)',
                children: [
                    { label: 'All Orders', path: '/admin/preorder/orders' },
                    { label: 'Inhouse Orders', path: '/admin/preorder/orders/inhouse' },
                    { label: 'Seller Orders', path: '/admin/preorder/orders/seller' },
                    { label: 'Delayed Prepayment', path: '/admin/preorder/orders/delayed-prepayment' },
                    { label: 'Delayed Final Orders', path: '/admin/preorder/orders/delayed-final' },
                ],
            },
            { label: 'Preorder Commission History', path: '/admin/preorder/commission' },
            { label: 'Preorder Settings', path: '/admin/preorder/settings' },
            { label: 'Preorder Product Conversation', path: '/admin/preorder/conversations' },
            { label: 'Preorder Product Queries', path: '/admin/preorder/queries' },
            { label: 'Preorder Product Reviews', path: '/admin/preorder/reviews' },
            { label: 'FAQs', path: '/admin/preorder/faqs' },
            { label: 'Preorder Notification Types', path: '/admin/preorder/notification-types' },
        ],
    },
    {
        label: 'Notes',
        icon: 'notes',
        children: [
            { label: 'Add New Note', path: '/admin/notes/create' },
            { label: 'Note List', path: '/admin/notes' },
        ],
    },
    {
        label: 'Auction Products',
        icon: 'auction',
        children: [
            { label: 'Add New auction product', path: '/admin/auction/create' },
            { label: 'All Auction Products', path: '/admin/auction' },
            { label: 'Inhouse Auction Products', path: '/admin/auction/inhouse' },
            { label: 'Seller Auction Products', path: '/admin/auction/seller' },
            { label: 'Auction Products Orders', path: '/admin/auction/orders' },
        ],
    },
    {
        label: 'Wholesale Products',
        icon: 'wholesale',
        children: [
            { label: 'Add New Wholesale Product', path: '/admin/wholesale/create' },
            { label: 'All Wholesale Products', path: '/admin/wholesale' },
            { label: 'In House Wholesale Products', path: '/admin/wholesale/inhouse' },
            { label: 'Seller Wholesale Products', path: '/admin/wholesale/seller' },
        ],
    },
    {
        label: 'Sales',
        icon: 'sales',
        children: [
            { label: 'All Orders', path: '/admin/orders' },
            { label: 'Inhouse orders', path: '/admin/orders/inhouse' },
            { label: 'Seller Orders', path: '/admin/orders/seller' },
            { label: 'Pick-up Point Orders', path: '/admin/orders/pickup' },
            { label: 'Unpaid Orders', path: '/admin/orders/unpaid' },
        ],
    },
    {
        label: 'Delivery Boy',
        icon: 'delivery',
        children: [
            { label: 'All Delivery Boy', path: '/admin/delivery-boys' },
            { label: 'Add Delivery Boy', path: '/admin/delivery-boys/create' },
            { label: 'Payment Histories', path: '/admin/delivery-boys/payments' },
            { label: 'Collected Histories', path: '/admin/delivery-boys/collections' },
            { label: 'Cancel Request', path: '/admin/delivery-boys/cancel-requests' },
            { label: 'Configuration', path: '/admin/delivery-boys/configuration' },
        ],
    },
    {
        label: 'Refunds',
        icon: 'refunds',
        children: [
            { label: 'Refund Requests', path: '/admin/refunds' },
            { label: 'Approved Refunds', path: '/admin/refunds/approved' },
            { label: 'Rejected Refunds', path: '/admin/refunds/rejected' },
            { label: 'Refund Configuration', path: '/admin/refunds/configuration' },
            { label: 'Category Based Refund', path: '/admin/refunds/category' },
        ],
    },
    {
        label: 'Customers',
        icon: 'customers',
        children: [
            { label: 'Customer list', path: '/admin/customers' },
            { label: 'Classified Products', path: '/admin/customers/classified-products' },
            { label: 'Classified Packages', path: '/admin/customers/packages' },
        ],
    },
    {
        label: 'Sellers',
        icon: 'sellers',
        children: [
            { label: 'All Seller', path: '/admin/sellers' },
            { label: 'Applied Seller', path: '/admin/sellers/pending' },
            { label: 'Seller Rating & Followers', path: '/admin/sellers/ratings' },
            { label: 'Payouts', path: '/admin/sellers/payouts' },
            { label: 'Payout Requests', path: '/admin/sellers/payout-requests' },
            { label: 'Seller Commission', path: '/admin/sellers/commission' },
            { label: 'Seller Based Commission', path: '/admin/sellers/commission/seller-based' },
            { label: 'Category Based Commission', path: '/admin/sellers/commission/category' },
            { label: 'Seller Packages', path: '/admin/sellers/packages' },
            { label: 'Seller Verification Form', path: '/admin/sellers/verification-form' },
        ],
    },
    { label: 'Uploaded Files', path: '/admin/uploaded-files', icon: 'uploads' },
    {
        label: 'Reports',
        icon: 'reports',
        children: [
            { label: 'Earning Report', path: '/admin/reports/earning' },
            { label: 'In House Product Sale', path: '/admin/reports/inhouse-sale' },
            { label: 'Seller Products Sale', path: '/admin/reports/seller-sale' },
            { label: 'Products Stock', path: '/admin/reports/stock' },
            { label: 'Products wishlist', path: '/admin/reports/wishlist' },
            { label: 'User Searches', path: '/admin/reports/searches' },
            { label: 'Commission History', path: '/admin/reports/commission' },
            { label: 'Wallet Recharge History', path: '/admin/reports/wallet' },
        ],
    },
    {
        label: 'Blog System',
        icon: 'blog',
        children: [
            { label: 'All Posts', path: '/admin/blog' },
            { label: 'Categories', path: '/admin/blog/categories' },
        ],
    },
    {
        label: 'Marketing',
        icon: 'marketing',
        children: [
            { label: 'Flash deals', path: '/admin/marketing/flash-deals' },
            { label: 'Dynamic Pop-up', path: '/admin/marketing/popups' },
            { label: 'Custom Alert', path: '/admin/marketing/alerts' },
            {
                label: 'Email Templates',
                children: [
                    { label: 'Admin Templates', path: '/admin/marketing/email-templates/admin' },
                    { label: 'Seller Templates', path: '/admin/marketing/email-templates/seller' },
                    { label: 'Customer Templates', path: '/admin/marketing/email-templates/customer' },
                    { label: 'Common Templates', path: '/admin/marketing/email-templates/common' },
                ],
            },
            { label: 'Newsletters', path: '/admin/marketing/newsletters' },
            {
                label: 'Notification',
                children: [
                    { label: 'Settings', path: '/admin/marketing/notifications/settings' },
                    { label: 'Notification Types', path: '/admin/marketing/notifications/types' },
                    { label: 'Custom Notification', path: '/admin/marketing/notifications/custom' },
                    { label: 'Custom Notification History', path: '/admin/marketing/notifications/history' },
                ],
            },
            { label: 'Bulk SMS', path: '/admin/marketing/bulk-sms' },
            { label: 'Subscribers', path: '/admin/marketing/subscribers' },
            { label: 'Coupon', path: '/admin/marketing/coupons' },
        ],
    },
    {
        label: 'Support',
        icon: 'support',
        children: [
            { label: 'Ticket', path: '/admin/support/tickets' },
            { label: 'Product Conversations', path: '/admin/support/conversations' },
            { label: 'Product Queries', path: '/admin/support/queries' },
            { label: 'Contacts', path: '/admin/support/contacts' },
        ],
    },
    {
        label: 'Affiliate System',
        icon: 'affiliate',
        children: [
            { label: 'Affiliate Registration Form', path: '/admin/affiliate/form' },
            { label: 'Affiliate Configurations', path: '/admin/affiliate/config' },
            { label: 'Affiliate Users', path: '/admin/affiliate/users' },
            { label: 'Referral Users', path: '/admin/affiliate/referrals' },
            { label: 'Affiliate Withdraw Requests', path: '/admin/affiliate/withdrawals' },
            { label: 'Affiliate Logs', path: '/admin/affiliate/logs' },
        ],
    },
    {
        label: 'Club Point System',
        icon: 'club',
        children: [
            { label: 'Club Point Configurations', path: '/admin/club-points/config' },
            { label: 'Set Product Point', path: '/admin/club-points/products' },
            { label: 'User Points', path: '/admin/club-points/users' },
        ],
    },
    {
        label: 'OTP System',
        icon: 'otp',
        children: [
            { label: 'OTP Login Configuration', path: '/admin/otp/login' },
            { label: 'OTP Configurations', path: '/admin/otp/config' },
            { label: 'SMS Templates', path: '/admin/otp/sms-templates' },
        ],
    },
    {
        label: 'Payment Gateways',
        icon: 'payments',
        children: [
            { label: 'Payment Methods', path: '/admin/payments/methods' },
            { label: 'Cybersource Payment Gateway', path: '/admin/payments/cybersource' },
            { label: 'Asian Payment Gateway', path: '/admin/payments/asian' },
            { label: 'African Payment Gateway', path: '/admin/payments/african' },
            {
                label: 'Offline Payment System',
                children: [
                    { label: 'Manual Payment Methods', path: '/admin/payments/offline/methods' },
                    { label: 'Offline Payment Orders', path: '/admin/payments/offline/orders' },
                    { label: 'Offline Wallet Recharge', path: '/admin/payments/offline/wallet' },
                    { label: 'Offline Customer Package Payments', path: '/admin/payments/offline/customer-packages' },
                    { label: 'Offline Seller Package Payments', path: '/admin/payments/offline/seller-packages' },
                ],
            },
        ],
    },
    {
        label: 'Website Setup',
        icon: 'website',
        children: [
            { label: 'Homepage Settings', path: '/admin/website/homepage' },
            { label: 'Authentication Layout & Settings', path: '/admin/website/auth-layout' },
            {
                label: 'Element',
                children: [{ label: 'All Elements', path: '/admin/website/elements' }],
            },
            { label: 'Header Settings', path: '/admin/website/header' },
            { label: 'Footer', path: '/admin/website/footer' },
            { label: 'Pages', path: '/admin/website/pages' },
            { label: 'Appearance', path: '/admin/website/appearance' },
        ],
    },
    {
        label: 'Setup & Configurations',
        icon: 'settings',
        children: [
            { label: 'Languages', path: '/admin/setup/languages' },
            { label: 'Currency', path: '/admin/setup/currency' },
            { label: 'Vat & TAX', path: '/admin/setup/tax' },
            { label: 'Pickup point', path: '/admin/setup/pickup-points' },
            { label: 'SMTP Settings', path: '/admin/setup/smtp' },
            { label: 'Order Configuration', path: '/admin/setup/order' },
            { label: 'File System & Cache Configuration', path: '/admin/setup/filesystem' },
            { label: 'Social media Logins', path: '/admin/setup/social-login' },
            {
                label: 'Facebook',
                children: [
                    { label: 'Facebook Chat', path: '/admin/setup/facebook/chat' },
                    { label: 'WhatsApp Chat', path: '/admin/setup/whatsapp' },
                    { label: 'Facebook Comment', path: '/admin/setup/facebook/comment' },
                ],
            },
            {
                label: 'Google',
                children: [
                    { label: 'Analytics Tools', path: '/admin/setup/google/analytics' },
                    { label: 'Google reCAPTCHA', path: '/admin/setup/google/recaptcha' },
                    { label: 'Google Map', path: '/admin/setup/google/map' },
                    { label: 'Google Firebase', path: '/admin/setup/google/firebase' },
                ],
            },
            { label: 'Select Shipping Method', path: '/admin/setup/shipping/method' },
            { label: 'Shipping Configuration', path: '/admin/setup/shipping/configuration' },
            { label: 'Shipping Countries', path: '/admin/setup/shipping/countries' },
            { label: 'Shipping States', path: '/admin/setup/shipping/states' },
            { label: 'Shipping Cities', path: '/admin/setup/shipping/cities' },
            { label: 'Shipping Areas', path: '/admin/setup/shipping/areas' },
            { label: 'Shipping Divisions', path: '/admin/setup/shipping/divisions' },
            { label: 'Shipping District', path: '/admin/setup/shipping/districts' },
            { label: 'Shipping Zones', path: '/admin/setup/shipping/zones' },
            { label: 'Shipping Carrier', path: '/admin/setup/shipping/carriers' },
        ],
    },
    {
        label: 'Staffs',
        icon: 'staff',
        children: [
            { label: 'All staffs', path: '/admin/staff' },
            { label: 'Staff permissions', path: '/admin/staff/roles' },
        ],
    },
    {
        label: 'System',
        icon: 'system',
        children: [
            { label: 'Server status', path: '/admin/system/server' },
            { label: 'Sitemap Generator', path: '/admin/system/sitemap' },
        ],
    },
];

export default adminMenu;
