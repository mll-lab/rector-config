<?php

$empty = collect();
$numbers = collect([1, 2]);
$spread = collect(...[[1, 2]]);

?>
-----
<?php

$empty = new \Illuminate\Support\Collection();
$numbers = new \Illuminate\Support\Collection([1, 2]);
$spread = new \Illuminate\Support\Collection(...[[1, 2]]);

?>
