import client from '../client.js';

export const feedService = {
  getFeed:     (page = 1, perPage = 20) => client.get('/feed', { params: { page, per_page: perPage } }),
  getGuest:    (page = 1)               => client.get('/feed/guest', { params: { page } }),
  getTrending: (limit = 20)             => client.get('/feed/trending', { params: { limit } }),
  getViral:    (limit = 10)             => client.get('/feed/viral', { params: { limit } }),
};
