<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Basha Admin — Log in</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f4f6f5;
        }
        .card {
            background: #fff;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,.08);
            width: 320px;
        }
        h1 { font-size: 20px; margin: 0 0 24px; }
        label { display: block; font-size: 13px; color: #555; margin-bottom: 4px; }
        select, input {
            width: 100%;
            padding: 10px;
            margin-bottom: 16px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #2f6f4f;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
        }
        button:hover { background: #275f43; }
        .error { color: #b3261e; font-size: 13px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Basha Admin</h1>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <label for="branch_id">Branch</label>
            <select id="branch_id" name="branch_id">
                @foreach ($branches as $branch)
                    <option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>{{ $branch->name }}</option>
                @endforeach
            </select>

            <label for="pin_code">PIN</label>
            <input type="password" id="pin_code" name="pin_code" inputmode="numeric" autofocus>

            <button type="submit">Log in</button>
        </form>
    </div>
</body>
</html>
