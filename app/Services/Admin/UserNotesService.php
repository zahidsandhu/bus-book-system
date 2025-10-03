<?php

namespace App\Services\Admin;

use App\Models\Admin\UserNotes;
use Illuminate\Database\Eloquent\Collection;
use Exception;

class UserNotesService
{
    /**
     * Create or Update Note
     */
    public function createUpdate(array $data, $id = null): UserNotes
    {
        
            return UserNotes::updateOrCreate(
                ['id' => $id],
                [
                    'note'   => $data['note'] ?? '',
                ]
            );
        
    }

    /**
     * Get All Notes List
     */
    public function notesList(): Collection
    {
        return UserNotes::latest()->get();
    }
    public function detail($id)
    {
        return UserNotes::find($id);
    }

    /**
     * Delete a Note
     */
    public function delete(int $id): bool
    {
        $note = UserNotes::find($id);
        if (!$note) {
            return false;
        }
        return $note->delete();
    }

    /**
     * Change Active/Ban Status
     */
    public function activeBan(int $id): ?UserNotes
    {
        $note = UserNotes::find($id);
        if (!$note) {
            return null;
        }

        $note->status = $note->status == 0 ? 1 : 0;
        $note->save();

        return $note;
    }
}
