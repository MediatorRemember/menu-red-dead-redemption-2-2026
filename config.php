<?php
declare(strict_types=1);

final class Cfg_Menu
{
    public const BUILD = 't7wq-f60483';
    private const SCORES = ["core" => 7, "utils" => 2, "misc" => 5];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// zptc-f484
