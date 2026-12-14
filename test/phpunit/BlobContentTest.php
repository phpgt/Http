<?php
namespace GT\Http\Test;

use GT\Http\Blob;
use PHPUnit\Framework\TestCase;

class BlobContentTest extends TestCase {
	public function testDefaultEndingsPreserveEveryByte():void {
		$bytes = "\x00\xff\r\n\x80\r\x01\n";
		$blob = new Blob([$bytes]);
		self::assertSame($bytes, $blob->getContent());
		self::assertSame(strlen($bytes), $blob->size);
	}

	public function testNativeEndingsNormalizeTextOnly():void {
		$binary = new Blob(["\x00\r\n\xff"]);
		$blob = new Blob(["one\r\ntwo\rthree\n", $binary], ["endings" => "native"]);
		self::assertSame("one" . PHP_EOL . "two" . PHP_EOL . "three" . PHP_EOL . "\x00\r\n\xff", $blob->getContent());
	}
}
