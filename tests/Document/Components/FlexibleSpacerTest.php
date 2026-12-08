<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Components\FlexibleSpacer.
 */

/**
 * Tests for the FlexibleSpacer class.
 */
class FlexibleSpacerTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Components\FlexibleSpacer();

    // Required properties.
    $expected = '{"role":"spacer"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
