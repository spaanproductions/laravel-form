<?php

namespace SpaanProductions\LaravelForm\Tests\Unit;

use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;
use PHPUnit\Framework\TestCase;

/**
 * Compile-time deprecations, such as implicitly nullable parameters (PHP 8.4+), are
 * raised when a class file is compiled, before any test runs, so they never show up
 * as test failures. This lints every source file with all errors reported instead.
 */
class SourceDeprecationsTest extends TestCase
{
	public function testSourceFilesCompileWithoutDeprecations()
	{
		$root = dirname(__DIR__, 2);
		$files = [$root . '/helper/helpers.php'];

		foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/src')) as $file) {
			if ($file->getExtension() === 'php') {
				$files[] = $file->getPathname();
			}
		}

		foreach ($files as $file) {
			$output = [];
			exec(escapeshellarg(PHP_BINARY) . ' -d error_reporting=-1 -d display_errors=1 -l ' . escapeshellarg($file) . ' 2>&1', $output);

			$this->assertStringNotContainsString('Deprecated', implode("\n", $output), substr($file, strlen($root) + 1));
		}
	}
}
