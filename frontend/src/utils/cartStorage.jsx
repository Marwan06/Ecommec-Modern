const GUEST_CART_KEY = "shop_cart_guest";
const CUSTOMER_KEY = "shop_customer";

function readCart(key) {
  try {
    const savedCart = localStorage.getItem(key);
    const parsedCart = savedCart ? JSON.parse(savedCart) : [];
    return Array.isArray(parsedCart) ? parsedCart : [];
  } catch (error) {
    console.error("Cart storage error:", error);
    return [];
  }
}

function writeCart(key, items) {
  localStorage.setItem(key, JSON.stringify(Array.isArray(items) ? items : []));
}

export function getSavedCustomer() {
  try {
    const savedCustomer = localStorage.getItem(CUSTOMER_KEY);
    return savedCustomer ? JSON.parse(savedCustomer) : null;
  } catch {
    return null;
  }
}

export function getCustomerCartKey(customer = getSavedCustomer()) {
  return customer?.id ? `shop_cart_customer_${customer.id}` : GUEST_CART_KEY;
}

export function getCartForCustomer(customer = getSavedCustomer()) {
  return readCart(getCustomerCartKey(customer));
}

export function saveCartForCustomer(items, customer = getSavedCustomer()) {
  writeCart(getCustomerCartKey(customer), items);
  window.dispatchEvent(new Event("cart-updated"));
}

export function clearGuestCart() {
  localStorage.removeItem(GUEST_CART_KEY);
}

export function mergeGuestCartIntoCustomer(customer) {
  if (!customer?.id) return;

  const guestCart = readCart(GUEST_CART_KEY);
  if (guestCart.length === 0) return;

  const customerKey = getCustomerCartKey(customer);
  const customerCart = readCart(customerKey);
  const mergedCart = [...customerCart];

  guestCart.forEach((guestItem) => {
    const existingItem = mergedCart.find((item) => item.id === guestItem.id);

    if (existingItem) {
      existingItem.quantity =
        Number(existingItem.quantity || 0) + Number(guestItem.quantity || 0);
      existingItem.price = guestItem.price ?? existingItem.price;
      existingItem.image = guestItem.image || existingItem.image;
    } else {
      mergedCart.push(guestItem);
    }
  });

  writeCart(customerKey, mergedCart);
  clearGuestCart();
  window.dispatchEvent(new Event("cart-updated"));
}

export function notifyCustomerChanged(customer) {
  if (customer) {
    localStorage.setItem(CUSTOMER_KEY, JSON.stringify(customer));
    mergeGuestCartIntoCustomer(customer);
  } else {
    localStorage.removeItem(CUSTOMER_KEY);
  }

  window.dispatchEvent(new Event("customer-updated"));
  window.dispatchEvent(new Event("cart-updated"));
}

export { CUSTOMER_KEY, GUEST_CART_KEY };
