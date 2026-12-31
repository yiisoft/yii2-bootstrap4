<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace yiiunit\extensions\bootstrap4;

use PHPUnit\Framework\Attributes\Depends;
use PHPUnit\Framework\Attributes\Group;
use yii\bootstrap4\Alert;

/**
 * Tests for Alert widget
 *
 */
#[Group('bootstrap4')]
class AlertTest extends TestCase
{
    public function testNormalAlert(): void
    {
        Alert::$counter = 0;
        $html = Alert::widget([
            'body' => '<strong>Holy guacamole!</strong> You should check in on some of those fields below.',
            'options' => [
                'class' => ['alert-warning']
            ]
        ]);

        $expectedHtml = <<<HTML
<div id="w0" class="alert-warning alert alert-dismissible" role="alert">

<strong>Holy guacamole!</strong> You should check in on some of those fields below.
<button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span></button>

</div>
HTML;

        $this->assertEqualsWithoutLE($expectedHtml, $html);
    }

    #[Depends('testNormalAlert')]
    public function testDismissibleAlert(): void
    {
        Alert::$counter = 0;
        $html = Alert::widget([
            'body' => 'Message1',
        ]);

        $expectedHtml = <<<HTML
<div id="w0" class="alert alert-dismissible" role="alert">

Message1
<button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span></button>

</div>
HTML;
        $this->assertEqualsWithoutLE($expectedHtml, $html);
    }

    public function testClientEventsWithoutCloseButton(): void
    {
        $view = new \yii\web\View();
        $html = Alert::widget([
            'id' => 'notice',
            'view' => $view,
            'closeButton' => false,
            'clientEvents' => ['closed.bs.alert' => 'onClose'],
        ]);
        self::assertStringNotContainsString('<button', $html);
        self::assertContains("jQuery('#notice').on('closed.bs.alert', onClose);", $view->js[$view::POS_READY]);
    }
}
