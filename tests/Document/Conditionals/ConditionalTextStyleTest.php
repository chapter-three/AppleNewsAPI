<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalTextStyle.
 */

/**
 * Tests for the ConditionalTextStyle class.
 */
class ConditionalTextStyleTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalTextStyle((new \ChapterThree\AppleNewsAPI\Document\Conditionals\Condition())->setPlatform('ios'));

    // Required properties.
    $expected = '{"conditions":[{"platform":"ios"}]}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setBackgroundColor('#FF0000'));
    $this->assertSame($obj, $obj->setFontFamily('fontFamily value'));
    $this->assertSame($obj, $obj->setFontName('fontName value'));
    $this->assertSame($obj, $obj->setFontSize(2));
    $this->assertSame($obj, $obj->setFontStyle('normal'));
    $this->assertSame($obj, $obj->setFontWeight(500));
    $this->assertSame($obj, $obj->setFontWidth('ultra-compressed'));
    $this->assertSame($obj, $obj->setOrderedListItems(new \ChapterThree\AppleNewsAPI\Document\Styles\ListItemStyle('bullet')));
    $this->assertSame($obj, $obj->setStrikethrough(new \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle()));
    $this->assertSame($obj, $obj->setStroke(new \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle()));
    $this->assertSame($obj, $obj->setTextColor('#FF0000'));
    $this->assertSame($obj, $obj->setTextShadow(new \ChapterThree\AppleNewsAPI\Document\Styles\ShadowStyle('#000000', 5)));
    $this->assertSame($obj, $obj->setTextTransform('uppercase'));
    $this->assertSame($obj, $obj->setTracking(1.5));
    $this->assertSame($obj, $obj->setUnderline(new \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle()));
    $this->assertSame($obj, $obj->setUnorderedListItems(new \ChapterThree\AppleNewsAPI\Document\Styles\ListItemStyle('bullet')));
    $this->assertSame($obj, $obj->setVerticalAlignment('superscript'));
    $expected = '{"conditions":[{"platform":"ios"}],"backgroundColor":"#FF0000","fontFamily":"fontFamily value","fontName":"fontName value","fontSize":2,"fontStyle":"normal","fontWeight":500,"fontWidth":"ultra-compressed","orderedListItems":{"type":"bullet"},"strikethrough":{},"stroke":{},"textColor":"#FF0000","textShadow":{"color":"#000000","radius":5},"textTransform":"uppercase","tracking":1.5,"underline":{},"unorderedListItems":{"type":"bullet"},"verticalAlignment":"superscript"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Test validation.
    @$obj->setFontStyle('invalid value');
    $this->assertSame('normal', $obj->getFontStyle());

  }

}
