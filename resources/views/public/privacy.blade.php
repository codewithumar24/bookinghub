@extends('layouts.app')
@section('title', 'Privacy Policy — BookingHub')
@section('content')
<section class="mx-auto max-w-3xl px-5 py-16">
  <h1 class="font-display text-4xl font-semibold text-ink dark:text-paper">Privacy Policy</h1>
  <p class="mt-2 text-sm text-ink-faint">Last updated {{ now()->format('F Y') }}</p>

  <div class="mt-8 space-y-6 text-ink-soft dark:text-paper/70">
    <div>
      <h2 class="font-display text-xl font-semibold text-ink dark:text-paper">1. Information we collect</h2>
      <p class="mt-2 leading-relaxed">We collect information you provide directly — such as your name, email, phone number and booking details — as well as data generated through your use of the Service, like appointment history and messages.</p>
    </div>
    <div>
      <h2 class="font-display text-xl font-semibold text-ink dark:text-paper">2. How we use it</h2>
      <p class="mt-2 leading-relaxed">We use your information to operate the Service: to confirm and remind you about bookings, process payments, enable chat between customers and businesses, and improve the product. We send transactional email and SMS related to your bookings.</p>
    </div>
    <div>
      <h2 class="font-display text-xl font-semibold text-ink dark:text-paper">3. Sharing</h2>
      <p class="mt-2 leading-relaxed">When you book with a business, the details necessary to fulfil that booking are shared with that business. We use third-party processors (for payments, email and SMS delivery) who handle data on our behalf under their own terms.</p>
    </div>
    <div>
      <h2 class="font-display text-xl font-semibold text-ink dark:text-paper">4. Your rights</h2>
      <p class="mt-2 leading-relaxed">You may access, correct or delete your personal information from your account settings, or by contacting us. Depending on your jurisdiction, additional rights may apply.</p>
    </div>
    <div>
      <h2 class="font-display text-xl font-semibold text-ink dark:text-paper">5. Security</h2>
      <p class="mt-2 leading-relaxed">Sensitive credentials, such as payment gateway keys, are encrypted at rest. We take reasonable measures to protect your data, though no system is completely secure.</p>
    </div>
    <p class="border-t border-ink/10 pt-6 text-sm dark:border-paper/10">This is a template document provided with the BookingHub platform and does not constitute legal advice. Replace it with a policy reviewed by your own counsel before going live.</p>
  </div>
</section>
@endsection
