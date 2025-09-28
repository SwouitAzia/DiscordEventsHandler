<?php

namespace DiscordEventsHandler\handlers\listeners;

use Closure;
use DiscordEventsHandler\handlers\Event;

final class EventListener {
    /** @var int $priority */
    private int $priority;

    /**
     * @param Closure $callback
     * @param ListenerPriority|int $priority
     * @param bool $handleCancelled
     */
    public function __construct(
        private readonly Closure $callback,
        ListenerPriority|int $priority = ListenerPriority::LOW,
        private readonly bool $handleCancelled = false
    ) {
        $this->priority = $priority instanceof ListenerPriority ? $priority->value : ListenerPriority::LOWEST->value;
    }

    /**
     * @return Closure
     */
    public function getClosure(): Closure {
        return $this->callback;
    }

    /**
     * @return int
     */
    public function getPriority(): int {
        return $this->priority;
    }

    /**
     * @return bool
     */
    public function handleCancelled(): bool {
        return $this->handleCancelled;
    }

    /**
     * @param Event $event
     */
    public function handle(Event $event): void {
        $this->getClosure()($event);
    }
}