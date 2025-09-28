<?php

namespace DiscordEventsHandler\events\guilds\members;

use Discord\Parts\User\Member;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a Member object when a member is removed from a guild (leave/kick/ban).
 *
 * Note that the member may only have User data if loadAllMembers is disabled.
 */
class GuildMemberRemoveEvent extends Event {
    public function __construct(
        private Member $member
    ) {}

    /**
     * @return Member
     */
    public function getMember(): Member {
        return $this->member;
    }
}