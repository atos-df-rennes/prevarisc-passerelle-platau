# Passerelle Prevarisc - Plat'AU

Cette application en ligne de commande automatise les échanges entre Prevarisc et Plat'AU via les API PISTE. Ses branches de release suivent les versions de Prevarisc, pas celles de Plat'AU.

La passerelle est un dépôt Git indépendant, généralement cloné dans `prevarisc-infra/`. Son rapatriement dans l'application Prevarisc est envisagé : privilégier les changements ciblés et éviter les refontes propres à ce dépôt.

## Stack et organisation

- PHP 8.5, Symfony Console 6.4, Doctrine DBAL, Guzzle avec OAuth2, Flysystem et conteneur `uma/dic`.
- `src/Command/` contient les commandes ; `src/Service/` les services ; `src/ServiceProvider/` leur configuration ; `src/Dto/` et `src/ValueObjects/` les données.
- Les tests sont dans `tests/`, avec leurs fixtures dans `tests/fixtures/`. Regrouper les scénarios liés dans une même classe, avec des fournisseurs de données lorsque cela convient.

## Sécurité et périmètre

- `config.json` est ignoré par Git et peut contenir des identifiants PISTE et de base de données : ne pas l'afficher, le recopier ni le committer.
- Ne pas lancer de commandes qui appellent Plat'AU ou écrivent en base sans accord explicite, notamment `lecture-notifications`, `export-*` et `enroler-acteur`.
- Ne pas changer de branche sans autorisation explicite. Pour le flux Git, consulter `GIT_FLOW.md` dans `prevarisc-infra/` lorsqu'il est disponible. Les commits demandés suivent Conventional Commits et sont rédigés en français.

## Validation

Depuis la racine de `prevarisc-infra/`, utiliser les tâches Castor adaptées au changement :

- `castor platau:analyse` : analyse Psalm.
- `castor platau:test` : tests PHPUnit.
- `castor platau:cs` : PHP-CS-Fixer, **modifie les fichiers**.
- `castor platau:refactor` : Rector, **modifie les fichiers**.

Sans l'infrastructure locale, suivre les commandes de `.github/workflows/actions.yml` : Psalm et PHPUnit, ainsi que PHP-CS-Fixer et Rector en mode `--dry-run`.
