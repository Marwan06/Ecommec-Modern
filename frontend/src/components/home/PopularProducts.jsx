import { useEffect, useState } from "react";
import { ArrowUpRight, Heart, RefreshCw, Tag } from "lucide-react";
import { Link } from "react-router-dom";

const BACKEND_URL = import.meta.env.VITE_API_URL || "";

const offerRules = {
  5: 2,
  1: 5,
  2: 15,
};

function buildImageUrl(imageName) {
  if (!imageName || typeof imageName !== "string") {
    return "/placeholder-product.png";
  }

  if (imageName.startsWith("http://") || imageName.startsWith("https://")) {
    return imageName;
  }

  return `${BACKEND_URL}/uploads/products/${imageName}`;
}

function normalizeProduct(product) {
  let images = product.images;

  if (typeof images === "string") {
    try {
      images = JSON.parse(images);
    } catch {
      images = [images];
    }
  }

  if (!Array.isArray(images)) {
    images = product.img ? [product.img] : [];
  }

  const originalPrice = Number(product.price || 0);
  const discount = Number(offerRules[product.id] || 0);
  const price = discount
    ? originalPrice - (originalPrice * discount) / 100
    : originalPrice;
  const firstImage = images.find(
    (image) => typeof image === "string" && image.trim() !== "",
  );

  return {
    id: product.id,
    name: product.name || "Unnamed product",
    category: product.category || "Other",
    price: price.toFixed(2),
    originalPrice: originalPrice.toFixed(2),
    discount,
    isOffer: discount > 0,
    image: buildImageUrl(firstImage),
  };
}

function PopularProductCard({ product }) {
  const productLink = product.isOffer
    ? `/products/${product.id}?offer=1&discount=${product.discount}`
    : `/products/${product.id}`;

  return (
    <article className="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
      <div className="relative h-52 overflow-hidden bg-slate-50">
        <Link
          to={productLink}
          className="flex h-full items-center justify-center"
        >
          <img
            src={product.image}
            alt={product.name}
            onError={(event) => {
              event.currentTarget.onerror = null;
              event.currentTarget.src = "/placeholder-product.png";
            }}
            className="h-full w-full object-contain p-4 transition duration-300 group-hover:scale-105"
          />
        </Link>

        {product.isOffer && (
          <span className="absolute left-3 top-3 flex items-center gap-1 rounded-full bg-red-500 px-2.5 py-1 text-[10px] font-black text-white shadow-sm">
            <Tag size={12} />-{product.discount}%
          </span>
        )}

        <button
          type="button"
          aria-label={`Add ${product.name} to wishlist`}
          className="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-full bg-white text-slate-500 shadow-sm transition hover:text-red-500"
        >
          <Heart size={16} />
          <span className="sr-only">Add to wishlist</span>
        </button>
      </div>

      <div className="p-4">
        <span className="text-[10px] font-bold uppercase tracking-wider text-[#0F4F46]">
          {product.category}
        </span>

        <Link
          to={productLink}
          className="mt-2 block min-h-10 text-sm font-bold text-slate-800 transition hover:text-[#0F4F46]"
        >
          {product.name}
        </Link>

        <div className="mt-4 flex min-h-8 flex-wrap items-center gap-2">
          <strong className="text-lg font-black text-[#0F4F46]">
            ${product.price}
          </strong>

          {product.isOffer && (
            <span className="text-sm font-medium text-slate-400 line-through">
              ${product.originalPrice}
            </span>
          )}
        </div>

        <Link
          to={productLink}
          className="mt-4 flex items-center justify-center gap-2 rounded-xl bg-[#0F4F46] py-2.5 text-xs font-bold text-white transition hover:bg-[#0B3C35]"
        >
          View product
          <ArrowUpRight size={14} />
        </Link>
      </div>
    </article>
  );
}

export default function PopularProducts() {
  const [products, setProducts] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    async function fetchPopularProducts() {
      try {
        setLoading(true);
        setError("");

        const response = await fetch(`${BACKEND_URL}/api/products`);

        if (!response.ok) {
          throw new Error("Failed to load products");
        }

        const data = await response.json();
        const realProducts = Array.isArray(data) ? data : [];

        setProducts(realProducts.slice(0, 4).map(normalizeProduct));
      } catch (requestError) {
        console.error("Popular products error:", requestError);
        setError("Unable to load popular products right now.");
      } finally {
        setLoading(false);
      }
    }

    fetchPopularProducts();
  }, []);

  return (
    <section className="mx-auto w-full max-w-7xl px-4 pb-16 sm:px-6">
      <div className="mb-6 flex items-end justify-between gap-4">
        <div>
          <span className="text-xs font-bold tracking-widest text-[#0F4F46]">
            CURATED FOR YOU
          </span>
          <h2 className="mt-2 text-2xl font-black text-slate-800 md:text-3xl">
            Most popular
          </h2>
          <p className="mt-2 text-sm text-slate-500">
            Explore products selected from our latest collection.
          </p>
        </div>

        <Link
          to="/products"
          className="hidden items-center gap-1 text-sm font-bold text-[#0F4F46] transition hover:text-[#0B3C35] sm:inline-flex"
        >
          View all
          <ArrowUpRight size={16} />
        </Link>
      </div>

      {loading && (
        <div className="flex items-center justify-center rounded-2xl border border-slate-200 bg-white p-10 text-sm text-slate-500 shadow-sm">
          <RefreshCw className="mr-2 animate-spin" size={18} />
          Loading products...
        </div>
      )}

      {!loading && error && (
        <div className="rounded-2xl border border-red-200 bg-red-50 p-6 text-center text-sm text-red-700">
          {error}
        </div>
      )}

      {!loading && !error && products.length === 0 && (
        <div className="rounded-2xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500">
          No products available right now.
        </div>
      )}

      {!loading && !error && products.length > 0 && (
        <div className="grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-4">
          {products.map((product) => (
            <PopularProductCard key={product.id} product={product} />
          ))}
        </div>
      )}

      <Link
        to="/products"
        className="mt-5 inline-flex items-center gap-1 text-sm font-bold text-[#0F4F46] sm:hidden"
      >
        View all products
        <ArrowUpRight size={16} />
      </Link>
    </section>
  );
}
