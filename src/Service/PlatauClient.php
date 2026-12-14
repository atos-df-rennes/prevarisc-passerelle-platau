<?php

namespace App\Service;

/**
 * @property PlatauActeur       $acteurs
 * @property PlatauConsultation $consultations
 * @property PlatauHealthcheck  $healthcheck
 * @property PlatauNotification $notifications
 * @property PlatauPiece        $pieces
 * @property PlatauAvis         $avis
 * @property PlatauNomenclature $nomenclatures
 */
final class PlatauClient extends PlatauAbstract
{
    private static array $class_map = [
        'acteurs' => PlatauActeur::class,
        'consultations' => PlatauConsultation::class,
        'healthcheck' => PlatauHealthcheck::class,
        'notifications' => PlatauNotification::class,
        'pieces' => PlatauPiece::class,
        'avis' => PlatauAvis::class,
        'nomenclatures' => PlatauNomenclature::class,
    ];

    /**
     * Initialisation et utilisation d'un service Platau.
     */
    public function __get(string $name) : mixed
    {
        /** @var class-string<PlatauAbstract>|null $class_name */
        $class_name = self::$class_map[$name] ?? null;

        \assert(null !== $class_name, \sprintf('Service %s inconnu', $name));

        $service = new $class_name($this->getConfig());

        $synclicity = $this->getSyncplicity();
        if ($synclicity instanceof \App\Service\SyncplicityClient) {
            $service->enableSyncplicity($synclicity);
        }

        return $service;
    }
}
