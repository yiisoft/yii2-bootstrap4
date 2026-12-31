<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

declare(strict_types=1);

namespace yiiunit\extensions\bootstrap4;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use yii\base\InvalidConfigException;
use yii\base\Widget;
use yii\bootstrap4\Accordion;
use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Breadcrumbs;
use yii\bootstrap4\Carousel;
use yii\bootstrap4\Dropdown;
use yii\bootstrap4\LinkPager;
use yii\bootstrap4\Nav;
use yii\bootstrap4\Progress;
use yii\bootstrap4\Tabs;
use yii\bootstrap4\ToggleButtonGroup;

#[Group('bootstrap4')]
final class InvalidWidgetConfigTest extends TestCase
{
    /** @return iterable<string, array{class-string<Widget>, array<string, mixed>, string}> */
    public static function invalidConfigurations(): iterable
    {
        yield 'missing accordion content' => [
            Accordion::class, ['items' => [['label' => 'Title']]], 'The "content" option is required.',
        ];
        yield 'invalid accordion content' => [
            Accordion::class, ['items' => [['label' => 'Title', 'content' => false]]], 'The "content" option should be',
        ];
        yield 'unknown layout' => [ActiveForm::class, ['layout' => 'grid'], 'Invalid layout type: grid'];
        yield 'missing breadcrumb label' => [
            Breadcrumbs::class, ['links' => [[]]], 'The "label" element is required for each link.',
        ];
        yield 'empty slide' => [Carousel::class, ['items' => [[]]], 'The "content" option is required.'];
        yield 'incomplete controls' => [Carousel::class, ['controls' => ['Prev']], 'The "controls" property must be'];
        foreach ([Dropdown::class, Nav::class, Tabs::class] as $widget) {
            yield $widget . ' missing label' => [$widget, ['items' => [[]]], "The 'label' option is required."];
        }
        yield 'missing pagination' => [LinkPager::class, [], 'The "pagination" property must be set.'];
        yield 'missing progress percentage' => [Progress::class, ['bars' => [[]]], "The 'percent' option is required."];
        yield 'unsupported input' => [
            ToggleButtonGroup::class, ['name' => 'choice', 'type' => 'text'], "Unsupported type 'text'",
        ];
    }

    /**
     * @param class-string<Widget> $widget
     * @param array<string, mixed> $config
     */
    #[DataProvider('invalidConfigurations')]
    public function testInvalidConfiguration(string $widget, array $config, string $message): void
    {
        $this->expectException(InvalidConfigException::class);
        $this->expectExceptionMessage($message);
        $widget::widget($config);
    }
}
