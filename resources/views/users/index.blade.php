@extends('layouts.app')
@section('title', 'Користувачі')
@section('content')
    <h1>Користувачі системи</h1>
    <table>
        <thead>
        <tr>
            <th>№</th>
            <th>Ім'я</th>
            <th>Ролі</th>
            <th>Зареєстровано</th>
            <th>Дії</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($users as $i => $user)
            <tr>
                <td>{{ $users->firstItem() + $i }}</td>
                <td>{{ $user->name }}</td>
                <td>
                    {{ $user->getRoleNames()->implode(', ') ?: '—' }}
                </td>
                <td>
                    {{ $user->created_at->format('d.m.Y') }}
                </td>
                <td>
                    @can('update', $user)
                        <a href="{{ route('users.edit', $user) }}">
                            Редагувати
                        </a>
                    @endcan

                    @can('delete', $user)
                        <form method="POST" action="{{ route('users.destroy', $user) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit">
                                Видалити
                            </button>
                        </form>
                    @endcan
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Користувачів немає.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
    {{ $users->links() }}
@endsection
