<?php

namespace Tests\Feature\Api\JsonApi;

use Tests\Feature\Api\JsonApi\TestCase;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Console;
use App\Http\Helpers\Tests\CommonHelpers;

class PaginationTest extends TestCase
{
    /**
     * FROM TenancyTestCase.php
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting = null;
    // This Test has "too many db connections" issue. so we set persistent conn to true
    protected $persistentConnection = true;

    private $resource;
    private $content;

    const DEFAULT_PAGE_SIZE = 15;
    const DEFAULT_PAGE_NUMBER = 1;

    public function _tests($resource)
    {
        $this->resource = $resource;

        if (empty(Resources::getRandomRecords($this->resource, [], 10))) {
            factory(Resources::getClass($resource), 10)->create();
        }

        $assertions = $this->defaultValues() && $this->pageArgs() && $this->pageLinks();

        $this->assertTrue($assertions);
    }

    private function defaultValues()
    {
        $response = $this->getRequest($this->resource);
        $content = json_decode($response->content());
        $page = $content->meta->page;

        $assertion  =   $page->{'per-page'} == self::DEFAULT_PAGE_SIZE &&
                        $page->{'current-page'} == self::DEFAULT_PAGE_NUMBER;

        Console::assertion('Pagination Default', $assertion, false);

        return $assertion;
    }

    private function pageArgs()
    {
        $paramData = [];

        $model = Resources::getModel($this->resource);
        $recordCount = $model::count();

        $randomSize = mt_rand(0, 100);
        $assertSizeValue = self::DEFAULT_PAGE_SIZE;

        if ($randomSize > 0) {
            $assertSizeValue = $randomSize;
            $paramData['page[size]'] = $randomSize;
        }

        $maxPageNumber = ($recordCount > 0 && $randomSize > 0) ? ceil($recordCount / $randomSize) : 1;
        $randomPageNumber = mt_rand(0, $maxPageNumber);
        $assertPageNumber = self::DEFAULT_PAGE_NUMBER;

        if ($randomPageNumber > 0) {
            $assertPageNumber = $randomPageNumber;
            $paramData['page[number]'] = $randomPageNumber;
        }

        $response = $this->getRequest($this->resource, null, CommonHelpers::buildParams($paramData));
        $content = json_decode($response->content());
        $page = $content->meta->page;

        $assertion  =   $page->{'per-page'} == $assertSizeValue &&
                        $page->{'current-page'} == $assertPageNumber;

        Console::assertion('Pagination with Args', $assertion, false);
        Console::info('Page Property:', false);
        Console::dump(CommonHelpers::jsonToArray($page), false);

        $this->content = $content;

        return $assertion;
    }

    private function pageLinks()
    {
        $assertion = true;

        if (!property_exists($this->content, 'links'))
        {
            $assertion = false;

            Console::warning('No Page Links');
        }
        else
        {
            $links = $this->content->links;

            if (!property_exists($links, 'first') && !property_exists($links, 'last') &&
                !property_exists($links, 'next') && !property_exists($links, 'prev')) {
                $assertion = false;
            }

            Console::info('Page Links:', false);
            Console::dump(CommonHelpers::jsonToArray($links), false);
        }

        Console::assertion('Pagination Links', $assertion, false);

        return $assertion;
    }
}