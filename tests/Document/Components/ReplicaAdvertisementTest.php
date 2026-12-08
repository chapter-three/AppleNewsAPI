<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Components\ReplicaAdvertisement.
 */

/**
 * Tests for the ReplicaAdvertisement class.
 */
class ReplicaAdvertisementTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Components\ReplicaAdvertisement('https://example.com/a');

    // Required properties.
    $expected = '{"role":"replica_advertisement","URL":"https://example.com/a"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setAccessibilityCaption('accessibilityCaption value'));
    $this->assertSame($obj, $obj->setAdditions(array(new \ChapterThree\AppleNewsAPI\Document\Additions\ComponentLink('https://example.com'))));
    $this->assertSame($obj, $obj->setCaption(new \ChapterThree\AppleNewsAPI\Document\CaptionDescriptor('caption text')));
    $this->assertSame($obj, $obj->setExplicitContent(TRUE));
    $expected = '{"role":"replica_advertisement","URL":"https://example.com/a","accessibilityCaption":"accessibilityCaption value","additions":[{"type":"link","URL":"https://example.com"}],"caption":{"text":"caption text"},"explicitContent":true}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
