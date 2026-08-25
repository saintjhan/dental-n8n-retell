<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AppointmentResource\Pages;
use App\Models\Appointment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AppointmentResource extends Resource
{
    protected static ?string $model = Appointment::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Appointments';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Patient')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('patient_name')
                        ->label('Patient name')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('phone')
                        ->tel()
                        ->required()
                        ->maxLength(50),
                    Forms\Components\TextInput::make('email')
                        ->email()
                        ->maxLength(255),
                    Forms\Components\Select::make('source')
                        ->options([
                            'ai_voice' => 'Arianna (AI voice agent)',
                            'ai_chat' => 'Arianna (AI chat agent)',
                            'website_form' => 'Website form',
                            'manual' => 'Added manually',
                        ])
                        ->default('manual')
                        ->required(),
                ]),

            Forms\Components\Section::make('Appointment details')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('service')
                        ->maxLength(255)
                        ->placeholder('e.g. General Checkup'),
                    Forms\Components\DateTimePicker::make('scheduled_at')
                        ->seconds(false),
                    Forms\Components\Select::make('status')
                        ->options([
                            'pending' => 'Pending',
                            'confirmed' => 'Confirmed',
                            'completed' => 'Completed',
                            'cancelled' => 'Cancelled',
                        ])
                        ->default('pending')
                        ->required(),
                    Forms\Components\TextInput::make('call_id')
                        ->label('Voice agent call ID')
                        ->maxLength(255)
                        ->helperText('Optional reference from Retell, if this appointment came from a voice call.'),
                ]),

            Forms\Components\Textarea::make('notes')
                ->rows(4)
                ->columnSpanFull()
                ->placeholder('Anything Arianna captured from the call — reason for visit, preferences, etc.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('patient_name')
                    ->label('Patient')
                    ->weight('bold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('service')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('scheduled_at')
                    ->label('Date & time')
                    ->dateTime('M j, g:i A')
                    ->sortable(),
                Tables\Columns\TextColumn::make('source')
                    ->label('Booked via')
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->color(fn(string $state): string => match ($state) {
                        'ai_voice' => 'primary',
                        'ai_chat' => 'info',
                        'website_form' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'ai_voice' => 'Arianna (Voice)',
                        'ai_chat' => 'Arianna (Chat)',
                        'website_form' => 'Website form',
                        default => 'Manual',
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'warning',
                        'confirmed' => 'success',
                        'completed' => 'info',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Booked on')
                    ->dateTime('M j, g:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('scheduled_at', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),
                Tables\Filters\SelectFilter::make('source')
                    ->options([
                        'ai_voice' => 'Arianna (Voice)',
                        'ai_chat' => 'Arianna (Chat)',
                        'website_form' => 'Website form',
                        'manual' => 'Manual',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAppointments::route('/'),
            'create' => Pages\CreateAppointment::route('/create'),
            'edit' => Pages\EditAppointment::route('/{record}/edit'),
        ];
    }
}