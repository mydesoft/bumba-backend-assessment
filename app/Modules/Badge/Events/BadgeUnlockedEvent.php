<?php

namespace App\Modules\Badge\Events;

use App\Modules\Badge\Models\Badge;
use App\Modules\User\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BadgeUnlockedEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public readonly Badge $badge, public readonly User $user)
    {
        //
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel("user_{$this->user->id}"),
        ];
    }

    /**
     * The event's broadcast name.
     * 
     * @return string
     */
    public function broadcastAs()
    {
        return 'badge.unlocked';
    }

    /**
     * The event payload
     * 
     * @return array
     */
    public function broadcastWith()
    {
        return [
            'badge_name' => $this->badge->name,
            'user' => $this->user,
        ];
    }
}
