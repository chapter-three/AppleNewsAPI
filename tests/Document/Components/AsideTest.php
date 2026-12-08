<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Components\Aside.
 */

/**
 * Tests for the Aside class.
 */
class AsideTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Components\Aside();

    // Required properties.
    $expected = '{"role":"aside"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
