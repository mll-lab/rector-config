<?php

use Illuminate\Support\Collection;

$imported = Collection::make([1, 2]);
$qualified = \Illuminate\Support\Collection::make();

?>
-----
<?php

use Illuminate\Support\Collection;

$imported = new \Illuminate\Support\Collection([1, 2]);
$qualified = new \Illuminate\Support\Collection();

?>
