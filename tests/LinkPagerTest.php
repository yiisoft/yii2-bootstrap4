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
use yii\bootstrap4\LinkPager;
use yii\data\Pagination;
use yii\helpers\ReplaceArrayValue;
use yii\helpers\StringHelper;
use yii\web\View;

#[Group('bootstrap4')]
class LinkPagerTest extends TestCase
{
    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();
        $this->mockWebApplication([
            'components' => [
                'urlManager' => [
                    'scriptUrl' => '/',
                ],
            ],
        ]);
    }

    /**
     * Get pagination.
     * @param int $page
     * @return Pagination
     */
    private function getPagination($page)
    {
        $pagination = new Pagination();
        $pagination->setPage($page);
        $pagination->totalCount = 500;
        $pagination->route = 'test';
        return $pagination;
    }

    public function testFirstLastPageLabels(): void
    {
        $pagination = $this->getPagination(5);
        $output = LinkPager::widget([
            'pagination' => $pagination,
            'firstPageLabel' => true,
            'lastPageLabel' => true,
        ]);
        $this->assertStringContainsString('<li class="page-item first"><a class="page-link" href="/?r=test&amp;page=1" data-page="0">1</a></li>', $output);
        $this->assertStringContainsString('<li class="page-item last"><a class="page-link" href="/?r=test&amp;page=25" data-page="24">25</a></li>', $output);
        $output = LinkPager::widget([
            'pagination' => $pagination,
            'firstPageLabel' => 'First',
            'lastPageLabel' => 'Last',
        ]);
        $this->assertStringContainsString('<li class="page-item first"><a class="page-link" href="/?r=test&amp;page=1" data-page="0">First</a></li>', $output);
        $this->assertStringContainsString('<li class="page-item last"><a class="page-link" href="/?r=test&amp;page=25" data-page="24">Last</a></li>', $output);
        $output = LinkPager::widget([
            'pagination' => $pagination,
            'firstPageLabel' => false,
            'lastPageLabel' => false,
        ]);
        $this->assertStringNotContainsString('<li class="page-item first">', $output);
        $this->assertStringNotContainsString('<li class="page-item last">', $output);
    }

    public function testDisabledPageElementOptions(): void
    {
        $output = LinkPager::widget([
            'pagination' => $this->getPagination(0),
            'disabledListItemSubTagOptions' => ['class' => ['foo-bar']],
        ]);
        $this->assertStringContainsString('<li class="page-item prev disabled"><a class="page-link foo-bar"', $output);
    }

    #[Depends('testDisabledPageElementOptions')]
    public function testOverrideDisabledPageElementOptions(): void
    {
        $output = LinkPager::widget([
            'pagination' => $this->getPagination(0),
            'disabledListItemSubTagOptions' => ['class' => new ReplaceArrayValue(['foo-bar'])],
        ]);
        $this->assertStringContainsString('<li class="page-item prev disabled"><a class="foo-bar"', $output);
    }

    public function testDisableCurrentPageButton(): void
    {
        $pagination = $this->getPagination(5);
        $output = LinkPager::widget([
            'pagination' => $pagination,
            'disableCurrentPageButton' => false,
        ]);
        $this->assertStringContainsString('<li class="page-item active"><a class="page-link" href="/?r=test&amp;page=6" data-page="5">6</a></li>', $output);
        $output = LinkPager::widget([
            'pagination' => $pagination,
            'disableCurrentPageButton' => true,
        ]);
        $this->assertStringContainsString('<li class="page-item active disabled"><a class="page-link" href="/?r=test&amp;page=6" data-page="5" tabindex="-1">6</a></li>', $output);
    }

    public function testOptionsWithTagOption(): void
    {
        LinkPager::$counter = 0;
        $output = LinkPager::widget([
            'pagination' => $this->getPagination(5),
            'options' => [
                'tag' => 'div',
            ],
        ]);
        $this->assertTrue(StringHelper::startsWith($output, '<div id="w0">'));
        $this->assertTrue(StringHelper::endsWith($output, '</div>'));
    }

    public function testLinkWrapOptions(): void
    {
        $output = LinkPager::widget([
            'pagination' => $this->getPagination(1),
            'linkContainerOptions' => [
                'tag' => 'div',
                'class' => 'my-class',
            ],
        ]);
        $this->assertStringContainsString(
            '<div class="my-class"><a class="page-link" href="/?r=test&amp;page=3" data-page="2">3</a></div>',
            $output
        );
        $this->assertStringContainsString(
            '<div class="my-class active"><a class="page-link" href="/?r=test&amp;page=2" data-page="1">2</a></div>',
            $output
        );
    }

    public function testWithTwoButtons(): void
    {
        $output = LinkPager::widget([
            'pagination' => $this->getPagination(0),
            'maxButtonCount' => 2,
        ]);

        $expected = <<<HTML
<ul class="pagination"><li class="page-item prev disabled"><a class="page-link" href="/?r=test&amp;page=1" data-page="0" tabindex="-1"><span aria-hidden="true">&laquo;</span>
<span class="sr-only">Previous</span></a></li>
<li class="page-item active"><a class="page-link" href="/?r=test&amp;page=1" data-page="0">1</a></li>
<li class="page-item"><a class="page-link" href="/?r=test&amp;page=2" data-page="1">2</a></li>
<li class="page-item next"><a class="page-link" href="/?r=test&amp;page=2" data-page="1"><span aria-hidden="true">&raquo;</span>
<span class="sr-only">Next</span></a></li></ul>
HTML;

        $this->assertContainsWithoutLE($expected, $output);

        $output = LinkPager::widget([
            'pagination' => $this->getPagination(1),
            'maxButtonCount' => 2,
        ]);

        $expected = <<<HTML
<ul class="pagination"><li class="page-item prev"><a class="page-link" href="/?r=test&amp;page=1" data-page="0"><span aria-hidden="true">&laquo;</span>
<span class="sr-only">Previous</span></a></li>
<li class="page-item active"><a class="page-link" href="/?r=test&amp;page=2" data-page="1">2</a></li>
<li class="page-item"><a class="page-link" href="/?r=test&amp;page=3" data-page="2">3</a></li>
<li class="page-item next"><a class="page-link" href="/?r=test&amp;page=3" data-page="2"><span aria-hidden="true">&raquo;</span>
<span class="sr-only">Next</span></a></li></ul>
HTML;

        $this->assertContainsWithoutLE($expected, $output);
    }

    public function testWithOneButton(): void
    {
        $output = LinkPager::widget([
            'pagination' => $this->getPagination(0),
            'maxButtonCount' => 1,
        ]);

        $expected = <<<HTML
<ul class="pagination"><li class="page-item prev disabled"><a class="page-link" href="/?r=test&amp;page=1" data-page="0" tabindex="-1"><span aria-hidden="true">&laquo;</span>
<span class="sr-only">Previous</span></a></li>
<li class="page-item active"><a class="page-link" href="/?r=test&amp;page=1" data-page="0">1</a></li>
<li class="page-item next"><a class="page-link" href="/?r=test&amp;page=2" data-page="1"><span aria-hidden="true">&raquo;</span>
<span class="sr-only">Next</span></a></li></ul>
HTML;

        $this->assertContainsWithoutLE($expected, $output);

        $output = LinkPager::widget([
            'pagination' => $this->getPagination(1),
            'maxButtonCount' => 1,
        ]);

        $expected = <<<HTML
<ul class="pagination"><li class="page-item prev"><a class="page-link" href="/?r=test&amp;page=1" data-page="0"><span aria-hidden="true">&laquo;</span>
<span class="sr-only">Previous</span></a></li>
<li class="page-item active"><a class="page-link" href="/?r=test&amp;page=2" data-page="1">2</a></li>
<li class="page-item next"><a class="page-link" href="/?r=test&amp;page=3" data-page="2"><span aria-hidden="true">&raquo;</span>
<span class="sr-only">Next</span></a></li></ul>
HTML;

        $this->assertContainsWithoutLE($expected, $output);
    }

    public function testWithNoButtons(): void
    {
        $output = LinkPager::widget([
            'pagination' => $this->getPagination(0),
            'maxButtonCount' => 0,
        ]);

        $expected = <<<HTML
<ul class="pagination"><li class="page-item prev disabled"><a class="page-link" href="/?r=test&amp;page=1" data-page="0" tabindex="-1"><span aria-hidden="true">&laquo;</span>
<span class="sr-only">Previous</span></a></li>
<li class="page-item next"><a class="page-link" href="/?r=test&amp;page=2" data-page="1"><span aria-hidden="true">&raquo;</span>
<span class="sr-only">Next</span></a></li></ul>
HTML;

        $this->assertContainsWithoutLE($expected, $output);

        $output = LinkPager::widget([
            'pagination' => $this->getPagination(1),
            'maxButtonCount' => 0,
        ]);

        $expected = <<<HTML
<ul class="pagination"><li class="page-item prev"><a class="page-link" href="/?r=test&amp;page=1" data-page="0"><span aria-hidden="true">&laquo;</span>
<span class="sr-only">Previous</span></a></li>
<li class="page-item next"><a class="page-link" href="/?r=test&amp;page=3" data-page="2"><span aria-hidden="true">&raquo;</span>
<span class="sr-only">Next</span></a></li></ul>
HTML;

        $this->assertContainsWithoutLE($expected, $output);
    }

    /**
     * @see https://github.com/yiisoft/yii2/issues/15536
     */
    public function testShouldTriggerInitEvent(): void
    {
        $initTriggered = false;
        $output = LinkPager::widget([
            'pagination' => $this->getPagination(1),
            'on init' => function () use (&$initTriggered) {
                $initTriggered = true;
            }
        ]);
        $this->assertTrue($initTriggered);
    }

    public function testLastPageRegistersLinksAndLimitsButtons(): void
    {
        $pagination = $this->getPagination(24);
        $view = new View();
        $html = LinkPager::widget(['pagination' => $pagination, 'registerLinkTags' => true, 'view' => $view]);
        self::assertArrayHasKey('prev', $view->linkTags);
        self::assertArrayNotHasKey('next', $view->linkTags);
        self::assertStringContainsString('>25</', $html);
        self::assertStringNotContainsString('>26</', $html);
    }

    public function testSinglePageHidesButtons(): void
    {
        $pagination = $this->getPagination(0);
        $pagination->totalCount = 1;
        self::assertStringNotContainsString('<ul', LinkPager::widget(['pagination' => $pagination]));
    }
}
