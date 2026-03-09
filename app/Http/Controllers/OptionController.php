<?php
namespace App\Http\Controllers; // หรือ App\Http\Controllers\Admin

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Option;

class OptionController extends Controller
{
    public function index()
    {
        $options = Option::orderBy('id')->get();
        return view('admin.options', compact('options'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'   => 'required|string|max:100',
            'price'  => 'required|integer|min:0',
            'type'   => 'required|string|max:50',   
            'unit'   => 'nullable|string|max:50',
            'active' => 'required|in:0,1',
        ]);

        // default unit
        if (!isset($data['unit']) || $data['unit'] === '') {
            $data['unit'] = '/day';
        }

        Option::create($data);

        return back()->with('success','Option added!');
    }

    public function update(Request $request, Option $option)
    {
        $data = $request->validate([
            'name'   => 'required|string|max:100',
            'price'  => 'required|integer|min:0',
            'type'   => 'required|string|max:50',
            'unit'   => 'nullable|string|max:50',
            'active' => 'required|in:0,1',
        ]);

        $option->update($data);

        return back()->with('success','Option updated!');
    }

    public function destroy(Option $option)
    {
        $option->delete();
        return back()->with('success','Option deleted!');
    }
}
