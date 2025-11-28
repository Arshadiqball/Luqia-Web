<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserMatch;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class UserMatchController extends Controller
{
    public function index($id)
    {
        $requests = [];

        return view('admin.user_matches.index', compact('requests','id'));
    }

    public function getUserMatchList(Request $request) {
        $sqlBuilder = UserMatch::select([
            'user_matches.*',
            'users.name',
            'users.nick_name',
            'users.dial_code',
            'users.phone',
            'users.email',
            'users.gender',
            'users.created_at',
            'users.profile_image',
            'users.user_number',
            'nationalities.name as nationality_name',
            'sects.name as sect_name',
            'marital_statuses.name as marital_status_name',
        ])->with('match')
        ->leftJoin('users', 'user_matches.matched_user_id', '=', 'users.id')
        ->leftJoin('nationalities', 'users.nationality_id', '=', 'nationalities.id')
        ->leftJoin('user_details', 'users.id', '=', 'user_details.user_id')
        ->leftJoin('sects', 'user_details.sect_id', '=', 'sects.id')
        ->leftJoin('marital_statuses', 'user_details.marital_status_id', '=', 'marital_statuses.id')
        ->where(['role_id' => 2]);

        $sqlBuilder->orderBy('user_matches.id', 'desc');

        return DataTables::of($sqlBuilder)
            ->filter(function ($query) use ($request) {
                if ($request->has('search') && !empty($request->search['value'])) {
                    $query->where(function ($query) use ($request) {
                        $query->where('users.name', 'ilike', "%{$request->search['value']}%")
                        ->orWhere('users.nick_name', 'ilike', "%{$request->search['value']}%")
                        ->orWhere('users.dial_code', 'ilike', "%{$request->search['value']}%")
                        ->orWhere('users.phone', 'ilike', "%{$request->search['value']}%")
                        ->orWhere('users.email', 'ilike', "%{$request->search['value']}%")
                        ->orWhere('users.user_number', 'ilike', "%{$request->search['value']}%")
                        ->orWhere('nationalities.name', 'ilike', "%{$request->search['value']}%")
                        ->orWhere('sects.name', 'ilike', "%{$request->search['value']}%");
                    });
                }

                if ($request->has('user_id') && !empty($request->user_id)) {
                    $query->where('user_matches.user_id', $request->user_id);
                }
            })
            ->editColumn('user_image', function ($data) {
                $profileImage = !empty($data->match->profile_image_url) ? $data->match->profile_image_url : asset('assets/images/camera_placeholder.png');
                return '<div style="text-align:center;"><img src="' . $profileImage . '" class="rounded-circle avatar-xs" alt="profile-image"></div>';
                
            })

            ->editColumn('phone', function ($data) {
                return $data->dial_code . ' ' . $data->phone;
            })
            ->editColumn('match_percentage', function ($data) {
                return $data->match_percentage.'%';
            })
            ->editColumn('status', function ($data) {
                switch ($data->status) {
                    case 0:
                        return '<span class="badge bg-warning">Pending</span>';
                    case 1:
                        return '<span class="badge bg-success">Accepted</span>';
                    case 2:
                        return '<span class="badge bg-danger">Rejected</span>';
                    default:
                        return '<span class="badge bg-secondary">Unknown</span>';
                }
            })
            ->editColumn('created_at', function ($data) {
            return $data->created_at->format('d/m/y H:i A');
            })
            ->addColumn('action', function ($data) {
                $detailsUrl = route('admin.user_matches.details', ['id' => $data->id]);
                $html = '<div class="dropdown">
                                        <a href="#" class="btn btn-soft-secondary btn-sm" role="button" id="dropdownMenuLink5" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ri-more-2-fill"></i>
                                        </a>

                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink5">
                                            <li><a class="dropdown-item" href="' . $detailsUrl . '">Details</a></li>
                                        </ul>
                                    </div>';
            return $html;
            })
            ->rawColumns(['user_image','status','action'])
            ->make(true);
    }

    public function show($id)
    {
        $match = UserMatch::findOrFail($id);
        $user = User::with('details')->findOrFail($match->user_id);
        $user1 = User::with('details')->findOrFail($match->matched_user_id);
        $back = route('admin.user_matches.index', ['id' => $match->user_id]);
        $pageTitle = 'Match Details';

        return view('admin.user_matches.details', compact('user','user1','back','pageTitle','match'));
    }

}
