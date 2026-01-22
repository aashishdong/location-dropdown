{{-- <!DOCTYPE html>
<html>
<head>
    <title>Location Form</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<select id="province">
    <option value="">Select Province</option>
    @foreach($provinces as $province)
        <option value="{{ $province->id }}">{{ $province->name }}</option>
    @endforeach
</select>

<br><br>

<select id="district" disabled>
    <option value="">Select District</option>
</select>

<br><br>

<select id="municipality" disabled>
    <option value="">Select Municipality</option>
</select>

<script>
$('#province').change(function () {
    let provinceId = $(this).val();

    $('#district').prop('disabled', true).html('<option>Loading...</option>');
    $('#municipality').prop('disabled', true).html('<option>Select Municipality</option>');

    if (provinceId) {
        $.get('/get-districts/' + provinceId, function (data) {
            let options = '<option value="">Select District</option>';
            data.forEach(d => {
                options += `<option value="${d.id}">${d.name}</option>`;
            });
            $('#district').html(options).prop('disabled', false);
        });
    }
});

$('#district').change(function () {
    let districtId = $(this).val();

    $('#municipality').prop('disabled', true).html('<option>Loading...</option>');

    if (districtId) {
        $.get('/get-municipalities/' + districtId, function (data) {
            let options = '<option value="">Select Municipality</option>';
            data.forEach(m => {
                options += `<option value="${m.id}">${m.name}</option>`;
            });
            $('#municipality').html(options).prop('disabled', false);
        });
    }
});
</script>

</body>
</html> --}}
<!DOCTYPE html>
<html>
<head>
    <title>Location Form</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        /* Body styling */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Form container */
        .form-container {
            background: white;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            width: 300px;
            text-align: center;
        }

        h2 {
            margin-bottom: 25px;
            color: #333;
        }

        /* Select styling */
        select {
            width: 100%;
            padding: 10px 15px;
            margin: 15px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            appearance: none;
            background: #f7f7f7 url('data:image/svg+xml;charset=US-ASCII,<svg xmlns="http://www.w3.org/2000/svg" width="10" height="5"><path fill="%23999" d="M0 0l5 5 5-5z"/></svg>') no-repeat right 10px center;
            background-size: 10px 5px;
            transition: all 0.3s ease;
        }

        select:focus {
            border-color: #2575fc;
            box-shadow: 0 0 8px rgba(37, 117, 252, 0.3);
            outline: none;
        }

        /* Button styling */
        button {
            width: 100%;
            padding: 12px;
            background: #2575fc;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #6a11cb;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Location Form</h2>

    <select id="province">
        <option value="">Select Province</option>
        @foreach($provinces as $province)
            <option value="{{ $province->id }}">{{ $province->name }}</option>
        @endforeach
    </select>

    <select id="district" disabled>
        <option value="">Select District</option>
    </select>

    <select id="municipality" disabled>
        <option value="">Select Municipality</option>
    </select>

    <button type="button">Submit</button>
</div>

<script>
$('#province').change(function () {
    let provinceId = $(this).val();

    $('#district').prop('disabled', true).html('<option>Loading...</option>');
    $('#municipality').prop('disabled', true).html('<option>Select Municipality</option>');

    if (provinceId) {
        $.get('/get-districts/' + provinceId, function (data) {
            let options = '<option value="">Select District</option>';
            data.forEach(d => {
                options += `<option value="${d.id}">${d.name}</option>`;
            });
            $('#district').html(options).prop('disabled', false);
        });
    }
});

$('#district').change(function () {
    let districtId = $(this).val();

    $('#municipality').prop('disabled', true).html('<option>Loading...</option>');

    if (districtId) {
        $.get('/get-municipalities/' + districtId, function (data) {
            let options = '<option value="">Select Municipality</option>';
            data.forEach(m => {
                options += `<option value="${m.id}">${m.name}</option>`;
            });
            $('#municipality').html(options).prop('disabled', false);
        });
    }
});
</script>

</body>
</html>
