<?php
declare(strict_types=1);

final class Cfg_Settings
{
    public const BUILD = 'qwqa-23ef55';
    private const SCORES = ["core" => 2, "utils" => 2, "misc" => 1];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// eauu-90de
