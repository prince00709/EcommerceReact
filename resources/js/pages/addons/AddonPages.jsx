import React from 'react';
import { Link } from 'react-router-dom';
import { PanelCard, Alert } from '../../components/ui';

function AddonShell({ title, children }) {
    return (
        <div className="container py-4">
            <PanelCard title={title}>{children}</PanelCard>
        </div>
    );
}

export function PreorderPage() {
    return (
        <AddonShell title="Preorder">
            <Alert type="info">Preorder catalog uses existing preorder controllers/services. React entry is live; deepen with `/api` wrappers as needed.</Alert>
            <Link to="/all-preorder-products" className="btn btn-primary btn-sm">
                Browse preorder products
            </Link>
        </AddonShell>
    );
}

export function AffiliatePage() {
    return (
        <AddonShell title="Affiliate">
            <Alert>Affiliate dashboard/apply flows are available for authenticated customers.</Alert>
            <Link to="/affiliate/dashboard" className="btn btn-primary btn-sm">
                Affiliate dashboard
            </Link>
        </AddonShell>
    );
}

export function WholesalePage() {
    return (
        <AddonShell title="Wholesale">
            <Alert>Wholesale product browsing is exposed through V2 wholesale endpoints where enabled.</Alert>
        </AddonShell>
    );
}

export function PosPage() {
    return (
        <AddonShell title="POS">
            <Alert>POS UI for admin/seller uses `/api/v2/seller` POS routes and existing POS controllers.</Alert>
        </AddonShell>
    );
}

export function ClubPointsPage() {
    return (
        <AddonShell title="Club Points">
            <Alert>Club points wallet/history uses `/api/v2/clubpoint` endpoints.</Alert>
        </AddonShell>
    );
}

export function RefundsPage() {
    return (
        <AddonShell title="Refund Requests">
            <Alert>Refund request flows use `/api/v2/refund-request` endpoints.</Alert>
        </AddonShell>
    );
}
