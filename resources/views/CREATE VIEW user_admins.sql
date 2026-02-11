CREATE VIEW user_admins (id, login, email, user_nom_prenoms, active, user_tel, id_admin, created_at, updated_at, nom_prenoms)
 AS SELECT users.id, users.login, users.email, users.user_nom_prenoms, users.active, users.user_tel,
 users.id_admin, users.created_at, users.updated_at, admins.nom_prenoms 
 FROM users users, admins admins WHERE users.id_admin = admins.id;