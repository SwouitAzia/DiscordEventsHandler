<?php

namespace DiscordEventsHandler\events\voices;

use Discord\Parts\WebSockets\VoiceServerUpdate;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a VoiceServerUpdate object when a voice server is updated in a guild.
 */
class VoiceServerUpdateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private VoiceServerUpdate $guild
    ) {}

    /**
     * @return VoiceServerUpdate
     */
    public function getGuild(): VoiceServerUpdate {
        return $this->guild;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}