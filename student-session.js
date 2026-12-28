/* Student-only client-side page gate for HTML pages. Data/API authorization remains server-side. */
(async function () {
  const protectedPage = /^user-(home|registration|payments|schedule|announcement|profile|settings|tracking|messages)\.html$/i.test(location.pathname.split('/').pop());
  if (!protectedPage) return;
  try {
    const response = await fetch('api/auth/student-me', { credentials: 'same-origin', cache: 'no-store' });
    if (!response.ok) { location.replace('login.php'); return; }
    const payload = await response.json();
    document.querySelectorAll('.top-user b').forEach(el => el.textContent = payload.student.name || 'Student');
    document.querySelectorAll('.top-user small').forEach(el => el.textContent = payload.student.email || '');
    fetch('api/student/profile',{credentials:'same-origin',cache:'no-store'}).then(r=>r.ok?r.json():null).then(d=>{const photo=d?.profile?.profile_image;if(photo)document.querySelectorAll('.top-user .user-avatar').forEach(a=>{a.textContent='';a.style.backgroundImage=`url("${photo}")`;a.style.backgroundSize='cover';a.style.backgroundPosition='center'})}).catch(()=>{});
  } catch (_) { location.replace('login.php'); }
})();
async function studentLogout() {
  try { await fetch('api/auth/student-logout', { method: 'POST', credentials: 'same-origin' }); }
  finally { location.replace('index.php'); }
}
