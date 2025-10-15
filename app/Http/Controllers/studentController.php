<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class studentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Siswa::all();
        return view('student.index', ['siswa' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $student=[
            'title'=>'add student',
            'method'=>'POST',
            'route' => route('student.store'),
        ];
        return view('student.editor', $student);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $student = new siswa();

        $student->nis = $request->nis2;
        $student->nama = $request->nama;
        $student->save();
        return redirect()->route('student.index');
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
        $data = [
            'title' => 'Edit Students',
            'method' => 'PUT',
            'route' => route('student.update', $id),
            's' => siswa::where('id', $id)->first(),
        ];
        return view('student.editor', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $s = siswa::find($id);
        $s->nis = $request->nis2;
        $s->nama = $request->nama;
        $s->update();
        return redirect()->route('student.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $destroy =siswa::where('id', $id);
        $destroy->delete();
        return redirect(route('student.index'));
    }
}
