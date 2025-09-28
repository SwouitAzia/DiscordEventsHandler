<?php

namespace DiscordEventsHandler\events\stages;

use Discord\Parts\Channel\StageInstance;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a StageInstance objects when a stage instance has been updated.
 */
class StageInstanceUpdateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private StageInstance $newInstance,
        private ?StageInstance $oldInstance
    ) {}

    /**
     * @return StageInstance
     */
    public function getNewInstance(): StageInstance {
        return $this->newInstance;
    }

    /**
     * @return StageInstance|null
     */
    public function getOldInstance(): ?StageInstance {
        return $this->oldInstance;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}