<div class="container">
    <h1>Add Booking</h1>
    <form action="{{ route('bookings.store') }}" method="POST">
        @csrf
        @include('admin.bookings.partials.form')
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>