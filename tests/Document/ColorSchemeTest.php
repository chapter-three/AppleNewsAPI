<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\ColorScheme.
 */

/**
 * Tests for the ColorScheme class.
 */
class ColorSchemeTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\ColorScheme();

    // Required properties.
    $expected = '{}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setAutomaticDarkModeEnabled(TRUE));
    $expected = '{"automaticDarkModeEnabled":true}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
