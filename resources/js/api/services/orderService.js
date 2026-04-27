import client from '../client.js';

export const orderService = {
  getAll:        (params = {})   => client.get('/orders', { params }),
  getById:       (id)            => client.get(`/orders/${id}`),
  create:        (data)          => client.post('/orders', data),
  cancel:        (id)            => client.post(`/orders/${id}/cancel`),
  getShopOrders: (params = {})   => client.get('/orders/shop/all', { params }),
  updateStatus:  (id, status)    => client.put(`/orders/${id}/status`, { status }),
};
