<?php

use Illuminate\Support\Facades\Process;

it('returns a failure exit code when local containers cannot be stopped', function (): void {
    Process::fake([
        'docker compose --project-name venton_local down' => Process::result(exitCode: 1),
    ]);

    $this->artisan('local:down')->assertFailed();
});

it('returns a failure exit code when the local network cannot be created', function (): void {
    Process::fake([
        'docker network inspect venton' => Process::result(exitCode: 1),
        'docker network create *' => Process::result(exitCode: 1),
    ]);

    $this->artisan('local:up')->assertFailed();
});
