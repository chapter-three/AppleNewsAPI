<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Tables\DataDescriptor.
 */

/**
 * Tests for the DataDescriptor class.
 */
class DataDescriptorTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Tables\DataDescriptor('string', 'key value', new \ChapterThree\AppleNewsAPI\Document\FormattedText('text value'));

    // Required properties.
    $expected = '{"dataType":"string","key":"key value","label":{"type":"formatted_text","text":"text value"}}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setFormat(new \ChapterThree\AppleNewsAPI\Document\Tables\FloatDataFormat()));
    $this->assertSame($obj, $obj->setIdentifier('identifier value'));
    $expected = '{"dataType":"string","key":"key value","label":{"type":"formatted_text","text":"text value"},"format":{"type":"float"},"identifier":"identifier value"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Test validation.
    @$obj->setDataType('invalid value');
    $this->assertSame('string', $obj->getDataType());

  }

}
