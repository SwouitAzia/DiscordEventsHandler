<?php

namespace DiscordEventsHandler\events\stages;

use Discord\Parts\Channel\StageInstance;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a StageInstance object when a stage instance is created (i.e. the Stage is now “live”).
 */
class StageInstanceCreateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private StageInstance $instance
    ) {}

    /**
     * @return StageInstance
     */
    public function getInstance(): StageInstance {
        return $this->instance;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}