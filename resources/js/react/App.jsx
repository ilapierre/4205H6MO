import { Navigate, Route, Routes } from 'react-router-dom';
import Classement from './pages/Classement';
import NotFound from './pages/NotFound';

export default function App({ textes }) {
    return (
        <Routes>
            <Route path="/" element={<Navigate to="/classement" replace />} />
            <Route path="/classement" element={<Classement textes={textes} />} />
            <Route path="*" element={<NotFound textes={textes} />} />
        </Routes>
    );
}
