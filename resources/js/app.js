import './bootstrap';
/*
  Add custom scripts here
*/
import.meta.glob([
  '../assets/img/**',
  // '../assets/json/**',
  '../assets/vendor/fonts/**'
]);

// Password toggle: make the entire .input-group-text clickable, not just the <i>
document.addEventListener('click', function (e) {
  var target = e.target.closest('.password-toggle-wrapper .input-group-text');
  if (target && e.target.tagName !== 'I') {
    var icon = target.querySelector('i');
    if (icon) icon.click();
  }
});
