<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $images = [
            'https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?w=600&q=80',
            'https://images.unsplash.com/photo-1497366216548-37526070297c?w=600&q=80',
            'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?w=600&q=80',
            'https://images.unsplash.com/photo-1497366811353-6870744d04b2?w=600&q=80',
            'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=600&q=80',
        ];

        Room::all()->each(function ($room, $index) use ($images) {
            $room->update(['image' => $images[$index % count($images)]]);
        });
    }
}