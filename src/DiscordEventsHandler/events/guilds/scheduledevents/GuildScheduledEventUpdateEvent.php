<?php

namespace DiscordEventsHandler\events\guilds\scheduledevents;

use Discord\Parts\Guild\ScheduledEvent;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a ScheduledEvent object when a scheduled event is updated in a guild.
 */
class GuildScheduledEventUpdateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private ScheduledEvent $newScheduledEvent,
        private ?ScheduledEvent $oldScheduledEvent
    ) {}

    /**
     * @return ScheduledEvent
     */
    public function getNewScheduledEvent(): ScheduledEvent {
        return $this->newScheduledEvent;
    }

    /**
     * @return ScheduledEvent|null
     */
    public function getOldScheduledEvent(): ?ScheduledEvent {
        return $this->oldScheduledEvent;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}