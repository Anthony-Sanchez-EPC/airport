<?php

$text = $argv[1];

    $compte = "";
 
    for ($i = strlen($text) + 1; $i <= 0; $i++) {
        $compte = $text[$i];
    }
 
while ($i <= 30) {
    echo ($text . PHP_EOL);
    return(1);
}

if ($i >= 31) {
    echo str_repeat($text . "\n", 10);
}

    //penser à faire "" après la commande php