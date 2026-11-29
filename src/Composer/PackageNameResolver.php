<?php

declare(strict_types=1);

namespace Symplify\VendorPatches\Composer;

use Entropy\Utils\FileSystem;
use Symplify\VendorPatches\Exception\ShouldNotHappenException;
use Symplify\VendorPatches\FileSystem\PathResolver;

/**
 * @see \Symplify\VendorPatches\Tests\Composer\PackageNameResolverTest
 */
final class PackageNameResolver
{
    public function resolveFromPackageComposerJson(string $vendorFile, string $vendorDirName = 'vendor'): string
    {
        $packageComposerJsonFilePath = $this->getPackageComposerJsonFilePath($vendorFile, $vendorDirName);

        $composerJson = FileSystem::loadFileToJson($packageComposerJsonFilePath);
        if (! isset($composerJson['name'])) {
            throw new ShouldNotHappenException();
        }

        return $composerJson['name'];
    }

    public function resolveFromVendorDirectory(string $vendorFile, string $vendorDirName = 'vendor'): string
    {
        $vendorPackageDirectory = PathResolver::resolveVendorDirectory($vendorFile, $vendorDirName);

        return basename(dirname($vendorPackageDirectory)) . '/' . basename($vendorPackageDirectory);
    }

    private function getPackageComposerJsonFilePath(string $vendorFilePath, string $vendorDirName): string
    {
        $vendorPackageDirectory = PathResolver::resolveVendorDirectory($vendorFilePath, $vendorDirName);

        $packageComposerJsonFilePath = $vendorPackageDirectory . '/composer.json';
        if (! is_file($packageComposerJsonFilePath)) {
            throw new ShouldNotHappenException(
                sprintf('Composer file "%s" was not found', $packageComposerJsonFilePath)
            );
        }

        return $packageComposerJsonFilePath;
    }
}
