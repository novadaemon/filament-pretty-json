<?php

namespace Novadaemon\FilamentPrettyJson\Trait;

use Filament\Support\Concerns\CanBeCopied;
use Illuminate\Contracts\Support\Jsonable;
use stdClass;

trait Copyable
{
    use CanBeCopied;

    public function getCopyableState(): ?string
    {
        $state = $this->getState();

        if ($state instanceof Jsonable) {
            $state = $state->toJson();
        }

        if (is_array($state) || $state instanceof stdClass) {
            $state = json_encode($state);
        }

        if ($state === null || $state === 'null' || $state === false) {
            return null;
        }

        return (string) $state;
    }
}
