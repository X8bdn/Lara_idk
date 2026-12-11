<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

// Lecture 6: every Feature test runs on a fresh in-memory database.
pest()->extend(Tests\TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');
