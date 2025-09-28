<?php

namespace DiscordEventsHandler\handlers;

use ByJG\DesignPattern\Singleton;
use Discord\Discord;
use Discord\Helpers\Collection;
use Discord\Parts\Channel\Invite;
use Discord\Parts\Guild\Ban;
use Discord\Parts\Guild\Guild;
use Discord\Parts\Guild\Integration;
use Discord\Parts\Guild\Role;
use Discord\Parts\Guild\ScheduledEvent;
use Discord\Parts\Interactions\Interaction;
use Discord\Parts\Channel\Channel;
use Discord\Parts\Channel\Message;
use Discord\Parts\Channel\StageInstance;
use Discord\Parts\Guild\AutoModeration\Rule;
use Discord\Parts\Guild\CommandPermissions;
use Discord\Parts\Thread\Member;
use Discord\Parts\Thread\Thread;
use Discord\Parts\User\User;
use Discord\Parts\WebSockets\AutoModerationActionExecution;
use Discord\Parts\WebSockets\MessageReaction;
use Discord\Parts\WebSockets\PresenceUpdate;
use Discord\Parts\WebSockets\TypingStart;
use Discord\Parts\WebSockets\VoiceServerUpdate;
use Discord\Parts\WebSockets\VoiceStateUpdate;
use Discord\WebSockets\Event as EV;
use DiscordEventsHandler\events\ApplicationCommandPermissionsUpdateEvent;
use DiscordEventsHandler\events\automoderation\AutoModerationActionExecutionEvent;
use DiscordEventsHandler\events\automoderation\AutoModerationRuleCreateEvent;
use DiscordEventsHandler\events\automoderation\AutoModerationRuleDeleteEvent;
use DiscordEventsHandler\events\automoderation\AutoModerationRuleUpdateEvent;
use DiscordEventsHandler\events\channels\ChannelCreateEvent;
use DiscordEventsHandler\events\channels\ChannelDeleteEvent;
use DiscordEventsHandler\events\channels\ChannelPinsUpdateEvent;
use DiscordEventsHandler\events\channels\ChannelUpdateEvent;
use DiscordEventsHandler\events\channels\threads\ThreadCreateEvent;
use DiscordEventsHandler\events\channels\threads\ThreadDeleteEvent;
use DiscordEventsHandler\events\channels\threads\ThreadListSyncEvent;
use DiscordEventsHandler\events\channels\threads\ThreadMembersUpdateEvent;
use DiscordEventsHandler\events\channels\threads\ThreadMemberUpdateEvent;
use DiscordEventsHandler\events\channels\threads\ThreadUpdateEvent;
use DiscordEventsHandler\events\guilds\bans\GuildBanAddEvent;
use DiscordEventsHandler\events\guilds\bans\GuildBanRemoveEvent;
use DiscordEventsHandler\events\guilds\GuildCreateEvent;
use DiscordEventsHandler\events\guilds\GuildDeleteEvent;
use DiscordEventsHandler\events\guilds\GuildUpdateEvent;
use DiscordEventsHandler\events\guilds\integrations\GuildIntegrationsUpdateEvent;
use DiscordEventsHandler\events\guilds\integrations\IntegrationCreateEvent;
use DiscordEventsHandler\events\guilds\integrations\IntegrationDeleteEvent;
use DiscordEventsHandler\events\guilds\integrations\IntegrationUpdateEvent;
use DiscordEventsHandler\events\guilds\members\GuildMemberAddEvent;
use DiscordEventsHandler\events\guilds\members\GuildMemberRemoveEvent;
use DiscordEventsHandler\events\guilds\members\GuildMemberUpdateEvent;
use DiscordEventsHandler\events\guilds\misc\GuildEmojisUpdateEvent;
use DiscordEventsHandler\events\guilds\misc\GuildStickersUpdateEvent;
use DiscordEventsHandler\events\guilds\roles\GuildRoleCreateEvent;
use DiscordEventsHandler\events\guilds\roles\GuildRoleDeleteEvent;
use DiscordEventsHandler\events\guilds\roles\GuildRoleUpdateEvent;
use DiscordEventsHandler\events\guilds\scheduledevents\GuildScheduledEventCreateEvent;
use DiscordEventsHandler\events\guilds\scheduledevents\GuildScheduledEventDeleteEvent;
use DiscordEventsHandler\events\guilds\scheduledevents\GuildScheduledEventUpdateEvent;
use DiscordEventsHandler\events\guilds\scheduledevents\GuildScheduledEventUserAddEvent;
use DiscordEventsHandler\events\guilds\scheduledevents\GuildScheduledEventUserRemoveEvent;
use DiscordEventsHandler\events\InitEvent;
use DiscordEventsHandler\events\InteractionCreateEvent;
use DiscordEventsHandler\events\invites\InviteCreateEvent;
use DiscordEventsHandler\events\invites\InviteDeleteEvent;
use DiscordEventsHandler\events\messages\MessageCreateEvent;
use DiscordEventsHandler\events\messages\MessageDeleteBulkEvent;
use DiscordEventsHandler\events\messages\MessageReactionAddEvent;
use DiscordEventsHandler\events\messages\MessageReactionRemoveAllEvent;
use DiscordEventsHandler\events\messages\MessageReactionRemoveEmojiEvent;
use DiscordEventsHandler\events\messages\MessageReactionRemoveEvent;
use DiscordEventsHandler\events\messages\MessageUpdateEvent;
use DiscordEventsHandler\events\messages\MessageDeleteEvent;
use DiscordEventsHandler\events\presences\BotUserUpdateEvent;
use DiscordEventsHandler\events\presences\PresenceUpdateEvent;
use DiscordEventsHandler\events\presences\TypingStartEvent;
use DiscordEventsHandler\events\stages\StageInstanceCreateEvent;
use DiscordEventsHandler\events\stages\StageInstanceDeleteEvent;
use DiscordEventsHandler\events\stages\StageInstanceUpdateEvent;
use DiscordEventsHandler\events\voices\VoiceServerUpdateEvent;
use DiscordEventsHandler\events\voices\VoiceStateUpdateEvent;
use DiscordEventsHandler\events\WebhooksUpdateEvent;
use DiscordEventsHandler\handlers\listeners\ListenersHandler;

final class EventsHandler {
    use Singleton;

    /**
     * @param Discord $discord
     */
    public function setup(Discord $discord): void {
        $listenersHandler = ListenersHandler::getInstance();

        $discord->on("init", fn(Discord $discord) => $listenersHandler->dispatchEvent(new InitEvent()));

        // automoderation
        $discord->on(EV::AUTO_MODERATION_RULE_CREATE, fn(Rule $rule, Discord $discord) => $listenersHandler->dispatchEvent(new AutoModerationRuleCreateEvent($rule)));
        $discord->on(EV::AUTO_MODERATION_RULE_UPDATE, fn(Rule $rule, Discord $discord, ?Rule $oldRule) => $listenersHandler->dispatchEvent(new AutoModerationRuleUpdateEvent($rule, $oldRule)));
        $discord->on(EV::AUTO_MODERATION_RULE_DELETE, fn(Rule $rule, Discord $discord) => $listenersHandler->dispatchEvent(new AutoModerationRuleDeleteEvent($rule)));
        $discord->on(EV::AUTO_MODERATION_ACTION_EXECUTION, fn(AutoModerationActionExecution $actionExecution, Discord $discord) => $listenersHandler->dispatchEvent(new AutoModerationActionExecutionEvent($actionExecution)));

        // channels
        $discord->on(EV::CHANNEL_CREATE, fn(Channel $channel, Discord $discord) => $listenersHandler->dispatchEvent(new ChannelCreateEvent($channel)));
        $discord->on(EV::CHANNEL_UPDATE, fn(Channel $channel, Discord $discord, ?Channel $oldChannel) => $listenersHandler->dispatchEvent(new ChannelUpdateEvent($channel, $oldChannel)));
        $discord->on(EV::CHANNEL_DELETE, fn(Channel $channel, Discord $discord) => $listenersHandler->dispatchEvent(new ChannelDeleteEvent($channel)));
        $discord->on(EV::CHANNEL_PINS_UPDATE, fn($pins, Discord $discord) => $listenersHandler->dispatchEvent(new ChannelPinsUpdateEvent($pins)));

        // guilds
        $discord->on(EV::GUILD_CREATE, fn(object $guild, Discord $discord) => $listenersHandler->dispatchEvent(new GuildCreateEvent($guild)));
        $discord->on(EV::GUILD_UPDATE, fn(Guild $guild, Discord $discord, ?Guild $oldGuild) => $listenersHandler->dispatchEvent(new GuildUpdateEvent($guild, $oldGuild)));
        $discord->on(EV::GUILD_DELETE, fn(object $guild, Discord $discord, bool $unavailable) => $listenersHandler->dispatchEvent(new GuildDeleteEvent($guild, $unavailable)));

        // guild emojis and stickers
        $discord->on(EV::GUILD_EMOJIS_UPDATE, fn(Collection $emojis, Discord $discord, Collection $oldEmojis) => $listenersHandler->dispatchEvent(new GuildEmojisUpdateEvent($emojis, $oldEmojis)));
        $discord->on(EV::GUILD_STICKERS_UPDATE, fn(Collection $stickers, Discord $discord, Collection $oldStickers) => $listenersHandler->dispatchEvent(new GuildStickersUpdateEvent($stickers, $oldStickers)));

        // guild members
        $discord->on(EV::GUILD_MEMBER_ADD, fn(\Discord\Parts\User\Member $member, Discord $discord) => $listenersHandler->dispatchEvent(new GuildMemberAddEvent($member)));
        $discord->on(EV::GUILD_MEMBER_REMOVE, fn(\Discord\Parts\User\Member $member, Discord $discord) => $listenersHandler->dispatchEvent(new GuildMemberRemoveEvent($member)));
        $discord->on(EV::GUILD_MEMBER_UPDATE, fn(\Discord\Parts\User\Member $member, Discord $discord, ?\Discord\Parts\User\Member $oldMember) => $listenersHandler->dispatchEvent(new GuildMemberUpdateEvent($member, $oldMember)));

        $discord->on(EV::GUILD_BAN_ADD, fn(Ban $ban, Discord $discord) => $listenersHandler->dispatchEvent(new GuildBanAddEvent($ban)));
        $discord->on(EV::GUILD_BAN_REMOVE, fn(Ban $ban, Discord $discord) => $listenersHandler->dispatchEvent(new GuildBanRemoveEvent($ban)));

        // guild roles
        $discord->on(EV::GUILD_ROLE_CREATE, fn(Role $role, Discord $discord) => $listenersHandler->dispatchEvent(new GuildRoleCreateEvent($role)));
        $discord->on(EV::GUILD_ROLE_UPDATE, fn(Role $role, Discord $discord, ?Role $oldRole) => $listenersHandler->dispatchEvent(new GuildRoleUpdateEvent($role, $oldRole)));
        $discord->on(EV::GUILD_ROLE_DELETE, fn(object $role, Discord $discord) => $listenersHandler->dispatchEvent(new GuildRoleDeleteEvent($role)));

        // guild scheduled events
        $discord->on(EV::GUILD_SCHEDULED_EVENT_CREATE, fn(ScheduledEvent $scheduledEvent, Discord $discord) => $listenersHandler->dispatchEvent(new GuildScheduledEventCreateEvent($scheduledEvent)));
        $discord->on(EV::GUILD_SCHEDULED_EVENT_UPDATE, fn(ScheduledEvent $scheduledEvent, Discord $discord, ?ScheduledEvent $oldScheduledEvent) => $listenersHandler->dispatchEvent(new GuildScheduledEventUpdateEvent($scheduledEvent, $oldScheduledEvent)));
        $discord->on(EV::GUILD_SCHEDULED_EVENT_DELETE, fn(ScheduledEvent $scheduledEvent, Discord $discord) => $listenersHandler->dispatchEvent(new GuildScheduledEventDeleteEvent($scheduledEvent)));
        $discord->on(EV::GUILD_SCHEDULED_EVENT_USER_ADD, fn($data, Discord $discord) => $listenersHandler->dispatchEvent(new GuildScheduledEventUserAddEvent($data)));
        $discord->on(EV::GUILD_SCHEDULED_EVENT_USER_REMOVE, fn($data, Discord $discord) => $listenersHandler->dispatchEvent(new GuildScheduledEventUserRemoveEvent($data)));

        // guild integrations
        $discord->on(EV::GUILD_INTEGRATIONS_UPDATE, fn(object $guild, Discord $discord) => $listenersHandler->dispatchEvent(new GuildIntegrationsUpdateEvent($guild)));
        $discord->on(EV::INTEGRATION_CREATE, fn(Integration $integration, Discord $discord) => $listenersHandler->dispatchEvent(new IntegrationCreateEvent($integration)));
        $discord->on(EV::INTEGRATION_UPDATE, fn(Integration $integration, Discord $discord, ?Integration $oldIntegration) => $listenersHandler->dispatchEvent(new IntegrationUpdateEvent($integration, $oldIntegration)));
        $discord->on(EV::INTEGRATION_DELETE, fn(object $integration, Discord $discord) => $listenersHandler->dispatchEvent(new IntegrationDeleteEvent($integration)));

        // threads
        $discord->on(EV::THREAD_CREATE, fn(Thread $thread, Discord $discord) => $listenersHandler->dispatchEvent(new ThreadCreateEvent($thread)));
        $discord->on(EV::THREAD_UPDATE, fn(Thread $thread, Discord $discord, ?Thread $oldThread) => $listenersHandler->dispatchEvent(new ThreadUpdateEvent($thread, $oldThread)));
        $discord->on(EV::THREAD_DELETE, fn(object $thread, Discord $discord) => $listenersHandler->dispatchEvent(new ThreadDeleteEvent($thread)));
        $discord->on(EV::THREAD_LIST_SYNC, fn(Collection $threads, Discord $discord) => $listenersHandler->dispatchEvent(new ThreadListSyncEvent($threads)));
        $discord->on(EV::THREAD_MEMBER_UPDATE, fn(Member $member, Discord $discord) => $listenersHandler->dispatchEvent(new ThreadMemberUpdateEvent($member)));
        $discord->on(EV::THREAD_MEMBERS_UPDATE, fn(Thread $thread, Discord $discord) => $listenersHandler->dispatchEvent(new ThreadMembersUpdateEvent($thread)));

        // invites
        $discord->on(EV::INVITE_CREATE, fn(Invite $invite, Discord $discord) => $listenersHandler->dispatchEvent(new InviteCreateEvent($invite)));
        $discord->on(EV::INVITE_DELETE, fn(object $invite, Discord $discord) => $listenersHandler->dispatchEvent(new InviteDeleteEvent($invite)));

        // messages
        $discord->on(EV::MESSAGE_CREATE, fn(Message $message, Discord $discord) => $listenersHandler->dispatchEvent(new MessageCreateEvent($message)));
        $discord->on(EV::MESSAGE_UPDATE, fn(Message $message, Discord $discord, ?Message $oldMessage) => $listenersHandler->dispatchEvent(new MessageUpdateEvent($message, $oldMessage)));
        $discord->on(EV::MESSAGE_DELETE, fn(object $message, Discord $discord) => $listenersHandler->dispatchEvent(new MessageDeleteEvent($message)));
        $discord->on(EV::MESSAGE_DELETE_BULK, fn(Collection $messages, Discord $discord) => $listenersHandler->dispatchEvent(new MessageDeleteBulkEvent($messages)));

        $discord->on(EV::MESSAGE_REACTION_ADD, fn(MessageReaction $reaction, Discord $discord) => $listenersHandler->dispatchEvent(new MessageReactionAddEvent($reaction)));
        $discord->on(EV::MESSAGE_REACTION_REMOVE, fn(MessageReaction $reaction, Discord $discord) => $listenersHandler->dispatchEvent(new MessageReactionRemoveEvent($reaction)));
        $discord->on(EV::MESSAGE_REACTION_REMOVE_ALL, fn(MessageReaction $reaction, Discord $discord) => $listenersHandler->dispatchEvent(new MessageReactionRemoveAllEvent($reaction)));
        $discord->on(EV::MESSAGE_REACTION_REMOVE_EMOJI, fn(MessageReaction $reaction, Discord $discord) => $listenersHandler->dispatchEvent(new MessageReactionRemoveEmojiEvent($reaction)));

        // presences
        $discord->on(EV::PRESENCE_UPDATE, fn(PresenceUpdate $presence, Discord $discord) => $listenersHandler->dispatchEvent(new PresenceUpdateEvent($presence)));
        $discord->on(EV::TYPING_START, fn(TypingStart $typing, Discord $discord) => $listenersHandler->dispatchEvent(new TypingStartEvent($typing)));
        $discord->on(EV::USER_UPDATE, fn(User $user, Discord $discord, ?User $oldUser) => $listenersHandler->dispatchEvent(new BotUserUpdateEvent($user, $oldUser)));

        // stage instances
        $discord->on(EV::STAGE_INSTANCE_CREATE, fn(StageInstance $stageInstance, Discord $discord) => $listenersHandler->dispatchEvent(new StageInstanceCreateEvent($stageInstance)));
        $discord->on(EV::STAGE_INSTANCE_UPDATE, fn(StageInstance $stageInstance, Discord $discord, ?StageInstance $oldStageInstance) => $listenersHandler->dispatchEvent(new StageInstanceUpdateEvent($stageInstance, $oldStageInstance)));
        $discord->on(EV::STAGE_INSTANCE_DELETE, fn(StageInstance $stageInstance, Discord $discord) => $listenersHandler->dispatchEvent(new StageInstanceDeleteEvent($stageInstance)));

        // voices
        $discord->on(EV::VOICE_STATE_UPDATE, fn(VoiceStateUpdate $state, Discord $discord, $oldState) => $listenersHandler->dispatchEvent(new VoiceStateUpdateEvent($state, $oldState)));
        $discord->on(EV::VOICE_SERVER_UPDATE, fn(VoiceServerUpdate $guild, Discord $discord) => $listenersHandler->dispatchEvent(new VoiceServerUpdateEvent($guild)));

        // others
        $discord->on(EV::APPLICATION_COMMAND_PERMISSIONS_UPDATE, fn(CommandPermissions $commandPermission, Discord $discord, ?CommandPermissions $oldCommandPermission) => $listenersHandler->dispatchEvent(new ApplicationCommandPermissionsUpdateEvent($commandPermission, $oldCommandPermission)));
        $discord->on(EV::WEBHOOKS_UPDATE, fn(object $guild, Discord $discord, object $channel) => $listenersHandler->dispatchEvent(new WebhooksUpdateEvent($guild, $channel)));
        $discord->on(EV::INTERACTION_CREATE, fn(Interaction $interaction, Discord $discord) => $listenersHandler->dispatchEvent(new InteractionCreateEvent($interaction)));
    }
}