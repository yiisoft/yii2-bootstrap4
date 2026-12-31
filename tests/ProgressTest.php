<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

declare(strict_types=1);

namespace yiiunit\extensions\bootstrap4;

use PHPUnit\Framework\Attributes\Depends;
use PHPUnit\Framework\Attributes\Group;
use yii\bootstrap4\Progress;

#[Group('bootstrap4')]
class ProgressTest extends TestCase
{
    public function testSimpleRender(): void
    {
        Progress::$counter = 0;
        $out = Progress::widget([
            'label' => 'Progress',
            'percent' => 25,
            'barOptions' => ['class' => 'bg-warning']
        ]);

        $expected = <<<HTML
<div id="w0" class="progress">
<div class="bg-warning progress-bar" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100" style="width: 25%;">Progress</div>
</div>
HTML;

        $this->assertEqualsWithoutLE($expected, $out);
    }

    public function testRender(): void
    {
        Progress::$counter = 0;
        $out = Progress::widget([
            'bars' => [
                ['label' => 'Progress', 'percent' => 25]
            ]
        ]);

        $expected = <<<HTML
<div id="w0" class="progress">
<div class="progress-bar" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100" style="width: 25%;">Progress</div>
</div>
HTML;

        $this->assertEqualsWithoutLE($expected, $out);
    }

    #[Depends('testRender')]
    public function testMultiple(): void
    {
        Progress::$counter = 0;
        $out = Progress::widget([
            'bars' => [
                ['label' => '', 'percent' => 15],
                ['label' => '', 'percent' => 30, 'options' => ['class' => ['bg-success']]],
                ['label' => '', 'percent' => 20, 'options' => ['class' => ['bg-info']]]
            ]
        ]);

        $expected = <<<HTML
<div id="w0" class="progress">
<div class="progress-bar" role="progressbar" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100" style="width: 15%;"></div>
<div class="bg-success progress-bar" role="progressbar" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100" style="width: 30%;"></div>
<div class="bg-info progress-bar" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100" style="width: 20%;"></div>
</div>
HTML;

        $this->assertEqualsWithoutLE($expected, $out);
    }

    /**
     * @see https://github.com/yiisoft/yii2-bootstrap4/issues/121
     */
    public function testRussianLocaleRendering(): void
    {
        $this->mockWebApplication([
            'language'       => 'ru-RU',
            'sourceLanguage' => 'en-US',
        ]);

        Progress::$counter = 0;
        $out = Progress::widget([
            'bars' => [
                ['label' => 'Progress', 'percent' => 25]
            ]
        ]);

        $expected = <<<HTML
<div id="w0" class="progress">
<div class="progress-bar" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100" style="width: 25%;">Progress</div>
</div>
HTML;

        $this->assertEqualsWithoutLE($expected, $out);
    }
}
