
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Конвертер валют</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">💱 Конвертер валют</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('homes.post') }}" method="post">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="input_give_away" class="form-label">Сумма</label>
                                <input type="number" 
                                       id="input_give_away" 
                                       name="input_give_away" 
                                       class="form-control form-control-lg" 
                                       value="{{ old('input_give_away', $number) }}" 
                                       placeholder="Введите число" 
                                       required>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="form_give_away" class="form-label">Отдаю</label>
                                    <select name="form_give_away" id="form_give_away" class="form-select form-select-lg" required>
                                        <option value="" disabled>Выберите валюту</option>
                                        @foreach($valuta as $item)
                                            <option value="{{ $item->name }}" 
                                                @if(old('form_give_away', $form_give_away ?? '') == $item->name) selected @endif>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="form_receive" class="form-label">Получаю</label>
                                    <select name="form_receive" id="form_receive" class="form-select form-select-lg" required>
                                        <option value="" disabled>Выберите валюту</option>
                                        @foreach($valuta as $item)
                                            <option value="{{ $item->name }}" 
                                                @if(old('form_receive', $form_receive ?? '') == $item->name) selected @endif>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-success btn-lg">Рассчитать</button>
                            </div>
                        </form>

                        @if(isset($result))
                            <div class="alert alert-info mt-4 mb-0 text-center fs-5">
                                <strong>Результат:</strong> {{ $result }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
