import client from '../client.js';

export const authService = {
  register: (data)         => client.post('/auth/register', data),
  login:    (data)         => client.post('/auth/login', data),
  logout:   ()             => client.post('/auth/logout'),
  me:       ()             => client.get('/auth/me'),
  refresh:  ()             => client.post('/auth/refresh'),
  updateProfile: (data)    => client.put('/auth/profile', data),
};
