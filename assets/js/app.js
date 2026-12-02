document.querySelectorAll('form[data-confirm]').forEach(f=>f.addEventListener('submit',e=>{if(!confirm(f.dataset.confirm))e.preventDefault()}));
document.querySelectorAll('select[data-auto]').forEach(s=>s.addEventListener('change',()=>s.form.submit()));
