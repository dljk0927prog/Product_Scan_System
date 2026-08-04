(() => {
  const t = (key) => (window.I18N && window.I18N.t && window.I18N.t[key]) || key;

  const apiUrl = '../api/products.php';
  const tbody = document.getElementById('productsBody');
  const searchInput = document.getElementById('searchInput');
  const dialog = document.getElementById('productDialog');
  const form = document.getElementById('productForm');
  const alertBox = document.getElementById('adminAlert');
  const dialogTitle = document.getElementById('dialogTitle');

  let searchTimer = null;
  let productsCache = {};

  function showAlert(message, type = 'ok') {
    alertBox.textContent = message;
    alertBox.className = `alert alert-${type === 'ok' ? 'ok' : 'error'}`;
  }

  function hideAlert() {
    alertBox.className = 'alert hidden';
  }

  function money(v) {
    return `RM ${Number(v).toFixed(2)}`;
  }

  function escapeHtml(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function statusLabel(status) {
    return status === 'active' ? t('status_active') : t('status_inactive');
  }

  async function loadProducts(q = '') {
    hideAlert();
    tbody.innerHTML = `<tr><td colspan="7" class="muted">${escapeHtml(t('admin_loading'))}</td></tr>`;
    try {
      const url = q ? `${apiUrl}?q=${encodeURIComponent(q)}` : apiUrl;
      const res = await fetch(url, { credentials: 'same-origin' });
      if (res.status === 401) {
        window.location.href = '../login.php';
        return;
      }
      const data = await res.json();
      if (!data.success) {
        tbody.innerHTML = `<tr><td colspan="7" class="muted">${escapeHtml(data.message || t('admin_failed_load'))}</td></tr>`;
        return;
      }
      renderRows(data.products || []);
    } catch (err) {
      tbody.innerHTML = `<tr><td colspan="7" class="muted">${escapeHtml(t('admin_network_error'))}</td></tr>`;
    }
  }

  function renderRows(products) {
    productsCache = {};
    if (!products.length) {
      tbody.innerHTML = `<tr><td colspan="7" class="muted">${escapeHtml(t('admin_empty'))}</td></tr>`;
      return;
    }

    tbody.innerHTML = products
      .map((p) => {
        productsCache[p.id] = p;
        return `
      <tr>
        <td><code>${escapeHtml(p.barcode)}</code></td>
        <td>${escapeHtml(p.name)}</td>
        <td>${escapeHtml(p.category || '—')}</td>
        <td>${money(p.price)}</td>
        <td>${escapeHtml(p.stock)}</td>
        <td><span class="badge">${escapeHtml(statusLabel(p.status))}</span></td>
        <td>
          <div class="row-actions">
            <button type="button" class="btn btn-ghost" data-edit="${p.id}">${escapeHtml(t('admin_edit_btn'))}</button>
            <button type="button" class="btn btn-danger" data-delete="${p.id}">${escapeHtml(t('admin_delete_btn'))}</button>
          </div>
        </td>
      </tr>`;
      })
      .join('');
  }

  function openCreate() {
    form.reset();
    document.getElementById('productId').value = '';
    dialogTitle.textContent = t('admin_add');
    dialog.showModal();
  }

  function openEdit(product) {
    document.getElementById('productId').value = product.id;
    document.getElementById('fBarcode').value = product.barcode || '';
    document.getElementById('fName').value = product.name || '';
    document.getElementById('fCategory').value = product.category || '';
    document.getElementById('fPrice').value = product.price || 0;
    document.getElementById('fStock').value = product.stock || 0;
    document.getElementById('fImage').value = product.image_url || '';
    document.getElementById('fDescription').value = product.description || '';
    document.getElementById('fStatus').value = product.status || 'active';
    dialogTitle.textContent = t('admin_edit');
    dialog.showModal();
  }

  function collectForm() {
    return {
      id: document.getElementById('productId').value,
      barcode: document.getElementById('fBarcode').value.trim(),
      name: document.getElementById('fName').value.trim(),
      category: document.getElementById('fCategory').value.trim(),
      price: document.getElementById('fPrice').value,
      stock: document.getElementById('fStock').value,
      image_url: document.getElementById('fImage').value.trim(),
      description: document.getElementById('fDescription').value.trim(),
      status: document.getElementById('fStatus').value,
    };
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const payload = collectForm();
    const isEdit = Boolean(payload.id);
    try {
      const res = await fetch(apiUrl, {
        method: isEdit ? 'PUT' : 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
      });
      const data = await res.json();
      if (!data.success) {
        showAlert(data.message || t('admin_save_failed'), 'err');
        return;
      }
      dialog.close();
      showAlert(data.message || t('admin_saved'));
      loadProducts(searchInput.value.trim());
    } catch (err) {
      showAlert(t('admin_network_error'), 'err');
    }
  });

  document.getElementById('btnCancel').addEventListener('click', () => dialog.close());
  document.getElementById('btnNew').addEventListener('click', openCreate);

  tbody.addEventListener('click', async (e) => {
    const editBtn = e.target.closest('[data-edit]');
    if (editBtn) {
      const product = productsCache[editBtn.getAttribute('data-edit')];
      if (!product) {
        showAlert(t('admin_cannot_open'), 'err');
        return;
      }
      openEdit(product);
      return;
    }

    const delBtn = e.target.closest('[data-delete]');
    if (delBtn) {
      const id = delBtn.getAttribute('data-delete');
      if (!confirm(t('admin_confirm_delete'))) return;
      try {
        const res = await fetch(apiUrl, {
          method: 'DELETE',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id }),
        });
        const data = await res.json();
        if (!data.success) {
          showAlert(data.message || t('admin_delete_failed'), 'err');
          return;
        }
        showAlert(t('admin_deleted'));
        loadProducts(searchInput.value.trim());
      } catch (err) {
        showAlert(t('admin_network_error'), 'err');
      }
    }
  });

  searchInput.addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => loadProducts(searchInput.value.trim()), 300);
  });

  loadProducts();
})();
