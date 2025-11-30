<?php

namespace App\Filament\Resources\LeaveResource\Pages;

use App\Filament\Resources\LeaveResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditLeave extends EditRecord
{
    protected static string $resource = LeaveResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        // Get the updated leave record
        $leave = $this->getRecord();
        
        // Get the original record from database for comparison
        $original = $leave->getOriginal();
        $originalStatus = $original['status'] ?? null;
        
        // Only send notification if status actually changed
        if ($originalStatus && $originalStatus !== $leave->status) {
            // Send notification to the user based on the status
            if ($leave->status === 'approved') {
                Notification::make()
                    ->title('Leave Request Approved')
                    ->body('Your leave request from ' . $leave->start_date . ' to ' . $leave->end_date . ' has been approved.')
                    ->success()
                    ->sendToDatabase($leave->user);
                    
            } elseif ($leave->status === 'rejected') {
                Notification::make()
                    ->title('Leave Request Rejected')
                    ->body('Your leave request from ' . $leave->start_date . ' to ' . $leave->end_date . ' has been rejected. Reason: ' . ($leave->note ?? 'No reason provided'))
                    ->danger()
                    ->sendToDatabase($leave->user);
            }
        }
    }
}