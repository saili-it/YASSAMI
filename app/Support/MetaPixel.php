<?php

namespace App\Support;

/**
 * Meta Pixel (Facebook / Instagram) — identifiant réglé dans /admin/parametres.
 * Actif uniquement en production : le dev et les tests ne doivent jamais
 * envoyer d'événements (ils fausseraient les statistiques publicitaires).
 */
final class MetaPixel
{
    /** Identifiant du pixel si le suivi est actif, sinon null. */
    public static function id(): ?string
    {
        $id = (string) config('yassami.meta_pixel_id');

        return app()->isProduction() && preg_match('/^\d{8,20}$/', $id) ? $id : null;
    }

    public static function enabled(): bool
    {
        return self::id() !== null;
    }
}
