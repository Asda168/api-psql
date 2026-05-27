<?php

namespace App\Actions\Employee;

use App\Models\Employee;
use App\Helpers\MediaHelper;
use Illuminate\Support\Facades\DB; 

class HandleEmployeeCreatedAction
{
    public function execute($request, $user)
    {
        DB::beginTransaction();
        try {
            
            $item = Employee::create($this->prepareData($request, $user));

            DB::commit();

            return;
        
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function prepareData($request, $user)
    {
        return [
            'client_id' => $request->client_id,
            'name' => $request->name,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'address' => $request->address,
            'birthday' => $request->birthday,
            'join_date' => $request->join_date,
            'leave_date' => $request->leave_date,
            'media_id' => $request->media_id,
            'is_active' => $request->is_active ?? true,
            'token' => $request->token,
        ];
    }
}