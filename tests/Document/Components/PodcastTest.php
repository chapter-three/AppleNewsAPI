<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Components\Podcast.
 */

/**
 * Tests for the Podcast class.
 */
class PodcastTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Components\Podcast('https://example.com/a');

    // Required properties.
    $expected = '{"role":"podcast","URL":"https://example.com/a"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setOrientation('horizontal'));
    $this->assertSame($obj, $obj->setTheme('light'));
    $expected = '{"role":"podcast","URL":"https://example.com/a","orientation":"horizontal","theme":"light"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Test validation.
    @$obj->setOrientation('invalid value');
    $this->assertSame('horizontal', $obj->getOrientation());

  }

}
