{{-- resources/views/users/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Редагування користувача')

@section('content')
    <div style="background-color: #ffffff; padding: 24px; border-radius: 10px; border: 1px solid #ddd; max-width: 640px;">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px;">
            <h1 style="margin: 0; font-size: 24px; color: #0a3622;">
                Редагування користувача
            </h1>

            <a
                href="{{ route('users.index') }}"
                style="padding: 7px 12px; border: 1px solid #6c757d; border-radius: 6px; color: #333; text-decoration: none; font-size: 13px; background-color: #f8f9fa;"
            >
                Назад до списку
            </a>
        </div>

        @if($errors->any())
            <div style="margin-bottom: 16px; padding: 12px 16px; border-radius: 6px; background-color: #f8d7da; color: #842029; border: 1px solid #f5c2c7;">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 16px;">
                <label for="name" style="display: block; margin-bottom: 6px; font-weight: bold; color: #0a3622;">
                    Ім'я
                </label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                    style="width: 100%; padding: 9px 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 14px; box-sizing: border-box;"
                >
            </div>

            <div style="margin-bottom: 16px;">
                <label for="email" style="display: block; margin-bottom: 6px; font-weight: bold; color: #0a3622;">
                    Email
                </label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                    style="width: 100%; padding: 9px 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 14px; box-sizing: border-box;"
                >
            </div>

            <div style="margin-bottom: 20px;">
                <div style="margin-bottom: 8px; font-weight: bold; color: #0a3622;">
                    Ролі користувача
                </div>

                @php
                    $checkedRoles = old('roles', $selected ?? []);
                @endphp

                <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                    @foreach($roles as $role)
                        <label style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer; font-size: 14px;">
                            <input
                                type="checkbox"
                                name="roles[]"
                                value="{{ $role }}"
                                {{ in_array($role, $checkedRoles, true) ? 'checked' : '' }}
                            >
                            <span>{{ $role }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <button
                type="submit"
                style="padding: 9px 18px; border: none; border-radius: 6px; background-color: #1f8135; color: #ffffff; font-size: 14px; font-weight: bold; cursor: pointer;"
            >
                Зберегти
            </button>
        </form>
    </div>
@endsection
