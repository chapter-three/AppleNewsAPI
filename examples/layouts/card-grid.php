<?php

/**
 * @file
 * Layout example: a responsive grid of cards with Dark Mode styles.
 *
 * Cards are laid out by a collection display that wraps them into rows, each
 * card links to another article, and conditional properties adapt the page
 * to narrow screens and to Dark Mode.
 *
 *   php examples/layouts/card-grid.php
 *
 * Needs Apple News Format 1.10 or later (collection display 1.7, corner
 * masks and conditionals 1.9, component shadows 1.10); the library's default
 * version covers it.
 */

require __DIR__ . '/../../vendor/autoload.php';

use ChapterThree\AppleNewsAPI\Document;
use ChapterThree\AppleNewsAPI\Document\Additions\ComponentLink;
use ChapterThree\AppleNewsAPI\Document\Components\Body;
use ChapterThree\AppleNewsAPI\Document\Components\Container;
use ChapterThree\AppleNewsAPI\Document\Components\Heading;
use ChapterThree\AppleNewsAPI\Document\Components\Photo;
use ChapterThree\AppleNewsAPI\Document\Components\Title;
use ChapterThree\AppleNewsAPI\Document\Conditionals\Condition;
use ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalComponentLayout;
use ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalComponentStyle;
use ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalComponentTextStyle;
use ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalDocumentStyle;
use ChapterThree\AppleNewsAPI\Document\Layouts\CollectionDisplay;
use ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout;
use ChapterThree\AppleNewsAPI\Document\Layouts\Layout;
use ChapterThree\AppleNewsAPI\Document\Layouts\Padding;
use ChapterThree\AppleNewsAPI\Document\Margin;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentShadow;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\CornerMask;
use ChapterThree\AppleNewsAPI\Document\Styles\DocumentStyle;

$cards = [
  ['Five Trails for Spring', 'Short walks with long views.', 'bundle://trails.jpg', 'https://apple.news/AT6kNQslCQy6EE4bF8hpOoQ'],
  ['What to Pack', 'A checklist for a day on the hill.', 'bundle://pack.jpg', 'https://apple.news/AT6kNQslCQy6EE4bF8hpOoQ'],
  ['Reading the Weather', 'Clouds, wind and when to turn back.', 'bundle://weather.jpg', 'https://apple.news/AT6kNQslCQy6EE4bF8hpOoQ'],
  ['After the Walk', 'Where to eat near the trailhead.', 'bundle://food.jpg', 'https://apple.news/AT6kNQslCQy6EE4bF8hpOoQ'],
];

$dark = (new Condition())->setPreferredColorScheme('dark');
$narrow = (new Condition())->setMaxViewportWidth(500);

$layout = new Layout(12, 1024);
$layout->setMargin(40)->setGutter(20);

$document = new Document('card-grid', 'Weekend Guide', 'en', $layout);

// Page background, switched in Dark Mode.
$document->setDocumentStyle((new DocumentStyle('#F2F2F7'))
  ->addConditional((new ConditionalDocumentStyle($dark))->setBackgroundColor('#000000')));

$document
  ->addComponentLayout('titleLayout', (new ComponentLayout())
    ->setColumnStart(0)
    ->setColumnSpan(12)
    ->setMargin(new Margin(30, 20)))
  ->addComponentLayout('gridLayout', (new ComponentLayout())
    ->setColumnStart(0)
    ->setColumnSpan(12)
    ->setMargin(new Margin(10, 40)))
  // Each card asks for at least 280 points; the collection display fits as
  // many per row as the screen allows. On narrow screens a card fills the row.
  ->addComponentLayout('cardLayout', (new ComponentLayout())
    ->setMinimumWidth(280)
    ->setMaximumWidth(460)
    ->addConditional((new ConditionalComponentLayout($narrow))->setMinimumWidth('100cw')))
  ->addComponentLayout('cardTextLayout', (new ComponentLayout())
    ->setPadding((new Padding())->setTop(12)->setBottom(16)->setLeft(16)->setRight(16)));

$document->addComponentStyle('cardStyle', (new ComponentStyle())
  ->setBackgroundColor('#FFFFFF')
  ->setMask((new CornerMask())->setRadius(12)->setCurve('continuous'))
  ->setShadow((new ComponentShadow('#00000033', 12))->setOpacity(0.4))
  ->addConditional((new ConditionalComponentStyle($dark))->setBackgroundColor('#1C1C1E')));

$document
  ->addComponentTextStyle('default', (new ComponentTextStyle())
    ->setFontName('HelveticaNeue')
    ->setFontSize(15)
    ->setLineHeight(21)
    ->setTextColor('#3C3C43')
    ->addConditional((new ConditionalComponentTextStyle($dark))->setTextColor('#EBEBF5')))
  ->addComponentTextStyle('titleStyle', (new ComponentTextStyle())
    ->setFontName('HelveticaNeue-Bold')
    ->setFontSize(40)
    ->setTextColor('#000000')
    ->addConditional((new ConditionalComponentTextStyle($dark))->setTextColor('#FFFFFF')))
  ->addComponentTextStyle('cardHeadingStyle', (new ComponentTextStyle())
    ->setFontName('HelveticaNeue-Medium')
    ->setFontSize(19)
    ->setLineHeight(24)
    ->setTextColor('#000000')
    ->addConditional((new ConditionalComponentTextStyle($dark))->setTextColor('#FFFFFF')));

$document->addComponent((new Title('Weekend Guide'))
  ->setLayout('titleLayout')
  ->setTextStyle('titleStyle'));

// The grid: a container whose children wrap into rows.
$grid = new Container('grid');
$grid
  ->setLayout('gridLayout')
  ->setContentDisplay((new CollectionDisplay())
    ->setGutter(20)
    ->setRowSpacing(20)
    ->setAlignment('left')
    ->setDistribution('wide')
    ->setWidows('equalize'));

foreach ($cards as [$heading, $summary, $image, $url]) {
  $text = new Container();
  $text
    ->setLayout('cardTextLayout')
    ->addComponent((new Heading($heading))->setTextStyle('cardHeadingStyle'))
    ->addComponent(new Body($summary));

  $card = new Container();
  $card
    ->setLayout('cardLayout')
    ->setStyle('cardStyle')
    // Tapping anywhere on the card opens the linked article.
    ->addAddition(new ComponentLink($url))
    ->addComponent(new Photo($image))
    ->addComponent($text);

  $grid->addComponent($card);
}

$document->addComponent($grid);

print json_encode(json_decode($document->json()), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
