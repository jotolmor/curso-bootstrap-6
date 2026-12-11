<?php /** Pie del panel. Cierra lo que abrió cabecera.php. */ ?>
    </main>
  </div>

  <!-- Diálogo de confirmación que usan los botones con data-confirmar -->
  <dialog class="dialog dialog-sm" id="dialogoConfirmar" aria-labelledby="dialogoConfirmarTitulo">
    <div class="dialog-header">
      <h2 class="dialog-title fs-lg" id="dialogoConfirmarTitulo">¿Seguro que quieres borrarlo?</h2>
      <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Cerrar"></button>
    </div>
    <div class="dialog-body">
      <p class="mb-0" data-confirmar-texto></p>
    </div>
    <div class="dialog-footer">
      <button type="button" class="btn-subtle theme-secondary" data-bs-dismiss="dialog">Cancelar</button>
      <button type="button" class="btn-solid theme-danger" data-confirmar-si>Sí, borrar</button>
    </div>
  </dialog>

  <script type="module" src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script type="module" src="../assets/js/blog.js"></script>
</body>
</html>
