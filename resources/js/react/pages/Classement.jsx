import { useEffect, useState } from 'react';
import { api } from '../services/http';
import { format } from '../services/texte';

export default function Classement({ textes }) {
    const [page, setPage] = useState(1);
    const [livres, setLivres] = useState([]);
    const [meta, setMeta] = useState(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(false);

    useEffect(() => {
        let annule = false;

        setLoading(true);
        setError(false);

        api.get('/classement', { params: { page } })
            .then((response) => {
                if (annule) return;
                setLivres(response.data.data);
                setMeta(response.data.meta);
            })
            .catch(() => {
                if (!annule) setError(true);
            })
            .finally(() => {
                if (!annule) setLoading(false);
            });

        return () => {
            annule = true;
        };
    }, [page]);

    return (
        <>
            <h2>{textes.title}</h2>

            {loading && <p>{textes.loading}</p>}
            {!loading && error && <p role="alert">{textes.error}</p>}
            {!loading && !error && livres.length === 0 && <p>{textes.empty}</p>}

            {!loading && !error && livres.map((livre, index) => (
                <article key={livre.id} className="livre">
                    {livre.image_url && (
                        <a href={livre.url}>
                            <img src={livre.image_url} alt={livre.titre} />
                        </a>
                    )}
                    <div>
                        <h3>
                            {meta.from + index}. <a href={livre.url}>{livre.titre}</a>
                        </h3>
                        <p>{format(textes.by, { name: livre.auteur?.nom })}</p>
                        <p>{format(textes.genre, { genre: livre.genre })}</p>
                        <p>{livre.resume}</p>
                        <p>{format(textes.votes, { count: livre.votes })}</p>
                    </div>
                </article>
            ))}

            {!loading && !error && meta && meta.last_page > 1 && (
                <p>
                    <button type="button" disabled={page === 1} onClick={() => setPage(page - 1)}>
                        {textes.previous}
                    </button>
                    {' '}
                    {format(textes.pageOf, { page: meta.current_page, total: meta.last_page })}
                    {' '}
                    <button type="button" disabled={page === meta.last_page} onClick={() => setPage(page + 1)}>
                        {textes.next}
                    </button>
                </p>
            )}
        </>
    );
}
