<?php declare(strict_types=1);

use MLL\RectorConfig\Rector\NewCollectionRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(NewCollectionRector::class);
};
