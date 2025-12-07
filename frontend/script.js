const API_BASE = 'http://127.0.0.1:8000';

const $ = (id) => document.getElementById(id);

async function fetchJSON(url, options = {}) {
  const res = await fetch(url, {
    headers: { 'Content-Type': 'application/json' },
    ...options,
  });
  const data = await res.json().catch(() => ({}));
  if (!res.ok) throw { status: res.status, data };
  return data;
}

async function loadStudents() {
  $('list-error').textContent = '';
  try {
    const students = await fetchJSON(`${API_BASE}/students`);
    const tbody = $('students-body');
    tbody.innerHTML = '';
    students.forEach((s) => {
      const tr = document.createElement('tr');
      tr.className = "hover:bg-gray-50";
      tr.innerHTML = `
        <td class="p-3">${s.name}</td>
        <td class="p-3">${s.email}</td>
        <td class="p-3">${s.course}</td>
        <td class="p-3">${s.phone}</td>
        <td class="p-3">
          <button class="inline-flex items-center px-3 py-1 rounded-md bg-blue-600 text-white text-sm mr-2" data-action="edit" data-id="${s.id}">Edit</button>
          <button class="inline-flex items-center px-3 py-1 rounded-md bg-red-600 text-white text-sm" data-action="delete" data-id="${s.id}">Delete</button>
        </td>
      `;
      tbody.appendChild(tr);
    });
  } catch (e) {
    $('list-error').textContent = e?.data?.error || 'Failed to load students';
  }
}

function resetForm() {
  $('student-id').value = '';
  $('name').value = '';
  $('email').value = '';
  $('course').value = '';
  $('phone').value = '';
  $('form-error').textContent = '';
}

async function submitForm(ev) {
  ev.preventDefault();
  $('form-error').textContent = '';
  // clear field errors
  ['name','email','course','phone'].forEach(f => { $(`error-${f}`).textContent = ''; });
  const id = $('student-id').value;
  const body = {
    name: $('name').value.trim(),
    email: $('email').value.trim(),
    course: $('course').value.trim(),
    phone: $('phone').value.trim(),
  };
  // client-side validation
  let hasError = false;
  if (!body.name) { $('error-name').textContent = 'Please enter the student\'s name.'; hasError = true; }
  if (!body.email) { $('error-email').textContent = 'Please enter a valid email address.'; hasError = true; }
  if (!body.course) { $('error-course').textContent = 'Please enter the course name.'; hasError = true; }
  if (!body.phone) { $('error-phone').textContent = 'Please enter the phone number.'; hasError = true; }
  // basic email format check
  if (body.email && !/^\S+@\S+\.\S+$/.test(body.email)) {
    $('error-email').textContent = 'Email format looks invalid.'; hasError = true;
  }
  // basic phone digits check
  if (body.phone) {
    const digits = body.phone.replace(/\D+/g, '');
    if (digits.length !== 10) { $('error-phone').textContent = 'Phone number should have 10 digits.'; hasError = true; }
  }
  if (hasError) { return; }
  try {
    if (id) {
      const updated = await fetchJSON(`${API_BASE}/students/${id}`, {
        method: 'PUT',
        body: JSON.stringify(body),
      });
    } else {
      const created = await fetchJSON(`${API_BASE}/students`, {
        method: 'POST',
        body: JSON.stringify(body),
      });
    }
    resetForm();
    await loadStudents();
  } catch (e) {
    const errors = e?.data?.errors || {};
    if (errors.name) $('error-name').textContent = errors.name;
    if (errors.email) $('error-email').textContent = errors.email;
    if (errors.course) $('error-course').textContent = errors.course;
    if (errors.phone) $('error-phone').textContent = errors.phone;
    const msg = e?.data?.error || 'Failed to save';
    $('form-error').textContent = msg;
  }
}

$('student-form').addEventListener('submit', submitForm);
$('reset-btn').addEventListener('click', (e) => { e.preventDefault(); resetForm(); });

$('students-body').addEventListener('click', async (e) => {
  const target = e.target;
  if (!target.dataset.action) return;
  const id = target.dataset.id;
  if (target.dataset.action === 'edit') {
    try {
      const s = await fetchJSON(`${API_BASE}/students/${id}`);
      $('student-id').value = s.id;
      $('name').value = s.name;
      $('email').value = s.email;
      $('course').value = s.course;
      $('phone').value = s.phone;
      window.scrollTo({ top: 0, behavior: 'smooth' });
    } catch (e) {
      alert(e?.data?.error || 'Failed to fetch student');
    }
  } else if (target.dataset.action === 'delete') {
    if (!confirm('Delete this student?')) return;
    try {
      await fetchJSON(`${API_BASE}/students/${id}`, { method: 'DELETE' });
      await loadStudents();
    } catch (e) {
      alert(e?.data?.error || 'Failed to delete');
    }
  }
});

loadStudents();
