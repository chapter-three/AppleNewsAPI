<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Components\Map.
 */

/**
 * Tests for the Map class.
 */
class MapTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Components\Map(1.5, 1.5);

    // Required properties.
    $expected = '{"role":"map","latitude":1.5,"longitude":1.5}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setAccessibilityCaption('accessibilityCaption value'));
    $this->assertSame($obj, $obj->setCaption('caption value'));
    $this->assertSame($obj, $obj->setItems(array(new \ChapterThree\AppleNewsAPI\Document\MapItem(1.5, 1.5))));
    $this->assertSame($obj, $obj->setMapType('standard'));
    $this->assertSame($obj, $obj->setSpan(new \ChapterThree\AppleNewsAPI\Document\MapSpan(1.5, 1.5)));
    $expected = '{"role":"map","latitude":1.5,"longitude":1.5,"accessibilityCaption":"accessibilityCaption value","caption":"caption value","items":[{"latitude":1.5,"longitude":1.5}],"mapType":"standard","span":{"latitudeDelta":1.5,"longitudeDelta":1.5}}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Test validation.
    @$obj->setMapType('invalid value');
    $this->assertSame('standard', $obj->getMapType());

  }

}
