(() => {
  const t = (key, vars = {}) => {
    let text = (window.I18N && window.I18N.t && window.I18N.t[key]) || key;
    Object.keys(vars).forEach((k) => {
      text = text.replace(new RegExp(`\\{${k}\\}`, 'g'), String(vars[k]));
    });
    return text;
  };

  const lookupUrl = 'api/lookup.php';
  const barcodeInput = document.getElementById('barcodeInput');
  const manualForm = document.getElementById('manualForm');
  const statusBox = document.getElementById('statusBox');
  const productCard = document.getElementById('productCard');
  const btnStart = document.getElementById('btnStart');
  const btnStop = document.getElementById('btnStop');

  let html5QrCode = null;
  let lastCode = '';
  let lastAt = 0;
  let lookingUp = false;

  function setStatus(message, type = 'idle') {
    statusBox.textContent = message;
    statusBox.className = `status-box ${type}`;
  }

  function formatMoney(value) {
    const n = Number(value);
    if (Number.isNaN(n)) return value;
    return `RM ${n.toFixed(2)}`;
  }

  function showProduct(product) {
    document.getElementById('productName').textContent = product.name || '—';
    document.getElementById('productBarcode').textContent = product.barcode || '—';
    document.getElementById('productCategory').textContent = product.category || '—';
    document.getElementById('productPrice').textContent = formatMoney(product.price);
    document.getElementById('productStock').textContent = String(product.stock ?? '—');
    document.getElementById('productDescription').textContent = product.description || t('no_description');
    document.getElementById('productStatus').textContent =
      product.status === 'active' ? t('status_active') : t('status_inactive');
    productCard.classList.remove('hidden');
  }

  function hideProduct() {
    productCard.classList.add('hidden');
  }

  async function lookupBarcode(raw) {
    const barcode = String(raw || '').replace(/\s+/g, '').trim();
    if (!barcode) {
      setStatus(t('js_enter_barcode'), 'err');
      hideProduct();
      return;
    }

    const now = Date.now();
    if (lookingUp || (barcode === lastCode && now - lastAt < 1500)) {
      return;
    }

    lookingUp = true;
    lastCode = barcode;
    lastAt = now;
    barcodeInput.value = barcode;
    setStatus(t('js_looking_up', { code: barcode }), 'loading');

    try {
      const res = await fetch(`${lookupUrl}?barcode=${encodeURIComponent(barcode)}`);
      const data = await res.json();

      if (data.success && data.product) {
        setStatus(t('js_found', { name: data.product.name }), 'ok');
        showProduct(data.product);
      } else {
        hideProduct();
        setStatus(data.message || t('js_not_found'), 'err');
      }
    } catch (err) {
      hideProduct();
      setStatus(t('js_network_error'), 'err');
    } finally {
      lookingUp = false;
    }
  }

  async function startCamera() {
    if (typeof Html5Qrcode === 'undefined') {
      setStatus(t('js_scanner_load_fail'), 'err');
      return;
    }

    if (!html5QrCode) {
      html5QrCode = new Html5Qrcode('reader');
    }

    const config = {
      fps: 10,
      qrbox: { width: 260, height: 140 },
      aspectRatio: 1.777,
      formatsToSupport: [
        Html5QrcodeSupportedFormats.EAN_13,
        Html5QrcodeSupportedFormats.EAN_8,
        Html5QrcodeSupportedFormats.UPC_A,
        Html5QrcodeSupportedFormats.UPC_E,
        Html5QrcodeSupportedFormats.CODE_128,
        Html5QrcodeSupportedFormats.CODE_39,
        Html5QrcodeSupportedFormats.ITF,
        Html5QrcodeSupportedFormats.QR_CODE,
      ],
    };

    try {
      await html5QrCode.start(
        { facingMode: 'environment' },
        config,
        (decodedText) => {
          lookupBarcode(decodedText);
        },
        () => {}
      );
      btnStart.disabled = true;
      btnStop.disabled = false;
      setStatus(t('js_camera_ready'), 'ok');
    } catch (err) {
      setStatus(t('js_camera_denied'), 'err');
    }
  }

  async function stopCamera() {
    if (!html5QrCode) return;
    try {
      const state = html5QrCode.getState && html5QrCode.getState();
      if (state === 2 || html5QrCode.isScanning) {
        await html5QrCode.stop();
      }
    } catch (err) {
      // ignore
    }
    btnStart.disabled = false;
    btnStop.disabled = true;
    setStatus(t('js_camera_stopped'), 'idle');
  }

  manualForm.addEventListener('submit', (e) => {
    e.preventDefault();
    lookupBarcode(barcodeInput.value);
  });

  barcodeInput.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
      e.preventDefault();
      lookupBarcode(barcodeInput.value);
    }
  });

  btnStart.addEventListener('click', startCamera);
  btnStop.addEventListener('click', stopCamera);

  document.querySelectorAll('[data-demo]').forEach((btn) => {
    btn.addEventListener('click', () => {
      lookupBarcode(btn.getAttribute('data-demo'));
    });
  });
})();
