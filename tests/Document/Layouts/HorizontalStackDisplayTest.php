<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Layouts\HorizontalStackDisplay.
 */

/**
 * Tests for the HorizontalStackDisplay class.
 */
class HorizontalStackDisplayTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Layouts\HorizontalStackDisplay();

    // Required properties.
    $expected = '{"type":"horizontal_stack"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
