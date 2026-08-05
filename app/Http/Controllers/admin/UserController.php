<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Users\StoreFormRequest;
use App\Http\Requests\Users\UpdateFormRequest;
use App\Models\Perfil;
use App\Models\User;

class UserController extends Controller
{
  public function index()
  {
    $search = request('search');
    $usuarios = User::with('perfil')
      ->where('perfil_id', 2)
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->where('nombres', 'like', "%{$search}%")
            ->orWhere('correo', 'like', "%{$search}%")
            ->orWhere('nombre_comercio', 'like', "%{$search}%");
        });
      })
      ->paginate(10);

    return view('admin.user.index', compact('usuarios'));
  }

  public function create()
  {
    $perfiles = Perfil::all();
    return view('admin.user.create', compact('perfiles'));
  }

  public function store(StoreFormRequest $request)
  {
    $data = $request->validated();
    $data['password'] = bcrypt($data['password']);
    $data['perfil_id'] = 2;
    $data['estado'] = 1;
    $data['logo'] = $request->hasFile('logo')
      ? $request->file('logo')->store('logos', 'public')
      : null;

    User::create($data);

    return response()->json(['message' => 'Usuario creado correctamente.', 'redirect' => route('users.index')], 200);
  }

  public function edit($id)
  {
    $user = User::findOrFail($id);
    return view('admin.user.edit', compact('user'));
  }

  public function update(UpdateFormRequest $request, $id)
  {
    $user = User::findOrFail($id);

    $data = $request->validated();

    if ($request->filled('password')) {
      $data['password'] = bcrypt($request->password);
    } else {
      unset($data['password']);
    }

    if ($request->hasFile('logo')) {
      $data['logo'] = $request->file('logo')->store('logos', 'public');
    } else {
      unset($data['logo']);
    }

    $user->update($data);

    return response()->json(['message' => 'Usuario actualizado correctamente.', 'redirect' => route('users.index')], 200);
  }

  public function toggleEstado(int $id)
  {
    $user = User::findOrFail($id);
    $user->estado = ($user->estado == 1) ? 2 : 1;
    $user->save();

    return response()->json(['message' => 'Estado actualizado correctamente.'], 200);
  }

  public function destroy(int $id)
  {
    User::findOrFail($id)->delete();
    return response()->json(['message' => 'Usuario eliminado correctamente']);
  }
}
