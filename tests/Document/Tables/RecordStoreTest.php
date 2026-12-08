<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Tables\RecordStore.
 */

/**
 * Tests for the RecordStore class.
 */
class RecordStoreTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Tables\RecordStore(array(new \ChapterThree\AppleNewsAPI\Document\Tables\DataDescriptor('string', 'key value', new \ChapterThree\AppleNewsAPI\Document\FormattedText('text value'))), array(array('name' => 'value')));

    // Required properties.
    $expected = '{"descriptors":[{"dataType":"string","key":"key value","label":{"type":"formatted_text","text":"text value"}}],"records":[{"name":"value"}]}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
