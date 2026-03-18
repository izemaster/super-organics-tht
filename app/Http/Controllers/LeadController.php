<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeadController extends Controller
{
   public function index()
    {
        $leadsWithUsers = DB::table('leads')
                        ->select([
                            'leads.*',
                            'users.id as user_id',
                            'users.name as user_name',
                            'users.email as user_email',
                            'users.created_at as user_created_at',
                            'users.updated_at as user_updated_at'
                        ])
                        ->leftJoin('users','leads.assigned_user_id','=','users.id')
                        ->get();

        return response()->json($leadsWithUsers);
    }

}
