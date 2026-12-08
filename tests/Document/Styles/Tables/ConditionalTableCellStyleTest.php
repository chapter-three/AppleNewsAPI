<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Styles\Tables\ConditionalTableCellStyle.
 */

/**
 * Tests for the ConditionalTableCellStyle class.
 */
class ConditionalTableCellStyleTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\ConditionalTableCellStyle(array(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableCellSelector()));

    // Required properties.
    $expected = '{"selectors":[{}]}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setBackgroundColor('#FF0000'));
    $this->assertSame($obj, $obj->setBorder(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableBorder()));
    $this->assertSame($obj, $obj->setHeight('10vw'));
    $this->assertSame($obj, $obj->setHorizontalAlignment('left'));
    $this->assertSame($obj, $obj->setMinimumWidth('10vw'));
    $this->assertSame($obj, $obj->setPadding(new \ChapterThree\AppleNewsAPI\Document\Layouts\Padding()));
    $this->assertSame($obj, $obj->setTextStyle(new \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle()));
    $this->assertSame($obj, $obj->setVerticalAlignment('top'));
    $this->assertSame($obj, $obj->setWidth(2));
    $expected = '{"selectors":[{}],"backgroundColor":"#FF0000","border":{},"height":"10vw","horizontalAlignment":"left","minimumWidth":"10vw","padding":{},"textStyle":{},"verticalAlignment":"top","width":2}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Test validation.
    @$obj->setHorizontalAlignment('invalid value');
    $this->assertSame('left', $obj->getHorizontalAlignment());

  }

}
