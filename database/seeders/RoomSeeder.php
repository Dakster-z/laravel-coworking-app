<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;
use App\Models\Equipment;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        // Define real coworking rooms
        $rooms = [
            [
                'name' => 'L\'Open Space Central',
                'capacity' => 20,
                'photo_url' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=800&q=80',
                'description' => 'Un grand espace ouvert lumineux favorisant la collaboration et la créativité. Idéal pour les freelances et les petites équipes.'
            ],
            [
                'name' => 'Salle de Réunion "Vision"',
                'capacity' => 8,
                'photo_url' => 'https://images.unsplash.com/photo-1517502884422-41e157d44301?auto=format&fit=crop&w=800&q=80',
                'description' => 'Une salle de réunion moderne et insonorisée, parfaite pour vos brainstormings et présentations clients.'
            ],
            [
                'name' => 'Le Creative Lab',
                'capacity' => 6,
                'photo_url' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80',
                'description' => 'Un espace décontracté avec canapés et tableaux blancs pour libérer votre potentiel créatif.'
            ],
            [
                'name' => 'Salle de Conférence "Summit"',
                'capacity' => 50,
                'photo_url' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=800&q=80',
                'description' => 'Notre plus grande salle, équipée pour les séminaires, formations et grandes conférences.'
            ],
            [
                'name' => 'Bureau Privé "Focus"',
                'capacity' => 4,
                'photo_url' => 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=800&q=80',
                'description' => 'Un bureau privé calme et élégant pour travailler en toute sérénité ou recevoir des partenaires.'
            ],
            [
                'name' => 'L\'Espace Détente',
                'capacity' => 15,
                'photo_url' => 'https://images.unsplash.com/photo-1527192491265-7e15c55b1ed2?auto=format&fit=crop&w=800&q=80',
                'description' => 'Un coin lounge confortable pour les pauses café et les échanges informels.'
            ],
        ];

        $equipmentIds = Equipment::pluck('id')->all();

        foreach ($rooms as $roomData) {
            $room = Room::firstOrCreate(
                ['name' => $roomData['name']], // Check by name to avoid duplicates
                $roomData
            );
            
            // Sync random equipment if not already attached
            if ($room->equipments()->count() === 0) {
                 $attach = collect($equipmentIds)->shuffle()->take(rand(2, 5))->all();
                 $room->equipments()->sync($attach);
            }
        }
    }
}
