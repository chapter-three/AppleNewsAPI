<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\ComponentTextStyle.
 */

use ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\DropCapStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\TextStyle;

/**
 * Tests for the ComponentLayout class.
 */
class ComponentTextStyleTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new ComponentTextStyle();

    $json = '{}';
    $this->assertEquals($json, $obj->json());

    // Optional properties.
    $json = '{"dropCapStyle":{"numberOfLines":3},"linkStyle":{}}';

    $obj->setDropCapStyle(new DropCapStyle(3))
      ->setLinkStyle(new TextStyle());
    $this->assertJsonStringEqualsJsonString($json, $obj->json());

    $json = '{"dropCapStyle":{"numberOfLines":3},"linkStyle":{},"textAlignment":"right","lineHeight":14,"hyphenation":true}';

    $obj->setTextAlignment('right')
      ->setLineHeight(14)
      ->setHyphenation(TRUE);
    $this->assertJsonStringEqualsJsonString($json, $obj->json());

    // Paragraph properties.
    $obj = new ComponentTextStyle();
    $obj->setFirstLineIndent(2)
      ->setFontScaling(FALSE)
      ->setHangingPunctuation(TRUE)
      ->setParagraphSpacingAfter(10)
      ->setParagraphSpacingBefore(12);
    $json = '{"firstLineIndent":2,"fontScaling":false,"hangingPunctuation":true,"paragraphSpacingAfter":10,"paragraphSpacingBefore":12}';
    $this->assertJsonStringEqualsJsonString($json, $obj->json());

    // linkStyle given as an array of TextStyle properties.
    $obj = new ComponentTextStyle();
    $obj->setLinkStyle(['textColor' => '#FF0000', 'fontName' => 'Helvetica']);
    $this->assertInstanceOf('ChapterThree\\AppleNewsAPI\\Document\\Styles\\TextStyle', $obj->getLinkStyle());
    $json = '{"linkStyle":{"textColor":"#FF0000","fontName":"Helvetica"}}';
    $this->assertJsonStringEqualsJsonString($json, $obj->json());

  }

}
