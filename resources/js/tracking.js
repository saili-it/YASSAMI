/**
 * Événements Meta Pixel. Ne fait rien si le pixel n'est pas chargé
 * (développement, tests, pixel désactivé dans Admin → Paramètres, bloqueur de pub).
 * Les identifiants de contenu sont les id produits (les mêmes partout : ViewContent, AddToCart, Purchase).
 */
export function track(event, params = {}, options = undefined) {
    try {
        if (typeof window.fbq === 'function') {
            window.fbq('track', event, { currency: 'MAD', content_type: 'product', ...params }, options);
        }
    } catch {
        /* le suivi ne doit jamais casser la boutique */
    }
}
