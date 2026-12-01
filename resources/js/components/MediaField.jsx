import React, { useEffect, useRef, useState } from 'react';
import { adminApi } from '../api/client';
import { notify } from '../ui/notify';

/**
 * Simple image picker that stores an Upload id and shows a preview URL.
 */
export default function MediaField({
    value,
    url,
    onChange,
    hint,
    accept = 'image/*',
    clearable = true,
    maxMb = 10,
}) {
    const inputRef = useRef(null);
    const [preview, setPreview] = useState(url || '');
    const [busy, setBusy] = useState(false);
    const isVideo = String(accept || '').includes('video');

    useEffect(() => {
        setPreview(url || '');
    }, [url, value]);

    useEffect(() => {
        let alive = true;
        if (!value || url) return undefined;
        adminApi
            .mediaResolve(value)
            .then(({ data: res }) => {
                if (!alive) return;
                const item = Array.isArray(res?.data) ? res.data[0] : null;
                if (item?.url) setPreview(item.url);
            })
            .catch(() => {});
        return () => {
            alive = false;
        };
    }, [value, url]);

    const onPick = async (e) => {
        const file = e.target.files?.[0];
        e.target.value = '';
        if (!file) return;
        const limit = Math.max(1, Number(maxMb) || 10) * 1024 * 1024;
        if (file.size > limit) {
            notify.error(`${isVideo ? 'Video' : 'Image'} must be ${maxMb}MB or smaller.`);
            return;
        }
        setBusy(true);
        try {
            const fd = new FormData();
            fd.append('file', file);
            const { data: res } = await adminApi.mediaUpload(fd);
            const item = res?.data || res || {};
            const id = item.id != null ? String(item.id) : '';
            const nextUrl = item.url || '';
            if (!id) {
                throw new Error(res?.message || 'Upload succeeded but no file id was returned.');
            }
            onChange?.(id, nextUrl);
            setPreview(nextUrl);
            notify.success(isVideo ? 'Video uploaded.' : 'Image uploaded.');
        } catch (err) {
            notify.error(err);
        } finally {
            setBusy(false);
        }
    };

    const onClear = () => {
        onChange?.('', '');
        setPreview('');
    };

    return (
        <div className="media-field">
            <div className="media-field-row">
                <button
                    type="button"
                    className="btn btn-soft-secondary btn-sm"
                    disabled={busy}
                    onClick={() => inputRef.current?.click()}
                >
                    {busy ? 'Uploading…' : preview ? `Change ${isVideo ? 'video' : 'image'}` : 'Browse'}
                </button>
                {clearable && (value || preview) ? (
                    <button type="button" className="btn btn-soft-danger btn-sm" disabled={busy} onClick={onClear}>
                        Remove
                    </button>
                ) : null}
                <span className="media-field-meta">{value ? `File #${value}` : 'No file selected'}</span>
            </div>
            <input ref={inputRef} type="file" accept={accept} hidden onChange={onPick} />
            {preview ? (
                <div className="media-field-preview">
                    {isVideo ? (
                        <video src={preview} muted playsInline controls preload="metadata" />
                    ) : (
                        <img src={preview} alt="" />
                    )}
                </div>
            ) : null}
            {hint ? <div className="staff-hint mb-0 mt-2">{hint}</div> : null}
        </div>
    );
}
