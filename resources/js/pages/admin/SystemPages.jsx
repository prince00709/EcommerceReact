import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { adminApi } from '../../api/client';
import PageHeader from '../../components/PageHeader';
import { PageLoader } from '../../components/ui';
import { appBasePath } from '../../bootstrap';
import { useConfirm } from '../../ui/ConfirmContext';
import { notify } from '../../ui/notify';

function StatusPill({ ok }) {
    return ok ? <span className="sys-pill sys-pill-ok">Healthy</span> : <span className="sys-pill sys-pill-bad">Attention</span>;
}

function StatusIcon({ ok }) {
    return ok ? <span className="sys-check ok" title="OK">✓</span> : <span className="sys-check bad" title="Issue">✕</span>;
}

function SummaryCard({ title, ok, hint }) {
    return (
        <div className={`sys-summary-card ${ok ? 'is-ok' : 'is-bad'}`}>
            <div className="d-flex justify-content-between align-items-start mb-2">
                <div className="sys-summary-title">{title}</div>
                <StatusPill ok={ok} />
            </div>
            <div className="sys-summary-hint">{hint}</div>
        </div>
    );
}

function Panel({ title, action, children, className = '' }) {
    return (
        <div className={`sys-panel ${className}`}>
            <div className="sys-panel-head d-flex justify-content-between align-items-center">
                <h3 className="mb-0">{title}</h3>
                {action}
            </div>
            {children}
        </div>
    );
}

export function ServerStatusPage() {
    const [data, setData] = useState(null);
    const [loading, setLoading] = useState(true);
    const [refreshing, setRefreshing] = useState(false);

    const load = useCallback(async (silent = false) => {
        if (silent) setRefreshing(true);
        else setLoading(true);
        try {
            const { data: res } = await adminApi.serverStatus();
            setData(res.data);
            if (silent) notify.success('Server scan refreshed successfully.');
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
            setRefreshing(false);
        }
    }, []);

    useEffect(() => {
        load(false);
    }, [load]);

    if (loading) return <PageLoader label="Scanning server health…" />;
    if (!data) {
        return (
            <div className="sys-empty">
                <h3>Unable to load server status</h3>
                <p>The health scan could not be completed.</p>
                <button type="button" className="btn btn-primary" onClick={() => load(false)}>
                    Try again
                </button>
            </div>
        );
    }

    const s = data.summary || {};

    return (
        <div className="sys-page">
            <PageHeader
                kicker="System"
                title="Server Status"
                description="Live environment checks for PHP, database, extensions and filesystem permissions."
                crumbs={[
                    { label: 'Admin', to: '/admin' },
                    { label: 'System' },
                    { label: 'Server status' },
                ]}
                actions={
                    <button type="button" className="btn btn-primary rounded-2 px-4" disabled={refreshing} onClick={() => load(true)}>
                        {refreshing ? 'Scanning…' : 'Refresh scan'}
                    </button>
                }
            />

            <div className="row gutters-16 mb-4">
                {[
                    ['Overall', !!s.overall_ok, s.overall_ok ? 'All critical checks passed' : 'One or more checks need attention'],
                    ['Runtime', !!s.php_ok && !!s.mysql_ok, 'PHP & database versions'],
                    ['PHP.ini', !!s.ini_ok, 'Upload & execution limits'],
                    ['Extensions', !!s.extensions_ok, 'Required PHP modules'],
                    ['Permissions', !!s.permissions_ok, 'Writable folders & files'],
                ].map(([title, ok, hint]) => (
                    <div className="col-md-4 col-xl mb-3" key={title}>
                        <SummaryCard title={title} ok={ok} hint={hint} />
                    </div>
                ))}
            </div>

            <div className="row gutters-16">
                <div className="col-xl-7 mb-3">
                    <Panel title="Server information" className="staff-panel">
                        <div className="table-responsive">
                            <table className="table aiz-table mb-0 staff-table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Current</th>
                                        <th>Required</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {(data.server || []).map((row) => (
                                        <tr key={row.name}>
                                            <td className="fw-700">{row.name}</td>
                                            <td>{row.current}</td>
                                            <td className="text-muted">{row.required}</td>
                                            <td>
                                                <StatusIcon ok={row.ok} />
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </Panel>

                    <Panel title="php.ini config" className="mt-3 staff-panel">
                        <div className="table-responsive">
                            <table className="table aiz-table mb-0 staff-table">
                                <thead>
                                    <tr>
                                        <th>Config</th>
                                        <th>Current</th>
                                        <th>Recommended</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {(data.ini || []).map((row) => (
                                        <tr key={row.name}>
                                            <td className="fw-700">{row.name}</td>
                                            <td>{row.current}</td>
                                            <td className="text-muted">{row.required}</td>
                                            <td>
                                                <StatusIcon ok={row.ok} />
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </Panel>
                </div>

                <div className="col-xl-5 mb-3">
                    <Panel title="Environment" className="mb-3 staff-panel">
                        <div className="sys-meta-grid">
                            <div>
                                <span>App env</span>
                                <strong>{data.meta?.app_env}</strong>
                            </div>
                            <div>
                                <span>Debug</span>
                                <strong>{data.meta?.app_debug ? 'On' : 'Off'}</strong>
                            </div>
                            <div>
                                <span>Timezone</span>
                                <strong>{data.meta?.timezone}</strong>
                            </div>
                            <div>
                                <span>Laravel</span>
                                <strong>{data.meta?.laravel}</strong>
                            </div>
                            <div className="full">
                                <span>Server</span>
                                <strong>{data.meta?.server_software}</strong>
                            </div>
                        </div>
                    </Panel>

                    <Panel title="Extensions" className="mb-3 staff-panel">
                        <div className="sys-ext-list">
                            {(data.extensions || []).map((row) => (
                                <div key={row.name} className={`sys-ext ${row.ok ? 'ok' : 'bad'}`}>
                                    <span>{row.name}</span>
                                    <StatusIcon ok={row.ok} />
                                </div>
                            ))}
                        </div>
                    </Panel>

                    <Panel title="Filesystem permissions" className="staff-panel">
                        <div className="table-responsive">
                            <table className="table aiz-table mb-0 staff-table">
                                <thead>
                                    <tr>
                                        <th>Path</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {(data.permissions || []).map((row) => (
                                        <tr key={row.path}>
                                            <td className="fw-700">{row.path}</td>
                                            <td>
                                                <StatusIcon ok={row.ok} />
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </Panel>
                </div>
            </div>
        </div>
    );
}

export function SitemapGeneratorPage() {
    const { confirm } = useConfirm();
    const [files, setFiles] = useState([]);
    const [version, setVersion] = useState('');
    const [loading, setLoading] = useState(true);
    const [busy, setBusy] = useState(false);
    const [q, setQ] = useState('');

    const token = useMemo(() => localStorage.getItem('spa_access_token') || '', []);

    const load = useCallback(async (silent = false) => {
        if (!silent) setLoading(true);
        try {
            const { data: res } = await adminApi.sitemapList();
            setFiles(res.data?.files || []);
            setVersion(res.data?.current_version || '');
            if (silent) notify.success('Sitemap list refreshed.');
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load(false);
    }, [load]);

    const filtered = useMemo(() => {
        const term = q.trim().toLowerCase();
        if (!term) return files;
        return files.filter((f) => f.file_name?.toLowerCase().includes(term) || f.url?.toLowerCase().includes(term));
    }, [files, q]);

    const downloadFile = async (file_name) => {
        const base = appBasePath || '';
        const url = `${base}/api/admin/system/sitemap/download?file_name=${encodeURIComponent(file_name)}`;
        try {
            const res = await fetch(url, {
                headers: {
                    Accept: 'application/xml,application/octet-stream,*/*',
                    ...(token ? { Authorization: `Bearer ${token}` } : {}),
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'include',
            });
            if (!res.ok) throw new Error('Download failed');
            const blob = await res.blob();
            const href = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = href;
            a.download = file_name.split('/').pop() || 'sitemap.xml';
            document.body.appendChild(a);
            a.click();
            a.remove();
            URL.revokeObjectURL(href);
            notify.success('Sitemap download started.');
        } catch (e) {
            notify.error(e.message || 'Download failed');
        }
    };

    const generate = async () => {
        setBusy(true);
        try {
            const { data } = await adminApi.sitemapGenerate();
            setFiles(data.data?.files || []);
            notify.success(data.message || 'Sitemap generated successfully.');
            if (data.data?.file?.file_name) {
                await downloadFile(data.data.file.file_name);
            }
        } catch (e) {
            notify.error(e);
        } finally {
            setBusy(false);
        }
    };

    const removeFile = async (file_name) => {
        const ok = await confirm({
            title: 'Delete sitemap file?',
            message: `This will permanently delete “${file_name}”. This action cannot be undone.`,
            confirmText: 'Delete file',
            cancelText: 'Cancel',
            tone: 'danger',
        });
        if (!ok) return;

        setBusy(true);
        try {
            const { data } = await adminApi.sitemapDelete(file_name);
            setFiles(data.data?.files || []);
            notify.success(data.message || 'File deleted successfully.');
        } catch (e) {
            notify.error(e);
        } finally {
            setBusy(false);
        }
    };

    if (loading) return <PageLoader label="Loading sitemap history…" />;

    return (
        <div className="sys-page">
            <PageHeader
                kicker="System"
                title="Sitemap Generator"
                description="Generate, download and manage XML sitemaps for search engines."
                crumbs={[
                    { label: 'Admin', to: '/admin' },
                    { label: 'System' },
                    { label: 'Sitemap Generator' },
                ]}
                actions={
                    <button type="button" className="btn btn-primary btn-lg rounded-2 px-4" disabled={busy} onClick={generate}>
                        {busy ? 'Working…' : 'Generate & Download'}
                    </button>
                }
            />

            <div className="row gutters-16 mb-4">
                <div className="col-md-4 mb-3">
                    <div className="staff-stat">
                        <div className="staff-stat-label">Sitemap files</div>
                        <div className="staff-stat-value">{files.length}</div>
                    </div>
                </div>
                <div className="col-md-8 mb-3">
                    <div className="staff-stat">
                        <div className="staff-stat-label">Current version</div>
                        <div className="staff-stat-value" style={{ fontSize: '1.15rem' }}>
                            {version || 'Not generated yet'}
                        </div>
                        <div className="text-muted fs-12 mt-1">
                            After generate, submit the URL in Google Search Console.{' '}
                            <Link to="/admin/system/server" className="fw-700">
                                Check server health →
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <Panel
                title="Sitemap history"
                className="staff-panel"
                action={
                    <div className="staff-toolbar">
                        <input
                            className="form-control form-control-sm"
                            style={{ width: 220, minHeight: 40, borderRadius: 10 }}
                            placeholder="Search files…"
                            value={q}
                            onChange={(e) => setQ(e.target.value)}
                        />
                        <button type="button" className="btn btn-sm btn-light" onClick={() => load(true)} disabled={busy}>
                            Refresh
                        </button>
                    </div>
                }
            >
                <div className="table-responsive">
                    <table className="table aiz-table mb-0 staff-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>File</th>
                                <th>Size</th>
                                <th>Modified</th>
                                <th>Type</th>
                                <th>URL</th>
                                <th className="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {filtered.length === 0 && (
                                <tr>
                                    <td colSpan={7}>
                                        <div className="staff-empty">
                                            <div className="staff-empty-title">No sitemap files yet</div>
                                            <div className="staff-empty-text">Generate your first XML sitemap for search engines.</div>
                                            <button type="button" className="btn btn-primary btn-sm" disabled={busy} onClick={generate}>
                                                Generate now
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            )}
                            {filtered.map((f, i) => (
                                <tr key={f.file_name}>
                                    <td className="text-muted fs-13">{i + 1}</td>
                                    <td className="fw-700">{f.file_name}</td>
                                    <td>
                                        <span className="sys-badge">{f.file_size}</span>
                                    </td>
                                    <td className="fs-13">{f.last_modified}</td>
                                    <td>
                                        <span className="sys-badge soft">{f.mime_type}</span>
                                    </td>
                                    <td>
                                        <a href={f.url} target="_blank" rel="noreferrer" className="fs-12 fw-700">
                                            Open URL
                                        </a>
                                    </td>
                                    <td className="text-right text-nowrap">
                                        <button type="button" className="btn btn-soft-primary btn-sm mr-1" disabled={busy} onClick={() => downloadFile(f.file_name)}>
                                            Download
                                        </button>
                                        <button type="button" className="btn btn-soft-danger btn-sm" disabled={busy} onClick={() => removeFile(f.file_name)}>
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </Panel>
        </div>
    );
}
