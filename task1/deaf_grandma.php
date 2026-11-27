<?php

mb_internal_encoding('UTF-8');

echo "ЧЕГО СКАЗАТЬ-ТО ХОТЕЛ, МИЛОК?!" . PHP_EOL;

$byeCount = 0;

while (true) {
    echo "> ";

    $input = trim((string)fgets(STDIN));
    $upperInput = mb_strtoupper($input);

    if ($upperInput === 'ПОКА!') {
        $byeCount++;
        
        if ($byeCount === 3) {
            echo "ДО СВИДАНИЯ, МИЛЫЙ!" . PHP_EOL;
            break; 
        }
        
        $year = rand(1930, 1950);
        echo "НЕТ, НИ РАЗУ С {$year} ГОДА!" . PHP_EOL;
        
    } else {
        $byeCount = 0;

        if (str_ends_with($input, '!')) {
            $year = rand(1930, 1950);
            echo "НЕТ, НИ РАЗУ С {$year} ГОДА!" . PHP_EOL;
        } else {
            echo "АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!" . PHP_EOL;
        }
    }
}
