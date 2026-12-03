<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Befana'],
            [
                'title' => 'Befana',
                'happened_on' => '6 January',
                'place' => 'Italy',
                'summary' => 'An old woman brings sweets to children on Epiphany.',
                'practice' => 'This is Italian. It is not Santa Claus with a new name.',
                'source' => 'Italian custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Día de Reyes'],
            [
                'title' => 'Día de Reyes',
                'happened_on' => '6 January',
                'place' => 'Spain and parts of Latin America',
                'summary' => 'The Three Kings bring the gifts. A rosca cake is shared.',
                'practice' => 'In Spain the parade is on the 5th in many cities.',
                'source' => 'Spanish custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Christmas is not one day'],
            [
                'title' => 'Christmas is not one day',
                'happened_on' => '24, 25, or 7 January',
                'place' => 'Europe',
                'summary' => 'Many Orthodox churches keep Christmas on 7 January. Western churches keep 25 December. Some families do both.',
                'practice' => 'Ask which morning the gifts are for.',
                'source' => 'Church calendars',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Burns Night'],
            [
                'title' => 'Burns Night',
                'happened_on' => '25 January',
                'place' => 'Scotland',
                'summary' => 'The supper for Robert Burns. Haggis, a poem, and a whisky toast.',
                'practice' => 'Read the Address only if someone there can carry it. Do not mock the poem.',
                'source' => 'Scottish custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Carnival before Lent'],
            [
                'title' => 'Carnival before Lent',
                'happened_on' => 'The week the city publishes',
                'place' => 'Venice, Cologne, Cádiz',
                'summary' => 'Catholic Carnival is not one parade. Venice is masked. Cologne is a set of sessions. Cádiz is a song contest.',
                'practice' => 'Use the city\'s poster for the year.',
                'source' => 'City calendars',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Semana Santa'],
            [
                'title' => 'Semana Santa',
                'happened_on' => 'The week before Easter',
                'place' => 'Spain',
                'summary' => 'Brotherhoods carry floats. Seville, Málaga, and Valladolid do not keep the same timetable.',
                'practice' => 'Name the city. Silence is part of some streets.',
                'source' => 'Local brotherhood schedules',
            ]
        );
    }
}
