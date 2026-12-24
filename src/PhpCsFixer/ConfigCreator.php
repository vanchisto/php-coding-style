<?php declare(strict_types=1);

namespace Vanchisto\CodingStyle\PhpCsFixer;

use Vanchisto\CodingStyle\PhpCsFixer\Fixers\NoTrailingCommaInMultilineFixer;

class ConfigCreator
{
    /**
     * @return Config
     */
    public static function create(): Config
    {
        $config = new Config();
        $config->registerCustomFixers([new NoTrailingCommaInMultilineFixer()]);
        $config->setRules(RuleSet::getRules());
        $config->setRiskyAllowed(true);
        return $config;
    }
}
