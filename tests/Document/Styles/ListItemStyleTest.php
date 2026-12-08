<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Styles\ListItemStyle.
 */

/**
 * Tests for the ListItemStyle class.
 */
class ListItemStyleTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Styles\ListItemStyle('bullet');

    // Required properties.
    $expected = '{"type":"bullet"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setCharacter('character value'));
    $expected = '{"type":"bullet","character":"character value"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Test validation.
    @$obj->setType('invalid value');
    $this->assertSame('bullet', $obj->getType());

  }

}
