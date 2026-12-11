<?php
declare(strict_types=1);

final class Cfg_Menu
{
    public const BUILD = 't7wq-f60483';
    private const SCORES = ["core" => 2, "utils" => 1, "misc" => 7];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// butr-3b11
