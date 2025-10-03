<?php

namespace App\Traits;

trait ResponseTrait
{
     protected function ok($message, $data = []){
        return $this->success($message, $data, 200);
    }
    
    protected function success($message, $data = [], $statusCode = 200){
        return response()->json([
            'data' => $data,
            'message' => $message,
            'status' => $statusCode
        ], $statusCode);
    }
    
    protected function error($message, $statusCode){
        return response()->json([
            'message' => $message,
            'status' => $statusCode
        ], $statusCode);
    }
    
    protected function notification($message,$alert_type){
        $notification = array(
                    'message' => $message,
                    'alert-type' => $alert_type
                );
        
        return redirect()->back()->with($notification);
    }
    public function notify(string $message, string $alert_type = 'success', string $redirectUrl = null){
        $notification = array(
                    'message' => $message,
                    'alert-type' => $alert_type
                );
        return redirect($redirectUrl ?? back())
            ->with($notification);
    }
}