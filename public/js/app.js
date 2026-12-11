document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('table').forEach((table) => {
    const labels = Array.from(table.querySelectorAll('thead th'), (header) => header.textContent.trim());
    table.querySelectorAll('tbody tr').forEach((row) => {
      Array.from(row.cells).forEach((cell, index) => {
        if (labels[index] && !cell.hasAttribute('data-label')) {
          cell.setAttribute('data-label', labels[index]);
        }
      });
    });
  });

  document.querySelectorAll('[data-search]').forEach((input) => {
    input.addEventListener('input', () => {
      applyTableFilters(input.closest('.main') || document);
    });
  });

  document.querySelectorAll('[data-filter]').forEach((button) => {
    button.addEventListener('click', () => {
      const filterBar = button.closest('.filter-bar');
      if (!filterBar) return;
      filterBar.querySelectorAll('[data-filter]').forEach((filterButton) => {
        filterButton.classList.toggle('active', filterButton === button);
      });
      applyTableFilters(button.closest('.main') || document);
    });
  });

  document.querySelectorAll('[data-role-preview]').forEach((button) => {
    button.addEventListener('click', () => {
      const isPreviewing = document.body.classList.toggle('staff-preview');
      button.setAttribute('aria-pressed', String(isPreviewing));
      button.textContent = isPreviewing ? 'Exit Staff Preview' : 'Preview as Staff';
      showNotice(isPreviewing ? 'Staff preview is on.' : 'Staff preview is off.');
    });
  });

  document.querySelectorAll('[data-receipt]').forEach((link) => {
    link.addEventListener('click', (event) => {
      event.preventDefault();
      const paymentId = link.closest('tr')?.cells[0]?.textContent.trim();
      showNotice(`Receipt ${paymentId} is a static demo and is not downloadable.`);
    });
  });

  document.querySelectorAll('form[data-demo]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      showNotice('Demo only: this form is not connected to a database.');
    });
  });

  document.querySelectorAll('form[data-login]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      const role = new FormData(form).get('role');
      window.location.href = role === 'user' ? 'customer-dashboard.html' : 'dashboard.html';
    });
  });

  document.querySelectorAll('[data-delete]').forEach((button) => {
    button.addEventListener('click', (event) => {
      event.preventDefault();
      const row = button.closest('tr');
      if (!row) return;

      const firstHeader = row.closest('table')?.querySelector('th')?.textContent.trim();
      const isVehicle = firstHeader === 'Vehicle ID';
      const recordName = row.cells[1]?.textContent.trim() || 'this record';
      const plate = isVehicle ? row.cells[3]?.textContent.trim() : '';
      requestDelete(
        () => row.remove(),
        recordName,
        isVehicle ? `Plate: ${plate}. This action cannot be undone.` : 'This only removes the sample row from this page.',
        isVehicle
      );
    });
  });
});

function applyTableFilters(page) {
  const query = page.querySelector('[data-search]')?.value.trim().toLowerCase() || '';
  const activeFilter = page.querySelector('.filter-bar [data-filter].active')?.dataset.filter || 'all';
  page.querySelectorAll('tbody tr').forEach((row) => {
    const matchesQuery = row.textContent.toLowerCase().includes(query);
    const status = (row.dataset.status || row.textContent).toLowerCase();
    const matchesStatus = activeFilter === 'all' || status.includes(activeFilter);
    row.hidden = !matchesQuery || !matchesStatus;
  });
}

function showNotice(message) {
  const notice = document.createElement('div');
  notice.className = 'notice';
  notice.setAttribute('role', 'status');
  notice.setAttribute('aria-live', 'polite');
  notice.textContent = message;
  document.body.append(notice);
  window.setTimeout(() => notice.remove(), 4200);
}

function requestDelete(onConfirm, recordName, descriptionText, isVehicle) {
  if (typeof HTMLDialogElement === 'undefined' || !HTMLDialogElement.prototype.showModal) {
    const prompt = isVehicle
      ? `Delete vehicle ${recordName} (${descriptionText})?`
      : `Delete ${recordName}?`;
    if (window.confirm(prompt)) onConfirm();
    return;
  }

  const dialog = document.createElement('dialog');
  dialog.className = 'modal';
  dialog.setAttribute('aria-labelledby', 'delete-title');

  const content = document.createElement('div');
  content.className = 'modal__content';
  const title = document.createElement('h2');
  title.id = 'delete-title';
  title.textContent = isVehicle ? 'Delete Vehicle?' : `Delete ${recordName}?`;
  const description = document.createElement('p');
  description.textContent = isVehicle
    ? `Are you sure you want to delete ${recordName}? ${descriptionText}`
    : descriptionText;
  content.append(title, description);

  const actions = document.createElement('div');
  actions.className = 'modal__actions';

  const cancel = document.createElement('button');
  cancel.className = 'btn btn-outline';
  cancel.type = 'button';
  cancel.textContent = 'Cancel';

  const confirm = document.createElement('button');
  confirm.className = 'btn btn-danger';
  confirm.type = 'button';
  confirm.textContent = 'Delete';

  actions.append(cancel, confirm);
  content.append(actions);
  dialog.append(content);
  document.body.append(dialog);

  cancel.addEventListener('click', () => dialog.close());
  confirm.addEventListener('click', () => {
    onConfirm();
    dialog.close();
  });
  dialog.addEventListener('close', () => dialog.remove(), { once: true });
  dialog.showModal();
  cancel.focus();
}
