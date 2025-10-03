<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use App\Services\Admin\UserNotesService;
use Exception;

class AdminNoteController extends Controller
{
    use ResponseTrait;
    
    public function index(Request $request,UserNotesService $service)
    {
        $notes = $service->notesList();
        if($request->expectsJson()) {
                $notes = $notes->where('status',1)->select('note');
                return response()->json([
                    'success' => true,
                    'data'    => $notes
                ]);
            
            }
        $data['notes'] = $notes; 
        return view('admin/setting/notes/notes_list',$data);
    }
    
    public function create()
    {
        return view('admin/setting/notes/add_notes');
    }
    public function storeOrUpdate(Request $request , UserNotesService $service, $id =null){
        $request->validate([
            'note'   => 'required|string',
        ]);

        try {
            $note = $service->createUpdate($request->all(), $id);
            $message = ($id == 0)? "Note created successfully" :"Note updated successfully";
            if($request->submit_button == 'admin.edit.note.view'){
                return $this->notify($message,'success',route($request->submit_button,base64_encode($id)));
            }
                return $this->notify($message,'success',route($request->submit_button));
        } catch (Exception $e) {
            \Log::error('Notes create update failed', ['error' => $e->getMessage()]);
            
            return $this->notification($e->getMessage(),'error');
        }
    }
    
    public function edit(UserNotesService $service,$id)
    {
        $id = base64_decode($id,true);
        $data['notes_detail'] = $service->detail($id);
        
        return view('admin/setting/notes/edit_notes',$data);
    }
    
    public function activeBan(UserNotesService $service,$id){
        try{
            $id = base64_decode($id,true);
            $note = $service->activeBan($id);

            if (!$note) {
                return $this->notification('Note not found','error');
            }
                $message = $note->status == 0 ? 'Note activated' : 'Note banned';
                return $this->notification($message,'success');
            
        }catch (Exception $e) {
            \Log::error('Notes active ban failed', ['error' => $e->getMessage()]);
            
            return $this->notification($e->getMessage(),'error');
        }
    }
    
    public function destroy(UserNotesService $service,$id){
        try{
             $id = base64_decode($id,true);
             $deleted = $service->delete($id);

            if(!$deleted) {
                return $this->notification('Note not found','error');
            }
            return $this->notification('Note deleted successfully','success');
        }catch (Exception $e) {
            \Log::error('Notes delete failed', ['error' => $e->getMessage()]);
            
            return $this->notification($e->getMessage(),'error');
        }
    }

    
}