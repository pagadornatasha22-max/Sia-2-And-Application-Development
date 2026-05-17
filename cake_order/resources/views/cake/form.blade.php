<!DOCTYPE html>
<html>
<head>
    <title>Cake Order Form</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card shadow p-4">

<h2 class="text-center mb-4">🎂 Cake Order Form</h2>

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

@if ($errors->any())
<div class="alert alert-danger">
<ul class="mb-0">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<form action="/cake-order" method="POST">
@csrf

<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label">Customer Name</label>
<input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}">
@error('customer_name')
<small class="text-danger">{{ $message }}</small>
@enderror
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" value="{{ old('email') }}">
@error('email')
<small class="text-danger">{{ $message }}</small>
@enderror
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Phone Number</label>
<input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Event Date</label>
<input type="date" name="event_date" class="form-control" value="{{ old('event_date') }}">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Occasion</label>
<input type="text" name="occasion" class="form-control" value="{{ old('occasion') }}">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Cake Color</label>
<input type="text" name="cake_color" class="form-control" value="{{ old('cake_color') }}">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Cake Flavor</label>
<select name="cake_flavor" class="form-control">
<option value="">Select Flavor</option>
<option value="Chocolate">Chocolate</option>
<option value="Vanilla">Vanilla</option>
<option value="Red Velvet">Red Velvet</option>
</select>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Cake Size</label>
<select name="cake_size" class="form-control">
<option value="">Select Size</option>
<option value="Small">Small</option>
<option value="Medium">Medium</option>
<option value="Large">Large</option>
</select>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Quantity</label>
<input type="number" name="quantity" class="form-control" value="{{ old('quantity') }}">
</div>

<div class="col-md-12 mb-3">
<label class="form-label">Special Instructions</label>
<textarea name="instructions" class="form-control">{{ old('instructions') }}</textarea>
</div>

</div>

<div class="text-center">
<button type="submit" class="btn btn-primary px-5">Submit Order</button>
</div>

</form>

</div>
</div>

</body>
</html>