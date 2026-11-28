@extends('layouts.app')
@section('title', 'Особистий кабінет | Vinyl Groove')

@section('content')
    <div style="background: #1a1a1a; padding: 30px; border-radius: 8px; color: #fff; text-align: left;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #333; padding-bottom: 15px; margin-bottom: 20px;">
            <div>
                <h1 style="color: #d4af37; margin: 0;">Особистий кабінет</h1>
                <p style="color: #aaa; margin: 5px 0 0;">Вітаємо, {{ auth()->user()->name }} ({{ auth()->user()->email }})</p>
            </div>
            <a href="{{ route('vinyls.create') }}" style="background: #d4af37; color: #1a1a1a; padding: 10px 20px; text-decoration: none; font-weight: bold; border-radius: 4px;">
                + Додати платівку
            </a>
        </div>

        <h2 style="color: #fff; font-size: 1.2rem; margin-bottom: 15px;">
            Додані вами платівки ({{ $myVinyls->count() }})
        </h2>

        @if ($myVinyls->isEmpty())
            <p style="color: #aaa;">Ви ще не додали жодної платівки до каталогу.</p>
        @else
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                <tr style="background: #333; color: #d4af37; text-align: left;">
                    <th style="padding: 12px; border-bottom: 2px solid #555;">Виконавець</th>
                    <th style="padding: 12px; border-bottom: 2px solid #555;">Альбом</th>
                    <th style="padding: 12px; border-bottom: 2px solid #555;">Піджанри</th>
                    <th style="padding: 12px; border-bottom: 2px solid #555;">Ціна (₴)</th>
                    <th style="padding: 12px; border-bottom: 2px solid #555;">Дії</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($myVinyls as $vinyl)
                    <tr style="border-bottom: 1px solid #333;">
                        <td style="padding: 12px;">{{ $vinyl->artist }}</td>
                        <td style="padding: 12px;"><strong>{{ $vinyl->title }}</strong></td>
                        <td style="padding: 12px;">
                            @forelse ($vinyl->genres as $g)
                                <span style="display: inline-block; background: #2a2a2a; color: #d4af37; border: 1px solid #555; padding: 2px 6px; border-radius: 4px; font-size: 12px; margin: 2px;">{{ $g->name }}</span>
                            @empty
                                <span style="color: #777;">—</span>
                            @endforelse
                        </td>
                        <td style="padding: 12px;">{{ number_format($vinyl->price, 2, ',', ' ') }}</td>
                        <td style="padding: 12px; display: flex; gap: 10px;">
                            <a href="{{ route('vinyls.show', $vinyl) }}" style="color: #4CAF50; text-decoration: none;">Огляд</a>
                            <a href="{{ route('vinyls.edit', $vinyl) }}" style="color: #2196F3; text-decoration: none;">Редагувати</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
