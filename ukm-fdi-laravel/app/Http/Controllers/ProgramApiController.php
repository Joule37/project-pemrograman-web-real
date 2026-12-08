<?php
namespace App\Http\Controllers;
use App\Models\Program; use Illuminate\Http\Request;
class ProgramApiController extends Controller
{
 private function rules():array{return ['title'=>'required|string|max:150','division'=>'required|string|max:50','date'=>'required|date','status'=>'required|in:Coming Soon,Berjalan,Selesai','location'=>'required|string|max:150','description'=>'required|string|max:2000'];}
 public function index(){return response()->json(['data'=>Program::latest('date')->get()]);}
 public function show(Program $program){return response()->json(['data'=>$program]);}
 public function store(Request $r){$p=Program::create($r->validate($this->rules()));return response()->json(['message'=>'Program dibuat','data'=>$p],201);}
 public function update(Request $r,Program $program){$program->update($r->validate($this->rules()));return response()->json(['message'=>'Program diperbarui','data'=>$program->fresh()]);}
 public function destroy(Program $program){$program->delete();return response()->json(['message'=>'Program dihapus']);}
}
