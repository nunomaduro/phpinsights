<?php

declare(strict_types=1);

namespace Tests\Domain\Insights;

use NunoMaduro\PhpInsights\Application\ConfigResolver;
use NunoMaduro\PhpInsights\Application\Console\Formatters\PathShortener;
use NunoMaduro\PhpInsights\Domain\Collector;
use NunoMaduro\PhpInsights\Domain\Insights\ForbiddenSecurityIssues;
use Tests\Fakes\FakeInput;
use Tests\TestCase;

final class ForbiddenSecurityIssuesTest extends TestCase
{
    public function testItHasNoIssueOnProjectComposerLock(): void
    {
        $path = dirname(__DIR__, 3);
        $collector = new Collector([$path], PathShortener::extractCommonPath([$path]));

        $insight = new ForbiddenSecurityIssues($collector, []);

        if ($insight->hasIssue()) {
            self::markTestSkipped('Whoops ! Check our local dependencies');
        }

        self::assertFalse($insight->hasIssue());
    }

    public function testItFindsComposerLockAtProjectRootWhenAnalysingOnlySrc(): void
    {
        $projectPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'Fixtures' . DIRECTORY_SEPARATOR .
            'SecurityIssues' . DIRECTORY_SEPARATOR . 'SrcOnlyProject';
        $previousWorkingDirectory = (string) getcwd();
        chdir($projectPath);

        try {
            $configuration = ConfigResolver::resolve(
                require $projectPath . DIRECTORY_SEPARATOR . 'phpinsights.php',
                FakeInput::paths([])
            );
            $collector = new Collector($configuration->getPaths(), $configuration->getCommonPath());

            $insight = new ForbiddenSecurityIssues($collector, []);

            self::assertFalse($insight->hasIssue());
        } finally {
            chdir($previousWorkingDirectory);
        }
    }
}
