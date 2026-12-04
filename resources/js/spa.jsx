import { createRoot } from 'react-dom/client';
import { BrowserRouter } from 'react-router-dom';
import App from './react/App';

const racine = document.getElementById('app');

createRoot(racine).render(
    <BrowserRouter basename="/app">
        <App textes={{ ...racine.dataset }} />
    </BrowserRouter>
);
