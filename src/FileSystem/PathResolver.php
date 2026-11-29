<?php

declare(strict_types=1);

namespace Symplify\VendorPatches\FileSystem;

use Entropy\Utils\Regex;
use Symplify\VendorPatches\Exception\ShouldNotHappenException;
use Symplify\VendorPatches\Utils\FileSystemHelper;

final class PathResolver
{
    public static function resolveVendorDirectory(string $filePath, string $vendorDirName = 'vendor'): string
    {
        // @see https://regex101.com/r/ABxOlD/1
        $vendorPackageDirectoryRegex = '#^(?<vendor_package_directory>.*?' . preg_quote(
            $vendorDirName,
            '#'
        ) . '/[^/]+/[^/]+)#';

        $match = Regex::match(FileSystemHelper::normalizePath($filePath), $vendorPackageDirectoryRegex);
        if (! isset($match['vendor_package_directory'])) {
            throw new ShouldNotHappenException('Could not resolve vendor package directory');
        }

        return $match['vendor_package_directory'];
    }

    public static function getRelativeFilePathFromDirectory(string $filePath, string $directory): string
    {
        if (! is_dir($directory)) {
            throw new ShouldNotHappenException(sprintf('Directory "%s" was not found', $directory));
        }

        // get relative path from directory
        return Regex::replace($filePath, '#^' . preg_quote($directory, '#') . '#', '');
    }
}
