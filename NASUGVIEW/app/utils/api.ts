// utils/api.ts

// Replace with your actual backend IP or domain
const BASE_URL = 'http://192.168.1.10/NasugView';

export async function getProducts() {
  const response = await fetch(`${BASE_URL}/get_products.php`);
  return response.json();
}

export async function getBusiness() {
  const response = await fetch(`${BASE_URL}/get_business.php`);
  return response.json();
}

export async function getReviews() {
  const response = await fetch(`${BASE_URL}/get_reviews.php`);
  return response.json();
}

export async function getUserInfo(userId: string) {
  const response = await fetch(`${BASE_URL}/get_user_info.php?user_id=${userId}`);
  return response.json();
}

export async function login(username: string, password: string) {
  const response = await fetch(`${BASE_URL}/login.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `username=${encodeURIComponent(username)}&password=${encodeURIComponent(password)}`
  });
  return response.json();
}

export async function addProduct(data: any) {
  const response = await fetch(`${BASE_URL}/add_product.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
  });
  return response.json();
}

export async function getCategories() {
  const response = await fetch(`${BASE_URL}/categories.php`);
  return response.json();
}

export async function getBusinessLines() {
  const response = await fetch(`${BASE_URL}/get_business_lines.php`);
  return response.json();
}

export async function getCategoryNegtags() {
  const response = await fetch(`${BASE_URL}/get_category_negtags.php`);
  return response.json();
}

export async function getCategoryTags() {
  const response = await fetch(`${BASE_URL}/get_category_tags.php`);
  return response.json();
}

export async function getProducts2() {
  const response = await fetch(`${BASE_URL}/get_products2.php`);
  return response.json();
}

export async function getShoplogs() {
  const response = await fetch(`${BASE_URL}/get_shoplogs.php`);
  return response.json();
}

export async function loadAllReviews() {
  const response = await fetch(`${BASE_URL}/load_allreviews.php`);
  return response.json();
}

export async function loadBusinesses() {
  const response = await fetch(`${BASE_URL}/load_businesses.php`);
  return response.json();
}

export async function loadComments() {
  const response = await fetch(`${BASE_URL}/load_comments.php`);
  return response.json();
}

export async function loadFeaturedBusinesses() {
  const response = await fetch(`${BASE_URL}/load_featured_businesses.php`);
  return response.json();
}

export async function loadLeastBusinesses() {
  const response = await fetch(`${BASE_URL}/load_least_businesses.php`);
  return response.json();
}

export async function loadNearbyBusinesses() {
  const response = await fetch(`${BASE_URL}/load_nearby_businesses.php`);
  return response.json();
}

export async function loadProducts() {
  const response = await fetch(`${BASE_URL}/load_products.php`);
  return response.json();
}

export async function loadUserReviews() {
  const response = await fetch(`${BASE_URL}/load_user_reviews.php`);
  return response.json();
}

export async function productDetails(id: string) {
  const response = await fetch(`${BASE_URL}/productDetails.php?id=${id}`);
  return response.json();
}

export async function saveShoplog(data: any) {
  const response = await fetch(`${BASE_URL}/save_shoplog.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
  });
  return response.json();
}

export async function signup(data: any) {
  const response = await fetch(`${BASE_URL}/signup.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
  });
  return response.json();
}

export async function submitProductReview(data: any) {
  const response = await fetch(`${BASE_URL}/submit_product_review.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
  });
  return response.json();
}

// Add more functions for other PHP endpoints as needed
