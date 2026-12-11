<!-- ==================== FLOATING WHATSAPP BUTTON ==================== -->
<button id="wa-floating-btn" class="fixed right-6 flex items-center gap-3 bg-white text-gray-800 rounded-full pl-2 pr-5 py-2 shadow-2xl border border-gray-100 hover:scale-105 transition-all duration-300 group" style="bottom: 85px !important; z-index: 55 !important;" aria-label="WhatsApp Click To Chat">
  <div class="w-10 h-10 rounded-full bg-green-500 flex items-center justify-center text-white shadow-md">
    <img src="{{ asset('wp-content/uploads/2024/09/whatsapp-icon-150x150.webp') }}" alt="WhatsApp" class="w-7 h-7 object-contain" />
  </div>
  <div class="text-left">
    <div class="text-[10px] uppercase font-bold text-gray-400 tracking-wider">WhatsApp</div>
    <div class="text-xs font-extrabold text-gray-800 group-hover:text-green-600 transition-colors">{{ app()->getLocale() === 'id' ? 'Chat WhatsApp' : 'Click To Chat' }}</div>
  </div>
</button>

<!-- ==================== WHATSAPP POPUP MODAL ==================== -->
<div id="wa-modal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
  <div id="form-wa" class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl relative animate-in fade-in zoom-in duration-200">
    
    <button id="wa-modal-close" class="absolute top-5 right-5 text-gray-400 hover:text-gray-600" aria-label="Close WhatsApp Modal">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>

    <div class="flex items-center gap-3 mb-6">
      <div class="w-12 h-12 rounded-full bg-green-50 flex items-center justify-center">
        <img src="{{ asset('wp-content/uploads/2024/09/whatsapp-icon.png') }}" alt="WhatsApp Icon" class="w-8 h-8 object-contain" />
      </div>
      <div>
        <div class="font-bold text-lg text-gray-900">{{ app()->getLocale() === 'id' ? 'Mulai Percakapan' : 'Start a Conversation' }}</div>
        <p class="text-xs text-gray-500">{{ app()->getLocale() === 'id' ? 'Terhubung langsung dengan tim ahli mobilitas kami' : 'Connect with our mobility experts immediately' }}</p>
      </div>
    </div>

    <div id="wa-form-success" class="elementor-message elementor-message-success hidden mb-4 p-3.5 rounded-xl bg-green-50 border border-green-200 text-green-800 text-xs font-semibold flex items-center gap-2" role="alert">
      <svg class="w-4 h-4 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
      <span>{{ app()->getLocale() === 'id' ? 'Menghubungkan ke WhatsApp...' : 'Connecting to WhatsApp...' }}</span>
    </div>

    <form id="wa-popup-form" class="elementor-form space-y-4" name="HMS - WhatsApp Chat" aria-label="HMS - WhatsApp Chat" onsubmit="handleWaModalSubmit(event)">
      @csrf
      <div>
        <label class="block text-xs font-semibold text-gray-700 mb-1">{{ app()->getLocale() === 'id' ? 'Nama Lengkap *' : 'Name *' }}</label>
        <input type="text" name="name" required placeholder="John Doe" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-green-500 outline-none" />
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-700 mb-1">{{ app()->getLocale() === 'id' ? 'Nomor Telepon *' : 'Phone Number *' }}</label>
        <input type="tel" name="phone" required placeholder="{{ app()->getLocale() === 'id' ? 'Contoh: 081234567890' : 'e.g. +6281234567890' }}" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-green-500 outline-none" />
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-700 mb-1">{{ app()->getLocale() === 'id' ? 'Email Perusahaan *' : 'Working Email *' }}</label>
        <input type="email" name="email" required placeholder="john.doe@corporate.com" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-green-500 outline-none" />
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-700 mb-1">{{ app()->getLocale() === 'id' ? 'Perusahaan *' : 'Company *' }}</label>
        <input type="text" name="company" required placeholder="PT. Corporate" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-green-500 outline-none" />
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">{{ app()->getLocale() === 'id' ? 'Peran Kerja *' : 'Job Role *' }}</label>
          <select name="job_role" required class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-xs bg-white focus:ring-2 focus:ring-green-500 outline-none">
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
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">{{ app()->getLocale() === 'id' ? 'Posisi *' : 'Position *' }}</label>
          <select name="position" required class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-xs bg-white focus:ring-2 focus:ring-green-500 outline-none">
            <option value="">{{ app()->getLocale() === 'id' ? 'Pilih Posisi' : 'Choose Your Position' }}</option>
            <option value="President Director">President Director</option>
            <option value="C-Level">C-Level</option>
            <option value="General Manager">General Manager</option>
            <option value="Manager">Manager</option>
            <option value="Supervisor/Team Leader">Supervisor/Team Leader</option>
            <option value="Staff">Staff</option>
          </select>
        </div>
      </div>

      <button id="submit-wa" type="submit" class="submit-wa submit-wa-helios elementor-button w-full py-3 bg-green-500 hover:bg-green-600 text-white font-bold rounded-xl text-sm shadow-md transition-colors flex items-center justify-center gap-2">
        <span>{{ app()->getLocale() === 'id' ? 'Kirim via WhatsApp' : 'Send via WhatsApp' }}</span>
      </button>
    </form>

  </div>
</div>

<script>
function handleWaModalSubmit(e) {
  e.preventDefault();
  const form = e.target;
  const btn = document.getElementById('submit-wa') || document.getElementById('wa-modal-submit-btn');
  const originalText = btn.innerHTML;
  btn.innerHTML = '<span>{{ app()->getLocale() === "id" ? "Mengirim..." : "Sending..." }}</span>';
  btn.disabled = true;

  const name = form.querySelector('[name="name"]').value;
  const phone = form.querySelector('[name="phone"]').value;
  const email = form.querySelector('[name="email"]').value;
  const company = form.querySelector('[name="company"]').value;
  const role = form.querySelector('[name="job_role"]').value;
  const position = form.querySelector('[name="position"]').value;

  const csrfMeta = document.querySelector('meta[name="csrf-token"]');
  const token = csrfMeta ? csrfMeta.getAttribute('content') : (form.querySelector('input[name="_token"]')?.value || '');

  const formData = new FormData(form);

  // GTM & Google Ads Conversion Event Tracking
  window.dataLayer = window.dataLayer || [];
  window.dataLayer.push({
    'event': 'whatsapp_click_helios',
    'event_category': 'whatsapp',
    'event_label': 'HMS - WhatsApp Chat'
  });
  window.dataLayer.push({
    'event': 'generate_lead_hms',
    'form_name': 'HMS - WhatsApp Chat'
  });
  window.dataLayer.push({
    'event': 'gtm.click',
    'click_id': 'submit-wa',
    'click_class': 'submit-wa-helios submit-wa'
  });
  window.dataLayer.push({
    'event': 'gtm.formSubmit',
    'form_id': 'wa-popup-form'
  });

  if (typeof gtag === 'function') {
    gtag('event', 'conversion', {
      'send_to': 'AW-824105668/3W6XCOqjtoIcEMS1-4gD'
    });
  }

  // Display .elementor-message-success inside #form-wa for GTM Element Visibility Trigger
  const successEl = document.getElementById('wa-form-success');
  if (successEl) {
    successEl.classList.remove('hidden');
  }

  const openWaAndClose = () => {
    const isId = '{{ app()->getLocale() }}' === 'id';
    const waText = (isId 
      ? "Halo Helios Mobility Suite, saya tertarik dengan solusi MDM.\n\n"
      : "Hello Helios Mobility Suite, I am interested in your MDM solution.\n\n") +
      (isId ? "Nama: " : "Name: ") + name + "\n" +
      (isId ? "Nomor Telepon: " : "Phone Number: ") + phone + "\n" +
      "Email: " + email + "\n" +
      (isId ? "Perusahaan: " : "Company: ") + company + "\n" +
      "Job Role: " + role + "\n" +
      (isId ? "Posisi: " : "Position: ") + position;

    const waPhone = "{{ setting('contact_whatsapp', '628118496889') }}";
    const waUrl = "https://api.whatsapp.com/send?phone=" + waPhone + "&text=" + encodeURIComponent(waText);
    
    window.open(waUrl, '_blank');
    form.reset();
    btn.innerHTML = originalText;
    btn.disabled = false;
    if (successEl) successEl.classList.add('hidden');
    document.getElementById('wa-modal').classList.add('hidden');
  };

  fetch('{{ url("/forms/whatsapp-inquiry/ajax") }}', {
    method: 'POST',
    body: formData,
    headers: {
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': token
    }
  })
  .then(res => res.json())
  .then(data => {
    // Short 300ms delay to allow GTM DOM observer to register the visibility event
    setTimeout(openWaAndClose, 300);
  })
  .catch(err => {
    console.error('Submission error:', err);
    setTimeout(openWaAndClose, 300);
  });
}
</script>
