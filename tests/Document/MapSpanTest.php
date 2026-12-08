<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\MapSpan.
 */

/**
 * Tests for the MapSpan class.
 */
class MapSpanTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\MapSpan(1.5, 1.5);

    // Required properties.
    $expected = '{"latitudeDelta":1.5,"longitudeDelta":1.5}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
