document.querySelectorAll('[data-confirm]').forEach(el=>el.addEventListener('click',e=>{if(!confirm(el.dataset.confirm||'Yakin?'))e.preventDefault();}));
setTimeout(()=>document.querySelectorAll('.alert').forEach(a=>a.classList.add('fade')),4500);
