<?php

namespace DiscordEventsHandler\events\channels\threads;

use Discord\Parts\Thread\Member;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a Thread Member object when the thread member for the current Bot is updated.
 */
class ThreadMemberUpdateEvent extends Event {
    public function __construct(
        private Member $threadMember
    ) {}

    /**
     * @return Member
     */
    public function getThreadMember(): Member {
        return $this->threadMember;
    }
}