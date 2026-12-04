export function format(modele, valeurs) {
    return Object.entries(valeurs).reduce(
        (texte, [cle, valeur]) => texte.replace(`:${cle}`, valeur),
        modele
    );
}
