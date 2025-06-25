
  const editModal = document.getElementById('editModal');
  editModal.addEventListener('show.bs.modal', event => {
    const btn = event.relatedTarget;
    document.getElementById('edit_user_id').value = btn.getAttribute('data-id');
    document.getElementById('edit_username').value = btn.getAttribute('data-username');
    document.getElementById('edit_role').value = btn.getAttribute('data-role');
  });