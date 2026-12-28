async function initStudentRegistration() {
 const form=document.querySelector('form[data-backend-form]');
 const formPanel=document.getElementById('registration-form-panel');
 const existingPanel=document.getElementById('existing-registration-panel');
 if(!form||!formPanel||!existingPanel)return;
 // Keep the registration form visible by default. It is hidden only after
 // the API confirms that this account already has a saved registration.
 formPanel.hidden=false;existingPanel.hidden=true;
 const esc=s=>String(s??'—').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
 const statusClass=s=>({approved:'status-green',pending:'status-yellow',rejected:'status-red'}[String(s||'').toLowerCase()]||'status-blue');
 const field=id=>document.getElementById(id);
 const setField=(id,value)=>{if(field(id))field(id).value=value??''};const setSelect=(id,value,addMissing=false)=>{const el=field(id);if(!el)return;const v=String(value??'');const found=[...el.options].find(o=>o.value.toLowerCase()===v.toLowerCase()||o.text.toLowerCase()===v.toLowerCase());if(found)el.value=found.value;else if(addMissing&&v){const opt=new Option(v,v);el.add(opt);el.value=v}else el.value='';};
 const monthToOption=value=>{if(!value)return '';const s=String(value);let m=s.match(/^(\d{4})-(\d{2})$/);if(m){const d=new Date(Number(m[1]),Number(m[2])-1,1);return d.toLocaleString('en-US',{month:'long',year:'numeric'});}const d=new Date(s+' 1');return isNaN(d)?s:d.toLocaleString('en-US',{month:'long',year:'numeric'});};
 const monthToDb=value=>{const d=new Date(String(value)+' 1');return isNaN(d)?String(value||''):d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')};
 async function readJSON(response){const text=await response.text();try{return JSON.parse(text)}catch(_){throw new Error(`Server returned an invalid response (${response.status}). Check PHP/Apache errors and backend configuration.`)}}
 let current=null,editMode=false;
 const setEditMode=on=>{editMode=on;formPanel.hidden=!on;existingPanel.hidden=on;const submit=form.querySelector('[type="submit"]');if(submit)submit.textContent=on?'Save registration details':'Submit registration →';const reset=form.querySelector('[type="reset"]');if(reset)reset.hidden=on;};
 function fill(r){setField('reg-name',r.student_name);setField('student-id',r.student_no);setSelect('grade',/^\d+$/.test(String(r.grade_level||''))?`Grade ${r.grade_level}`:r.grade_level);setField('section',r.section);setSelect('sex',r.sex);setField('contact',r.parent_phone);setField('guardian',r.parent_name);setField('address',r.pickup_address);setField('school-year',r.school_year);setField('guardian-email',r.parent_email);setField('route-name',r.route_name);setSelect('trip',r.preferred_trip?String(r.preferred_trip).replace(/^./,c=>c.toUpperCase()):'');setSelect('month',monthToOption(r.registration_month),true);}
 async function loadExisting(){
  try{
   const response=await fetch('api/student/registrations',{credentials:'same-origin',cache:'no-store'});const payload=await readJSON(response);
   if(!response.ok)throw new Error(payload.error||'Could not load registration details.');
   const records=payload.data||[];if(!records.length){current=null;editMode=false;formPanel.hidden=false;existingPanel.hidden=true;const submit=form.querySelector('[type="submit"]');if(submit)submit.textContent='Submit registration →';const reset=form.querySelector('[type="reset"]');if(reset)reset.hidden=false;return;}
   current=records[0];formPanel.hidden=true;existingPanel.hidden=false;
   const r=current;
   existingPanel.innerHTML=`<div class="panel-heading"><div><h2>My Registration Details</h2><p>Your submitted ride registration is saved in StudentRide.</p></div><span class="status ${statusClass(r.status)}">${esc(r.status||'submitted')}</span></div><div class="form-grid"><div><label>Full name</label><p>${esc(r.student_name)}</p></div><div><label>Student ID</label><p>${esc(r.student_no)}</p></div><div><label>School level / year level</label><p>${esc(r.grade_level)}</p></div><div><label>Section</label><p>${esc(r.section)}</p></div><div><label>Sex</label><p>${esc(r.sex||'—')}</p></div><div><label>Preferred trip</label><p>${esc(r.preferred_trip)}</p></div><div><label>Registration month</label><p>${esc(monthToOption(r.registration_month))}</p></div><div><label>Contact number</label><p>${esc(r.parent_phone)}</p></div><div><label>Guardian name</label><p>${esc(r.parent_name)}</p></div><div><label>School Year</label><p>${esc(r.school_year)}</p></div><div><label>Guardian Email</label><p>${esc(r.parent_email)}</p></div><div><label>Route</label><p>${esc(r.route_name)}</p></div><div class="full-field"><label>Address / Pickup point</label><p>${esc(r.pickup_address)}</p></div><div><label>Fare basis</label><p>₱70 per weekday actually ridden</p></div><div><label>Submitted</label><p>${esc(r.submitted_at?new Date(String(r.submitted_at).replace(' ','T')).toLocaleString():'—')}</p></div></div><p class="muted" style="margin-top:12px">${r.status==='pending'?'Waiting for Admin review.':r.status==='approved'?'Your registration has been approved. You may now submit payment.':'Your registration was rejected. You may edit the details and contact Admin for review.'}</p><div class="form-actions"><button type="button" class="btn btn-primary" id="edit-registration">Edit details</button></div>`;
   document.getElementById('edit-registration').onclick=()=>{fill(current);setEditMode(true);};
  }catch(e){
   // A failed lookup must never leave the student with an empty panel.
   current=null;editMode=false;formPanel.hidden=false;existingPanel.hidden=false;
   existingPanel.innerHTML=`<p class="muted" role="status">Could not load saved registration details. You can still fill out the form below. <span>${esc(e.message)}</span></p>`;
   const submit=form.querySelector('[type="submit"]');if(submit)submit.textContent='Submit registration →';
  }
 }
 await loadExisting();
 // Registration Open controls ride applications only, never student portal account access.
 try{const controlResponse=await fetch('api/registration-control',{credentials:'same-origin',cache:'no-store'});if(controlResponse.ok){const controlData=await controlResponse.json();if(controlData.settings&&controlData.settings.is_open===false&&!current){const submitButton=form.querySelector('[type="submit"]');if(submitButton){submitButton.disabled=true;submitButton.textContent='Ride registration closed';}const notice=document.createElement('p');notice.className='muted';notice.setAttribute('role','status');notice.textContent='Ride registration is currently closed by the administrator. You can still access your StudentRide account.';formPanel.append(notice);}}}catch(_){/* Server-side validation still prevents submissions if the setting cannot be loaded. */}
 const submitForm=async e=>{
  e.preventDefault();if(!form.reportValidity())return;
  const button=form.querySelector('[type="submit"]');const original=button?.textContent;if(button){button.disabled=true;button.textContent=editMode?'Saving…':'Submitting…'}
  const body={student_name:field('reg-name').value.trim(),student_no:field('student-id').value.trim(),grade_level:field('grade').value,section:field('section').value.trim(),sex:field('sex').value,parent_phone:field('contact').value.trim(),parent_name:field('guardian').value.trim(),parent_email:field('guardian-email').value.trim(),route_name:field('route-name').value.trim(),school_year:field('school-year').value.trim(),pickup_address:field('address').value.trim(),preferred_trip:field('trip').value,registration_month:monthToDb(field('month').value)};
  try{
   const url=editMode&&current?`api/student/registrations/${current.id}`:'api/public/registrations';
   const response=await fetch(new URL(url,document.baseURI),{method:editMode?'PUT':'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)});
   const data=await readJSON(response);if(!response.ok)throw new Error(data.error||'Unable to save registration.');
   alert(editMode?'Registration details updated.':'Registration submitted! Your application is pending admin approval.');form.reset();setEditMode(false);await loadExisting();
  }catch(err){alert(err.message)}finally{if(button){button.disabled=false;button.textContent=original||'Submit registration →'}}
 };
 form.addEventListener('submit',submitForm);
 form.addEventListener('reset',()=>{if(editMode){setTimeout(()=>setEditMode(false),0)}});
}

if(document.readyState==='loading'){
 document.addEventListener('DOMContentLoaded',initStudentRegistration,{once:true});
}else{
 initStudentRegistration();
}
