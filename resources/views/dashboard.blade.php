@extends('layouts.app')
@section('title', 'Особистий кабінет | Vinyl Groove')

@section('content')
    <div style="background: #1a1a1a; padding: 30px; border-radius: 8px; color: #fff; text-align: left;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #333; padding-bottom: 15px; margin-bottom: 20px;">
            <div>
                <h1 style="color: #d4af37; margin: 0;">Особистий кабінет</h1>
                <p style="color: #aaa; margin: 5px 0 0;">Вітаємо, {{ auth()->user()->name }} ({{ auth()->user()->email }})</p>
            </div>
            @can('create', \App\Models\Vinyl::class)
                <a href="{{ route('vinyls.create') }}" style="background: #d4af37; color: #1a1a1a; padding: 10px 20px; text-decoration: none; font-weight: bold; border-radius: 4px;">
                    + Додати платівку
                </a>
            @endcan
        </div>

        @if ($role === 'admin')
            <div style="display: flex; gap: 20px; margin-bottom: 25px; flex-wrap: wrap;">
                <div style="background: #2a2a2a; padding: 15px 25px; border-radius: 6px; border: 1px solid #444;">
                    <span style="color: #aaa;">Усього платівок:</span>
                    <strong style="color: #d4af37; font-size: 1.3em; margin-left: 8px;">{{ $totalVinyls }}</strong>
                </div>
                <div style="background: #2a2a2a; padding: 15px 25px; border-radius: 6px; border: 1px solid #444;">
                    <span style="color: #aaa;">Менеджерів:</span>
                    <strong style="color: #d4af37; font-size: 1.3em; margin-left: 8px;">{{ $managersCount }}</strong>
                </div>
                <div style="background: #2a2a2a; padding: 15px 25px; border-radius: 6px; border: 1px solid #444;">
                    <span style="color: #aaa;">Покупців:</span>
                    <strong style="color: #d4af37; font-size: 1.3em; margin-left: 8px;">{{ $customersCount }}</strong>
                </div>
            </div>
            <h2 style="color: #fff; margin-bottom: 15px;">Останні додані платівки в магазині</h2>
            @if ($myVinyls->isEmpty())
                <p style="color: #aaa;">У каталозі ще немає платівок.</p>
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

        @elseif ($role === 'manager')
            <h2 style="color: #fff; margin-bottom: 15px;">Додані вами платівки ({{ $myVinyls->count() }})</h2>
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

        @else
            <div style="background: #2a2a2a; padding: 20px; border-radius: 6px; border-left: 4px solid #d4af37;">
                <h2 style="color: #d4af37; margin-top: 0;">Кабінет покупця</h2>
                <p style="color: #ccc;">У каталозі зараз доступно платівок: <strong>{{ $totalVinyls }}</strong>.</p>
                <div style="display: flex; gap: 15px; margin-top: 15px;">
                    <a href="{{ route('vinyls.index') }}" style="background: #d4af37; color: #1a1a1a; padding: 10px 18px; text-decoration: none; font-weight: bold; border-radius: 4px;">Перейти до каталогу</a>
                    <a href="{{ route('profile.edit') }}" style="background: #333; color: #fff; padding: 10px 18px; text-decoration: none; border-radius: 4px; border: 1px solid #555;">Налаштування профілю</a>
                </div>
            </div>
        @endif
    </div>
@endsection
