@extends('welcome')
@section('title', 'Админ-панель')
@section('content')
    <div class="mt-4">
        <h2 class="text-center">Панель администратора</h2>
        @if(session()->has('success'))
            <div class="alert alert-success">
                {{ session()->get('success') }}
            </div>
        @endif
        <table class="table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Пользователь</th>
                <th>Помещение</th>
                <th>Дата</th>
                <th>Статус</th>
                <th>Действие</th>
            </tr>
            </thead>
            <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->user->fullname }}</td>
                    <td>{{ $order->getPlacement() }}</td>
                    <td>{{ $order->datetime }}</td>
                    <td>{{ $order->getStatus() }}</td>
                    <td>
                        <form method="post" action="{{route('admin.status.change', $order->id)}}">
                            @csrf
                            <select name="status" class="form-select form-select-sm">
                                <option value="0" {{ $order->status == 0 ? 'selected' : '' }}>Новая</option>
                                <option value="1" {{ $order->status == 1 ? 'selected' : '' }}>Мероприятие назначено</option>
                                <option value="2" {{ $order->status == 2 ? 'selected' : '' }}>Мероприятие завершено</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary mt-1">Сохранить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
