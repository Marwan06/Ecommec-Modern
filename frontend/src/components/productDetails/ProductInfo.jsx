import { useState } from "react";
import { useNavigate } from "react-router-dom";
import {
  Check,
  Minus,
  PackageCheck,
  Plus,
  ShieldCheck,
  ShoppingCart,
  Truck,
} from "lucide-react";
import {
  getCartForCustomer,
  getSavedCustomer,
  saveCartForCustomer,
} from "../../utils/cartStorage";

export default function ProductInfo({ product }) {
  const maxQuantity = Math.max(1, Number(product.stock || 0));
  const [quantity, setQuantity] = useState(1);
  const [addedToCart, setAddedToCart] = useState(false);
  const navigate = useNavigate();

  function increaseQuantity() {
    setQuantity((currentQuantity) =>
      Math.min(maxQuantity, currentQuantity + 1),
    );
  }

  function decreaseQuantity() {
    setQuantity((currentQuantity) => Math.max(1, currentQuantity - 1));
  }

  function handleAddToCart() {
    const customer = getSavedCustomer();
    if (!customer?.id) {
      navigate("/login");
      return;
    }

    const cartItems = getCartForCustomer(customer);
    const existingItem = cartItems.find((item) => item.id === product.id);

    let updatedCart;

    if (existingItem) {
      updatedCart = cartItems.map((item) =>
        item.id === product.id
          ? {
              ...item,
              name: product.name,
              category: product.category,
              price: product.price,
              originalPrice: product.originalPrice,
              discount: product.discount,
              isOffer: product.isOffer,
              image: product.image,
              quantity: Math.min(
                maxQuantity,
                Number(item.quantity || 0) + quantity,
              ),
            }
          : item,
      );
    } else {
      updatedCart = [
        ...cartItems,
        {
          id: product.id,
          name: product.name,
          category: product.category,
          price: product.price,
          originalPrice: product.originalPrice,
          discount: product.discount,
          isOffer: product.isOffer,
          quantity,
          image: product.image,
        },
      ];
    }

    saveCartForCustomer(updatedCart, customer);
    setAddedToCart(true);
    window.setTimeout(() => setAddedToCart(false), 2500);
  }

  const outOfStock = Number(product.stock || 0) <= 0;

  return (
    <div className="flex flex-col justify-center">
      <div className="flex items-center justify-between gap-4">
        <span className="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold uppercase tracking-widest text-[#0F4F46]">
          {product.category}
        </span>

        {product.company && (
          <span className="text-sm font-medium text-slate-400">
            by {product.company}
          </span>
        )}
      </div>

      <h1 className="mt-5 text-3xl font-black leading-tight tracking-tight text-slate-800 md:text-5xl">
        {product.name}
      </h1>

      <div className="mt-5 flex items-center gap-3">
        <span className="text-amber-500">★★★★★</span>
        <span className="text-sm text-slate-500">4.8 (24 reviews)</span>
      </div>

      <div className="mt-6 flex flex-wrap items-center gap-3">
        <strong className="text-4xl font-black text-[#0F4F46]">
          ${Number(product.price).toFixed(2)}
        </strong>

        {product.isOffer && product.originalPrice && (
          <>
            <span className="text-lg font-bold text-slate-400 line-through">
              ${Number(product.originalPrice).toFixed(2)}
            </span>
            <span className="rounded-full bg-red-50 px-3 py-1 text-xs font-black text-red-600">
              -{product.discount}%
            </span>
          </>
        )}

        <span className="text-sm text-slate-400">Free shipping</span>
      </div>

      <p className="mt-6 leading-7 text-slate-600">{product.description}</p>

      <div className="mt-6 flex items-center gap-2 text-sm font-bold">
        <span className={outOfStock ? "text-red-600" : "text-emerald-600"}>
          {outOfStock ? "Out of stock" : `${product.stock} items available`}
        </span>
      </div>

      <div className="mt-8 flex flex-col gap-4 sm:flex-row">
        <div className="flex w-fit items-center overflow-hidden rounded-xl border border-slate-200">
          <button
            type="button"
            onClick={decreaseQuantity}
            disabled={outOfStock}
            className="flex h-12 w-12 items-center justify-center text-slate-600 transition hover:bg-slate-100 disabled:opacity-40"
            aria-label="Decrease quantity"
          >
            <Minus size={17} />
          </button>
          <span className="flex h-12 w-12 items-center justify-center border-x border-slate-200 font-black text-slate-800">
            {quantity}
          </span>
          <button
            type="button"
            onClick={increaseQuantity}
            disabled={outOfStock || quantity >= maxQuantity}
            className="flex h-12 w-12 items-center justify-center text-slate-600 transition hover:bg-slate-100 disabled:opacity-40"
            aria-label="Increase quantity"
          >
            <Plus size={17} />
          </button>
        </div>

        <button
          type="button"
          onClick={handleAddToCart}
          disabled={outOfStock}
          className="flex flex-1 items-center justify-center gap-2 rounded-xl bg-[#0F4F46] py-3.5 font-bold text-white shadow-lg shadow-emerald-900/10 transition hover:bg-[#0B3C35] disabled:cursor-not-allowed disabled:bg-slate-300 disabled:shadow-none"
        >
          <ShoppingCart size={19} />
          {outOfStock ? "Out of stock" : "Add to cart"}
        </button>
      </div>

      {addedToCart && (
        <p className="mt-4 flex items-center gap-2 text-sm font-bold text-emerald-600">
          <Check size={17} />
          Product added to your cart successfully.
        </p>
      )}

      <div className="mt-8 grid grid-cols-1 gap-3 border-t border-slate-100 pt-6 sm:grid-cols-3">
        <div className="flex items-center gap-2 text-xs font-bold text-slate-500">
          <Truck size={18} className="text-[#0F4F46]" />
          Fast delivery
        </div>
        <div className="flex items-center gap-2 text-xs font-bold text-slate-500">
          <ShieldCheck size={18} className="text-[#0F4F46]" />
          Secure checkout
        </div>
        <div className="flex items-center gap-2 text-xs font-bold text-slate-500">
          <PackageCheck size={18} className="text-[#0F4F46]" />
          Quality checked
        </div>
      </div>
    </div>
  );
}
