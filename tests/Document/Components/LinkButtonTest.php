<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Components\LinkButton.
 */

/**
 * Tests for the LinkButton class.
 */
class LinkButtonTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Components\LinkButton('https://example.com/a');

    // Required properties.
    $expected = '{"role":"link_button","URL":"https://example.com/a"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setAccessibilityLabel('accessibilityLabel value'));
    $this->assertSame($obj, $obj->setText('text value'));
    $this->assertSame($obj, $obj->setTextStyle(new \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle()));
    $expected = '{"role":"link_button","URL":"https://example.com/a","accessibilityLabel":"accessibilityLabel value","text":"text value","textStyle":{}}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
