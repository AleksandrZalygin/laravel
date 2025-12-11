@extends('layouts.app')

@section('title', 'Данные')

@section('content')
    <h2 style="font-size: 32px; color: #333; margin-bottom: 30px;">Отправленные данные</h2>

    @if(count($submissions) > 0)
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <thead>
                    <tr style="background-color: #f8f9fa;">
                        <th style="padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6; color: #333; font-weight: bold;">
                            №
                        </th>
                        <th style="padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6; color: #333; font-weight: bold;">
                            Имя
                        </th>
                        <th style="padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6; color: #333; font-weight: bold;">
                            Email
                        </th>
                        <th style="padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6; color: #333; font-weight: bold;">
                            Сообщение
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($submissions as $index => $submission)
                        <tr style="border-bottom: 1px solid #dee2e6;">
                            <td style="padding: 15px; color: #666;">
                                {{ $index + 1 }}
                            </td>
                            <td style="padding: 15px; color: #333;">
                                {{ $submission['name'] }}
                            </td>
                            <td style="padding: 15px; color: #333;">
                                {{ $submission['email'] }}
                            </td>
                            <td style="padding: 15px; color: #333;">
                                {{ $submission['message'] }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <p style="margin-top: 20px; color: #666;">
            Всего записей: {{ count($submissions) }}
        </p>
    @else
        <div style="padding: 40px; text-align: center; background-color: #f8f9fa; border-radius: 5px;">
            <p style="font-size: 18px; color: #666;">Данные отсутствуют</p>
            <a href="{{ route('form.show') }}" style="display: inline-block; margin-top: 20px; padding: 10px 20px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px;">
                Заполнить форму
            </a>
        </div>
    @endif
@endsection
