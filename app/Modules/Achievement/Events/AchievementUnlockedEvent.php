<?php

namespace App\Modules\Achievement\Events;

use App\Modules\Achievement\Models\Achievement;
use App\Modules\User\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AchievementUnlockedEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public readonly Achievement $achievement, public readonly User $user)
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
        return 'achievement.unlocked';
    }

    /**
     * The event payload
     * 
     * @return array
     */
    public function broadcastWith()
    {
        return [
            'achievement_name' => $this->achievement->name,
            'user' => $this->user,
        ];
    }
}
