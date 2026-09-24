<?php

declare(strict_types=1);

namespace SharpAPI\TthReviewSentiment\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use SharpAPI\TthReviewSentiment\TthReviewSentimentProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [TthReviewSentimentProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('sharpapi-tth-review-sentiment.api_key', 'test-key');
    }
}
