<?php

namespace DiscordEventsHandler\events\voices;

use Discord\Parts\WebSockets\VoiceStateUpdate;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a VoiceStateUpdate object when a member joins, leaves or moves between voice channels.
 */
class VoiceStateUpdateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private VoiceStateUpdate $newState,
        private mixed $oldState
    ) {}

    /**
     * @return VoiceStateUpdate
     */
    public function getNewState(): VoiceStateUpdate {
        return $this->newState;
    }

    /**
     * @return mixed
     */
    public function getOldState(): mixed {
        return $this->oldState;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}