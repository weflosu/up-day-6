@extends('welcome')
@section('title', 'Создать заявку')
@section('content')
    <div class="row justify-content-center mt-4">
        <div class="col-6">
            <h2 class="text-center">Создание заявки</h2>
            @if(session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif
            @if(session()->has('error'))
                <div class="alert alert-danger">
                    {{ session()->get('error') }}
                </div>
            @endif
            <form method="post">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Помещение</label>
                    <select name="placement" class="form-control @error('placement') is-invalid @enderror">
                        <option value="">Выберите помещение</option>
                        <option value="1">Аудитория</option>
                        <option value="2">Коворкинг</option>
                        <option value="3">Кинозал</option>
                    </select>
                    @error('placement')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Дата начала</label>
                    <input type="datetime-local" name="datetime" class="form-control @error('datetime') is-invalid @enderror">
                    @error('datetime')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Способ оплаты</label>
                    <select name="payment" class="form-control @error('payment') is-invalid @enderror">
                        <option value="">Выберите способ</option>
                        <option value="1">Картой</option>
                        <option value="2">Наличными</option>
                    </select>
                    @error('payment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-primary form-control">Создать</button>
            </form>
        </div>
    </div>
@endsection
