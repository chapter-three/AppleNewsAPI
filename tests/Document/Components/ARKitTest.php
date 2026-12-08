<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Components\ARKit.
 */

/**
 * Tests for the ARKit class.
 */
class ARKitTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Components\ARKit('caption value', 'https://example.com/a');

    // Required properties.
    $expected = '{"role":"arkit","caption":"caption value","URL":"https://example.com/a"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setAccessibilityCaption('accessibilityCaption value'));
    $this->assertSame($obj, $obj->setExplicitContent(TRUE));
    $expected = '{"role":"arkit","caption":"caption value","URL":"https://example.com/a","accessibilityCaption":"accessibilityCaption value","explicitContent":true}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
