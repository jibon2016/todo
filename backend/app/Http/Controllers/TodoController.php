<?php

namespace App\Http\Controllers;

use App\Http\Resources\TodoResource;
use App\Models\Todo;
use App\Traits\CommonResponse;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class TodoController extends Controller
{
    use CommonResponse, ValidatesRequests;
    public function index()
    {
        try {
            $this->data = TodoResource::collection(auth()->user()->todos()->get());
            $this->status_message = __('Todo List Fetched Successfully.');
        } catch (\Throwable $throwable) {
            $this->status_message = 'Failed! ' . $throwable->getMessage();
            Log::error('API_TODO_FETCH_FAILED', ['error' => $throwable->getMessage()]);
            $this->status_code = $this->status_code_failed;
            $this->status = false;
        }
        return $this->commonApiResponse();
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            $validator = Validator::make($request->all(), [
                'title' => 'required|string|min:0',
                'description' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                $this->status = false;
                $this->status_message = 'Validation failed';
                $this->status_code = 422;
                $this->data = $validator->errors();
                return $this->commonApiResponse();
            }
            $todo = Todo::create([
                'user_id' => auth()->id(),
                'title' => $request->input('title'),
                'description'  => $request->input('description'),
            ]);
            $this->data = TodoResource::collection(auth()->user()->todos()->get());
            DB::commit();
            $this->status_message = __('Todo Created Successfully.');
        } catch (\Throwable $throwable) {
            $this->status_message = 'Failed! ' . $throwable->getMessage();
            Log::error('API_TODO_CREATE_FAILED', ['error' => $throwable->getMessage()]);
            $this->status_code = $this->status_code_failed;
            $this->status = false;
        }
        return $this->commonApiResponse();
    }

    public function update(Request $request, string $id)
    {
        try {
            DB::beginTransaction();
            $validator = Validator::make($request->all(), [
                'title' => 'required|string|min:0',
                'description' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                $this->status = false;
                $this->status_message = 'Validation failed';
                $this->status_code = 422;
                $this->data = $validator->errors();
                return $this->commonApiResponse();
            }
            $todo = Todo::findOrFail($id);
            $todo->update([
                'title' => $request->input('title'),
                'description'  => $request->input('description'),
            ]);
            $this->data = TodoResource::collection(auth()->user()->todos()->get());
            DB::commit();
            $this->status_message = __('Todo Updated Successfully.');
        } catch (\Throwable $throwable) {
            $this->status_message = 'Failed! ' . $throwable->getMessage();
            Log::error('API_TODO_UPDATE_FAILED', ['error' => $throwable->getMessage()]);
            $this->status_code = $this->status_code_failed;
            $this->status = false;
        }
        return $this->commonApiResponse();
    }

    public function destroy(string $id) {
        try {
            DB::beginTransaction();

            $todo = Todo::findOrFail($id);
            $todo->delete();
            $this->data = TodoResource::collection(auth()->user()->todos()->get());
            DB::commit();
            $this->status_message = __('Todo Delete Successfully.');
        } catch (\Throwable $throwable) {
            $this->status_message = 'Failed! ' . $throwable->getMessage();
            Log::error('API_TODO_DELETE_FAILED', ['error' => $throwable->getMessage()]);
            $this->status_code = $this->status_code_failed;
            $this->status = false;
        }
        return $this->commonApiResponse();
    }
}
