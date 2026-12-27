USE bookora;

CREATE INDEX idx_books_approval ON books (approval_status, status);
CREATE INDEX idx_books_seller ON books (seller_id);
CREATE INDEX idx_orders_buyer ON orders (buyer_id);
CREATE INDEX idx_seller_orders_seller ON seller_orders (seller_id);
CREATE INDEX idx_notifications_user ON notifications (user_id);
