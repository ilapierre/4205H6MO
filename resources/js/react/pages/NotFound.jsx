import { Link } from 'react-router-dom';

export default function NotFound({ textes }) {
    return (
        <section>
            <h2>{textes.notFound}</h2>
            <Link to="/classement">{textes.backToClassement}</Link>
        </section>
    );
}
