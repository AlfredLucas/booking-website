<div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $booking->name ?? '') }}" required>
</div>
<div class="mb-3">
    <label>Address</label>
    <input type="text" name="address" class="form-control" value="{{ old('address', $booking->address ?? '') }}" required>
</div>
<div class="mb-3">
    <label>Booking Date</label>
    <input type="date" name="booking_date" class="form-control" value="{{ old('booking_date', $booking->booking_date ?? '') }}" required>
</div>
<div class="mb-3">
    <label>Country</label>
    <input type="text" name="country" class="form-control" value="{{ old('country', $booking->country ?? '') }}" required>
</div>
