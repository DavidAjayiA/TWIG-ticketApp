document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.confirm-delete').forEach(btn => {
    btn.addEventListener('click', (e) => { if(!confirm('Delete this ticket?')) e.preventDefault(); });
  });
  const lp = document.getElementById('toggleLoginPwd'); const p = document.getElementById('passwordField');
  if(lp && p) lp.addEventListener('click', ()=>{ if(p.type==='password'){ p.type='text'; lp.textContent='🙈'; } else { p.type='password'; lp.textContent='👁'; } });
  const sp = document.getElementById('toggleSignupPwd'); const spf = document.getElementById('signupPwd');
  if(sp && spf) sp.addEventListener('click', ()=>{ if(spf.type==='password'){ spf.type='text'; sp.textContent='🙈'; } else { spf.type='password'; sp.textContent='👁'; } });
});
