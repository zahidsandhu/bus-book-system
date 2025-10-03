<?php

use Illuminate\Support\Facades\File;
use Carbon\Carbon;

    function getAge($birth_date){
        if (!$birth_date) {
            return null;
        }
    
        try {
            $birthDate = Carbon::parse($birth_date);
            $now = Carbon::now();
    
            $diff = $birthDate->diff($now);
    
            return "{$diff->y} years, {$diff->m} months, {$diff->d} days";
        } catch (\Exception $e) {
            // In case of invalid date format
            return null;
        }
    }

    function maskEmail($email) {
        [$name, $domain] = explode('@', $email);
        $maskedName = substr($name, 0, 3) . str_repeat('*', max(strlen($name) - 3, 0));
        // [$domainName, $tld] = explode('.', $domain);
        // $maskedDomain = substr($domainName, 0, 2) . str_repeat('*', max(strlen($domainName) - 2, 0));
        return $maskedName . $domain;
    }
    
      function imageUpload($imageName, $imageLocation, $old_image_name = ''){
        if (!File::exists($imageLocation)) {
            File::makeDirectory($imageLocation, 0755, true);
        }
    
        $name_gen = hexdec(uniqid());
        $img_ext = strtolower($imageName->getClientOriginalExtension()); 
        $image_name = $name_gen . '.' . $img_ext;
    
        $upload_location = public_path($imageLocation);
        $last_image_path = $upload_location . '/' . $image_name;
    
        $imageName->move($upload_location, $image_name);
    
        if (!empty($old_image_name) && File::exists(public_path($old_image_name))) {
            File::delete(public_path($old_image_name));
        }
    
        return $imageLocation . $image_name;
    }
    
     function RemoveImage($image_path){
         $image_path = public_path($image_path);
         if (File::exists($image_path)) {
            File::delete($image_path);
        }
        return true;
     } 
     function SaveBase64Image($image,$image_storage_path,$fileDynamicName = ''){
            $base64Image = $image;
    
            // Remove the data:image/png;base64, header
            $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);
            $imageData = base64_decode($base64Image);
            
            $filename = $fileDynamicName.'image_' . time() . '.png';
            $publicPath = public_path($image_storage_path . $filename); // Path to public directory
            $check_path_exist = public_path($image_storage_path); // check Path exist in public directory
            
            if (!File::exists($check_path_exist)) {
                File::makeDirectory($check_path_exist, 0777, true, true);
            }
            
            // Save the image to the public directory
            file_put_contents($publicPath, $imageData);
           return $imageUrl = $image_storage_path . $filename;
        }
       