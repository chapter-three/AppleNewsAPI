<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Styles\ComponentShadowOffset.
 */

/**
 * Tests for the ComponentShadowOffset class.
 */
class ComponentShadowOffsetTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Styles\ComponentShadowOffset();

    // Required properties.
    $expected = '{}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setX('10vw'));
    $this->assertSame($obj, $obj->setY('10vw'));
    $expected = '{"x":"10vw","y":"10vw"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
