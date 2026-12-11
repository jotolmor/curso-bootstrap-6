// Se carga en el <head> para poner el modo claro/oscuro guardado
// ANTES de pintar la página (así no da un «fogonazo» blanco).
try {
  const guardado = localStorage.getItem('inmobiliaria-tema')
  if (guardado) document.documentElement.dataset.bsTheme = guardado
} catch {}
