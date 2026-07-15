UPDATE `usuarios`
SET `email` = 'admin@admin.com',
    `senha` = '$2y$10$lAW0AXb0JLZxR0yDdfcBcu3BN9c2AXKKjKTdug7Or0pr6cSGtgyGO',
    `situacao` = 1,
    `permissoes_id` = 1
WHERE `idUsuarios` = 1;
