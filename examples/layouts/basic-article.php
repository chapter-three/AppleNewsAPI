<?php

/**
 * @file
 * Layout example: a simple single-column article.
 *
 * Title, byline, intro and body text in a centred reading column, with a
 * divider and a pull quote. Run it to print the article.json:
 *
 *   php examples/layouts/basic-article.php
 */

require __DIR__ . '/../../vendor/autoload.php';

use ChapterThree\AppleNewsAPI\Document;
use ChapterThree\AppleNewsAPI\Document\Components\Body;
use ChapterThree\AppleNewsAPI\Document\Components\Byline;
use ChapterThree\AppleNewsAPI\Document\Components\Divider;
use ChapterThree\AppleNewsAPI\Document\Components\Intro;
use ChapterThree\AppleNewsAPI\Document\Components\Pullquote;
use ChapterThree\AppleNewsAPI\Document\Components\Title;
use ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout;
use ChapterThree\AppleNewsAPI\Document\Layouts\Layout;
use ChapterThree\AppleNewsAPI\Document\Margin;
use ChapterThree\AppleNewsAPI\Document\Metadata;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\StrokeStyle;

// A 7 column grid, 1024 points wide. Text sits in the middle 5 columns.
$layout = new Layout(7, 1024);
$layout->setMargin(70)->setGutter(40);

$document = new Document('basic-article', 'A Simple Article', 'en', $layout);

// Named layouts, referenced by components below.
$document
  ->addComponentLayout('headerLayout', (new ComponentLayout())
    ->setColumnStart(1)
    ->setColumnSpan(5)
    ->setMargin(new Margin(40, 10)))
  ->addComponentLayout('bodyLayout', (new ComponentLayout())
    ->setColumnStart(1)
    ->setColumnSpan(5)
    ->setMargin(new Margin(15, 15)))
  ->addComponentLayout('dividerLayout', (new ComponentLayout())
    ->setColumnStart(2)
    ->setColumnSpan(3)
    ->setMargin(new Margin(20, 20)));

// Named text styles. "default" applies to every text component.
$document
  ->addComponentTextStyle('default', (new ComponentTextStyle())
    ->setFontName('Georgia')
    ->setFontSize(18)
    ->setLineHeight(26)
    ->setTextColor('#222222'))
  ->addComponentTextStyle('titleStyle', (new ComponentTextStyle())
    ->setFontName('HelveticaNeue-Bold')
    ->setFontSize(42)
    ->setLineHeight(46)
    ->setTextColor('#000000'))
  ->addComponentTextStyle('bylineStyle', (new ComponentTextStyle())
    ->setFontName('HelveticaNeue')
    ->setFontSize(13)
    ->setTextColor('#888888')
    ->setTextTransform('uppercase'))
  ->addComponentTextStyle('introStyle', (new ComponentTextStyle())
    ->setFontName('Georgia-Italic')
    ->setFontSize(22)
    ->setLineHeight(30))
  ->addComponentTextStyle('pullquoteStyle', (new ComponentTextStyle())
    ->setFontName('Georgia-Bold')
    ->setFontSize(28)
    ->setLineHeight(34)
    ->setTextAlignment('center')
    ->setTextColor('#B5121B'));

$document
  ->addComponent((new Title('A Simple Article'))
    ->setLayout('headerLayout')
    ->setTextStyle('titleStyle'))
  ->addComponent((new Byline('By Jane Doe | March 3, 2026'))
    ->setLayout('bodyLayout')
    ->setTextStyle('bylineStyle'))
  ->addComponent((new Intro('A short standfirst that summarises the story and draws the reader in.'))
    ->setLayout('bodyLayout')
    ->setTextStyle('introStyle'))
  ->addComponent((new Divider())
    ->setLayout('dividerLayout')
    ->setStroke((new StrokeStyle())->setColor('#DDDDDD')->setWidth(1)))
  ->addComponent((new Body('The first paragraph of the article body. Text components take plain text, Markdown or HTML.'))
    ->setLayout('bodyLayout'))
  ->addComponent((new Pullquote('A pull quote breaks up long passages of text.'))
    ->setLayout('bodyLayout')
    ->setTextStyle('pullquoteStyle'))
  ->addComponent((new Body("A second paragraph with **bold** and *italic* text, and a [link](https://www.apple.com/apple-news/)."))
    ->setFormat('markdown')
    ->setLayout('bodyLayout'));

$document->setMetadata((new Metadata())
  ->addAuthor('Jane Doe')
  ->setExcerpt('A short standfirst that summarises the story.')
  ->setDatePublished('2026-03-03T09:00:00Z'));

print json_encode(json_decode($document->json()), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
