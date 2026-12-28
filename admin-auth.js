async function adminApi(path, options={}) {
  const response = await fetch(new URL(`api/${path}`, document.baseURI), {credentials:'same-origin',headers:{'Content-Type':'application/json',...(options.headers||{})},...options});
  const payload = await response.json().catch(()=>({error:'Unexpected server response'}));
  if (!response.ok) throw new Error(payload.error || 'Request failed');
  return payload;
}
// Used by protected admin pages; server-side API authorization remains authoritative.
document.addEventListener('DOMContentLoaded', async () => {
  if (!document.querySelector('[data-admin-page]')) return;
  try {
    const {admin} = await adminApi('auth/me');
    const name = document.querySelector('.top-user b');
    const avatar = document.querySelector('.user-avatar');
    if (name) name.textContent = admin.name;
    if (avatar) avatar.textContent = admin.name.split(/\s+/).map(x=>x[0]).slice(0,2).join('').toUpperCase();
    adminApi('profile').then(({profile})=>{if(profile?.profile_image&&avatar){avatar.textContent='';avatar.style.backgroundImage=`url("${profile.profile_image}")`;avatar.style.backgroundSize='cover';avatar.style.backgroundPosition='center'}}).catch(()=>{});
  } catch (_) { location.replace('admin-login.php'); }
});
