<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    //


    public function dashboard()
    {
        return view('admin.dashboard',[
                        'totalRooms' => Room::count(),
                                    'availableBeds' => Room::sum('available_beds'),
                                                'activeAllocations' => Allocation::where('status', 'Active')->count(),
                                                            'students' => User::where('role', 'student')->count(),





        ]);
    }
}
