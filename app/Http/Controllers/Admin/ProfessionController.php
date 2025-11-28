<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profession;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class ProfessionController extends Controller
{
    public function index()
    {
        $professions = Profession::orderBy('created_at', 'desc')->get();

        return view('admin.professions.index', compact('professions'));
    }

    public function getProfessionList(Request $request)
    {
        $sqlBuilder = Profession::select([
            'professions.id',
            'professions.name',
            'professions.name_ar',
            'professions.status',
        ]);

        return DataTables::of($sqlBuilder)
            ->filter(function ($query) use ($request) {
                if ($request->has('search') && !empty($request->search['value'])) {
                    $query->where('professions.name', 'ilike', "%" . $request->search['value'] . "%")
                    ->orWhere('professions.name_ar', 'ilike', "%" . $request->search['value'] . "%");
                }
            })
            ->editColumn('status', function ($data) {
                return '<div class="status">
                <div class="form-check form-switch ">
                    <input class="form-check-input status-checkbox" type="checkbox" role="switch" id="SwitchCheck4" data-url="' . route('admin.professions.status', ['id' => $data->id]) . '" data-id="' . $data->id . '" ' . (!empty($data->status) && $data->status == 1 ? 'checked' : '') . ' />
                </div>
            </div>';
            })
            ->addColumn('action', function ($data) {
                $html = '<div class="dropdown">
                                        <a href="#" class="btn btn-soft-secondary btn-sm" role="button" id="dropdownMenuLink5" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ri-more-2-fill"></i>
                                        </a>
                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink5">
                                            <li><a class="dropdown-item" href="' . route('admin.professions.edit', ['id' => $data->id]) . '">Edit</a></li>
                                            <li><a class="dropdown-item delete-btn" data-url="' . route('admin.professions.destroy', ['id' => $data->id]) . '">Delete</a></li>
                                        </ul>
                                    </div>';
                return $html;
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    public function create()
    {
        $profession = "";

        return view('admin.professions.create', compact('profession'));
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'status' => 'required|in:0,1',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        if ($request->id) {
            $profession = Profession::find($request->id);

            if (!$profession) {
                return response()->json(['status' => 'error', 'message' => 'Profession not found'], 404);
            }

            $profession->name = $request->name;
            $profession->name_ar = $request->name_ar;
            $profession->status = $request->status;
            $profession->save();

            return response()->json(['status' => 'success', 'message' => 'Profession updated successfully']);
        } else {
            $alreadyExists = Profession::where('name', $request->name)->orWhere('name_ar', $request->name_ar)->first();
            if ($alreadyExists) {
                return response()->json(['status' => 'error', 'message' => 'Profession already exists'], 422);
            }
            $profession = Profession::create([
                'name' => $request->name,
                'name_ar' => $request->name_ar,
                'status' => $request->status,
            ]);

            return response()->json(['status' => 'success', 'message' => 'Profession added successfully', 'profession' => $profession]);
        }
    }

    public function edit($id)
    {
        $profession = Profession::findOrFail($id);

        return view('admin.professions.create', compact('profession'));
    }

    public function destroy($id): JsonResponse
    {
        try {
            $profession = Profession::findOrFail($id);
            $profession->delete();
            return response()->json([
                'status' => 'success',
                'message' => 'Profession deleted successfully.'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Profession not found.'
            ], 404);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the profession.'
            ], 500);
        }
    }

    public function statusChange(Request $request, $id)
    {
        $profession = Profession::find($id);

        if (!$profession) {
            return response()->json([
                'status' => 'error',
                'message' => 'Profession not found.'
            ], 404);
        }

        $profession->status = $request->status;
        $profession->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Profession status updated successfully.'
        ]);
    }
}
