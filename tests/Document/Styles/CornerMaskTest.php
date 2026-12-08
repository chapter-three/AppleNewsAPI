<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Styles\CornerMask.
 */

/**
 * Tests for the CornerMask class.
 */
class CornerMaskTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Styles\CornerMask();

    // Required properties.
    $expected = '{}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setBottomLeft(TRUE));
    $this->assertSame($obj, $obj->setBottomRight(TRUE));
    $this->assertSame($obj, $obj->setCurve('circular'));
    $this->assertSame($obj, $obj->setRadius('10vw'));
    $this->assertSame($obj, $obj->setTopLeft(TRUE));
    $this->assertSame($obj, $obj->setTopRight(TRUE));
    $this->assertSame($obj, $obj->setType('corners'));
    $expected = '{"bottomLeft":true,"bottomRight":true,"curve":"circular","radius":"10vw","topLeft":true,"topRight":true,"type":"corners"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Test validation.
    @$obj->setCurve('invalid value');
    $this->assertSame('circular', $obj->getCurve());

  }

}
