ALTER TABLE productos
  ADD CONSTRAINT fk_productos_users FOREIGN KEY (users_id) REFERENCES users(id) ON DELETE CASCADE,
  ADD CONSTRAINT fk_productos_categorias FOREIGN KEY (categorias_id) REFERENCES categorias(id) ON DELETE CASCADE;
