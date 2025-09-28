<?php

namespace DiscordEventsHandler\events\guilds\scheduledevents;

use Discord\Parts\Guild\ScheduledEvent;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a ScheduledEvent object when a scheduled event is created in a guild.
 */
class GuildScheduledEventCreateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private ScheduledEvent $scheduledEvent
    ) {}

    /**
     * @return ScheduledEvent
     */
    public function getScheduledEvent(): ScheduledEvent {
        return $this->scheduledEvent;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}