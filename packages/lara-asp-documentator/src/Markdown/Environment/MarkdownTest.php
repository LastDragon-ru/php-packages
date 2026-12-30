<?php declare(strict_types = 1);

namespace LastDragon_ru\LaraASP\Documentator\Markdown\Environment;

use Composer\InstalledVersions;
use Composer\Semver\VersionParser;
use LastDragon_ru\LaraASP\Documentator\Markdown\Data\Lines;
use LastDragon_ru\LaraASP\Documentator\Markdown\Environment\Parsers\BlockStartParserWrapper;
use LastDragon_ru\LaraASP\Documentator\Markdown\Environment\Parsers\InlineParserWrapper;
use LastDragon_ru\LaraASP\Documentator\Package\TestCase;
use LastDragon_ru\LaraASP\Documentator\Package\WithMarkdown;
use LastDragon_ru\PhpUnit\Utils\TestData;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

use function mb_trim;
use function str_replace;

/**
 * @internal
 */
#[CoversClass(Markdown::class)]
#[CoversClass(Locator::class)]
#[CoversClass(InlineParserWrapper::class)]
#[CoversClass(BlockStartParserWrapper::class)]
final class MarkdownTest extends TestCase {
    use WithMarkdown;

    // <editor-fold desc="Tests">
    // =========================================================================
    /**
     * @param non-empty-string $expected
     * @param non-empty-string $file
     */
    #[DataProvider('dataProviderParse')]
    public function testParse(string $expected, string $file): void {
        $markdown = $this->app()->make(Markdown::class);
        $document = $markdown->parse(TestData::get()->content($file));
        $lines    = Lines::optional()->get($document->node);

        self::assertIsArray($lines);

        $this->assertMarkdownDocumentEquals(
            TestData::get()->content($expected),
            $document,
        );
    }

    public function testRender(): void {
        $markdown = $this->app()->make(Markdown::class);
        $document = $markdown->parse(TestData::get()->content('Document.md'));
        $actual   = mb_trim($markdown->render($document))."\n";

        if (InstalledVersions::satisfies(new VersionParser(), 'league/commonmark', '<2.12.2')) {
            // Role is deprecated, so was removed.
            // @see https://github.com/thephpleague/commonmark/pull/1289
            $actual = str_replace(' role="doc-endnote"', '', $actual);
        }

        self::assertSame(
            TestData::get()->content('Document.html'),
            $actual,
        );
    }
    // </editor-fold>

    // <editor-fold desc="DataProviders">
    // =========================================================================
    /**
     * @return array<string, array{non-empty-string, non-empty-string}>
     */
    public static function dataProviderParse(): array {
        return [
            'Basic'      => ['Basic.xml', 'Basic.md'],
            'Quotes'     => ['Quotes.xml', 'Quotes.md'],
            'Tables'     => ['Tables.xml', 'Tables.md'],
            'Headings'   => ['Headings.xml', 'Headings.md'],
            'Footnotes'  => ['Footnotes.xml', 'Footnotes.md'],
            'References' => ['References.xml', 'References.md'],
            'Html'       => ['Html.xml', 'Html.md'],
        ];
    }
    //</editor-fold>
}
