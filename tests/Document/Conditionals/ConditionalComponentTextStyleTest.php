<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalComponentTextStyle.
 */

/**
 * Tests for the ConditionalComponentTextStyle class.
 */
class ConditionalComponentTextStyleTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalComponentTextStyle((new \ChapterThree\AppleNewsAPI\Document\Conditionals\Condition())->setPlatform('ios'));

    // Required properties.
    $expected = '{"conditions":[{"platform":"ios"}]}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setBackgroundColor('#FF0000'));
    $this->assertSame($obj, $obj->setDropCapStyle(new \ChapterThree\AppleNewsAPI\Document\Styles\DropCapStyle(3)));
    $this->assertSame($obj, $obj->setFirstLineIndent(2));
    $this->assertSame($obj, $obj->setFontFamily('fontFamily value'));
    $this->assertSame($obj, $obj->setFontName('fontName value'));
    $this->assertSame($obj, $obj->setFontScaling(TRUE));
    $this->assertSame($obj, $obj->setFontSize(2));
    $this->assertSame($obj, $obj->setFontStyle('normal'));
    $this->assertSame($obj, $obj->setFontWeight(500));
    $this->assertSame($obj, $obj->setFontWidth('ultra-compressed'));
    $this->assertSame($obj, $obj->setHangingPunctuation(TRUE));
    $this->assertSame($obj, $obj->setHyphenation(TRUE));
    $this->assertSame($obj, $obj->setHyphenationMinimumCharactersAfter(2));
    $this->assertSame($obj, $obj->setHyphenationMinimumCharactersBefore(2));
    $this->assertSame($obj, $obj->setHyphenationMinimumWordLength(2));
    $this->assertSame($obj, $obj->setHyphenationZone(2));
    $this->assertSame($obj, $obj->setLineBalancing(TRUE));
    $this->assertSame($obj, $obj->setLineHeight(2));
    $this->assertSame($obj, $obj->setLinkStyle(new \ChapterThree\AppleNewsAPI\Document\Styles\TextStyle()));
    $this->assertSame($obj, $obj->setOrderedListItems(new \ChapterThree\AppleNewsAPI\Document\Styles\ListItemStyle('bullet')));
    $this->assertSame($obj, $obj->setParagraphSpacingAfter(2));
    $this->assertSame($obj, $obj->setParagraphSpacingBefore(2));
    $this->assertSame($obj, $obj->setStrikethrough(new \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle()));
    $this->assertSame($obj, $obj->setStroke(new \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle()));
    $this->assertSame($obj, $obj->setTextAlignment('left'));
    $this->assertSame($obj, $obj->setTextColor('#FF0000'));
    $this->assertSame($obj, $obj->setTextShadow(new \ChapterThree\AppleNewsAPI\Document\Styles\ShadowStyle('#000000', 5)));
    $this->assertSame($obj, $obj->setTextTransform('uppercase'));
    $this->assertSame($obj, $obj->setTracking(1.5));
    $this->assertSame($obj, $obj->setUnderline(new \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle()));
    $this->assertSame($obj, $obj->setUnorderedListItems(new \ChapterThree\AppleNewsAPI\Document\Styles\ListItemStyle('bullet')));
    $this->assertSame($obj, $obj->setVerticalAlignment('superscript'));
    $expected = '{"conditions":[{"platform":"ios"}],"backgroundColor":"#FF0000","dropCapStyle":{"numberOfLines":3},"firstLineIndent":2,"fontFamily":"fontFamily value","fontName":"fontName value","fontScaling":true,"fontSize":2,"fontStyle":"normal","fontWeight":500,"fontWidth":"ultra-compressed","hangingPunctuation":true,"hyphenation":true,"hyphenationMinimumCharactersAfter":2,"hyphenationMinimumCharactersBefore":2,"hyphenationMinimumWordLength":2,"hyphenationZone":2,"lineBalancing":true,"lineHeight":2,"linkStyle":{},"orderedListItems":{"type":"bullet"},"paragraphSpacingAfter":2,"paragraphSpacingBefore":2,"strikethrough":{},"stroke":{},"textAlignment":"left","textColor":"#FF0000","textShadow":{"color":"#000000","radius":5},"textTransform":"uppercase","tracking":1.5,"underline":{},"unorderedListItems":{"type":"bullet"},"verticalAlignment":"superscript"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Test validation.
    @$obj->setFontStyle('invalid value');
    $this->assertSame('normal', $obj->getFontStyle());

  }

}
