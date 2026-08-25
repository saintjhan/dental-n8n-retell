<?php

namespace App\Filament\Widgets;

use App\Models\Appointment;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AppointmentStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $total = Appointment::count();
        $confirmed = Appointment::where('status', 'confirmed')->count();
        $pending = Appointment::where('status', 'pending')->count();
        $aiVoiceBooked = Appointment::where('source', 'ai_voice')->count();
        $aiChatBooked = Appointment::where('source', 'ai_chat')->count();

        return [
            Stat::make('Total appointments', $total)
                ->color('gray'),

            Stat::make('Confirmed', $confirmed)
                ->color('success'),

            Stat::make('Pending', $pending)
                ->color('warning'),

            Stat::make('Booked via Arianna (Voice)', $aiVoiceBooked)
                ->description('Voice agent bookings')
                ->color('primary'),

            Stat::make('Booked via Arianna (Chat)', $aiChatBooked)
                ->description('Chat widget bookings')
                ->color('info'),
        ];
    }
}
