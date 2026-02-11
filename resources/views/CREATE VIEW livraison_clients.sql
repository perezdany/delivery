CREATE VIEW livraison_clients
(id, id_user, id_customer, date_deliv, address_deliv, tel_destinataire, amount, state, created_at, updated_at, nom, email,
telephone, user_nom_prenoms)
AS SELECT  deliveries.id, deliveries.id_user, deliveries.id_customer, deliveries.date_deliv, deliveries.address_deliv, 
deliveries.tel_destinataire, deliveries.amount, deliveries.state, deliveries.created_at, deliveries.updated_at, 
customers.nom, customers.email, customers.telephone, users.user_nom_prenoms

FROM deliveries deliveries,  customers customers, users users
WHERE deliveries.id_customer = customers.id AND deliveries.id_user = users.id