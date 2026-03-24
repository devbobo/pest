<?php

use Symfony\Component\Process\Process;

$run = function () {
    $process = new Process(
        array_merge(['php', 'bin/pest', '--parallel', '--processes=3'], func_get_args()),
        dirname(__DIR__, 2),
        ['COLLISION_PRINTER' => 'DefaultPrinter', 'COLLISION_IGNORE_DURATION' => 'true'],
    );

    $process->run();

    return removeAnsiEscapeSequences($process->getOutput());
};

test('parallel', function () use ($run) {
    expect($run('--exclude-group=integration'))
        ->toContain('Tests:    2 deprecated, 4 warnings, 5 incomplete, 2 notices, 39 todos, 26 skipped, 1177 passed (2789 assertions)')
        ->toContain('Parallel: 3 processes');
})->skipOnWindows();

test('parallel with shard', function () use ($run) {
    expect($run('--exclude-group=integration', '--shard=1/2'))
        ->toContain('Parallel: 3 processes')
        ->toContain('Shard:    1 of 2');
})->skipOnWindows();

test('parallel with shard and two processes', function () use ($run) {
    expect($run('--exclude-group=integration', '--processes=2', '--shard=1/2'))
        ->toContain('Parallel: 2 processes')
        ->toContain('Shard:    1 of 2');
})->skipOnWindows();

test('a parallel test can extend another test with same name', function () use ($run) {
    expect($run('tests/Fixtures/Inheritance'))->toContain('Tests:    1 skipped, 2 passed (2 assertions)');
});
