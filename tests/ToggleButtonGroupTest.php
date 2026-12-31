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
use yii\base\Model;
use yii\bootstrap4\Html;
use yii\bootstrap4\ToggleButtonGroup;

#[Group('bootstrap4')]
class ToggleButtonGroupTest extends TestCase
{
    public function testCheckbox(): void
    {
        Html::$counter = 0;
        $html = ToggleButtonGroup::widget([
            'type' => ToggleButtonGroup::TYPE_CHECKBOX,
            'model' => new ToggleButtonGroupTestModel(),
            'attribute' => 'value',
            'items' => [
                '1' => 'item 1',
                '2' => 'item 2',
            ],
        ]);

        $expectedHtml = <<<HTML
<input type="hidden" name="ToggleButtonGroupTestModel[value]" value=""><div id="togglebuttongrouptestmodel-value" class="btn-group-toggle" data-toggle="buttons"><label class="btn btn-secondary" for="togglebuttongrouptestmodel-value-0"><input type="checkbox" id="togglebuttongrouptestmodel-value-0" name="ToggleButtonGroupTestModel[value][]" value="1" autocomplete="off">item 1</label>
<label class="btn btn-secondary" for="togglebuttongrouptestmodel-value-1"><input type="checkbox" id="togglebuttongrouptestmodel-value-1" name="ToggleButtonGroupTestModel[value][]" value="2" autocomplete="off">item 2</label></div>
HTML;
        $this->assertEqualsWithoutLE($expectedHtml, $html);
    }

    #[Depends('testCheckbox')]
    public function testCheckboxChecked(): void
    {
        Html::$counter = 0;
        $html = ToggleButtonGroup::widget([
            'type' => ToggleButtonGroup::TYPE_CHECKBOX,
            'model' => new ToggleButtonGroupTestModel(['value' => '2']),
            'attribute' => 'value',
            'items' => [
                '1' => 'item 1',
                '2' => 'item 2',
            ],
        ]);

        $this->assertStringContainsString('<input type="checkbox" id="togglebuttongrouptestmodel-value-1" name="ToggleButtonGroupTestModel[value][]" value="2" checked autocomplete="off">', $html);
    }

    public function testRadio(): void
    {
        Html::$counter = 0;
        $html = ToggleButtonGroup::widget([
            'type' => ToggleButtonGroup::TYPE_RADIO,
            'model' => new ToggleButtonGroupTestModel(),
            'attribute' => 'value',
            'items' => [
                '1' => 'item 1',
                '2' => 'item 2',
            ],
        ]);

        $expectedHtml = <<<HTML
<input type="hidden" name="ToggleButtonGroupTestModel[value]" value=""><div id="togglebuttongrouptestmodel-value" class="btn-group-toggle" data-toggle="buttons"><label class="btn btn-secondary" for="togglebuttongrouptestmodel-value-0"><input type="radio" id="togglebuttongrouptestmodel-value-0" name="ToggleButtonGroupTestModel[value]" value="1" autocomplete="off">item 1</label>
<label class="btn btn-secondary" for="togglebuttongrouptestmodel-value-1"><input type="radio" id="togglebuttongrouptestmodel-value-1" name="ToggleButtonGroupTestModel[value]" value="2" autocomplete="off">item 2</label></div>
HTML;
        $this->assertEqualsWithoutLE($expectedHtml, $html);
    }

    #[Depends('testRadio')]
    public function testRadioChecked(): void
    {
        Html::$counter = 0;
        $html = ToggleButtonGroup::widget([
            'type' => ToggleButtonGroup::TYPE_RADIO,
            'model' => new ToggleButtonGroupTestModel(['value' => '2']),
            'attribute' => 'value',
            'items' => [
                '1' => 'item 1',
                '2' => 'item 2',
            ],
        ]);

        $this->assertStringContainsString('<input type="radio" id="togglebuttongrouptestmodel-value-1" name="ToggleButtonGroupTestModel[value]" value="2" checked autocomplete="off">', $html);
    }

    public function testStandaloneInputs(): void
    {
        foreach (['radio' => 'choice', 'checkbox' => 'choice[]'] as $type => $name) {
            $html = ToggleButtonGroup::widget(['type' => $type, 'name' => 'choice', 'items' => ['One']]);
            self::assertStringContainsString('type="' . $type . '"', $html);
            self::assertStringContainsString('name="' . $name . '"', $html);
        }
    }
}

class ToggleButtonGroupTestModel extends Model
{
    public mixed $value = null;
}
