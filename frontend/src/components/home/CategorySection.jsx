import { useEffect, useState } from "react";
import { ArrowUpRight, FolderSearch, RefreshCw } from "lucide-react";
import { Link } from "react-router-dom";

const BACKEND_URL = import.meta.env.VITE_API_URL || "";

const categoryStyles = {
  Laptop: {
    icon: "💻",
    color: "bg-emerald-100",
  },
  Laptops: {
    icon: "💻",
    color: "bg-emerald-100",
  },
  Phone: {
    icon: "📱",
    color: "bg-blue-100",
  },
  Smartphones: {
    icon: "📱",
    color: "bg-blue-100",
  },
  Headphone: {
    icon: "🎧",
    color: "bg-amber-100",
  },
  Headphones: {
    icon: "🎧",
    color: "bg-amber-100",
  },
  Accessories: {
    icon: "🔌",
    color: "bg-amber-100",
  },
  "Smart Watch": {
    icon: "⌚",
    color: "bg-violet-100",
  },
  "Smart Watches": {
    icon: "⌚",
    color: "bg-violet-100",
  },
  Smartwatch: {
    icon: "⌚",
    color: "bg-violet-100",
  },
  Smartwatches: {
    icon: "⌚",
    color: "bg-violet-100",
  },
  Gaming: {
    icon: "🎮",
    color: "bg-rose-100",
  },
};

const fallbackStyle = {
  icon: "◈",
  color: "bg-slate-100",
};

function getCategoryStyle(name) {
  return categoryStyles[name] || fallbackStyle;
}

export default function CategorySection() {
  const [categories, setCategories] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    async function fetchCategories() {
      try {
        setLoading(true);
        setError("");

        const response = await fetch(`${BACKEND_URL}/api/categories`);

        if (!response.ok) {
          throw new Error("Failed to load categories");
        }

        const data = await response.json();
        setCategories(Array.isArray(data) ? data : []);
      } catch (requestError) {
        console.error("Categories API error:", requestError);
        setError("Unable to load categories right now.");
      } finally {
        setLoading(false);
      }
    }

    fetchCategories();
  }, []);

  return (
    <section className="mx-auto w-full max-w-7xl px-4 py-16 sm:px-6">
      <div className="mb-7 flex items-end justify-between gap-4">
        <div>
          <span className="text-xs font-bold tracking-[0.2em] text-[#0F4F46]">
            EXPLORE
          </span>
          <h2 className="mt-3 text-3xl font-black text-slate-900 md:text-4xl">
            Shop by category
          </h2>
          <p className="mt-2 text-sm text-slate-500">
            Browse our real product collections.
          </p>
        </div>

        <Link
          to="/categories"
          className="hidden items-center gap-1 text-sm font-bold text-[#0F4F46] transition hover:text-[#0B3C35] sm:inline-flex"
        >
          View all
          <ArrowUpRight size={16} />
        </Link>
      </div>

      {loading && (
        <div className="flex items-center justify-center rounded-2xl border border-slate-200 bg-white p-10 text-sm text-slate-500 shadow-sm">
          <RefreshCw className="mr-2 animate-spin" size={18} />
          Loading categories...
        </div>
      )}

      {!loading && error && (
        <div className="rounded-2xl border border-red-200 bg-red-50 p-6 text-center text-sm text-red-700">
          {error}
        </div>
      )}

      {!loading && !error && categories.length === 0 && (
        <div className="rounded-2xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500">
          <FolderSearch className="mx-auto mb-3 text-[#0F4F46]" size={30} />
          No categories available right now.
        </div>
      )}

      {!loading && !error && categories.length > 0 && (
        <div className="grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-4">
          {categories.slice(0, 4).map((category) => {
            const style = getCategoryStyle(category.category);
            const productCount = Number(category.products_count || 0);

            return (
              <Link
                key={category.category}
                to={`/products?category=${encodeURIComponent(category.category)}`}
                className={`${style.color} group relative flex h-32 flex-col justify-between overflow-hidden rounded-2xl border border-white/70 p-3 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg sm:h-40 sm:p-4 md:h-44 md:p-5`}
              >
                <div className="absolute -right-8 -top-8 h-24 w-24 rounded-full bg-white/30 transition duration-500 group-hover:scale-125" />

                <div className="relative flex items-start justify-between">
                  <span className="text-3xl transition duration-300 group-hover:scale-110 sm:text-4xl">
                    {style.icon}
                  </span>
                  <span className="flex h-7 w-7 items-center justify-center rounded-full bg-white/70 text-[#0F4F46] opacity-0 shadow-sm transition group-hover:opacity-100 sm:h-8 sm:w-8">
                    <ArrowUpRight size={14} className="sm:size-4" />
                  </span>
                </div>

                <div className="relative">
                  <span className="block text-sm font-bold text-slate-800 sm:text-base">
                    {category.category}
                  </span>
                  <span className="mt-1 block text-[10px] font-medium text-slate-500 sm:text-xs">
                    {productCount} {productCount === 1 ? "product" : "products"}
                  </span>
                </div>
              </Link>
            );
          })}
        </div>
      )}

      <Link
        to="/categories"
        className="mt-5 inline-flex items-center gap-1 text-sm font-bold text-[#0F4F46] sm:hidden"
      >
        View all categories
        <ArrowUpRight size={16} />
      </Link>
    </section>
  );
}
