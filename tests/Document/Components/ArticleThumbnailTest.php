<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Components\ArticleThumbnail.
 */

/**
 * Tests for the ArticleThumbnail class.
 */
class ArticleThumbnailTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Components\ArticleThumbnail();

    // Required properties.
    $expected = '{"role":"article_thumbnail"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setAccessibilityCaption('accessibilityCaption value'));
    $this->assertSame($obj, $obj->setAdditions(array(new \ChapterThree\AppleNewsAPI\Document\Additions\ComponentLink('https://example.com'))));
    $this->assertSame($obj, $obj->setArticleIdentifier('articleIdentifier value'));
    $this->assertSame($obj, $obj->setCaption(new \ChapterThree\AppleNewsAPI\Document\CaptionDescriptor('caption text')));
    $this->assertSame($obj, $obj->setExplicitContent(TRUE));
    $expected = '{"role":"article_thumbnail","accessibilityCaption":"accessibilityCaption value","additions":[{"type":"link","URL":"https://example.com"}],"articleIdentifier":"articleIdentifier value","caption":{"text":"caption text"},"explicitContent":true}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
