<?php

namespace Elnadrion\Tools\Twig\Test;

use Elnadrion\Tools\Twig\BitrixLoader;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;
use Twig\Environment;

class BitrixLoaderTest extends TestCase
{
    public function testSourceNameMatchesCacheKeyForAbsolutePath(): void
    {
        $loader = new BitrixLoader(__DIR__);
        $name = __DIR__ . '/resources/tools.twig/templates/simple.standalone.twig';
        $source = $loader->getSourceContext($name);

        self::assertSame($name, $source->getName());
        self::assertSame($name, $source->getPath());
        self::assertSame($loader->getCacheKey($name), $loader->getCacheKey($source->getName()));
        self::assertSame(file_get_contents($name), $source->getCode());
    }

    #[DataProvider('renderOptions')]
    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testRenderAbsolutePathsAndNestedIncludes(bool $debug, bool $cacheEnabled): void
    {
        $cache = sys_get_temp_dir() . '/tools-twig-test-' . bin2hex(random_bytes(8));
        $templates = [
            'simple.standalone.twig',
            'include.relative.chain/template.twig',
            'include.relative.inner/template.twig',
            'copy.include.relative.inner/template.twig',
            'include.relative.sibling/template.twig',
        ];

        try {
            // A fresh environment on each pass also covers repeated renders.
            for ($pass = 0; $pass < 2; ++$pass) {
                $engine = new Environment(new BitrixLoader(__DIR__), [
                    'autoescape' => false,
                    'debug' => $debug,
                    'cache' => $cacheEnabled ? $cache : false,
                ]);

                foreach ($templates as $template) {
                    self::assertSame(
                        'abcd',
                        $engine->render(__DIR__ . '/resources/tools.twig/templates/' . $template),
                        $template,
                    );
                }
            }
            if ($cacheEnabled) {
                self::assertNotEmpty(glob($cache . '/*/*.php'));
            }
        } finally {
            if (is_dir($cache)) {
                $files = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($cache, \FilesystemIterator::SKIP_DOTS),
                    \RecursiveIteratorIterator::CHILD_FIRST,
                );
                foreach ($files as $file) {
                    if ($file->isDir()) {
                        rmdir($file->getPathname());
                    } else {
                        unlink($file->getPathname());
                    }
                }
                rmdir($cache);
            }
        }
    }

    public static function renderOptions(): array
    {
        return [
            'production without cache' => [false, false],
            'production with cache' => [false, true],
            'debug without cache' => [true, false],
            'debug with cache' => [true, true],
        ];
    }
}
