<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

/**
 * @package yii2-bootstrap4
 * @author Simon Karlen <simi.albi@outlook.com>
 */

namespace yiiunit\extensions\bootstrap4;

use PHPUnit\Framework\Attributes\Group;
use yii\bootstrap4\Breadcrumbs;

#[Group('bootstrap4')]
class BreadcrumbsTest extends TestCase
{
    public function testRender(): void
    {
        Breadcrumbs::$counter = 0;
        $out = Breadcrumbs::widget([
            'homeLink' => ['label' => 'Home', 'url' => '#'],
            'links' => [
                ['label' => 'Library', 'url' => '#'],
                ['label' => 'Data']
            ]
        ]);

        $expected = <<<HTML
<nav aria-label="breadcrumb"><ol id="w0" class="breadcrumb"><li class="breadcrumb-item"><a href="#">Home</a></li>
<li class="breadcrumb-item"><a href="#">Library</a></li>
<li class="breadcrumb-item active" aria-current="page">Data</li>
</ol></nav>
HTML;


        $this->assertEqualsWithoutLE($expected, $out);
    }

    public function testEmptyLinks(): void
    {
        self::assertSame('', Breadcrumbs::widget());
    }

    public function testDefaultHomeLinkAndCustomTemplate(): void
    {
        $html = Breadcrumbs::widget(['links' => [
            ['label' => 'Catalog', 'template' => '<strong>{link}</strong>'],
            'A & B',
        ]]);
        self::assertStringContainsString('>Home</a>', $html);
        self::assertStringContainsString('<strong>Catalog</strong>', $html);
        self::assertStringContainsString('A &amp; B', $html);
    }
}
