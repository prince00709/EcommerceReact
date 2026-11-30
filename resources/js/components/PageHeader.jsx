import React from 'react';
import { Link } from 'react-router-dom';

export default function PageHeader({ kicker = 'System', title, description, crumbs = [], actions }) {
    return (
        <div className="page-hero mb-4">
            <div className="page-hero-main">
                {crumbs?.length > 0 && (
                    <nav className="page-breadcrumb mb-2" aria-label="Breadcrumb">
                        {crumbs.map((c, i) => (
                            <span key={`${c.label}-${i}`}>
                                {i > 0 && <span className="mx-1 opacity-50">/</span>}
                                {c.to ? (
                                    <Link to={c.to} className="page-breadcrumb-link">
                                        {c.label}
                                    </Link>
                                ) : (
                                    <span className="page-breadcrumb-current">{c.label}</span>
                                )}
                            </span>
                        ))}
                    </nav>
                )}
                <div className="page-kicker">{kicker}</div>
                <h1 className="page-title mb-1">{title}</h1>
                {description && <p className="page-desc mb-0">{description}</p>}
            </div>
            {actions && <div className="page-hero-actions">{actions}</div>}
        </div>
    );
}
