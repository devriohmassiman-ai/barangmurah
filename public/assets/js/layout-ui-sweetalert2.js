/**
 * Sweet Alerts
 */

'use strict';

(function () {
  const  confirmText = document.querySelector('#confirm-text');
  const  autoClose = document.querySelector('#auto-close');

  // Alert With Functional Confirm Button
  if (confirmText) {
    confirmText.onclick = function () {
      sweetAlertConf1("cobasdfs fsdfsdf","cobaji cobajicobajicobaji cobaji cobajicobaji cobaji", function(res){
        if (res){
          alert("OK")
        }
      })
    };
  }


  // autoClose.onclick = function () {
  //     var timerInterval;
  //     Swal.fire({
  //       title: 'Auto close alert!',
  //       html: 'I will close in <strong></strong> seconds.',
  //       timer: 2000,
  //       customClass: {
  //         confirmButton: 'btn btn-primary waves-effect waves-light'
  //       },
  //       buttonsStyling: false,
  //       willOpen: function () {
  //         Swal.showLoading();
  //         timerInterval = setInterval(function () {
  //           Swal.getHtmlContainer().querySelector('strong').textContent = Swal.getTimerLeft();
  //         }, 100);
  //       },
  //       willClose: function () {
  //         clearInterval(timerInterval);
  //       }
  //     }).then(function (result) {
  //       if (
  //         // Read more about handling dismissals
  //         result.dismiss === Swal.DismissReason.timer
  //       ) {
  //         console.log('I was closed by the timer');
  //       }
  //     });
  //   };

 
})();

function sweetAlertAutohide(title, text, timer=30000000, icon='warning'){
  var timerInterval;
  Swal.fire({
    title: title,
    html: 'I will close in <strong></strong> seconds.',
    html: text,
    timer: timer,
    customClass: {
      confirmButton: 'btn btn-secondary waves-effect waves-light flex-grow-0'
    },
    buttonsStyling: false,
    willOpen: function () {
      Swal.showLoading();
      timerInterval = setInterval(function () {
        // Swal.getHtmlContainer().querySelector('strong').textContent = Swal.getTimerLeft();
      }, 100);
    },
    willClose: function () {
      clearInterval(timerInterval);
    }
  }).then(function (result) {
  });
}

function sweetAlertConf1(title, text, callback, icon='warning'){
    Swal.fire({
      title: title,
      text: text,
      icon: icon,
      showCancelButton: true,
      confirmButtonText: 'OK',
      customClass: {
        confirmButton: 'btn btn-primary bg-custom me-3 waves-effect waves-light',
        cancelButton: 'btn btn-outline-secondary waves-effect'
      },
      buttonsStyling: false
    }).then(function (result) {
      if (result.value) {
        callback(true);
      }
    });
  }