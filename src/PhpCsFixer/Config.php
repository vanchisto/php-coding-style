<?php declare(strict_types=1);

namespace Vanchisto\CodingStyle\PhpCsFixer;

use PhpCsFixer\Config as BaseConfig;
use PhpCsFixer\Finder;

class Config extends BaseConfig
{
    /**
     * @return Finder
     */
    public function getFinder(): Finder
    {
        return parent::getFinder();
    }
}
