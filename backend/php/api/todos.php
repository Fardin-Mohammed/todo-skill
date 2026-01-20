<?php

header('Content-Type: appliction.json');

$todos = [
    "Koeien melken",
    "rs6 nieuwe wielen",
    "kaas halen in aldi"
];

echo json_encode($todos);
?>