<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalDocumentStyle.
 */

/**
 * Tests for the ConditionalDocumentStyle class.
 */
class ConditionalDocumentStyleTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalDocumentStyle((new \ChapterThree\AppleNewsAPI\Document\Conditionals\Condition())->setPlatform('ios'));

    // Required properties.
    $expected = '{"conditions":[{"platform":"ios"}]}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setBackgroundColor('#FF0000'));
    $expected = '{"conditions":[{"platform":"ios"}],"backgroundColor":"#FF0000"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
