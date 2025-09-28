<?php

namespace DiscordEventsHandler\events\invites;

use Discord\Parts\Channel\Invite;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with an Invite object when a new invite to a channel is created.
 */
class InviteCreateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private Invite $invite
    ) {}

    /**
     * @return Invite
     */
    public function getInvite(): Invite {
        return $this->invite;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}