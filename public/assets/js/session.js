function ensureSession(obj) {
  try { localStorage.setItem('ticketapp_session', JSON.stringify(obj)); }
  catch(e){ console.warn('session store failed', e); }
}
function clearSession() { try{ localStorage.removeItem('ticketapp_session'); }catch(e){} }
