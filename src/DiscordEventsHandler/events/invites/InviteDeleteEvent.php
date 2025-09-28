<?php

namespace DiscordEventsHandler\events\invites;

use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with an object when an invite is created.
 */
class InviteDeleteEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private object $invite
    ) {}

    /**
     * @return object
     */
    public function getInvite(): object {
        return $this->invite;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}