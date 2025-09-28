<?php

namespace DiscordEventsHandler\events\guilds\members;

use Discord\Parts\User\Member;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a Member object when a new user joins a guild.
 */
class GuildMemberAddEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private Member $member
    ) {}

    /**
     * @return Member
     */
    public function getMember(): Member {
        return $this->member;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}