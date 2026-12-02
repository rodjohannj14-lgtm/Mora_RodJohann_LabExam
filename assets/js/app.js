(function () {
  var EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  function setMsg(input, text) {
    var field = input.closest('.field');
    var msg = field.querySelector('.msg');
    msg.textContent = text;
    field.classList.toggle('has-error', text !== '');
  }

  document.querySelectorAll('[data-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = document.getElementById(btn.dataset.toggle);
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.textContent = show ? 'Hide' : 'Show';
      btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
  });

  var pw = document.getElementById('password');
  var meter = document.getElementById('strength');
  var label = document.getElementById('strength-label');
  if (pw && meter) {
    var words = ['Use upper and lowercase letters plus a number.', 'Weak. Keep going.', 'Fair. Add more variety.', 'Good. Almost there.', 'Strong. Nice one.'];
    pw.addEventListener('input', function () {
      var v = pw.value, score = 0;
      if (v.length >= 8) score++;
      if (/[a-z]/.test(v) && /[A-Z]/.test(v)) score++;
      if (/\d/.test(v)) score++;
      if (/[^A-Za-z0-9]/.test(v) || v.length >= 12) score++;
      if (!v) score = 0;
      meter.dataset.level = score;
      label.textContent = words[score];
    });
  }

  document.querySelectorAll('form[data-validate]').forEach(function (form) {
    var type = form.dataset.validate;

    function check() {
      var ok = true;
      var email = form.elements.email;
      var pass = form.elements.password;

      if (type === 'register') {
        var name = form.elements.full_name;
        var conf = form.elements.confirm_password;
        var n = name.value.trim();

        if (!n) { setMsg(name, 'Enter your full name.'); ok = false; }
        else if (n.length < 2 || n.length > 50) { setMsg(name, 'Your name should be 2 to 50 characters long.'); ok = false; }
        else setMsg(name, '');

        if (!email.value.trim()) { setMsg(email, 'Enter your email address.'); ok = false; }
        else if (!EMAIL.test(email.value.trim())) { setMsg(email, "That email doesn't look right. Try something like name@example.com."); ok = false; }
        else setMsg(email, '');

        if (!pass.value) { setMsg(pass, 'Create a password.'); ok = false; }
        else if (pass.value.length < 8) { setMsg(pass, 'Use at least 8 characters.'); ok = false; }
        else if (!/[A-Z]/.test(pass.value) || !/[a-z]/.test(pass.value) || !/\d/.test(pass.value)) { setMsg(pass, 'Mix uppercase letters, lowercase letters, and a number.'); ok = false; }
        else setMsg(pass, '');

        if (!conf.value) { setMsg(conf, 'Type your password again to confirm it.'); ok = false; }
        else if (conf.value !== pass.value) { setMsg(conf, "The passwords don't match. Check both fields."); ok = false; }
        else setMsg(conf, '');
      } else {
        if (!email.value.trim()) { setMsg(email, 'Enter your email address.'); ok = false; }
        else if (!EMAIL.test(email.value.trim())) { setMsg(email, "That email doesn't look right. Check for typos, like a missing @."); ok = false; }
        else setMsg(email, '');

        if (!pass.value) { setMsg(pass, 'Enter your password.'); ok = false; }
        else setMsg(pass, '');
      }
      return ok;
    }

    form.addEventListener('submit', function (e) { if (!check()) e.preventDefault(); });
  });
})();
