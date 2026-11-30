import React, { useState } from 'react';
import { Link, useNavigate, useLocation } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext';
import { Alert } from '../../components/ui';

function LoginForm({ userType = 'customer', title, registerLink }) {
    const { login } = useAuth();
    const navigate = useNavigate();
    const location = useLocation();
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [error, setError] = useState('');
    const [loading, setLoading] = useState(false);

    const onSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        setError('');
        try {
            const data = await login({ email, password, user_type: userType, remember: true });
            const dest = location.state?.from?.pathname || data.redirect || '/';
            navigate(dest, { replace: true });
        } catch (err) {
            setError(err.normalizedMessage || err.data?.message || 'Login failed');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div>
            <h4 className="fw-700 mb-3">{title}</h4>
            {error && <Alert type="danger">{error}</Alert>}
            <form onSubmit={onSubmit}>
                <div className="form-group mb-3">
                    <label>Email or phone</label>
                    <input className="form-control" value={email} onChange={(e) => setEmail(e.target.value)} required />
                </div>
                <div className="form-group mb-3">
                    <label>Password</label>
                    <input type="password" className="form-control" value={password} onChange={(e) => setPassword(e.target.value)} required />
                </div>
                <button className="btn btn-primary btn-block" disabled={loading} type="submit">
                    {loading ? 'Signing in...' : 'Login'}
                </button>
            </form>
            {registerLink && (
                <div className="mt-3 fs-13 text-center">
                    New here? <Link to={registerLink}>Create an account</Link>
                </div>
            )}
        </div>
    );
}

export function CustomerLoginPage() {
    return <LoginForm userType="customer" title="Customer Login" registerLink="/users/registration" />;
}

export function SellerLoginPage() {
    return <LoginForm userType="seller" title="Seller Login" registerLink="/seller/registration" />;
}

export function AdminLoginPage() {
    return <LoginForm userType="admin" title="Admin Login" />;
}

export function RegisterPage() {
    const { register } = useAuth();
    const navigate = useNavigate();
    const [form, setForm] = useState({ name: '', email: '', password: '', password_confirmation: '' });
    const [error, setError] = useState('');
    const [loading, setLoading] = useState(false);

    const onSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        setError('');
        try {
            await register(form);
            navigate('/dashboard');
        } catch (err) {
            setError(err.normalizedMessage || 'Registration failed');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div>
            <h4 className="fw-700 mb-3">Create account</h4>
            {error && <Alert type="danger">{error}</Alert>}
            <form onSubmit={onSubmit}>
                {Object.keys(form).map((key) => (
                    <div className="form-group mb-3" key={key}>
                        <label>{key.replace('_', ' ')}</label>
                        <input
                            type={key.includes('password') ? 'password' : 'text'}
                            className="form-control"
                            value={form[key]}
                            onChange={(e) => setForm({ ...form, [key]: e.target.value })}
                            required
                        />
                    </div>
                ))}
                <button className="btn btn-primary btn-block" disabled={loading} type="submit">
                    {loading ? 'Creating...' : 'Register'}
                </button>
            </form>
            <div className="mt-3 fs-13 text-center">
                Already have an account? <Link to="/users/login">Login</Link>
            </div>
        </div>
    );
}

export function SellerRegisterPage() {
    return (
        <div>
            <h4 className="fw-700 mb-3">Seller Registration</h4>
            <Alert type="info">Seller registration still uses the Laravel shop registration workflow for verification. Use the classic form or contact admin for approval-enabled signup.</Alert>
            <a className="btn btn-primary" href="/users/registration?type=seller">
                Open seller registration
            </a>
        </div>
    );
}

export function ForgotPasswordPage() {
    return (
        <div>
            <h4 className="fw-700 mb-3">Forgot password</h4>
            <Alert>Password reset uses existing Laravel/V2 password endpoints. Visit the email reset flow:</Alert>
            <a className="btn btn-primary" href="/password/reset">
                Reset password
            </a>
        </div>
    );
}
