@component('mail::message')
<style>
  /* Responsive tweaks */
  @media only screen and (max-width: 600px) {
    table.responsive-table {
      width: 100% !important;
    }
    td.responsive-cell {
      display: block;
      width: 100% !important;
      box-sizing: border-box;
    }
  }
</style>

<h1 style="font-size: 24px; color: #333; margin-bottom: 20px;">🎉 New Booking Received</h1>

<p style="font-size: 16px; color: #555; margin-bottom: 20px;">
  Hello Admin,<br>
  A new booking has been made. Here are the details:
</p>

<table class="responsive-table" cellpadding="0" cellspacing="0" border="0" width="600" style="border-collapse: collapse; border: 1px solid #ddd; width: 100%; max-width: 600px;">
  <tr style="background-color: #f7f7f7;">
    <td class="responsive-cell" style="padding: 12px; font-weight: bold; border: 1px solid #ddd; width: 150px;">Name</td>
    <td class="responsive-cell" style="padding: 12px; border: 1px solid #ddd;">{{ $details['name'] }}</td>
  </tr>
  <tr>
    <td class="responsive-cell" style="padding: 12px; font-weight: bold; border: 1px solid #ddd;">Email</td>
    <td class="responsive-cell" style="padding: 12px; border: 1px solid #ddd;">{{ $details['email'] }}</td>
  </tr>
  <tr style="background-color: #f7f7f7;">
    <td class="responsive-cell" style="padding: 12px; font-weight: bold; border: 1px solid #ddd;">Country</td>
    <td class="responsive-cell" style="padding: 12px; border: 1px solid #ddd;">{{ $details['Country'] ?? 'N/A' }}</td>
  </tr>
  <tr>
    <td class="responsive-cell" style="padding: 12px; font-weight: bold; border: 1px solid #ddd;">Booking Date</td>
    <td class="responsive-cell" style="padding: 12px; border: 1px solid #ddd;">{{ $details['booking_date'] }}</td>
  </tr>
  <tr>
    <td class="responsive-cell" style="padding: 12px; font-weight: bold; border: 1px solid #ddd;">Price Budget</td>
    <td class="responsive-cell" style="padding: 12px; border: 1px solid #ddd;">{{ $details['pricing_range'] }}</td>
  </tr>
</table>

@component('mail::button', ['url' => url('/admin/bookings'), 'color' => 'primary'])
View All Bookings
@endcomponent

<p style="margin-top: 30px; font-size: 14px; color: #999;">
  Thanks,<br>
  {{ config('app.name') }}
</p>
@endcomponent
