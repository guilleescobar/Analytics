@extends('layouts.app')

@section('title', 'Mi cuenta - Tienda Analytics')

@section('content')
<div class="mx-auto max-w-2xl space-y-8">
    <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
        <h1 class="text-2xl font-bold text-slate-900">Datos de la cuenta</h1>
        <p class="mt-1 text-sm text-slate-600">Actualiza tu nombre, correo electrónico o contraseña.</p>

        <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700">Nombre</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                    class="mt-1 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                    class="mt-1 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Nueva contraseña (opcional)</label>
                    <input id="password" name="password" type="password"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirmar nueva contraseña</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                </div>
            </div>

            <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition cursor-pointer">
                Guardar cambios
            </button>
        </form>
    </div>

    <div class="rounded-2xl border border-rose-200 bg-white p-8 shadow-sm">
        <h2 class="text-lg font-bold text-rose-700">Eliminar cuenta</h2>
        <p class="mt-1 text-sm text-slate-600">Esta acción es irreversible y eliminará tu cuenta y tu carrito.</p>

        <form method="POST" action="{{ route('profile.destroy') }}" class="mt-5 flex flex-col sm:flex-row gap-3">
            @csrf
            @method('DELETE')

            <input name="current_password" type="password" placeholder="Confirma tu contraseña actual" required
                class="flex-1 rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-200">

            <button type="submit" class="rounded-lg bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-rose-500 transition cursor-pointer">
                Borrar cuenta
            </button>
        </form>
    </div>
</div>
@endsection
