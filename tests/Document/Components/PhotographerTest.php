<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Components\Photographer.
 */

use ChapterThree\AppleNewsAPI\Document\Components\Photographer;

/**
 * Tests for the Photographer class.
 */
class PhotographerTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new Photographer('some photographer text.');

    $expected = '{"role":"photographer","text":"some photographer text."}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $obj->setIdentifier('photographer-1')->setFormat('html');
    $expected = '{"role":"photographer","text":"some photographer text.","identifier":"photographer-1","format":"html"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Text is required.
    $obj = new Photographer('');
    $this->assertFalse(@$obj->json());

  }

}
