<?php

declare(strict_types=1);

namespace Symplify\VendorPatches\Tests\VendorDirProvider;

use PHPUnit\Framework\TestCase;
use Symplify\VendorPatches\VendorDirProvider;

final class VendorDirProviderTest extends TestCase
{
    private string $originalCwd;

    protected function setUp(): void
    {
        $this->originalCwd = (string) getcwd();
    }

    protected function tearDown(): void
    {
        chdir($this->originalCwd);
    }

    public function testDefault(): void
    {
        $this->assertSame('vendor', VendorDirProvider::provideVendorDirName());
        $this->assertSame(getcwd() . '/vendor', VendorDirProvider::provideProjectVendorDirectory());
    }

    public function testCustomVendorDir(): void
    {
        chdir(__DIR__ . '/Fixture/custom-vendor-dir');

        $this->assertSame('Packages/Libraries', VendorDirProvider::provideVendorDirName());
        $this->assertSame(
            __DIR__ . '/Fixture/custom-vendor-dir/Packages/Libraries',
            VendorDirProvider::provideProjectVendorDirectory()
        );
    }
}
