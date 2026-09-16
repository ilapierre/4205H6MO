-- Bookino
-- Enregistrements de démonstration pour la BD

USE bookino;

INSERT INTO auteurs (id, nom, biographie) VALUES
    (1, 'Albert Camus', 'Écrivain, philosophe et journaliste français né en Algérie (1913-1960). Figure majeure de la philosophie de l''absurde, il a reçu le prix Nobel de littérature en 1957.'),
    (2, 'David Foenkinos', 'Écrivain et scénariste français né en 1974. Son roman Le Potentiel érotique de ma femme a reçu le prix Roger-Nimier en 2004; il est aussi l''auteur de Charlotte, lauréat du prix Renaudot en 2014.'),
    (3, 'Fiodor Dostoïevski', 'Romancier russe (1821-1881), l''un des plus grands auteurs de la littérature mondiale. Ses œuvres explorent la psychologie humaine, la foi et la morale dans la Russie du XIXe siècle.'),
    (4, 'Arkadi et Boris Strougatski', 'Frères écrivains soviétiques (1925-1991 et 1933-2012), figures centrales de la science-fiction russe, connus pour leurs récits mêlant critique sociale et spéculation scientifique.'),
    (5, 'Douglas Adams', 'Écrivain et humoriste britannique (1952-2001), créateur du Guide du voyageur galactique, d''abord diffusé en feuilleton radiophonique en 1978 avant de devenir un roman en 1979.');

INSERT INTO livres (titre, resume, genre, auteur_id, statut, date_lecture, image) VALUES
    ('L''Étranger', 'À Alger, Meursault tue un homme sur une plage dans une indifférence quasi totale. Son procès juge autant son insensibilité que son crime, dans ce roman fondateur de la philosophie de l''absurde.', 'Roman philosophique', 1, 'lu', '2025-03-10', 'https://covers.openlibrary.org/b/isbn/9782070360024-M.jpg'),
    ('La Peste', 'Une épidémie de peste frappe la ville d''Oran et la contraint à l''isolement. Le docteur Rieux et ses proches y affrontent la maladie, souvent lu comme une allégorie de la résistance face au mal.', 'Roman', 1, 'lu', '2025-05-02', 'https://covers.openlibrary.org/b/isbn/9782070360420-M.jpg'),
    ('Je vais mieux', 'Un architecte est soudainement frappé d''un violent mal de dos qu''aucun médecin n''explique. En cherchant à en guérir, il met à jour les frustrations enfouies de sa vie professionnelle, conjugale et familiale.', 'Roman', 2, 'lu', '2024-11-15', 'https://covers.openlibrary.org/b/id/11658597-M.jpg'),
    ('Le Potentiel érotique de ma femme', 'Hector, collectionneur obsessionnel de petits objets insignifiants, épouse Brune et se met alors à la collectionner elle aussi, jusqu''à s''inquiéter du désir qu''elle suscite chez les autres hommes. Prix Roger-Nimier 2004.', 'Roman', 2, 'vote_en_cours', NULL, 'https://covers.openlibrary.org/b/id/10778471-M.jpg'),
    ('Crime et Châtiment', 'À Saint-Pétersbourg, l''étudiant pauvre Raskolnikov assassine une usurière, convaincu d''être au-dessus de la morale commune. Rongé par la culpabilité, il est peu à peu conduit vers l''aveu et la rédemption.', 'Roman', 3, 'lu', '2025-01-20', 'https://covers.openlibrary.org/b/isbn/9782070366538-M.jpg'),
    ('Les Frères Karamazov', 'Dernier roman de Dostoïevski. Les frères Dmitri, Ivan et Alexeï Karamazov s''opposent à leur père Fiodor jusqu''à son meurtre, dans une œuvre qui interroge la foi, le doute et la responsabilité morale.', 'Roman', 3, 'propose', NULL, 'https://covers.openlibrary.org/b/isbn/9782070389629-M.jpg'),
    ('L''Idiot', 'De retour en Russie après un traitement pour épilepsie, le prince Mychkine, d''une bonté et d''une franchise absolues, se heurte à une aristocratie corrompue et cynique.', 'Roman', 3, 'propose', NULL, 'https://covers.openlibrary.org/b/isbn/9782070389636-M.jpg'),
    ('Roadside Picnic', 'Trente ans après le passage énigmatique d''extraterrestres, des « Zones » truffées d''anomalies mortelles et d''artefacts convoités subsistent sur Terre. Redrick Schuhart, un « stalker », y pénètre illégalement pour en extraire des objets à revendre. Le roman a inspiré le film Stalker d''Andreï Tarkovski (1979, dont les frères Strougatski ont eux-mêmes écrit le scénario) ainsi que la série de jeux vidéo S.T.A.L.K.E.R. de GSC Game World, débutée en 2007.', 'Science-fiction', 4, 'lu', '2024-09-05', 'https://covers.openlibrary.org/b/isbn/9781613743416-M.jpg'),
    ('The Hitchhiker''s Guide to the Galaxy', 'Quelques instants avant la destruction de la Terre, Arthur Dent est sauvé par son ami Ford Prefect, en réalité un extraterrestre enquêteur pour un guide galactique, avec qui il part parcourir l''espace.', 'Science-fiction', 5, 'lu', '2025-06-30', 'https://covers.openlibrary.org/b/isbn/9780345391803-M.jpg'),
    ('The Restaurant at the End of the Universe', 'Suite des aventures d''Arthur Dent et de ses compagnons, qui se retrouvent au Restaurant de la fin de l''Univers, où les clients regardent la fin de toute chose comme un simple spectacle.', 'Science-fiction', 5, 'vote_en_cours', NULL, 'https://covers.openlibrary.org/b/isbn/9780345391810-M.jpg');

INSERT INTO commentaires (membre_id, livre_id, contenu, date_creation) VALUES
    (NULL, 1, 'Un roman court mais d''une densité philosophique remarquable. La plage reste gravée dans la mémoire.', '2026-08-10 09:15:00'),
    (NULL, 1, 'La prose de Camus est d''une clarté déconcertante. On ressort troublé de cette lecture.', '2026-08-12 14:30:00'),
    (NULL, 5, 'Raskolnikov est l''un des personnages les plus complexes que j''aie rencontrés en littérature.', '2026-08-15 11:00:00'),
    (NULL, 8, 'L''atmosphère de la Zone est oppressante. On comprend pourquoi Tarkovski en a fait un film.', '2026-08-20 16:45:00'),
    (NULL, 9, 'Drôle et profond à la fois. La serviette de bain mérite son statut culte.', '2026-08-22 10:00:00');
