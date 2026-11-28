<?php

namespace Elnadrion\Tools\Twig\Extensions;

use Twig\Extension\AbstractExtension as TwigAbstractExtension;
use Twig\Extension\GlobalsInterface as TwigGlobalsInterface;
use Twig\TwigFunction;

class DumpExtension extends TwigAbstractExtension implements TwigGlobalsInterface
{
    public function getName(): string
    {
        return 'elnadrion_twig_dump_extension';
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
            new TwigFunction('dump', $this->dump(...)),
        ];
    }

    public static function dump(mixed ...$data): void
    {
        if (!function_exists('dd')) {
            dump(...$data);
        }
    }
}
