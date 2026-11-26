@extends('layouts.app')
@section('title','Tambah Pengguna') @section('page-title','Pengguna')
@section('back-url', route('pengguna.index'))
@section('content')<div class="max-w-2xl mx-auto"><x-card title="Tambah Pengguna"><form method="POST" action="{{ route('pengguna.store') }}" class="space-y-4">@csrf
<x-form-group name="name" label="Nama"><input name="name" value="{{ old('name') }}" class="w-full px-3 py-2 border rounded" required></x-form-group>
<x-form-group name="email" label="Email"><input type="email" name="email" value="{{ old('email') }}" class="w-full px-3 py-2 border rounded" required></x-form-group>
<x-form-group name="role" label="Role"><select name="role" class="w-full px-3 py-2 border rounded" required><option value="admin">Admin</option><option value="project_manager">Project Manager</option></select></x-form-group>
<x-form-group name="password" label="Password"><input type="password" name="password" class="w-full px-3 py-2 border rounded" required></x-form-group><x-form-group name="password_confirmation" label="Konfirmasi Password"><input type="password" name="password_confirmation" class="w-full px-3 py-2 border rounded" required></x-form-group>
<div class="flex justify-end gap-2"><a href="{{ route('pengguna.index') }}"><x-button variant="secondary">Batal</x-button></a><x-button type="submit">Simpan</x-button></div></form></x-card></div>@endsection
