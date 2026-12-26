<?php

use Illuminate\Support\Facades\Http;

// No real network calls from the update check in tests.
uses(Shoaib06\FilamentVersionFooter\Tests\TestCase::class)
    ->beforeEach(fn () => Http::preventStrayRequests())
    ->in(__DIR__);
