@extends('welcome')
@section('title', 'Мои заявки')
@section('content')
    <div class="mt-4">
        <h2 class="text-center">Мои заявки</h2>
        @if(session()->has('success'))
            <div class="alert alert-success">{{ session()->get('success') }}</div>
        @endif
        <a href="{{ route('createorder') }}" class="btn btn-primary mb-3">Создать заявку</a>
        <table class="table">
            <thead>
            <tr>
                <th>Помещение</th>
                <th>Дата</th>
                <th>Оплата</th>
                <th>Статус</th>
                <th>Отзыв</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>{{ $order->getPlacement() }}</td>
                    <td>{{ $order->datetime }}</td>
                    <td>{{ $order->payment == 1 ? 'Картой' : 'Наличными' }}</td>
                    <td>{{ $order->getStatus() }}</td>
                    <td>
                        @if($order->status == 2)
                            @if($order->review)
                                {{ $order->review }}
                            @else
                                <form method="post" action="{{ route('order.review', $order->id) }}">
                                    @csrf
                                    <input type="text" name="review" class="form-control form-control-sm">
                                    @error('review')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                    <button type="submit" class="btn btn-sm btn-primary mt-1">Ок</button>
                                </form>
                            @endif
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $order->id }}">
                            Редактировать
                        </button>
                        <form method="post" action="{{ route('order.delete', $order->id) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                        </form>
                    </td>
                </tr>

                <div class="modal fade" id="editModal{{ $order->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Редактировать заявку</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="post" action="{{ route('order.update', $order->id) }}">
                                @csrf
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Помещение</label>
                                        <select name="placement" class="form-control @error('placement') is-invalid @enderror">
                                            <option value="1" {{ $order->placement == 1 ? 'selected' : '' }}>Аудитория</option>
                                            <option value="2" {{ $order->placement == 2 ? 'selected' : '' }}>Коворкинг</option>
                                            <option value="2" {{ $order->placement == 3 ? 'selected' : '' }}>Кинозал</option>
                                        </select>
                                        @error('placement')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Дата начала</label>
                                        <input type="datetime-local" name="datetime" value="{{ $order->datetime }}" class="form-control @error('datetime') is-invalid @enderror">
                                        @error('datetime')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Способ оплаты</label>
                                        <select name="payment" class="form-control @error('payment') is-invalid @enderror">
                                            <option value="1" {{ $order->payment == 1 ? 'selected' : '' }}>Картой</option>
                                            <option value="2" {{ $order->payment == 2 ? 'selected' : '' }}>Наличными</option>
                                        </select>
                                        @error('payment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Закрыть</button>
                                    <button type="submit" class="btn btn-primary">Сохранить изменения</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <tr><td colspan="6" class="text-center">Заявок нет</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
