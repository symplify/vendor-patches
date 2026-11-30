<?php

declare(strict_types=1);

namespace Symplify\VendorPatches\Tests\Command;

use Entropy\Console\Enum\ExitCode;
use Symplify\VendorPatches\Command\GenerateCommand;
use Symplify\VendorPatches\Tests\AbstractTestCase;

final class GenerateCommandTest extends AbstractTestCase
{
    private string $workDirectory;

    private string $originalCwd;

    protected function setUp(): void
    {
        $this->workDirectory = sys_get_temp_dir() . '/vendor-patches-generate-' . uniqid();
        mkdir($this->workDirectory . '/vendor/some/package/src', 0777, true);

        file_put_contents($this->workDirectory . '/composer.json', '{}');
        file_put_contents($this->workDirectory . '/vendor/some/package/composer.json', '{"name": "some/package"}');
        file_put_contents($this->workDirectory . '/vendor/some/package/src/A.php', "<?php\n// new\n");
        file_put_contents($this->workDirectory . '/vendor/some/package/src/A.php.old', "<?php\n// old\n");

        $this->originalCwd = (string) getcwd();
        chdir($this->workDirectory);
    }

    protected function tearDown(): void
    {
        chdir($this->originalCwd);
        $this->removeRecursive($this->workDirectory);
    }

    public function testCreatesMissingPatchesDirectory(): void
    {
        $this->assertDirectoryDoesNotExist($this->workDirectory . '/patches');

        $generateCommand = $this->make(GenerateCommand::class);
        $exitCode = $generateCommand->run();

        $this->assertSame(ExitCode::SUCCESS, $exitCode);
        $this->assertFileExists($this->workDirectory . '/patches/some-package-src-a-php.patch');
    }

    private function removeRecursive(string $path): void
    {
        if (! file_exists($path)) {
            return;
        }

        if (is_file($path) || is_link($path)) {
            unlink($path);
            return;
        }

        foreach (scandir($path) ?: [] as $entry) {
            if ($entry === '.') {
                continue;
            }

            if ($entry === '..') {
                continue;
            }

            $this->removeRecursive($path . '/' . $entry);
        }

        rmdir($path);
    }
}
