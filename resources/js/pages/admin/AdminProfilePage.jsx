import React, { useEffect, useMemo, useState } from 'react';
import { spa } from '../../api/client';
import PageHeader from '../../components/PageHeader';
import { PageLoader } from '../../components/ui';
import { useAuth } from '../../context/AuthContext';
import { useApp } from '../../context/AppContext';
import { notify } from '../../ui/notify';

export default function AdminProfilePage() {
    const { user, setUserData, refresh } = useAuth();
    const { t } = useApp();
    const [saving, setSaving] = useState(false);
    const [preview, setPreview] = useState(null);
    const [form, setForm] = useState({
        name: '',
        email: '',
        phone: '',
        new_password: '',
        confirm_password: '',
        avatar: null,
    });

    useEffect(() => {
        if (!user) return;
        setForm((f) => ({
            ...f,
            name: user.name || '',
            email: user.email || '',
            phone: user.phone || '',
            new_password: '',
            confirm_password: '',
            avatar: null,
        }));
        setPreview(null);
    }, [user]);

    const avatarUrl = useMemo(() => preview || user?.avatar_original || null, [preview, user]);

    if (!user) return <PageLoader label="Loading profile…" />;

    const onFile = (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        setForm((f) => ({ ...f, avatar: file }));
        setPreview(URL.createObjectURL(file));
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        if (form.new_password && form.new_password !== form.confirm_password) {
            notify.error('New password and confirm password must match.');
            return;
        }
        setSaving(true);
        try {
            const fd = new FormData();
            fd.append('name', form.name);
            fd.append('email', form.email);
            fd.append('phone', form.phone || '');
            if (form.new_password) {
                fd.append('new_password', form.new_password);
                fd.append('confirm_password', form.confirm_password);
            }
            if (form.avatar) {
                fd.append('avatar', form.avatar);
            }
            const { data } = await spa.updateProfile(fd);
            if (!data?.result) {
                throw new Error(data?.message || 'Update failed');
            }
            if (data.user) setUserData(data.user);
            else await refresh();
            setForm((f) => ({ ...f, new_password: '', confirm_password: '', avatar: null }));
            setPreview(null);
            notify.success(data.message || 'Profile updated.');
        } catch (err) {
            notify.error(err);
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="staff-page apf-page">
            <PageHeader
                kicker="Account"
                title={t('Manage Profile')}
                description="Update your name, contact details, password, and avatar."
                crumbs={[{ label: 'Admin', to: '/admin' }, { label: 'Profile' }]}
            />

            <div className="apf-grid">
                <section className="apf-card apf-side">
                    <div className="apf-avatar-wrap">
                        {avatarUrl ? (
                            <img src={avatarUrl} alt="" className="apf-avatar-img" />
                        ) : (
                            <div className="apf-avatar-fallback">{(user.name || 'A').charAt(0)}</div>
                        )}
                    </div>
                    <div className="apf-side-name">{user.name}</div>
                    <div className="apf-side-role">
                        {user.user_type === 'staff' ? t('Staff') : t('Administrator')}
                    </div>
                    <div className="apf-side-meta">{user.email}</div>
                    {user.phone ? <div className="apf-side-meta">{user.phone}</div> : null}
                    <label className="apf-upload-btn">
                        <input type="file" accept="image/*" onChange={onFile} hidden />
                        Change avatar
                    </label>
                    <p className="apf-hint">PNG or JPG, up to 4MB. Recommended 180×180.</p>
                </section>

                <section className="apf-card">
                    <header className="apf-card-head">
                        <h2>Profile details</h2>
                        <p>These details appear across the admin panel.</p>
                    </header>
                    <form className="apf-form" onSubmit={onSubmit}>
                        <div className="apf-field">
                            <label htmlFor="apf-name">Name</label>
                            <input
                                id="apf-name"
                                className="form-control"
                                value={form.name}
                                onChange={(e) => setForm((f) => ({ ...f, name: e.target.value }))}
                                required
                            />
                        </div>
                        <div className="apf-field">
                            <label htmlFor="apf-email">Email</label>
                            <input
                                id="apf-email"
                                type="email"
                                className="form-control"
                                value={form.email}
                                onChange={(e) => setForm((f) => ({ ...f, email: e.target.value }))}
                                required
                            />
                        </div>
                        <div className="apf-field">
                            <label htmlFor="apf-phone">Phone</label>
                            <input
                                id="apf-phone"
                                className="form-control"
                                value={form.phone}
                                onChange={(e) => setForm((f) => ({ ...f, phone: e.target.value }))}
                                placeholder="Optional"
                            />
                        </div>

                        <div className="apf-divider">
                            <span>Password</span>
                        </div>
                        <p className="apf-hint mb-3">Leave blank to keep your current password.</p>

                        <div className="apf-row">
                            <div className="apf-field">
                                <label htmlFor="apf-pass">New password</label>
                                <input
                                    id="apf-pass"
                                    type="password"
                                    className="form-control"
                                    value={form.new_password}
                                    onChange={(e) => setForm((f) => ({ ...f, new_password: e.target.value }))}
                                    autoComplete="new-password"
                                />
                            </div>
                            <div className="apf-field">
                                <label htmlFor="apf-pass2">Confirm password</label>
                                <input
                                    id="apf-pass2"
                                    type="password"
                                    className="form-control"
                                    value={form.confirm_password}
                                    onChange={(e) => setForm((f) => ({ ...f, confirm_password: e.target.value }))}
                                    autoComplete="new-password"
                                />
                            </div>
                        </div>

                        <div className="apf-actions">
                            <button type="submit" className="btn btn-primary" disabled={saving}>
                                {saving ? 'Saving…' : 'Save profile'}
                            </button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    );
}
