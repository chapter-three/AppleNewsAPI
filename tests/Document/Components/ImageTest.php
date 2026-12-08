<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Components\Image.
 */

use ChapterThree\AppleNewsAPI\Document;
use ChapterThree\AppleNewsAPI\Document\Components;
use ChapterThree\AppleNewsAPI\Document\Components\Image;

/**
 * A test class for Text.
 */
class ImageTestClass extends Image {

  /**
   * {@inheritdoc}
   */
  public function __construct($url, $identifier = NULL) {
    parent::__construct('logo', $url, $identifier);
  }

}

/**
 * Tests for the Image class.
 */
class ImageTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new ImageTestClass('bundle://test-image.jpg');

    // Optional properties.
    $expected = '{"role":"logo","URL":"bundle://test-image.jpg"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
