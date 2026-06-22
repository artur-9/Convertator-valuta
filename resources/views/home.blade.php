@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
               

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    
                    {{-- Конвертер валют --}}
                    <div class="container mt-3">
                        <div class="row justify-content-center">
                            <div class="col-md-12">
                                <div class="card shadow">
                                    <div class="card-header bg-primary text-white text-center">
                                        <h4 class="mb-0">💱 Конвертер валют</h4>
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('home') }}" method="post">
                                            @csrf
                                            
                                            <div class="mb-3">
                                                <label for="input_give_away" class="form-label">Сумма</label>
                                                <input type="number"
                                                       id="input_give_away"
                                                       name="input_give_away"
                                                       class="form-control form-control-lg"
                                                       value="{{ old('input_give_away', $number ?? '') }}"
                                                       placeholder="Введите число"
                                                       required>
                                            </div>

                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label for="form_give_away" class="form-label">Отдаю</label>
                                                    <select name="form_give_away" id="form_give_away" class="form-select form-select-lg" required>
                                                        <option value="" disabled>Выберите валюту</option>
                                                        @foreach($valuta as $item)
                                                            <option value="{{ $item->name ?? $item }}" @if(old('form_give_away', $form_give_away ?? '') == $item->name) selected @endif>{{ $item->name ?? $item }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="form_get" class="form-label">Получаю</label>
                                                    <select name="form_get" id="form_get" class="form-select form-select-lg" required>
                                                        <option value="" disabled>Выберите валюту</option>
                                                        @foreach($valuta as $item)
                                                            <option value="{{ $item->name ?? $item }}" @if(old('form_receive', $form_receive ?? '') == $item->name) selected @endif>{{ $item->name ?? $item }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="d-grid gap-2 mt-4">
                                                <button type="submit" class="btn btn-primary btn-lg">Конвертировать</button>
                                            </div>
                                        </form>

                                        @if(isset($result))
                                            <div class="alert alert-success mt-3">
                                                <h5>Результат: {{ $result }}</h5>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection