<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Components\Place.
 */

/**
 * Tests for the Place class.
 */
class PlaceTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Components\Place(1.5, 1.5);

    // Required properties.
    $expected = '{"role":"place","latitude":1.5,"longitude":1.5}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setAccessibilityCaption('accessibilityCaption value'));
    $this->assertSame($obj, $obj->setCaption('caption value'));
    $this->assertSame($obj, $obj->setMapType('standard'));
    $this->assertSame($obj, $obj->setSpan(new \ChapterThree\AppleNewsAPI\Document\MapSpan(1.5, 1.5)));
    $expected = '{"role":"place","latitude":1.5,"longitude":1.5,"accessibilityCaption":"accessibilityCaption value","caption":"caption value","mapType":"standard","span":{"latitudeDelta":1.5,"longitudeDelta":1.5}}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Test validation.
    @$obj->setMapType('invalid value');
    $this->assertSame('standard', $obj->getMapType());

  }

}
