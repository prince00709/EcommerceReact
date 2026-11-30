import React, { useEffect, useLayoutEffect, useRef, useState } from 'react';
import { adminApi } from '../api/client';
import { notify } from '../ui/notify';

function ToolBtn({ title, onClick, active, children, disabled }) {
    return (
        <button
            type="button"
            className={`html-ed-btn${active ? ' is-active' : ''}`}
            title={title}
            disabled={disabled}
            onMouseDown={(e) => e.preventDefault()}
            onClick={onClick}
        >
            {children}
        </button>
    );
}

function buildTableHtml(rows = 3, cols = 3) {
    const r = Math.max(1, Math.min(12, Number(rows) || 3));
    const c = Math.max(1, Math.min(8, Number(cols) || 3));
    let html = '<table class="wp-content-table" style="width:100%;border-collapse:collapse;margin:12px 0;">';
    html += '<thead><tr>';
    for (let j = 0; j < c; j++) {
        html += `<th style="border:1px solid #cbd5e1;padding:8px 10px;background:#f1f5f9;text-align:left;">Header ${j + 1}</th>`;
    }
    html += '</tr></thead><tbody>';
    for (let i = 0; i < r; i++) {
        html += '<tr>';
        for (let j = 0; j < c; j++) {
            html += `<td style="border:1px solid #cbd5e1;padding:8px 10px;">Cell</td>`;
        }
        html += '</tr>';
    }
    html += '</tbody></table><p><br></p>';
    return html;
}

/**
 * Summernote-like contenteditable editor with table / media support.
 */
export default function HtmlEditor({ value = '', onChange, placeholder = 'Write content…', minHeight = 300 }) {
    const ref = useRef(null);
    const fileRef = useRef(null);
    const [codeMode, setCodeMode] = useState(false);
    const [fullscreen, setFullscreen] = useState(false);
    const [code, setCode] = useState(value || '');
    const [menu, setMenu] = useState(null); // 'align' | 'table' | 'color' | null
    const [uploading, setUploading] = useState(false);
    // null until first paint — otherwise mount skips seeding because value === lastExternal
    const lastExternal = useRef(null);

    useLayoutEffect(() => {
        if (codeMode) {
            setCode(value || '');
            lastExternal.current = value || '';
            return;
        }
        if (!ref.current) return;
        const next = value || '';
        if (lastExternal.current === null || next !== lastExternal.current) {
            ref.current.innerHTML = next;
            lastExternal.current = next;
        }
    }, [value, codeMode]);

    useEffect(() => {
        const close = () => setMenu(null);
        window.addEventListener('click', close);
        return () => window.removeEventListener('click', close);
    }, []);

    const emit = (html) => {
        lastExternal.current = html;
        onChange?.(html);
    };

    const focusEditor = () => {
        if (!codeMode) ref.current?.focus();
    };

    const exec = (cmd, arg = null) => {
        if (codeMode) return;
        focusEditor();
        document.execCommand(cmd, false, arg);
        emit(ref.current?.innerHTML || '');
        setMenu(null);
    };

    const insertHtml = (html) => {
        if (codeMode) return;
        focusEditor();
        const ok = document.execCommand('insertHTML', false, html);
        if (!ok && ref.current) {
            ref.current.innerHTML = `${ref.current.innerHTML}${html}`;
        }
        emit(ref.current?.innerHTML || '');
        setMenu(null);
    };

    const onInput = () => emit(ref.current?.innerHTML || '');

    const toggleCode = () => {
        if (codeMode) {
            const html = code;
            setCodeMode(false);
            requestAnimationFrame(() => {
                if (ref.current) ref.current.innerHTML = html;
                emit(html);
            });
        } else {
            setCode(ref.current?.innerHTML || value || '');
            setCodeMode(true);
        }
        setMenu(null);
    };

    const insertLink = () => {
        const url = window.prompt('Link URL', 'https://');
        if (!url) return;
        exec('createLink', url);
    };

    const insertImageUrl = () => {
        const url = window.prompt('Image URL', 'https://');
        if (!url) return;
        insertHtml(`<p><img src="${url.replace(/"/g, '&quot;')}" alt="" style="max-width:100%;height:auto;" /></p>`);
    };

    const insertVideo = () => {
        const url = window.prompt('Video embed URL (YouTube / Vimeo / direct mp4)', 'https://');
        if (!url) return;
        let embed = url.trim();
        const yt = embed.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/))([\w-]+)/i);
        if (yt) {
            embed = `https://www.youtube.com/embed/${yt[1]}`;
            insertHtml(
                `<p><iframe src="${embed}" width="560" height="315" style="max-width:100%;border:0;" allowfullscreen></iframe></p>`
            );
            return;
        }
        if (/\.mp4($|\?)/i.test(embed)) {
            insertHtml(`<p><video src="${embed.replace(/"/g, '&quot;')}" controls style="max-width:100%;"></video></p>`);
            return;
        }
        insertHtml(
            `<p><iframe src="${embed.replace(/"/g, '&quot;')}" width="560" height="315" style="max-width:100%;border:0;" allowfullscreen></iframe></p>`
        );
    };

    const onPickImage = async (e) => {
        const file = e.target.files?.[0];
        e.target.value = '';
        if (!file) return;
        setUploading(true);
        try {
            const fd = new FormData();
            fd.append('file', file);
            const { data: res } = await adminApi.mediaUpload(fd);
            const url = res?.data?.url;
            if (!url) throw new Error('Upload failed');
            insertHtml(`<p><img src="${url}" alt="" style="max-width:100%;height:auto;" /></p>`);
            notify.success('Image inserted.');
        } catch (err) {
            notify.error(err);
        } finally {
            setUploading(false);
        }
    };

    const insertTable = (rows, cols) => insertHtml(buildTableHtml(rows, cols));

    const setForeColor = (color) => exec('foreColor', color);

    return (
        <div className={`html-editor${fullscreen ? ' is-fullscreen' : ''}`}>
            <div className="html-editor-toolbar" onClick={(e) => e.stopPropagation()}>
                <ToolBtn title="Bold" onClick={() => exec('bold')} disabled={codeMode}>
                    <b>B</b>
                </ToolBtn>
                <ToolBtn title="Underline" onClick={() => exec('underline')} disabled={codeMode}>
                    <u>U</u>
                </ToolBtn>
                <ToolBtn title="Italic" onClick={() => exec('italic')} disabled={codeMode}>
                    <i>I</i>
                </ToolBtn>
                <ToolBtn title="Clear formatting" onClick={() => exec('removeFormat')} disabled={codeMode}>
                    ✎
                </ToolBtn>

                <span className="html-ed-sep" />

                <ToolBtn title="Bullet list" onClick={() => exec('insertUnorderedList')} disabled={codeMode}>
                    •≡
                </ToolBtn>
                <ToolBtn title="Numbered list" onClick={() => exec('insertOrderedList')} disabled={codeMode}>
                    1≡
                </ToolBtn>

                <div className="html-ed-menu-wrap">
                    <ToolBtn title="Alignment" onClick={() => setMenu(menu === 'align' ? null : 'align')} disabled={codeMode}>
                        ☰ ▾
                    </ToolBtn>
                    {menu === 'align' ? (
                        <div className="html-ed-menu">
                            <button type="button" onClick={() => exec('justifyLeft')}>
                                Align left
                            </button>
                            <button type="button" onClick={() => exec('justifyCenter')}>
                                Align center
                            </button>
                            <button type="button" onClick={() => exec('justifyRight')}>
                                Align right
                            </button>
                            <button type="button" onClick={() => exec('justifyFull')}>
                                Justify
                            </button>
                        </div>
                    ) : null}
                </div>

                <div className="html-ed-menu-wrap">
                    <ToolBtn title="Text color" onClick={() => setMenu(menu === 'color' ? null : 'color')} disabled={codeMode}>
                        A▾
                    </ToolBtn>
                    {menu === 'color' ? (
                        <div className="html-ed-menu html-ed-colors">
                            {['#0f172a', '#dc2626', '#ea580c', '#ca8a04', '#16a34a', '#2563eb', '#7c3aed', '#db2777', '#64748b'].map(
                                (c) => (
                                    <button
                                        key={c}
                                        type="button"
                                        className="html-ed-swatch"
                                        style={{ background: c }}
                                        title={c}
                                        onClick={() => setForeColor(c)}
                                    />
                                )
                            )}
                        </div>
                    ) : null}
                </div>

                <span className="html-ed-sep" />

                <div className="html-ed-menu-wrap">
                    <ToolBtn title="Insert table" onClick={() => setMenu(menu === 'table' ? null : 'table')} disabled={codeMode}>
                        ▦ ▾
                    </ToolBtn>
                    {menu === 'table' ? (
                        <div className="html-ed-menu">
                            <button type="button" onClick={() => insertTable(2, 2)}>
                                2 × 2 table
                            </button>
                            <button type="button" onClick={() => insertTable(3, 3)}>
                                3 × 3 table
                            </button>
                            <button type="button" onClick={() => insertTable(4, 3)}>
                                4 × 3 table
                            </button>
                            <button type="button" onClick={() => insertTable(5, 4)}>
                                5 × 4 table
                            </button>
                            <button
                                type="button"
                                onClick={() => {
                                    const rows = window.prompt('Rows', '3');
                                    const cols = window.prompt('Columns', '3');
                                    if (rows && cols) insertTable(rows, cols);
                                }}
                            >
                                Custom size…
                            </button>
                        </div>
                    ) : null}
                </div>

                <ToolBtn title="Insert link" onClick={insertLink} disabled={codeMode}>
                    🔗
                </ToolBtn>
                <ToolBtn title="Upload image" onClick={() => fileRef.current?.click()} disabled={codeMode || uploading}>
                    {uploading ? '…' : '🖼'}
                </ToolBtn>
                <ToolBtn title="Image from URL" onClick={insertImageUrl} disabled={codeMode}>
                    URL
                </ToolBtn>
                <ToolBtn title="Insert video" onClick={insertVideo} disabled={codeMode}>
                    ▶
                </ToolBtn>

                <span className="html-ed-sep" />

                <ToolBtn title="Fullscreen" onClick={() => setFullscreen((v) => !v)} active={fullscreen}>
                    ⛶
                </ToolBtn>
                <ToolBtn title="HTML code" onClick={toggleCode} active={codeMode}>
                    {'</>'}
                </ToolBtn>
                <ToolBtn title="Undo" onClick={() => exec('undo')} disabled={codeMode}>
                    ↶
                </ToolBtn>
                <ToolBtn title="Redo" onClick={() => exec('redo')} disabled={codeMode}>
                    ↷
                </ToolBtn>
            </div>

            <input ref={fileRef} type="file" accept="image/*" hidden onChange={onPickImage} />

            {codeMode ? (
                <textarea
                    className="form-control html-editor-code is-mono"
                    style={{ minHeight }}
                    value={code}
                    onChange={(e) => {
                        setCode(e.target.value);
                        emit(e.target.value);
                    }}
                    placeholder={placeholder}
                />
            ) : (
                <div
                    ref={ref}
                    className="html-editor-surface"
                    style={{ minHeight }}
                    contentEditable
                    suppressContentEditableWarning
                    data-placeholder={placeholder}
                    onInput={onInput}
                    onBlur={onInput}
                />
            )}
        </div>
    );
}
