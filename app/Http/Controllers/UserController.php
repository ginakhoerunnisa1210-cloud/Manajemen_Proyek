<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller {
 public function index(){ $this->authorize('manage-users'); $users=User::with('proyekSebagaiAdmin')->latest()->paginate(10); return view('pengguna.index',compact('users')); }
 public function create(){ $this->authorize('manage-users'); return view('pengguna.create',['mode'=>'create','user'=>new User]); }
 public function store(Request $r){ $this->authorize('manage-users'); $d=$r->validate(['name'=>'required|string|max:255','email'=>'required|email|max:255|unique:users,email','role'=>'required|in:admin,project_manager','password'=>'required|string|min:6|confirmed']); $d['password']=Hash::make($d['password']); $u=User::create($d);
 // Auto-link admin baru ke SEMUA proyek yang ada supaya langsung bisa lihat data
 if($d['role']==='admin'){ $proyekIds=Proyek::pluck('id'); $u->proyekSebagaiAdmin()->sync($proyekIds); }
 return redirect()->route('pengguna.index')->with('success','Pengguna berhasil ditambahkan.'); }
 public function edit(User $pengguna){ $this->authorize('manage-users'); abort_if($pengguna->isOwner(),403); return view('pengguna.edit',['mode'=>'edit','user'=>$pengguna]); }
 public function update(Request $r,User $pengguna){ $this->authorize('manage-users'); abort_if($pengguna->isOwner(),403); $d=$r->validate(['name'=>'required|string|max:255','email'=>'required|email|max:255|unique:users,email,'.$pengguna->id,'role'=>'required|in:admin,project_manager','password'=>'nullable|string|min:6|confirmed']); if(!empty($d['password']))$d['password']=Hash::make($d['password']);else unset($d['password']);$pengguna->update($d);return redirect()->route('pengguna.index')->with('success','Pengguna berhasil diperbarui.'); }
 public function destroy(User $pengguna){$this->authorize('manage-users');abort_if($pengguna->isOwner()||$pengguna->id===auth()->id(),403);$pengguna->delete();return back()->with('success','Pengguna berhasil dihapus.');}
}
