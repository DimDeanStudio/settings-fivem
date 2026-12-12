<?php
declare(strict_types=1);

final class Cfg_Settings
{
    public const BUILD = 'qwqa-23ef55';
    private const SCORES = ["core" => 9, "utils" => 8, "misc" => 1];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// j9s7-db4f
