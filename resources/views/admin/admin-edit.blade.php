<div class="container">
    <h1>Edit Booking</h1>
    <form action="{{ route('bookings.update', $booking) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.bookings.partials.form', ['booking' => $booking])
        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>