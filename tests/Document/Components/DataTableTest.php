<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Components\DataTable.
 */

/**
 * Tests for the DataTable class.
 */
class DataTableTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Components\DataTable(new \ChapterThree\AppleNewsAPI\Document\Tables\RecordStore(array(new \ChapterThree\AppleNewsAPI\Document\Tables\DataDescriptor('string', 'key value', new \ChapterThree\AppleNewsAPI\Document\FormattedText('text value'))), array(array('name' => 'value'))));

    // Required properties.
    $expected = '{"role":"datatable","data":{"descriptors":[{"dataType":"string","key":"key value","label":{"type":"formatted_text","text":"text value"}}],"records":[{"name":"value"}]}}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setDataOrientation('horizontal'));
    $this->assertSame($obj, $obj->setShowDescriptorLabels(TRUE));
    $this->assertSame($obj, $obj->setSortBy(array(new \ChapterThree\AppleNewsAPI\Document\Tables\DataTableSorting('descriptor value', 'ascending'))));
    $expected = '{"role":"datatable","data":{"descriptors":[{"dataType":"string","key":"key value","label":{"type":"formatted_text","text":"text value"}}],"records":[{"name":"value"}]},"dataOrientation":"horizontal","showDescriptorLabels":true,"sortBy":[{"descriptor":"descriptor value","direction":"ascending"}]}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Test validation.
    @$obj->setDataOrientation('invalid value');
    $this->assertSame('horizontal', $obj->getDataOrientation());

  }

}
