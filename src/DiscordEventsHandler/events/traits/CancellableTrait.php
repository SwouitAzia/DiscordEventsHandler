<?php

namespace DiscordEventsHandler\events\traits;

trait CancellableTrait {
    private bool $cancel = false;

    public function isCancellable(): bool {
        return true;
    }

    public function isCancelled(): bool {
        return $this->cancel;
    }

    public function cancel(): void {
        $this->cancel = true;
    }

    public function uncancel(): void {
        $this->cancel = false;
    }

    /**
     * @internal
     */
    abstract public function cancelEventInternal(): void;
}