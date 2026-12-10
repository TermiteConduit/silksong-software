<?php
declare(strict_types=1);

final class Cfg_Silksong
{
    public const BUILD = '59ev-ece928';
    private const SCORES = ["core" => 5, "utils" => 3, "misc" => 2];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// 7fxg-042e
