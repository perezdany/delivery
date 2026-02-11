CREATE VIEW client_users
(id, nom, email, telephone, id_user, created_at, updated_at, user_nom_prenoms)
AS SELECT  customers.id, customers.nom, customers.email, customers.telephone, 
customers.id_user, customers.created_at, customers.updated_at, users.user_nom_prenoms

FROM customers customers, users users
WHERE customers.id_user = users.id