<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Components\ArticleLink.
 */

/**
 * Tests for the ArticleLink class.
 */
class ArticleLinkTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Components\ArticleLink();

    // Required properties.
    $expected = '{"role":"article_link"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setArticleIdentifier('articleIdentifier value'));
    $expected = '{"role":"article_link","articleIdentifier":"articleIdentifier value"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
