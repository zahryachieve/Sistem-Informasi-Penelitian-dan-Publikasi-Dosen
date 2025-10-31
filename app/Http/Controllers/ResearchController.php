<?php

namespace App\Http\Controllers;


use App\Models\Research;
use App\Models\ResearchFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class ResearchController extends Controller
{
public function index()
{
$researches = Research::with('files')->where('user_id', Auth::id())->get();
return view('research.index', compact('researches'));
}


public function store(Request $request)
{
$data = $request->validate([
'judul' => 'required',
'abstrak' => 'required',
'anggota' => 'required',
'tahun' => 'required|digits:4',
]);
$data['user_id'] = Auth::id();


$research = Research::create($data);


if ($request->hasFile('files')) {
foreach ($request->file('files') as $type => $file) {
$path = $file->store('research_files', 'public');
ResearchFile::create([
'research_id' => $research->id,
'type' => $type,
'file_path' => $path,
]);
}
}


return response()->json(['success' => true]);
}


public function update(Request $request, $id)
{
$research = Research::findOrFail($id);
$research->update($request->all());
return response()->json(['success' => true]);
}


public function destroy($id)
{
$research = Research::findOrFail($id);
$research->delete();
return response()->json(['success' => true]);
}
}