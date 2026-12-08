<?php

/**
 * @file
 * Layout example: a photo essay.
 *
 * A full-width lead photo, a swipeable gallery, a mosaic, and a two-column
 * row that pairs a photograph with text.
 *
 *   php examples/layouts/photo-essay.php
 *
 * bundle:// URLs refer to image files posted together with article.json.
 */

require __DIR__ . '/../../vendor/autoload.php';

use ChapterThree\AppleNewsAPI\Document;
use ChapterThree\AppleNewsAPI\Document\Components\Body;
use ChapterThree\AppleNewsAPI\Document\Components\Caption;
use ChapterThree\AppleNewsAPI\Document\Components\Container;
use ChapterThree\AppleNewsAPI\Document\Components\Gallery;
use ChapterThree\AppleNewsAPI\Document\Components\Heading;
use ChapterThree\AppleNewsAPI\Document\Components\Mosaic;
use ChapterThree\AppleNewsAPI\Document\Components\Photo;
use ChapterThree\AppleNewsAPI\Document\Components\Title;
use ChapterThree\AppleNewsAPI\Document\GalleryItem;
use ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout;
use ChapterThree\AppleNewsAPI\Document\Layouts\Layout;
use ChapterThree\AppleNewsAPI\Document\Margin;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\DocumentStyle;

// A 12 column grid gives finer control over side-by-side placement.
$layout = new Layout(12, 1024);
$layout->setMargin(50)->setGutter(20);

$document = new Document('photo-essay', 'A Year on the Coast', 'en', $layout);
$document->setDocumentStyle(new DocumentStyle('#111111'));

$document
  ->addComponentLayout('fullBleedLayout', (new ComponentLayout())
    ->setColumnStart(0)
    ->setColumnSpan(12)
    ->setIgnoreDocumentMargin(TRUE)
    ->setMargin(new Margin(0, 20)))
  ->addComponentLayout('textLayout', (new ComponentLayout())
    ->setColumnStart(2)
    ->setColumnSpan(8)
    ->setMargin(new Margin(15, 15)))
  ->addComponentLayout('galleryLayout', (new ComponentLayout())
    ->setColumnStart(0)
    ->setColumnSpan(12)
    ->setMargin(new Margin(25, 25)))
  // Two halves of a row: photo on the left, text on the right.
  ->addComponentLayout('rowLayout', (new ComponentLayout())
    ->setColumnStart(0)
    ->setColumnSpan(12)
    ->setMargin(new Margin(25, 25)))
  ->addComponentLayout('leftHalfLayout', (new ComponentLayout())
    ->setColumnStart(0)
    ->setColumnSpan(6))
  ->addComponentLayout('rightHalfLayout', (new ComponentLayout())
    ->setColumnStart(6)
    ->setColumnSpan(6));

$document->addComponentStyle('panelStyle', (new ComponentStyle())
  ->setBackgroundColor('#1E1E1E'));

$document
  ->addComponentTextStyle('default', (new ComponentTextStyle())
    ->setFontName('HelveticaNeue-Light')
    ->setFontSize(17)
    ->setLineHeight(25)
    ->setTextColor('#E6E6E6'))
  ->addComponentTextStyle('titleStyle', (new ComponentTextStyle())
    ->setFontName('HelveticaNeue-Thin')
    ->setFontSize(52)
    ->setLineHeight(56)
    ->setTextAlignment('center')
    ->setTextColor('#FFFFFF'))
  ->addComponentTextStyle('headingStyle', (new ComponentTextStyle())
    ->setFontName('HelveticaNeue-Bold')
    ->setFontSize(22)
    ->setTextColor('#FFFFFF'))
  ->addComponentTextStyle('captionStyle', (new ComponentTextStyle())
    ->setFontName('HelveticaNeue-Italic')
    ->setFontSize(13)
    ->setTextAlignment('center')
    ->setTextColor('#9A9A9A'));

$document
  ->addComponent((new Photo('bundle://lead.jpg'))
    ->setLayout('fullBleedLayout')
    ->setAccessibilityCaption('Waves breaking on a rocky shore at dusk.'))
  ->addComponent((new Title('A Year on the Coast'))
    ->setLayout('textLayout')
    ->setTextStyle('titleStyle'))
  ->addComponent((new Body('Twelve months, one stretch of shoreline. Swipe through the seasons below.'))
    ->setLayout('textLayout'));

// A gallery shows one image at a time and is swiped horizontally.
$document->addComponent((new Gallery([
  (new GalleryItem('bundle://spring.jpg'))->setCaption('Spring: sea thrift on the cliffs.'),
  (new GalleryItem('bundle://summer.jpg'))->setCaption('Summer: the harbour at noon.'),
  (new GalleryItem('bundle://autumn.jpg'))->setCaption('Autumn: the first storms.'),
  (new GalleryItem('bundle://winter.jpg'))->setCaption('Winter: frost on the dunes.'),
]))->setLayout('galleryLayout'));

$document->addComponent((new Caption('Four seasons at the same headland.'))
  ->setLayout('textLayout')
  ->setTextStyle('captionStyle'));

// A photo and text side by side. Components inside a container are laid out
// on the container's own columns.
$row = new Container('wildlife-row');
$row
  ->setLayout('rowLayout')
  ->setStyle('panelStyle')
  ->addComponent((new Photo('bundle://seal.jpg'))
    ->setLayout('leftHalfLayout'))
  ->addComponent((new Container())
    ->setLayout('rightHalfLayout')
    ->addComponent((new Heading('The residents'))
      ->setTextStyle('headingStyle'))
    ->addComponent(new Body('Grey seals haul out on the skerries from September. Keep your distance and they will ignore you.')));
$document->addComponent($row);

// A mosaic tiles all of its images in a grid.
$document->addComponent((new Mosaic([
  new GalleryItem('bundle://detail-1.jpg'),
  new GalleryItem('bundle://detail-2.jpg'),
  new GalleryItem('bundle://detail-3.jpg'),
  new GalleryItem('bundle://detail-4.jpg'),
  new GalleryItem('bundle://detail-5.jpg'),
]))->setLayout('galleryLayout'));

print json_encode(json_decode($document->json()), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
