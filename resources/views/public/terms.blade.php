@extends('layouts.app')
@section('title', 'Terms of Service — BookingHub')
@section('content')
<section class="mx-auto max-w-3xl px-5 py-16">
  <h1 class="font-display text-4xl font-semibold text-ink dark:text-paper">Terms of Service</h1>
  <p class="mt-2 text-sm text-ink-faint">Last updated {{ now()->format('F Y') }}</p>

  <div class="mt-8 space-y-6 text-ink-soft dark:text-paper/70">
    <div>
      <h2 class="font-display text-xl font-semibold text-ink dark:text-paper">1. Agreement</h2>
      <p class="mt-2 leading-relaxed">By accessing or using BookingHub ("the Service"), you agree to be bound by these Terms. If you are using the Service on behalf of a business, you represent that you have authority to bind that business.</p>
    </div>
    <div>
      <h2 class="font-display text-xl font-semibold text-ink dark:text-paper">2. Accounts</h2>
      <p class="mt-2 leading-relaxed">You are responsible for safeguarding your account credentials and for all activity that occurs under your account. Businesses are responsible for the accuracy of their listings, availability, pricing and the fulfilment of bookings.</p>
    </div>
    <div>
      <h2 class="font-display text-xl font-semibold text-ink dark:text-paper">3. Bookings & payments</h2>
      <p class="mt-2 leading-relaxed">BookingHub facilitates bookings between customers and independent businesses. We are not a party to the service delivered. Payments processed through connected gateways are subject to those providers' terms. Deposit and cancellation policies are set by each business.</p>
    </div>
    <div>
      <h2 class="font-display text-xl font-semibold text-ink dark:text-paper">4. Acceptable use</h2>
      <p class="mt-2 leading-relaxed">You agree not to misuse the Service, including attempting to disrupt it, access it without authorization, or use it for unlawful purposes. We may suspend accounts that violate these Terms.</p>
    </div>
    <div>
      <h2 class="font-display text-xl font-semibold text-ink dark:text-paper">5. Liability</h2>
      <p class="mt-2 leading-relaxed">The Service is provided "as is" without warranties of any kind. To the fullest extent permitted by law, BookingHub is not liable for indirect or consequential damages arising from your use of the Service.</p>
    </div>
    <div>
      <h2 class="font-display text-xl font-semibold text-ink dark:text-paper">6. Changes</h2>
      <p class="mt-2 leading-relaxed">We may update these Terms from time to time. Continued use of the Service after changes take effect constitutes acceptance of the revised Terms.</p>
    </div>
    <p class="border-t border-ink/10 pt-6 text-sm dark:border-paper/10">This is a template document provided with the BookingHub platform and does not constitute legal advice. Replace it with terms reviewed by your own counsel before going live.</p>
  </div>
</section>
@endsection
