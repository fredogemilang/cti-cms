@extends('default::layouts.app')

@section('title', app()->getLocale() === 'id' ? 'Uji Coba Gratis - Helios Mobility Suite' : 'Free Trial - Helios Mobility Suite')
@section('meta_description', app()->getLocale() === 'id' ? 'Daftar uji coba gratis Helios Mobility Suite (HMS) sekarang dan rasakan kemudahan pengelolaan perangkat mobile perusahaan Anda.' : 'Enjoy Your Free Trial. Transform how your enterprise approaches Mobile Device Management.')

@section('content')

      <!-- Top Hero Banner matching original website -->
      <section class="relative bg-cover bg-center bg-no-repeat py-14 sm:py-18 text-center" style="background-image: url('{{ asset('wp-content/uploads/2024/09/Group-1896-1-jpg.webp') }}');">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
          <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white/20 backdrop-blur-md text-white text-xs font-semibold uppercase tracking-wider mb-3 border border-white/30">
            {{ app()->getLocale() === 'id' ? 'Pendaftaran Uji Coba Gratis' : 'Free Trial Registration' }}
          </span>
          <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">
            {{ app()->getLocale() === 'id' ? 'Nikmati Uji Coba Gratis Anda' : 'Enjoy Your Free Trial' }}
          </h1>
        </div>
      </section>

      <!-- Registration Form Container: cleanly spaced, fully open and visible -->
      <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 relative z-10">
        <div id="form-general" class="bg-white rounded-3xl border border-gray-200/80 p-8 sm:p-12 shadow-xl shadow-blue-900/5">
        
        <div id="form-success-banner" class="elementor-message elementor-message-success hidden mb-6 p-5 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-sm font-semibold flex items-center gap-3" role="alert">
          <svg class="w-6 h-6 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <span>Terima kasih! Pendaftaran Free Trial Anda telah kami terima. Tim ahli Helios Mobility Suite akan menghubungi Anda segera.</span>
        </div>

        <form id="hms-free-trial-form" class="elementor-form space-y-6" name="HMS - Free Trial" aria-label="HMS - Free Trial" onsubmit="handleFreeTrialSubmit(event)">
          @csrf
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Full Name -->
            <div>
              <label for="form-field-fullname" class="block text-sm font-semibold text-gray-700 mb-2">
                {{ app()->getLocale() === 'id' ? 'Nama Lengkap' : 'Full Name' }} <span class="text-red-500">*</span>
              </label>
              <input type="text" name="fullname" id="form-field-fullname" required placeholder="{{ app()->getLocale() === 'id' ? 'Nama Lengkap' : 'Full Name' }}" class="w-full px-4 py-3.5 rounded-xl bg-[#E7EEF8] border border-[#E7EEF8] focus:border-brand-blue focus:bg-white focus:ring-4 focus:ring-blue-100/60 text-gray-800 placeholder-gray-400 text-sm transition-all outline-none font-medium" />
            </div>

            <!-- Working Email -->
            <div>
              <label for="form-field-email" class="block text-sm font-semibold text-gray-700 mb-2">
                {{ app()->getLocale() === 'id' ? 'Email Perusahaan' : 'Working Email' }} <span class="text-red-500">*</span>
              </label>
              <input type="email" name="email" id="form-field-email" required placeholder="name@company.com" class="w-full px-4 py-3.5 rounded-xl bg-[#E7EEF8] border border-[#E7EEF8] focus:border-brand-blue focus:bg-white focus:ring-4 focus:ring-blue-100/60 text-gray-800 placeholder-gray-400 text-sm transition-all outline-none font-medium" />
            </div>
          </div>

          <!-- WhatsApp Number with OTP Verify -->
          <div>
            <label for="form-field-whatsapp" class="block text-sm font-semibold text-gray-700 mb-2">
              {{ app()->getLocale() === 'id' ? 'Nomor WhatsApp' : 'WhatsApp number' }} <span class="text-red-500">*</span>
            </label>
            <div class="flex gap-3">
              <input type="tel" name="whatsapp" id="form-field-whatsapp" required placeholder="e.g. 08123456789" title="10 to 13 digits number" class="w-full px-4 py-3.5 rounded-xl bg-[#E7EEF8] border border-[#E7EEF8] focus:border-brand-blue focus:bg-white focus:ring-4 focus:ring-blue-100/60 text-gray-800 placeholder-gray-400 text-sm transition-all outline-none font-medium" />
              <button id="sendOtpButton" type="button" class="btn-primary px-8 py-3.5 text-sm font-bold rounded-xl whitespace-nowrap shadow-md hover:shadow-lg transition-all flex items-center justify-center">
                {{ app()->getLocale() === 'id' ? 'Verifikasi' : 'Verify' }}
              </button>
            </div>
            <!-- Verification badge -->
            <div id="free-trial-wa-verified-badge" class="hidden mt-2 flex items-center gap-2 text-xs font-semibold text-emerald-600 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-lg w-fit">
              <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
              <span>{{ app()->getLocale() === 'id' ? 'Nomor WhatsApp terverifikasi' : 'WhatsApp number verified' }}</span>
            </div>
            <!-- Verification code container -->
            <div id="waOtpInputContainer" class="hidden mt-3 p-4 bg-blue-50/70 border border-blue-100 rounded-xl transition-all">
              <label for="form-field-otpdigit" class="block text-xs font-semibold text-brand-dark mb-1.5">{{ app()->getLocale() === 'id' ? 'Kode Verifikasi WhatsApp (4 Digit)' : 'WhatsApp Verification Code (4 Digits)' }}</label>
              <div class="flex flex-wrap items-center gap-3">
                <input type="text" id="form-field-otpdigit" maxlength="4" pattern="[0-9]{4}" inputmode="numeric" placeholder="1234" class="w-32 px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm text-center font-bold tracking-widest outline-none focus:ring-2 focus:ring-brand-blue" />
                <button type="button" id="free-trial-btn-confirm-otp" class="px-5 py-2 bg-brand-blue hover:bg-blue-600 text-white text-xs font-bold rounded-lg shadow transition-all">
                  {{ app()->getLocale() === 'id' ? 'Konfirmasi' : 'Confirm' }}
                </button>
                <button type="button" id="free-trial-btn-resend-otp" disabled class="text-xs text-gray-500 hover:text-brand-blue font-medium transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
                  {{ app()->getLocale() === 'id' ? 'Kirim Ulang' : 'Resend' }} <span id="free-trial-otp-timer"></span>
                </button>
              </div>
              <div id="free-trial-otp-msg" class="text-xs mt-2 font-medium hidden"></div>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Company Name -->
            <div>
              <label for="form-field-company" class="block text-sm font-semibold text-gray-700 mb-2">
                {{ app()->getLocale() === 'id' ? 'Nama Perusahaan' : 'Company Name' }} <span class="text-red-500">*</span>
              </label>
              <input type="text" name="company" id="form-field-company" required placeholder="{{ app()->getLocale() === 'id' ? 'Nama Perusahaan' : 'Company Name' }}" class="w-full px-4 py-3.5 rounded-xl bg-[#E7EEF8] border border-[#E7EEF8] focus:border-brand-blue focus:bg-white focus:ring-4 focus:ring-blue-100/60 text-gray-800 placeholder-gray-400 text-sm transition-all outline-none font-medium" />
            </div>

            <!-- Position Dropdown -->
            <div>
              <label for="form-field-position" class="block text-sm font-semibold text-gray-700 mb-2">
                {{ app()->getLocale() === 'id' ? 'Posisi' : 'Position' }} <span class="text-red-500">*</span>
              </label>
              <div class="relative">
                <select name="position" id="form-field-position" required class="w-full px-4 py-3.5 rounded-xl bg-[#E7EEF8] border border-[#E7EEF8] focus:border-brand-blue focus:bg-white focus:ring-4 focus:ring-blue-100/60 text-gray-800 text-sm transition-all outline-none appearance-none pr-10 font-medium cursor-pointer">
                  <option value="">{{ app()->getLocale() === 'id' ? 'Pilih Posisi Anda' : 'Choose Your Position' }}</option>
                  <option value="President Director">President Director</option>
                  <option value="C-Level">C-Level</option>
                  <option value="General Manager">General Manager</option>
                  <option value="Manager">Manager</option>
                  <option value="Supervisor/Team Leader">Supervisor/Team Leader</option>
                  <option value="Staff">Staff</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
              </div>
            </div>
          </div>

          <!-- Role Dropdown -->
          <div>
            <label for="form-field-role" class="block text-sm font-semibold text-gray-700 mb-2">
              {{ app()->getLocale() === 'id' ? 'Peran Kerja' : 'Job Role' }} <span class="text-red-500">*</span>
            </label>
            <div class="relative">
              <select name="role" id="form-field-role" required class="w-full px-4 py-3.5 rounded-xl bg-[#E7EEF8] border border-[#E7EEF8] focus:border-brand-blue focus:bg-white focus:ring-4 focus:ring-blue-100/60 text-gray-800 text-sm transition-all outline-none appearance-none pr-10 font-medium cursor-pointer">
                <option value="">{{ app()->getLocale() === 'id' ? 'Pilih Peran Kerja' : 'Choose Job Role' }}</option>
                <option value="Developer/DBA/System Analysis">Developer/DBA/System Analysis</option>
                <option value="Finance">Finance</option>
                <option value="HR">HR</option>
                <option value="IT/MIS">IT/MIS</option>
                <option value="Legal">Legal</option>
                <option value="Logistic/Purchasing">Logistic/Purchasing</option>
                <option value="Management Operational">Management Operational</option>
                <option value="Media">Media</option>
                <option value="Pre-Sales">Pre-Sales</option>
                <option value="Sales/Frontliner">Sales/Frontliner</option>
                <option value="System Engineer">System Engineer</option>
                <option value="User">User</option>
                <option value="Other">Other</option>
              </select>
              <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </div>
            </div>
          </div>

          <!-- Notes (optional) -->
          <div>
            <label for="form-field-message" class="block text-sm font-semibold text-gray-700 mb-2">
              {{ app()->getLocale() === 'id' ? 'Catatan (opsional)' : 'Notes (optional)' }}
            </label>
            <textarea name="message" id="form-field-message" rows="4" placeholder="{{ app()->getLocale() === 'id' ? 'Ceritakan kebutuhan perangkat mobile organisasi Anda...' : 'Tell us about your organization\'s device fleet and requirements...' }}" class="w-full px-4 py-3.5 rounded-xl bg-[#E7EEF8] border border-[#E7EEF8] focus:border-brand-blue focus:bg-white focus:ring-4 focus:ring-blue-100/60 text-gray-800 placeholder-gray-400 text-sm transition-all outline-none font-medium resize-y"></textarea>
          </div>

          <!-- Agreement Checkbox -->
          <div class="pt-1">
            <label class="flex items-start gap-3 cursor-pointer">
              <input type="checkbox" name="agreement" id="form-field-aggreement" required class="mt-1 h-4 w-4 rounded border-gray-300 text-brand-blue focus:ring-brand-blue cursor-pointer" />
              <span class="text-xs text-gray-600 leading-relaxed">
                @if(app()->getLocale() === 'id')
                  Dengan mengirimkan data pribadi Anda pada kolom yang diperlukan di atas, PT Helios Informatika Nusantara dan afiliasinya mengumpulkan dan memproses informasi tersebut. Untuk informasi lebih lanjut tentang praktik privasi kami, silakan merujuk ke PT Helios Informatika Nusantara's <a target="_blank" href="{{ url('/privacy-policy') }}" class="text-brand-blue font-semibold hover:underline">Kebijakan Privasi</a> dan <a target="_blank" href="{{ url('/terms-conditions') }}" class="text-brand-blue font-semibold hover:underline">Syarat &amp; Ketentuan</a>.
                @else
                  By submitting your personal data in the required fields above, PT Helios Informatika Nusantara and its affiliates collect and proceed with such information. To learn more about our privacy practices, please refer to PT Helios Informatika Nusantara's <a target="_blank" href="{{ url('/privacy-policy') }}" class="text-brand-blue font-semibold hover:underline">Privacy Policy</a> and <a target="_blank" href="{{ url('/terms-conditions') }}" class="text-brand-blue font-semibold hover:underline">Terms of Service</a>.
                @endif
              </span>
            </label>
          </div>

          <!-- Submit Button -->
          <div class="pt-2">
            <button type="submit" class="btn-primary w-full py-4 rounded-xl text-white font-bold text-base shadow-lg shadow-blue-500/25 hover:shadow-xl hover:scale-[1.01] transition-all duration-200 cursor-pointer">
              {{ app()->getLocale() === 'id' ? 'Kirim Pendaftaran' : 'Submit Request' }}
            </button>
          </div>

        </form>
        </div>
      </section>
    
@endsection

@push('scripts')
@include('default::partials.whatsapp-otp-script')
<script>
let freeTrialOtpManager = null;
document.addEventListener('DOMContentLoaded', function() {
  freeTrialOtpManager = window.initWhatsAppOtp({
    phoneInputId: 'form-field-whatsapp',
    nameInputId: 'form-field-fullname',
    sendBtnId: 'sendOtpButton',
    otpContainerId: 'waOtpInputContainer',
    otpInputId: 'form-field-otpdigit',
    confirmBtnId: 'free-trial-btn-confirm-otp',
    resendBtnId: 'free-trial-btn-resend-otp',
    timerSpanId: 'free-trial-otp-timer',
    verifiedBadgeId: 'free-trial-wa-verified-badge',
    msgContainerId: 'free-trial-otp-msg',
    formContext: 'free-trial',
    locale: '{{ app()->getLocale() }}'
  });
});

function handleFreeTrialSubmit(e) {
  e.preventDefault();
  const form = e.target;

  if (freeTrialOtpManager && !freeTrialOtpManager.isVerified()) {
    const errorMsg = '{{ app()->getLocale() === "id" ? "Silakan verifikasi nomor WhatsApp Anda terlebih dahulu." : "Please verify your WhatsApp number first." }}';
    freeTrialOtpManager.showMessage(errorMsg, true);
    document.getElementById('form-field-whatsapp').focus();
    return;
  }

  const formData = new FormData(form);
  const btn = form.querySelector('button[type="submit"]');
  const oldText = btn.innerText;
  btn.innerText = 'Submitting...';
  btn.disabled = true;

  fetch('{{ url("/forms/free-trial/ajax") }}', {
    method: 'POST',
    body: formData,
    headers: {
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    }
  })
  .then(async res => {
    const data = await res.json();
    return { status: res.status, ok: res.ok, data };
  })
  .then(({ ok, data }) => {
    btn.innerText = oldText;
    btn.disabled = false;
    if (ok && data.success) {
      document.getElementById('form-success-banner').classList.remove('hidden');
      form.reset();
      if (freeTrialOtpManager) freeTrialOtpManager.reset();

      // GTM & Google Ads Event Tracking (Parity with Elementor & GTM Container)
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({
        'event': 'generate_lead_hms',
        'event_category': 'form',
        'event_label': 'HMS - Free Trial',
        'form_id': 'hms-free-trial-form',
        'form_name': 'HMS - Free Trial'
      });
      window.dataLayer.push({
        'event': 'generate_lead',
        'form_name': 'HMS - Free Trial'
      });
      window.dataLayer.push({
        'event': 'gtm.formSubmit',
        'form_id': 'hms-free-trial-form'
      });

      if (typeof gtag === 'function') {
        gtag('event', 'conversion', {
          'send_to': 'AW-824105668/fX1XCNKY9KEDEMS1-4gD'
        });
      }

      window.dispatchEvent(new CustomEvent('submit_success', { detail: data }));

      window.scrollTo({ top: document.getElementById('form-success-banner').offsetTop - 100, behavior: 'smooth' });
    } else {
      const msg = data.errors?.whatsapp || data.message || 'Please verify your information.';
      alert(msg);
      if (freeTrialOtpManager && data.errors?.whatsapp) {
        freeTrialOtpManager.showMessage(data.errors.whatsapp, true);
      }
    }
  })
  .catch(err => {
    btn.innerText = oldText;
    btn.disabled = false;
    alert('Terjadi kesalahan koneksi. Silakan coba beberapa saat lagi.');
  });
}
</script>
@endpush
