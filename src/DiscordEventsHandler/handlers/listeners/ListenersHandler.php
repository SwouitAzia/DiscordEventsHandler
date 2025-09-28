<?php

namespace DiscordEventsHandler\handlers\listeners;

use ByJG\DesignPattern\Singleton;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;
use ReflectionFunction;

final class ListenersHandler {
    use Singleton;

    /** @var array<string, EventListener[]> */
    private array $listeners = [];

    /**
     * @param Event $event
     */
    public function dispatchEvent(Event $event): void {
        /** @var CancellableTrait $event */
        $listeners = $this->listeners[$event::class] ?? [];

        foreach ($listeners as $listener) {
            if ($event->isCancellable() && $event->isCancelled() && !$listener->handleCancelled()) continue;

            $listener->handle($event);
        }

        if ($event->isCancellable() && $event->isCancelled()) {
            $event->cancelEventInternal();
        }
    }

    /**
     * @param string $eventClass
     * @param EventListener $listener
     * @throws \ReflectionException
     */
    public function addListener(string $eventClass, EventListener $listener): void {
        // check callback signature
        $reflection = new ReflectionFunction($listener->getClosure());
        if ($reflection->getNumberOfParameters() !== 1) {
            throw new \UnexpectedValueException("Listener callback must accept exactly 1 parameter.");
        }

        $eventCallback = $reflection->getParameters()[0];
        $paramType = $eventCallback->getType();

        if (!$paramType instanceof \ReflectionNamedType || $paramType->isBuiltin()) {
            throw new \UnexpectedValueException("Listener callback parameter must be a class type (non-builtin).");
        }

        if ($paramType->getName() !== $eventClass) {
            throw new \UnexpectedValueException(
                "Listener callback must accept a parameter of type {$eventClass}, got {$paramType->getName()} instead."
            );
        }

        $this->listeners[$eventClass][] = $listener;

        usort($this->listeners[$eventClass], function (EventListener $a, EventListener $b) {
            return $b->getPriority() <=> $a->getPriority();
        });
    }
}