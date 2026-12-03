<?php // lint >= 8.4

namespace Bug15845;

use function PHPStan\Testing\assertType;

function example(): void
{
	$first = static fn () => [__FUNCTION__, __METHOD__];
	$second = static function () {
		return [__FUNCTION__, __METHOD__];
	};

	assertType("array{'{closure:Bug15845\\example():9}', '{closure:Bug15845\\example():9}'}", $first());
	assertType("array{'{closure:Bug15845\\example():10}', '{closure:Bug15845\\example():10}'}", $second());
}
