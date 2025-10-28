window.toast = (msg, type='success') => {
  let container = document.querySelector('.toast');
  if(!container){ container = document.createElement('div'); container.className='toast'; document.body.appendChild(container); }
  const item = document.createElement('div'); item.className='item ' + (type==='success'?'success':'error'); item.textContent = msg;
  container.appendChild(item);
  setTimeout(()=>{ item.style.opacity='0'; setTimeout(()=>item.remove(),300) }, 3500);
};
