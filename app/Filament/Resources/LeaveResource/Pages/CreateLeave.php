<?php

namespace App\Filament\Resources\LeaveResource\Pages;

use App\Filament\Resources\LeaveResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Auth;
use App\Models\User;
use Filament\Notifications\Notification;

class CreateLeave extends CreateRecord
{
    protected static string $resource = LeaveResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = Auth::user()->id;
        return $data;
    }

    protected function afterCreate(): void
    {
        // Get the created leave record
        $leave = $this->getRecord();
        
        // Send notification to super admins about the new leave request
        $admins = User::whereHas('roles', function ($query) {
            $query->where('name', 'super_admin');
        })->get();
        
        foreach ($admins as $admin) {
            Notification::make()
                ->title('New Leave Request')
                ->body('A new leave request has been submitted by ' . $leave->user->name . ' from ' . $leave->start_date . ' to ' . $leave->end_date . '.')
                ->info()
                ->sendToDatabase($admin);
        }
        
        // Send confirmation notification to the user who submitted the request
        Notification::make()
            ->title('Leave Request Submitted')
            ->body('Your leave request from ' . $leave->start_date . ' to ' . $leave->end_date . ' has been submitted successfully and is pending approval.')
            ->success()
            ->sendToDatabase($leave->user);
    }
}