<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\FormattedText.
 */

/**
 * Tests for the FormattedText class.
 */
class FormattedTextTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\FormattedText('text value');

    // Required properties.
    $expected = '{"type":"formatted_text","text":"text value"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setAdditions(array(new \ChapterThree\AppleNewsAPI\Document\Additions\LinkAddition('https://example.com', 0, 4))));
    $this->assertSame($obj, $obj->setFormat('html'));
    $this->assertSame($obj, $obj->setInlineTextStyles(array(new \ChapterThree\AppleNewsAPI\Document\Styles\InlineTextStyle(0, 5, 'style-name'))));
    $this->assertSame($obj, $obj->setTextStyle(new \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle()));
    $expected = '{"type":"formatted_text","text":"text value","additions":[{"type":"link","URL":"https://example.com","rangeStart":0,"rangeLength":4}],"format":"html","inlineTextStyles":[{"rangeStart":0,"rangeLength":5,"textStyle":"style-name"}],"textStyle":{}}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Test validation.
    @$obj->setFormat('invalid value');
    $this->assertSame('html', $obj->getFormat());

  }

}
