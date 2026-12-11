<script>
window.initWhatsAppOtp = function(options) {
  const phoneInput = document.getElementById(options.phoneInputId);
  const sendBtn = document.getElementById(options.sendBtnId);
  const otpContainer = document.getElementById(options.otpContainerId);
  const otpInput = document.getElementById(options.otpInputId);
  const confirmBtn = document.getElementById(options.confirmBtnId);
  const resendBtn = document.getElementById(options.resendBtnId);
  const timerSpan = document.getElementById(options.timerSpanId);
  const verifiedBadge = document.getElementById(options.verifiedBadgeId);
  const msgContainer = document.getElementById(options.msgContainerId);
  const formContext = options.formContext || 'free-trial';
  const locale = options.locale || '{{ app()->getLocale() }}';

  let isVerified = false;
  let verifiedNumber = '';
  let countdownTimer = null;
  let remainingSeconds = 0;

  const messages = {
    id: {
      invalidPhone: 'Format nomor WhatsApp tidak valid. Masukkan minimal 10 digit (contoh: 08123456789).',
      sending: 'Mengirim...',
      sendSuccess: 'Kode OTP telah dikirim ke nomor WhatsApp Anda.',
      verifying: 'Memeriksa...',
      verified: '✓ Nomor WhatsApp terverifikasi',
      invalidOtp: 'Masukkan 4 digit kode verifikasi.',
      resendWait: 'Kirim ulang dalam ',
      resendAvailable: 'Kirim Ulang Kode',
      verifyFirst: 'Silakan verifikasi nomor WhatsApp Anda terlebih dahulu sebelum mengirim form.',
      verifyBtn: 'Verifikasi',
      confirmBtn: 'Konfirmasi'
    },
    en: {
      invalidPhone: 'Invalid WhatsApp number. Please enter at least 10 digits (e.g. 08123456789).',
      sending: 'Sending...',
      sendSuccess: 'OTP code has been sent to your WhatsApp number.',
      verifying: 'Verifying...',
      verified: '✓ WhatsApp number verified',
      invalidOtp: 'Please enter the 4-digit verification code.',
      resendWait: 'Resend in ',
      resendAvailable: 'Resend Code',
      verifyFirst: 'Please verify your WhatsApp number first before submitting.',
      verifyBtn: 'Verify',
      confirmBtn: 'Confirm'
    }
  };

  const t = messages[locale] || messages.id;

  function showMessage(msg, isError = false) {
    if (!msgContainer) return;
    msgContainer.textContent = msg;
    msgContainer.classList.remove('hidden', 'text-red-500', 'text-emerald-600', 'text-brand-blue');
    msgContainer.classList.add(isError ? 'text-red-500' : 'text-brand-blue');
  }

  function clearMessage() {
    if (!msgContainer) return;
    msgContainer.textContent = '';
    msgContainer.classList.add('hidden');
  }

  function startCountdown(seconds) {
    clearInterval(countdownTimer);
    remainingSeconds = seconds;
    if (resendBtn) resendBtn.disabled = true;

    function update() {
      if (remainingSeconds <= 0) {
        clearInterval(countdownTimer);
        if (timerSpan) timerSpan.textContent = '';
        if (resendBtn) {
          resendBtn.disabled = false;
          resendBtn.textContent = t.resendAvailable;
        }
      } else {
        if (timerSpan) timerSpan.textContent = `(${remainingSeconds}s)`;
        if (resendBtn) {
          resendBtn.disabled = true;
          resendBtn.textContent = t.resendWait + `${remainingSeconds}s`;
        }
        remainingSeconds--;
      }
    }
    update();
    countdownTimer = setInterval(update, 1000);
  }

  function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
  }

  function getNameValue() {
    if (!options.nameInputId) return 'Customer';
    const nameEl = document.getElementById(options.nameInputId);
    return nameEl ? (nameEl.value.trim() || 'Customer') : 'Customer';
  }

  function handleSendOtp() {
    if (!phoneInput) return;
    const phone = phoneInput.value.trim();
    const digits = phone.replace(/\D/g, '');

    if (digits.length < 10) {
      showMessage(t.invalidPhone, true);
      phoneInput.focus();
      return;
    }

    clearMessage();
    if (sendBtn) {
      sendBtn.disabled = true;
      sendBtn.dataset.originalText = sendBtn.innerText;
      sendBtn.innerText = t.sending;
    }

    fetch('{{ route("forms.otp.send") }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': getCsrfToken()
      },
      body: JSON.stringify({
        phone: phone,
        name: getNameValue(),
        form_context: formContext
      })
    })
    .then(async (res) => {
      const data = await res.json();
      if (!res.ok || !data.success) {
        throw new Error(data.message || 'Gagal mengirim OTP.');
      }
      return data;
    })
    .then((data) => {
      if (sendBtn) {
        sendBtn.innerText = t.verifyBtn;
        sendBtn.disabled = false;
      }
      if (otpContainer) otpContainer.classList.remove('hidden');
      if (otpInput) {
        otpInput.value = '';
        otpInput.focus();
      }
      showMessage(data.message || t.sendSuccess, false);
      startCountdown(data.cooldown || 60);
    })
    .catch((err) => {
      if (sendBtn) {
        sendBtn.disabled = false;
        sendBtn.innerText = sendBtn.dataset.originalText || t.verifyBtn;
      }
      showMessage(err.message, true);
    });
  }

  function handleVerifyOtp() {
    if (!phoneInput || !otpInput) return;
    const phone = phoneInput.value.trim();
    const otp = otpInput.value.trim();

    if (otp.length !== 4) {
      showMessage(t.invalidOtp, true);
      otpInput.focus();
      return;
    }

    clearMessage();
    if (confirmBtn) {
      confirmBtn.disabled = true;
      confirmBtn.dataset.originalText = confirmBtn.innerText;
      confirmBtn.innerText = t.verifying;
    }

    fetch('{{ route("forms.otp.verify") }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': getCsrfToken()
      },
      body: JSON.stringify({
        phone: phone,
        otp: otp,
        form_context: formContext
      })
    })
    .then(async (res) => {
      const data = await res.json();
      if (!res.ok || !data.success) {
        throw new Error(data.message || 'Kode verifikasi salah.');
      }
      return data;
    })
    .then((data) => {
      isVerified = true;
      verifiedNumber = phone.replace(/\D/g, '');

      if (confirmBtn) {
        confirmBtn.disabled = false;
        confirmBtn.innerText = confirmBtn.dataset.originalText || t.confirmBtn;
      }
      if (otpContainer) otpContainer.classList.add('hidden');
      if (sendBtn) sendBtn.classList.add('hidden');
      if (verifiedBadge) verifiedBadge.classList.remove('hidden');

      showMessage(data.message || t.verified, false);
    })
    .catch((err) => {
      if (confirmBtn) {
        confirmBtn.disabled = false;
        confirmBtn.innerText = confirmBtn.dataset.originalText || t.confirmBtn;
      }
      showMessage(err.message, true);
    });
  }

  function handlePhoneChange() {
    const currentDigits = phoneInput.value.trim().replace(/\D/g, '');
    if (isVerified && currentDigits !== verifiedNumber) {
      isVerified = false;
      verifiedNumber = '';
      if (verifiedBadge) verifiedBadge.classList.add('hidden');
      if (sendBtn) {
        sendBtn.classList.remove('hidden');
        sendBtn.disabled = false;
      }
      if (otpContainer) otpContainer.classList.add('hidden');
      clearMessage();

      // Invalidate backend session verification
      fetch('{{ route("forms.otp.reset") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': getCsrfToken()
        },
        body: JSON.stringify({
          phone: phoneInput.value.trim(),
          form_context: formContext
        })
      }).catch(() => {});
    }
  }

  if (sendBtn) sendBtn.addEventListener('click', handleSendOtp);
  if (confirmBtn) confirmBtn.addEventListener('click', handleVerifyOtp);
  if (resendBtn) resendBtn.addEventListener('click', handleSendOtp);
  if (phoneInput) phoneInput.addEventListener('input', handlePhoneChange);

  // Auto-verify when 4 digits entered
  if (otpInput) {
    otpInput.addEventListener('input', function() {
      this.value = this.value.replace(/\D/g, '').slice(0, 4);
      if (this.value.length === 4) {
        handleVerifyOtp();
      }
    });
  }

  return {
    isVerified: () => isVerified,
    getVerifiedNumber: () => verifiedNumber,
    showMessage: (msg, isError) => showMessage(msg, isError),
    reset: () => {
      isVerified = false;
      verifiedNumber = '';
      if (verifiedBadge) verifiedBadge.classList.add('hidden');
      if (sendBtn) sendBtn.classList.remove('hidden');
      if (otpContainer) otpContainer.classList.add('hidden');
      clearMessage();
    }
  };
};
</script>

