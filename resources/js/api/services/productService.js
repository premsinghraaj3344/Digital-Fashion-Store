import client from '../client.js';

export const productService = {
  getAll:     (params = {})    => client.get('/products', { params }),
  getById:    (id)             => client.get(`/products/${id}`),
  getTrending: ()              => client.get('/products/trending'),
  getByShop:  (shopId, params) => client.get(`/products/shop/${shopId}`, { params }),
  create:     (data)           => client.post('/products', data),
  update:     (id, data)       => client.put(`/products/${id}`, data),
  delete:     (id)             => client.delete(`/products/${id}`),
  like:       (id)             => client.post(`/products/${id}/like`),
};
