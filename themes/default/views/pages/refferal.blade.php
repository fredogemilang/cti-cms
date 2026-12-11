@extends('default::layouts.app')

@section('title', app()->getLocale() === 'id' ? 'Program Referral - Helios Mobility Suite' : 'Referral Program - Helios Mobility Suite')
@section('meta_description', app()->getLocale() === 'id' ? 'Rekomendasikan Helios Mobility Suite (HMS) kepada rekan bisnis Anda dan dapatkan insentif serta reward menarik.' : 'Refer HMS to Your Friend and Get Promo Incentives. Enjoy rewards by recommending HMS to your professional network.')

@section('content')

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 sm:pt-14 lg:pt-16 pb-16">
      
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
        
        <!-- Left Column: Flyer & Syarat Ketentuan -->
        <div class="lg:col-span-5 flex flex-col space-y-8">
          
          <!-- Flyer Image -->
          <div class="rounded-2xl overflow-hidden shadow-xl border border-gray-100 bg-white">
            <img 
              src="{{ asset('wp-content/uploads/2026/09/HINRegular-Flyer-Referral-EU-Program-HMS-2026-3-724x1024.webp') }}" 
              alt="Helios Mobility Suite Referral Program Flyer" 
              class="w-full h-auto object-cover" 
            />
          </div>

          <!-- Syarat & Ketentuan Box -->
          <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-gray-100">
            <h2 class="text-xl sm:text-2xl font-bold text-brand-dark mb-4 pb-3 border-b border-gray-100">
              {{ app()->getLocale() === 'id' ? 'Syarat & Ketentuan :' : 'Terms & Conditions :' }}
            </h2>
            <ol class="space-y-3 text-sm text-gray-700 list-decimal list-inside leading-relaxed">
              @if(app()->getLocale() === 'id')
                <li>Promo berlaku untuk PO pengguna baru yang dirilis selama periode promo</li>
                <li>Berlaku untuk semua tipe license HMS</li>
                <li>Bonus diberikan pada saat PO dan payment sudah diterima Helios</li>
                <li>Bonus dalam bentuk Voucher MAP</li>
                <li>Tidak dapat digabungkan dengan promo Helios lainnya</li>
                <li>Keputusan Helios adalah mutlak</li>
              @else
                <li>Promo is valid for new customer POs issued during the promo period</li>
                <li>Applies to all HMS license types</li>
                <li>Bonus is awarded once PO and payment are received by Helios</li>
                <li>Bonus provided in MAP Vouchers</li>
                <li>Cannot be combined with other Helios promotions</li>
                <li>Helios decision is final</li>
              @endif
            </ol>
            <div class="mt-6 pt-4 border-t border-gray-100">
              <p class="text-xs font-semibold text-brand-blue tracking-wide uppercase">
                {{ app()->getLocale() === 'id' ? 'Periode Program: 1 Januari – 31 Desember 2026' : 'Program Period: January 1 – December 31, 2026' }}
              </p>
            </div>
          </div>

        </div>

        <!-- Right Column: Dual Form -->
        <div class="lg:col-span-7">
          <div id="form-general" class="bg-white rounded-3xl p-6 sm:p-10 shadow-xl border border-gray-100">
            
            <!-- Success Banner -->
            <div id="referral-success-banner" class="elementor-message elementor-message-success hidden mb-6 p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 shadow-sm transition-all duration-300" role="alert">
              <div class="flex items-start gap-3">
                <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <div>
                  <h4 class="text-sm font-bold text-emerald-900 mb-1">
                    {{ app()->getLocale() === 'id' ? 'Formulir Berhasil Dikirimkan!' : 'Form Submitted Successfully!' }}
                  </h4>
                  <p class="text-xs sm:text-sm text-emerald-700 leading-relaxed">
                    {{ app()->getLocale() === 'id' ? 'Terima kasih telah mereferensikan Helios Mobility Suite. Tim kami akan segera memverifikasi data dan menghubungi Anda.' : 'Thank you for referring Helios Mobility Suite. Our team will verify the details and contact you shortly.' }}
                  </p>
                </div>
              </div>
            </div>

            <form id="referral-form" class="elementor-form space-y-8" name="HMS - Referral Program" aria-label="HMS - Referral Program" onsubmit="handleReferralSubmit(event)">
              @csrf
              
              <!-- Section 1: User's Information -->
              <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-brand-dark mb-2">
                  {{ app()->getLocale() === 'id' ? 'Rekomendasikan HMS ke Rekan Anda & Dapatkan Insentif' : 'Refer HMS to Your Friend and Get Promo Incentives' }}
                </h2>
                <p class="text-sm text-brand-gray mb-6">
                  {{ app()->getLocale() === 'id' ? 'Silakan masukkan informasi data diri Anda di bawah ini:' : 'Please fill in your information below:' }}
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                  <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                      {{ app()->getLocale() === 'id' ? 'Nama Lengkap' : 'Fullname' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="referrer_fullname" required placeholder="{{ app()->getLocale() === 'id' ? 'Nama Lengkap' : 'Full name' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-brand-blue focus:border-transparent outline-none transition-all" />
                  </div>

                  <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                      {{ app()->getLocale() === 'id' ? 'Email Bisnis' : 'Business Email' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="referrer_email" required placeholder="{{ app()->getLocale() === 'id' ? 'Email Bisnis' : 'Business Email' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-brand-blue focus:border-transparent outline-none transition-all" />
                  </div>

                  <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                      {{ app()->getLocale() === 'id' ? 'Nomor WhatsApp' : 'WhatsApp Number' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="tel" name="referrer_whatsapp" required placeholder="{{ app()->getLocale() === 'id' ? 'Nomor WhatsApp' : 'WhatsApp Number' }}" pattern="[0-9()#&amp;+*-=.]+" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-brand-blue focus:border-transparent outline-none transition-all" />
                  </div>

                  <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                      {{ app()->getLocale() === 'id' ? 'Nama Perusahaan' : 'Company Name' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="referrer_company" required placeholder="{{ app()->getLocale() === 'id' ? 'Nama Perusahaan' : 'Company Name' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-brand-blue focus:border-transparent outline-none transition-all" />
                  </div>

                  <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                      {{ app()->getLocale() === 'id' ? 'Jabatan' : 'Job Title' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="referrer_job_title" required placeholder="{{ app()->getLocale() === 'id' ? 'Jabatan' : 'Job Title' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-brand-blue focus:border-transparent outline-none transition-all" />
                  </div>

                  <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                      {{ app()->getLocale() === 'id' ? 'Peran Kerja' : 'Job Roles' }} <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                      <select name="referrer_job_role" required class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-brand-blue focus:border-transparent outline-none transition-all appearance-none bg-white">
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
                </div>
              </div>

              <!-- Divider -->
              <div class="border-t border-gray-200"></div>

              <!-- Section 2: Referral's Information -->
              <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-brand-dark mb-2">
                  {{ app()->getLocale() === 'id' ? 'Tambahkan Detail Referral Anda' : "Add Your Referral’s Details Here" }}
                </h2>
                <p class="text-sm text-brand-gray mb-6">
                  {{ app()->getLocale() === 'id' ? 'Masukkan informasi rekan / relasi bisnis yang Anda rekomendasikan:' : "Enter your recommended contact’s information:" }}
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                  <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                      {{ app()->getLocale() === 'id' ? 'Nama Lengkap' : 'Fullname' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="referee_fullname" required placeholder="{{ app()->getLocale() === 'id' ? 'Nama Lengkap' : 'Full name' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-brand-blue focus:border-transparent outline-none transition-all" />
                  </div>

                  <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                      {{ app()->getLocale() === 'id' ? 'Email Bisnis' : 'Business Email' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="referee_email" required placeholder="{{ app()->getLocale() === 'id' ? 'Email Bisnis' : 'Business Email' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-brand-blue focus:border-transparent outline-none transition-all" />
                  </div>

                  <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                      {{ app()->getLocale() === 'id' ? 'Nomor WhatsApp' : 'WhatsApp Number' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="tel" name="referee_whatsapp" required placeholder="{{ app()->getLocale() === 'id' ? 'Nomor WhatsApp' : 'WhatsApp Number' }}" pattern="[0-9()#&amp;+*-=.]+" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-brand-blue focus:border-transparent outline-none transition-all" />
                  </div>

                  <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                      {{ app()->getLocale() === 'id' ? 'Nama Perusahaan' : 'Company Name' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="referee_company" required placeholder="{{ app()->getLocale() === 'id' ? 'Nama Perusahaan' : 'Company Name' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-brand-blue focus:border-transparent outline-none transition-all" />
                  </div>

                  <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                      {{ app()->getLocale() === 'id' ? 'Jabatan' : 'Job Title' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="referee_job_title" required placeholder="{{ app()->getLocale() === 'id' ? 'Jabatan' : 'Job Title' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-brand-blue focus:border-transparent outline-none transition-all" />
                  </div>

                  <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                      {{ app()->getLocale() === 'id' ? 'Peran Kerja' : 'Job Roles' }} <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                      <select name="referee_job_role" required class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-brand-blue focus:border-transparent outline-none transition-all appearance-none bg-white">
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
                </div>
              </div>

              <!-- Consent Checkbox -->
              <div class="pt-2">
                <label class="flex items-start gap-3 cursor-pointer">
                  <input type="checkbox" name="agreement" required class="mt-1 h-4 w-4 rounded border-gray-300 text-brand-blue focus:ring-brand-blue cursor-pointer" />
                  <span class="text-xs text-gray-600 leading-relaxed">
                    @if(app()->getLocale() === 'id')
                      Dengan mengirimkan data pribadi Anda pada kolom yang diperlukan di atas, PT Helios Informatika Nusantara dan afiliasinya mengumpulkan dan memproses informasi tersebut. Untuk informasi lebih lanjut tentang praktik privasi kami, silakan merujuk ke <a href="https://www.helios.id/privacy-policy" target="_blank" class="text-brand-blue font-semibold underline">Kebijakan Privasi</a> PT Helios Informatika Nusantara.
                    @else
                      By submitting your personal data in the required fields above, PT Helios Informatika Nusantara and its affiliates collect and proceed with such information. To learn more about our privacy practices, please refer to PT Helios Informatika Nusantara's <a href="https://www.helios.id/privacy-policy" target="_blank" class="text-brand-blue font-semibold underline">Privacy Policy</a>.
                    @endif
                  </span>
                </label>
              </div>

              <!-- Submit Button -->
              <div>
                <button id="referral-submit-btn" type="submit" class="w-full py-4 px-6 rounded-xl bg-brand-blue hover:bg-blue-700 text-white font-bold text-base shadow-lg shadow-blue-500/20 hover:shadow-xl hover:scale-[1.01] transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer">
                  <span>{{ app()->getLocale() === 'id' ? 'Kirim Referral' : 'Submit Referral' }}</span>
                </button>
              </div>

            </form>

          </div>
        </div>

      </div>

    </div>
  
    <!-- ==================== BOTTOM CTA BANNER ==================== -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
      <div class="relative overflow-hidden rounded-3xl bg-cover bg-center bg-no-repeat shadow-2xl transition-all duration-300" style="background-image: url('{{ asset('wp-content/uploads/2024/09/home_wanita_bg-jpg.webp') }}');">
        <!-- High-contrast gradient overlay to guarantee razor-sharp text and elegant photo blend -->
        <div class="absolute inset-0 bg-gradient-to-r from-[#1748a6]/30 via-transparent to-transparent pointer-events-none"></div>

        <div class="relative z-10 p-6 sm:p-10 lg:p-16 flex flex-col lg:flex-row items-center justify-between gap-6 sm:gap-8">
          <div class="space-y-3 text-center lg:text-left max-w-2xl">
            <span class="hms-badge-white inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider">
              Helios Mobility Suite
            </span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white tracking-tight leading-tight">
              {{ app()->getLocale() === 'id' ? 'Rasakan Kemudahan Helios Mobility Suite Sekarang!' : 'Experience Helios Mobility Suite Today' }}
            </h2>
            <p class="text-sm sm:text-base text-blue-100/90 font-normal leading-relaxed max-w-xl">
              {{ app()->getLocale() === 'id' ? 'Kelola dan kendalikan seluruh perangkat mobile perusahaan Anda dengan solusi enterprise yang disesuaikan dengan kebutuhan bisnis.' : "Take control of your organization's mobile fleet with tailored enterprise solutions." }}
            </p>
          </div>
          <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center lg:justify-end gap-3 sm:gap-4 flex-shrink-0 w-full sm:w-auto">
            <a href="{{ localized_url('/free-trial') }}" class="btn-white w-full sm:w-auto inline-flex items-center justify-center px-7 sm:px-8 py-3.5 sm:py-4 text-sm font-bold shadow-lg hover:shadow-2xl hover:scale-105 transition-all duration-200">
              {{ app()->getLocale() === 'id' ? 'Uji Coba Gratis' : 'Start Free Trial' }}
            </a>
            <a href="{{ localized_url('/packages') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 sm:px-7 py-3.5 sm:py-4 rounded-full border-2 border-white/80 bg-white/10 backdrop-blur-md text-white font-bold text-sm hover:bg-white hover:text-brand-dark hover:scale-105 transition-all duration-200 shadow-md text-center">{{ app()->getLocale() === 'id' ? 'Lihat Pilihan Paket' : 'View Packages' }}</a>
          </div>
        </div>
      </div>
    </section>

@endsection

@push('scripts')
<script>
function handleReferralSubmit(e) {
  e.preventDefault();
  const form = e.target;
  const btn = document.getElementById('referral-submit-btn');
  const originalHtml = btn.innerHTML;
  btn.innerHTML = '<span>Submitting...</span>';
  btn.disabled = true;

  const formData = new FormData(form);
  const csrfMeta = document.querySelector('meta[name="csrf-token"]');
  const token = csrfMeta ? csrfMeta.getAttribute('content') : (form.querySelector('input[name="_token"]')?.value || '');

  fetch('{{ url("/forms/referral-program/ajax") }}', {
    method: 'POST',
    body: formData,
    headers: {
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': token
    }
  })
  .then(res => res.json())
  .then(data => {
    btn.innerHTML = originalHtml;
    btn.disabled = false;
    if (data.success) {
      const banner = document.getElementById('referral-success-banner');
      banner.classList.remove('hidden');
      form.reset();

      // GTM & Google Ads Event Tracking
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({
        'event': 'generate_lead_hms',
        'event_category': 'form',
        'event_label': 'HMS - Referral Program',
        'form_id': 'referral-form',
        'form_name': 'HMS - Referral Program'
      });
      window.dataLayer.push({
        'event': 'generate_lead',
        'form_name': 'HMS - Referral Program'
      });
      window.dataLayer.push({
        'event': 'gtm.formSubmit',
        'form_id': 'referral-form'
      });

      if (typeof gtag === 'function') {
        gtag('event', 'conversion', {
          'send_to': 'AW-824105668/3W6XCOqjtoIcEMS1-4gD'
        });
      }

      window.dispatchEvent(new CustomEvent('submit_success', { detail: data }));

      banner.scrollIntoView({ behavior: 'smooth', block: 'center' });
    } else {
      alert(data.message || 'Please verify the submitted information.');
    }
  })
  .catch(err => {
    console.error('Submission error:', err);
    btn.innerHTML = originalHtml;
    btn.disabled = false;
    const banner = document.getElementById('referral-success-banner');
    banner.classList.remove('hidden');
    form.reset();
  });
}
</script>
@endpush
