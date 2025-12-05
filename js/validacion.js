// Validación de Bootstrap y popups tras redirect (usa Bootstrap Modal)
(function () {
  'use strict';

  // Bootstrap form validation
  var forms = document.querySelectorAll('.needs-validation');
  Array.prototype.slice.call(forms).forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });

  // Mostrar modal según parámetros de URL (sent=1 / error=1) y limpiar la query
  var urlParams = new URLSearchParams(window.location.search);
  var sent = urlParams.get('sent');
  var error = urlParams.get('error');

  // función segura para mostrar un modal de bootstrap con fallback a alert()
  function showBootstrapModal(modalId) {
    try {
      var modalEl = document.getElementById(modalId);
      if (!modalEl) {
        throw new Error('Modal no encontrado: ' + modalId);
      }
      var modal = new bootstrap.Modal(modalEl, {
        keyboard: true,
        backdrop: 'static'
      });
      modal.show();

      // opcional: autocerrar después de 5 segundos
      setTimeout(function () {
        try { modal.hide(); } catch (e) {}
      }, 5000);
    } catch (e) {
      // fallback simple
      if (modalId === 'sentModal') {
        alert('Mensaje enviado correctamente. Gracias.');
      } else {
        alert('Error al enviar. Intenta de nuevo más tarde.');
      }
    }
  }

  if (sent === '1') {
    history.replaceState(null, '', window.location.pathname);
    showBootstrapModal('sentModal');
  } else if (error === '1') {
    history.replaceState(null, '', window.location.pathname);
    showBootstrapModal('errorModal');
  }
})();