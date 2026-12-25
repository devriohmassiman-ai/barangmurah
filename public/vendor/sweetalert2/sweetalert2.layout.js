// Pengaturan dasar bottom sheet (dipakai semua fungsi)
const SwalSheet = Swal.mixin({
  position: 'bottom',
  heightAuto: false,
  showClass: { popup: '' },
  hideClass: { popup: '' }
});

// Alert yang menutup sendiri
function sweetAlertAutohide(title, text, timer = 3000, icon = 'warning') {
  SwalSheet.fire({
    title: title,
    text: text,
    icon: icon,
    timer: timer,
    timerProgressBar: true,
    showConfirmButton: false
  });
}

// Konfirmasi
function sweetAlertConf1(title, text, callback, icon = 'warning') {
  SwalSheet.fire({
    title: title,
    text: text,
    icon: icon,
    showCancelButton: true,
    confirmButtonText: 'OK',
    cancelButtonText: 'Batal',
    reverseButtons: true,
    customClass: {
      confirmButton: 'btn btn-primary bg-custom waves-effect waves-light',
      cancelButton: 'btn btn-outline-secondary waves-effect'
    },
    buttonsStyling: false
  }).then(function (result) {
    if (result.isConfirmed) {
      callback(true);
    }
  });
}