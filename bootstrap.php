<?php
declare(strict_types=1);

final class Cfg_Silksong
{
    public const BUILD = '59ev-ece928';
    private const SCORES = ["core" => 8, "utils" => 6, "misc" => 4];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// gjps-49f0
