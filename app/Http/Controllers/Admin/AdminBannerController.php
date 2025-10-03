<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\ResponseTrait;
use App\Models\Admin\AppBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminBannerController extends Controller
{
    use ResponseTrait;
    
    public function index(Request $request ,$type=null){
        $banners = AppBanner::latest()->get();
        if($request->expectsJson()) {
                 $banners = AppBanner::where('status', 1)
                            ->when($type != '', function ($query) use ($type) {
                                $query->where('type', $type);
                            })
                            ->select('type', 'upload_banner')
                            ->latest()
                            ->get()
                            ->map(function ($banner) {
                                return [
                                    'type'          => $banner->type,
                                    'upload_banner' => asset($banner->upload_banner), 
                                ];
                            });
                return response()->json([
                    'success' => true,
                    'data'    => $banners
                ]);
            
            }
        $data['banners'] = $banners;
        return view('admin/setting/banner/banner_list',$data);
    }
    
    public function create(){
        return view('admin/setting/banner/add_banner');
    }
    
    public function saveUpdate(Request $request, $id = null){
    
        $validated = $request->validate([
            'upload_banner' => [
                $id ? 'nullable' : 'required',
                'image',
                'mimes:jpeg,jpg,png,webp,JPEG,JPG,PNG,WEBP',
                'max:300', // 300 KB
                'dimensions:width=327,height=420',
            ],
            'type' => 'required|string|max:255',
        ], [
            'upload_banner.required'   => 'Banner image is required.',
            'upload_banner.image'      => 'The file must be an image.',
            'upload_banner.mimes'      => 'Only jpeg, png, jpg, and webp formats are allowed.',
            'upload_banner.max'        => 'Image size must not be greater than 300 KB.',
            'upload_banner.dimensions' => 'Image must be exactly 327px wide and 420px high.',
            'type.required'            => 'Type field is required.',
        ]);
        
        try{
             $banner = ($id != 0) ? AppBanner::findOrFail($id) : new AppBanner();
             
             $message = ($id != 0) ? 'Banner updated successfully!' : 'Banner created successfully!';
             $old_banner = $banner->upload_banner ?? '';
             if ($request->hasFile('upload_banner')){
                $file = $request->file('upload_banner');
               $banner->upload_banner = imageUpload($file,'app_banners/',$old_banner);
            }
             $banner->type = $validated['type'];

            $banner->save();
            
            if($request->submit_button == 'admin.update.banner.view'){
                return $this->notify($message,'success',route($request->submit_button,base64_encode($id)));
            }
            return $this->notify($message,'success',route($request->submit_button));
        }catch (Exception $e) {
            \Log::error('app banner failed', ['error' => $e->getMessage()]);
            return $this->notification($e->getMessage(),'error');
        }
    }
    
    public function edit($id){
        $id = base64_decode($id,true);
        $data['banner_detail'] = AppBanner::find($id);
        return view('admin/setting/banner/edit_banner',$data);
    }
    public function activeBan($id){
        try {
            $id = base64_decode($id,true);
            $banner = AppBanner::findOrFail($id);
    
            // Toggle status
            $message = $banner->status ? 'Banner activated successfully!' : 'Banner banned successfully!';
            
            $banner->status = $banner->status == 1 ? 0 : 1;
            $banner->save();
            
            return $this->notification($message,'success');
            
        } catch (\Exception $e) {
            \Log::error('app banner failed', ['error' => $e->getMessage()]);
            return $this->notification('Something went wrong!'.$e->getMessage(),'error');
            
        }
    }
    
    public function destroy($id){
        try{
            $id = base64_decode($id,true);
            $banner = AppBanner::findOrFail($id);
    
            if ($banner->upload_banner && file_exists(public_path($banner->upload_banner))) {
                RemoveImage($banner->upload_banner);
            }
            $banner->delete();
            
            return $this->notification('Banner deleted successfully!','success');
           
        }catch(\Exception $e) {
            return $this->notification('Something went wrong!'.$e->getMessage(),'error');
        }
    }

    
}