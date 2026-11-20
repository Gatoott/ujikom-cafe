import { Navigate } from 'react-router-dom';
import { ReactNode } from 'react';

function ProtectedRoute({ children }: { children: ReactNode }) {
    const token = localStorage.getItem('token');
    const is_sementara = localStorage.getItem('is_password_sementara');

    if (!token) {
        return <Navigate to="/login" replace />;
    }

    if (is_sementara === 'true') {
        return <Navigate to="/ganti-password" replace />;
    }

    return children;
}

export default ProtectedRoute;