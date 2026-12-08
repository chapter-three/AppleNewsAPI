<?php

/**
 * @file
 * Layout example: full-bleed hero image with the title on top of it.
 *
 * A header container is filled with an image, ignores the document margin
 * and scales with a parallax effect as the reader scrolls. The body opens
 * with a drop cap and a photo floats beside the text.
 *
 *   php examples/layouts/hero-header.php
 *
 * bundle:// URLs refer to image files posted together with article.json.
 */

require __DIR__ . '/../../vendor/autoload.php';

use ChapterThree\AppleNewsAPI\Document;
use ChapterThree\AppleNewsAPI\Document\Anchor;
use ChapterThree\AppleNewsAPI\Document\Animations\Scenes\ParallaxScaleHeader;
use ChapterThree\AppleNewsAPI\Document\Components\Body;
use ChapterThree\AppleNewsAPI\Document\Components\Byline;
use ChapterThree\AppleNewsAPI\Document\Components\Caption;
use ChapterThree\AppleNewsAPI\Document\Components\Header;
use ChapterThree\AppleNewsAPI\Document\Components\Photo;
use ChapterThree\AppleNewsAPI\Document\Components\Section;
use ChapterThree\AppleNewsAPI\Document\Components\Title;
use ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout;
use ChapterThree\AppleNewsAPI\Document\Layouts\Layout;
use ChapterThree\AppleNewsAPI\Document\Margin;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\DropCapStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\Fills\ImageFill;

$layout = new Layout(7, 1024);
$layout->setMargin(60)->setGutter(20);

$document = new Document('hero-header', 'Into the Mountains', 'en', $layout);

$document
  // The hero spans every column, bleeds to the screen edges and is at least
  // half the viewport tall.
  ->addComponentLayout('heroLayout', (new ComponentLayout())
    ->setColumnStart(0)
    ->setColumnSpan(7)
    ->setIgnoreDocumentMargin(TRUE)
    ->setMinimumHeight('50vh'))
  ->addComponentLayout('heroTitleLayout', (new ComponentLayout())
    ->setColumnStart(0)
    ->setColumnSpan(7)
    ->setMargin(new Margin(30, 30)))
  ->addComponentLayout('bodyLayout', (new ComponentLayout())
    ->setColumnStart(0)
    ->setColumnSpan(7)
    ->setMargin(new Margin(20, 20)))
  // The inline photo takes the right three columns; body text wraps it.
  ->addComponentLayout('sidePhotoLayout', (new ComponentLayout())
    ->setColumnStart(4)
    ->setColumnSpan(3)
    ->setMargin(new Margin(10, 10)));

$document
  ->addComponentStyle('heroStyle', (new ComponentStyle())
    ->setFill((new ImageFill('bundle://hero.jpg'))
      ->setFillMode('cover')
      ->setVerticalAlignment('center')));

$document
  ->addComponentTextStyle('default', (new ComponentTextStyle())
    ->setFontName('Georgia')
    ->setFontSize(18)
    ->setLineHeight(27)
    ->setTextColor('#1A1A1A'))
  ->addComponentTextStyle('heroTitleStyle', (new ComponentTextStyle())
    ->setFontName('HelveticaNeue-CondensedBlack')
    ->setFontSize(64)
    ->setLineHeight(64)
    ->setTextAlignment('center')
    ->setTextColor('#FFFFFF'))
  ->addComponentTextStyle('heroBylineStyle', (new ComponentTextStyle())
    ->setFontName('HelveticaNeue-Medium')
    ->setFontSize(14)
    ->setTextAlignment('center')
    ->setTextColor('#FFFFFF'))
  ->addComponentTextStyle('dropCapStyle', (new ComponentTextStyle())
    ->setDropCapStyle((new DropCapStyle(3))
      ->setNumberOfCharacters(1)
      ->setFontName('Georgia-Bold')
      ->setTextColor('#B5121B')))
  ->addComponentTextStyle('captionStyle', (new ComponentTextStyle())
    ->setFontName('HelveticaNeue')
    ->setFontSize(12)
    ->setTextColor('#777777'));

// Title and byline sit at the bottom of the hero image.
$header = new Header('hero');
$header
  ->setLayout('heroLayout')
  ->setStyle('heroStyle')
  ->addComponent((new Title('Into the Mountains'))
    ->setLayout('heroTitleLayout')
    ->setTextStyle('heroTitleStyle')
    ->setAnchor(new Anchor('bottom')))
  ->addComponent((new Byline('Words and photographs by Sam Rivera'))
    ->setLayout('heroTitleLayout')
    ->setTextStyle('heroBylineStyle')
    ->setAnchor(new Anchor('bottom')));

// A section whose scene scales the header image while scrolling. The scene
// applies to the section's first child, which must be a header.
$section = new Section('story');
$section
  ->setScene(new ParallaxScaleHeader())
  ->addComponent($header)
  ->addComponent((new Body('The trail starts where the road ends. This opening paragraph uses a three-line drop cap.', 'opening'))
    ->setLayout('bodyLayout')
    ->setTextStyle('dropCapStyle'))
  // Anchor the photo to the top of the next paragraph so the text flows
  // around it.
  ->addComponent((new Photo('bundle://ridge.jpg'))
    ->setLayout('sidePhotoLayout')
    ->setCaption('The ridge at first light.')
    ->setAnchor((new Anchor('top'))->setTargetComponentIdentifier('second')))
  ->addComponent((new Body('By mid-morning the cloud had lifted. On wide screens this paragraph wraps around the photograph to its right.', 'second'))
    ->setLayout('bodyLayout'))
  ->addComponent((new Caption('Photograph: Sam Rivera'))
    ->setLayout('bodyLayout')
    ->setTextStyle('captionStyle'));

$document->addComponent($section);

print json_encode(json_decode($document->json()), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
