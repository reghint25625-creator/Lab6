{{-- resources/views/users/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Користувачі системи')

@section('content')
    <div style="background-color: #ffffff; padding: 24px; border-radius: 10px; border: 1px solid #ddd;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
            <h1 style="margin: 0; font-size: 26px; color: #0a3622;">
                Користувачі системи
            </h1>

            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a
                    href="{{ route('cabinet') }}"
                    style="padding: 8px 14px; border: 1px solid #1f8135; border-radius: 6px; color: #1f8135; text-decoration: none; font-size: 14px; background-color: #ffffff;"
                >
                    Кабінет
                </a>
                <a
                    href="{{ route('blog.index') }}"
                    style="padding: 8px 14px; border: 1px solid #6c757d; border-radius: 6px; color: #333; text-decoration: none; font-size: 14px; background-color: #f8f9fa;"
                >
                    До блогу
                </a>
            </div>
        </div>

        @if(session('status'))
            <div style="margin-bottom: 16px; padding: 12px 16px; border-radius: 6px; background-color: #e8f5e9; color: #1f8135; border: 1px solid #c3e6cb;">
                {{ session('status') }}
            </div>
        @endif

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                <thead>
                <tr style="background-color: #0a3622; color: #ffffff; text-align: left;">
                    <th style="padding: 12px; border: 1px solid #0a3622; width: 55px;">#</th>
                    <th style="padding: 12px; border: 1px solid #0a3622;">Ім'я</th>
                    <th style="padding: 12px; border: 1px solid #0a3622;">Електронна пошта</th>
                    <th style="padding: 12px; border: 1px solid #0a3622; width: 170px;">Ролі</th>
                    <th style="padding: 12px; border: 1px solid #0a3622; width: 155px;">Дата реєстрації</th>
                    <th style="padding: 12px; border: 1px solid #0a3622; width: 190px;">Дії</th>
                </tr>
                </thead>
                <tbody>
                @forelse($users as $i => $user)
                    <tr style="background-color: {{ $loop->even ? '#f8f9fa' : '#ffffff' }};">
                        <td style="padding: 10px 12px; border: 1px solid #dee2e6;">
                            {{ method_exists($users, 'firstItem') ? $users->firstItem() + $i : $loop->iteration }}
                        </td>
                        <td style="padding: 10px 12px; border: 1px solid #dee2e6; font-weight: bold; color: #0a3622;">
                            {{ $user->name }}
                        </td>
                        <td style="padding: 10px 12px; border: 1px solid #dee2e6;">
                            {{ $user->email }}
                        </td>
                        <td style="padding: 10px 12px; border: 1px solid #dee2e6;">
                            @forelse($user->getRoleNames() as $roleName)
                                <span style="display: inline-block; padding: 3px 8px; margin-right: 4px; border-radius: 4px; background-color: #e8f5e9; color: #1f8135; font-size: 12px; font-weight: bold;">
                                    {{ $roleName }}
                                </span>
                            @empty
                                <span style="color: #888;">—</span>
                            @endforelse
                        </td>
                        <td style="padding: 10px 12px; border: 1px solid #dee2e6; color: #555;">
                            {{ $user->created_at?->format('d.m.Y H:i') }}
                        </td>
                        <td style="padding: 10px 12px; border: 1px solid #dee2e6;">
                            <div style="display: flex; gap: 8px; align-items: center;">
                                @can('update', $user)
                                    <a
                                        href="{{ route('users.edit', $user) }}"
                                        style="padding: 5px 10px; border-radius: 4px; background-color: #ffc107; color: #212529; text-decoration: none; font-size: 13px; font-weight: bold;"
                                    >
                                        Редагувати
                                    </a>
                                @endcan

                                @can('delete', $user)
                                    @if($user->id !== auth()->id())
                                        <form
                                            method="POST"
                                            action="{{ route('users.destroy', $user) }}"
                                            onsubmit="return confirm('Видалити цього користувача?');"
                                            style="margin: 0;"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                style="padding: 5px 10px; border: none; border-radius: 4px; background-color: #dc3545; color: #ffffff; font-size: 13px; cursor: pointer;"
                                            >
                                                Видалити
                                            </button>
                                        </form>
                                    @endif
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 16px; border: 1px solid #dee2e6; text-align: center; color: #666;">
                            Користувачів немає.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($users, 'links'))
            <div style="margin-top: 16px;">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
