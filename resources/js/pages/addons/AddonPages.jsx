import React from 'react';
import { PanelCard, Alert } from '../../components/ui';

function AddonShell({ title, children }) {
    return (
        <div className="container py-4">
            <PanelCard title={title}>{children}</PanelCard>
        </div>
    );
}

export function RefundsPage() {
    return (
        <AddonShell title="Refund Requests">
            <Alert>Refund request flows use `/api/v2/refund-request` endpoints.</Alert>
        </AddonShell>
    );
}
