<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Layouts\CollectionDisplay.
 */

/**
 * Tests for the CollectionDisplay class.
 */
class CollectionDisplayTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Layouts\CollectionDisplay();

    // Required properties.
    $expected = '{"type":"collection"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setAlignment('left'));
    $this->assertSame($obj, $obj->setDistribution('wide'));
    $this->assertSame($obj, $obj->setGutter('10vw'));
    $this->assertSame($obj, $obj->setMaximumWidth('10vw'));
    $this->assertSame($obj, $obj->setMinimumWidth('10vw'));
    $this->assertSame($obj, $obj->setRowSpacing('10vw'));
    $this->assertSame($obj, $obj->setVariableSizing(TRUE));
    $this->assertSame($obj, $obj->setWidows('equalize'));
    $expected = '{"type":"collection","alignment":"left","distribution":"wide","gutter":"10vw","maximumWidth":"10vw","minimumWidth":"10vw","rowSpacing":"10vw","variableSizing":true,"widows":"equalize"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Test validation.
    @$obj->setAlignment('invalid value');
    $this->assertSame('left', $obj->getAlignment());

  }

}
