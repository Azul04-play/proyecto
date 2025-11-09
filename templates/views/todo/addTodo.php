<?php require_once INCLUDES . 'inc_header.php'; ?>

<!-- Mostrar notificaciones toast -->
<?= Toast::flash() ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <?= $data['page_title'] ?? 'Nueva Tarea' ?>
                </h4>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= URL ?>todo/store">
                    <!-- Campo oculto para el ESTADO INICIAL (Pendiente = ID 1) -->
                    <!-- Asumimos que 1 es el ID para "pendiente" en la tabla 'estados' -->
                    <input type="hidden" name="id_estado" value="1"> 
                    
                    <div class="mb-3">
                        <label for="task" class="form-label">Tarea *</label>
                        <input type="text" class="form-control" id="task" name="task" 
                               placeholder="¿Qué necesitas hacer?" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción</label>
                        <textarea class="form-control" id="description" name="description" 
                                 rows="3" placeholder="Detalles adicionales (opcional)"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="id_prioridad" class="form-label">Prioridad</label>
                        <!-- [CORRECCIÓN] Cambiado el name a id_prioridad -->
                        <select class="form-select" id="id_prioridad" name="id_prioridad">
                            <!-- [CORRECCIÓN] Valores cambiados a IDs numéricos -->
                            <option value="1">🟢 Baja</option>
                            <option value="2" selected>🟡 Media</option>
                            <option value="3">🔴 Alta</option>
                        </select>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= URL ?>todo" class="btn btn-outline-secondary me-md-2">
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            Guardar Tarea
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once INCLUDES . 'inc_footer.php'; ?>