<?php

namespace App\Http\Controllers;
use App\Models\Todo;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Todo::query()->where('user_id', auth()->id());

        // Search by title
        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where('title', 'like', "%{$q}%");
        }

        // Filter by status
        $status = $request->get('status');
        if ($status === 'active') {
            $query->where('is_completed', 0);
        } elseif ($status === 'completed') {
            $query->where('is_completed', 1);
        }

        $todos = $query->orderBy('created_at', 'desc')->get();

        // counts for sidebar
        $countsAll = Todo::where('user_id', auth()->id())->count();
        $countsActive = Todo::where('user_id', auth()->id())->where('is_completed', 0)->count();
        $countsCompleted = Todo::where('user_id', auth()->id())->where('is_completed', 1)->count();

        return view('todos', compact('todos', 'countsAll', 'countsActive', 'countsCompleted'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
		
        $validator = Validator::make($request->all(), [
            'title' => 'required',
        ]);

        if ($validator->fails())
        {
            return redirect()->route('todos.index')->withErrors($validator);
        }

        Todo::create([
            'title'=>$request->get('title'),
            'user_id' => auth()->id(),
        ]);

               return redirect()->route('todos.index')->with('success', 'Todo Inserted!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $todo = Todo::where('id', $id)->first();
        return view('edit-todo', compact('todo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
        ]);

        if ($validator->fails())
        {
            return redirect()->route('todos.edit',['todo'=>$id])->withErrors($validator);
        }



        $todo=Todo::where('id',$id)->first();
        $todo->title=$request->get('title');
        $todo->is_completed=$request->get('is_completed');
        $todo->save();

        return redirect()->route('todos.index')->with('success', 'Updated Todo!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Todo::where('id', $id)->delete();
        return redirect()->route('todos.index')->with('success', 'Deleted Todo!');

    }
}
