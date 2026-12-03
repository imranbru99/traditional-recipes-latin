<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Pan de muerto'],
            [
                'title' => 'Pan de muerto',
                'happened_on' => 'Late October',
                'place' => 'Mexico',
                'summary' => 'A bread for the ofrenda, with bone-shaped pieces of dough.',
                'practice' => 'Bakeries publish their date. Do not ice it like a birthday cake unless the bakery does.',
                'source' => 'Food custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Hallacas and pasteles'],
            [
                'title' => 'Hallacas and pasteles',
                'happened_on' => 'Christmas weeks',
                'place' => 'Venezuela and Puerto Rico',
                'summary' => 'Both are leaf-wrapped dough. The filling and the leaf are not the same.',
                'practice' => 'Name the island or the country.',
                'source' => 'Food custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Alebrije and barro negro'],
            [
                'title' => 'Alebrije and barro negro',
                'happened_on' => 'Two workshops',
                'place' => 'Oaxaca and wider Mexico',
                'summary' => 'Painted fantastical animals and black clay are different towns\' work.',
                'practice' => 'Name the town.',
                'source' => 'Craft towns',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Posadas'],
            [
                'title' => 'Posadas',
                'happened_on' => '16–24 December',
                'place' => 'Mexico',
                'summary' => 'Nine nights of the journey to Bethlehem, with a song at the door.',
                'practice' => 'The song is the point. Learn the year\'s verses from the parish.',
                'source' => 'Parish custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A compadre'],
            [
                'title' => 'A compadre',
                'happened_on' => 'Godparent ties',
                'place' => 'Latin Catholic families',
                'summary' => 'Compadrazgo ties families beyond blood. A tree that only draws blood misses the room.',
                'practice' => 'Ask who counts as family before you draw the box.',
                'source' => 'Family record',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A temazcal is a rite'],
            [
                'title' => 'A temazcal is a rite',
                'happened_on' => 'Not a spa voucher',
                'place' => 'Mesoamerican practice',
                'summary' => 'A sweat lodge has a guide and a community. A hotel steam room is not the same.',
                'practice' => 'This desk does not book a ceremony or give a treatment.',
                'source' => 'Cultural note, not medical advice',
            ]
        );
    }
}
