import Alpine from 'alpinejs'
window.Alpine = Alpine
Alpine.start()

window.toggleTheme = function() {
  const html = document.documentElement;
  html.classList.toggle('dark');
}

window.confirmDelete = function(url){
  if(!window.Swal){
    if(confirm('Delete this item?')) window.location = url;
    return;
  }
  Swal.fire({
    title: 'Delete task? ',
    text: 'This action cannot be undone.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, delete',
    cancelButtonText: 'Cancel',
    customClass: {
      confirmButton: 'btn-primary',
    }
  }).then((res)=>{
    if(res.isConfirmed) window.location = url;
  })
}

window.toast = function(type, title){
  if(window.Swal){
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: type,
      title: title,
      showConfirmButton: false,
      timer: 3000,
    })
  }
}
import './bootstrap';
