<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\MapItem.
 */

/**
 * Tests for the MapItem class.
 */
class MapItemTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\MapItem(1.5, 1.5);

    // Required properties.
    $expected = '{"latitude":1.5,"longitude":1.5}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setCaption('caption value'));
    $expected = '{"latitude":1.5,"longitude":1.5,"caption":"caption value"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
