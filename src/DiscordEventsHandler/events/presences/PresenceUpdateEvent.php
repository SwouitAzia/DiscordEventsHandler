<?php

namespace DiscordEventsHandler\events\presences;

use Discord\Parts\WebSockets\PresenceUpdate;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a PresenceUpdate object when a member’s presence is updated.
 */
class PresenceUpdateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private PresenceUpdate $presenceUpdate
    ) {}

    /**
     * @return PresenceUpdate
     */
    public function getPresenceUpdate(): PresenceUpdate {
        return $this->presenceUpdate;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}