import { toast } from 'sonner';

function pickMessage(payload, fallback) {
    if (!payload) return fallback;
    if (typeof payload === 'string') return payload;
    if (payload.normalizedMessage) return payload.normalizedMessage;
    if (payload.message) return Array.isArray(payload.message) ? payload.message.join(' ') : payload.message;
    if (payload.response?.data?.message) {
        const m = payload.response.data.message;
        return Array.isArray(m) ? m.join(' ') : m;
    }
    return fallback;
}

export const notify = {
    success(message, options = {}) {
        return toast.success(message || 'Success', {
            duration: 3200,
            ...options,
        });
    },
    error(message, options = {}) {
        return toast.error(pickMessage(message, 'Something went wrong'), {
            duration: 4500,
            ...options,
        });
    },
    warning(message, options = {}) {
        return toast.warning(message || 'Please review', {
            duration: 4000,
            ...options,
        });
    },
    info(message, options = {}) {
        return toast.info(message || 'Info', {
            duration: 3500,
            ...options,
        });
    },
    promise(promise, messages) {
        return toast.promise(promise, messages);
    },
};

export default notify;
