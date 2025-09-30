<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Todo;
use App\Http\Resources\TodoResource;

class TodoStatusController extends Controller
{
    public function toggle($id)
    {
        $todo = Todo::findOrFail($id);
        $todo->status = 'Completed';
        $todo->save();

        return new TodoResource($todo);
    }
}
