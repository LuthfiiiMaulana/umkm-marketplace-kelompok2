    </main>
  </div>
</div>

<script>
function toggleAdmDrawer(open) {
  var sb = document.getElementById('admSidebar');
  var bd = document.getElementById('admDrawerBackdrop');
  if (!sb || !bd) return;
  sb.classList.toggle('open', !!open);
  bd.classList.toggle('open', !!open);
}
function openAdmModal(id) {
  var el = document.getElementById(id);
  if (el) el.classList.add('open');
}
function closeAdmModal(id) {
  var el = document.getElementById(id);
  if (el) el.classList.remove('open');
}
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    document.querySelectorAll('.adm-modal-backdrop.open').forEach(function(m) {
      m.classList.remove('open');
    });
    toggleAdmDrawer(false);
  }
});
</script>
</body>
</html>
