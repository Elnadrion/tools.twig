<?php

namespace Elnadrion\Tools\Twig\Extensions;

use Twig\Extension\AbstractExtension as TwigAbstractExtension;
use Twig\Extension\GlobalsInterface as TwigGlobalsInterface;
use Twig\TwigFunction;

class DDExtension extends TwigAbstractExtension implements TwigGlobalsInterface
{
    public function getName(): string
    {
        return 'elnadrion_twig_dd_extension';
    }

    #[\Override]
    public function getGlobals(): array
    {
        return [];
    }

    #[\Override]
    public function getFunctions(): array
    {
        return [
            new TwigFunction('dd', $this->dd(...)),
        ];
    }

    public static function dd(mixed ...$data): void
    {
        if (function_exists('dd')) {
            dd(...$data);
        }
    }
}
