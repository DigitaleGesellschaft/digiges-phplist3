<?php

namespace Container0ndx4z1;
include_once \dirname(__DIR__, 4).'/vendor/phplist/core/src/Core/Doctrine/OnlyOrmTablesFilter.php';

class OnlyOrmTablesFilterGhost65f4454 extends \PhpList\Core\Core\Doctrine\OnlyOrmTablesFilter implements \Symfony\Component\VarExporter\LazyObjectInterface
{
    use \Symfony\Component\VarExporter\LazyGhostTrait;

    private const LAZY_OBJECT_PROPERTY_SCOPES = [
        "\0".parent::class."\0".'allow' => [parent::class, 'allow', null, 16],
        "\0".parent::class."\0".'allowPrefixes' => [parent::class, 'allowPrefixes', null, 16],
        "\0".parent::class."\0".'entityManager' => [parent::class, 'entityManager', null, 530],
        'allow' => [parent::class, 'allow', null, 16],
        'allowPrefixes' => [parent::class, 'allowPrefixes', null, 16],
        'entityManager' => [parent::class, 'entityManager', null, 530],
    ];
}

// Help opcache.preload discover always-needed symbols
class_exists(\Symfony\Component\VarExporter\Internal\Hydrator::class);
class_exists(\Symfony\Component\VarExporter\Internal\LazyObjectRegistry::class);
class_exists(\Symfony\Component\VarExporter\Internal\LazyObjectState::class);

if (!\class_exists('OnlyOrmTablesFilterGhost65f4454', false)) {
    \class_alias(__NAMESPACE__.'\\OnlyOrmTablesFilterGhost65f4454', 'OnlyOrmTablesFilterGhost65f4454', false);
}
