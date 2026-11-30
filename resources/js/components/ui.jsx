import React from 'react';
import { Link } from 'react-router-dom';

export function PageLoader({ label = 'Loading...' }) {
    return (
        <div className="py-5 text-center">
            <div className="spa-boot-spinner mx-auto mb-3" style={{ borderColor: 'rgba(0,158,247,0.15)', borderTopColor: '#009ef7' }} />
            <div className="fw-600 text-dark">{label}</div>
            <div className="fs-12 text-secondary mt-1">Please wait a moment</div>
        </div>
    );
}

export function Alert({ type = 'info', children }) {
    return <div className={`alert alert-${type}`}>{children}</div>;
}

export function EmptyState({ title = 'Nothing here yet', action }) {
    return (
        <div className="text-center py-5">
            <h5 className="mb-2">{title}</h5>
            {action}
        </div>
    );
}

export function ProductCard({ product, onAdd }) {
    if (!product) return null;
    return (
        <div className="spa-product-card my-2">
            <div className="position-relative">
                <Link to={`/product/${product.slug}`} className="d-block">
                    <img
                        className="img-fit lazyload mx-auto h-140px h-md-210px"
                        src={product.thumbnail || product.thumbnail_image || '/assets/img/placeholder.jpg'}
                        alt={product.name}
                    />
                </Link>
            </div>
            <div className="p-md-3 p-2 text-left">
                <h3 className="fw-600 fs-13 text-truncate-2 lh-1-4 mb-0">
                    <Link to={`/product/${product.slug}`} className="d-block text-reset">
                        {product.name}
                    </Link>
                </h3>
                <div className="fs-14 mt-2">
                    {product.has_discount ? (
                        <>
                            <del className="fw-600 opacity-50 mr-1">{product.stroked_price}</del>
                            <span className="fw-700">{product.main_price}</span>
                        </>
                    ) : (
                        <span className="fw-700">{product.main_price || product.unit_price}</span>
                    )}
                </div>
                {onAdd && (
                    <button type="button" className="btn btn-dark btn-sm btn-block mt-2" onClick={() => onAdd(product)}>
                        Add to Cart
                    </button>
                )}
            </div>
        </div>
    );
}

export function DataTable({ columns, rows, empty = 'No records found' }) {
    if (!rows?.length) return <EmptyState title={empty} />;
    return (
        <div className="table-responsive">
            <table className="table aiz-table mb-0">
                <thead>
                    <tr>
                        {columns.map((c) => (
                            <th key={c.key}>{c.label}</th>
                        ))}
                    </tr>
                </thead>
                <tbody>
                    {rows.map((row, idx) => (
                        <tr key={row.id || idx}>
                            {columns.map((c) => (
                                <td key={c.key}>{c.render ? c.render(row) : row[c.key]}</td>
                            ))}
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}

export function PanelCard({ title, actions, children }) {
    return (
        <div className="card">
            <div className="card-header d-flex justify-content-between align-items-center">
                <h5 className="mb-0 h6">{title}</h5>
                {actions}
            </div>
            <div className="card-body">{children}</div>
        </div>
    );
}
