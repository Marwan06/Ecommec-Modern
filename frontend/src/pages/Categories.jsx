import { useEffect, useMemo, useState } from "react";
import { ArrowRight, RefreshCw, Sparkles } from "lucide-react";
import axios from "axios";
import { Link } from "react-router-dom";
import ShopLayout from "../components/layout/ShopLayout";
import CategoryCard from "../components/categories/CategoryCard";

const categoryDesign = {
  Laptop: {
    name: "Laptops",
    icon: "💻",
    color: "bg-gradient-to-br from-emerald-100 to-emerald-50",
  },
  Phone: {
    name: "Smartphones",
    icon: "📱",
    color: "bg-gradient-to-br from-blue-100 to-blue-50",
  },
  "Smart Watch": {
    name: "Smart Watches",
    icon: "⌚",
    color: "bg-gradient-to-br from-violet-100 to-violet-50",
  },
  Headphone: {
    name: "Headphones",
    icon: "🎧",
    color: "bg-gradient-to-br from-amber-100 to-amber-50",
  },
  Headphones: {
    name: "Headphones",
    icon: "🎧",
    color: "bg-gradient-to-br from-amber-100 to-amber-50",
  },
  Accessories: {
    name: "Accessories",
    icon: "🔌",
    color: "bg-gradient-to-br from-amber-100 to-amber-50",
  },
  Gaming: {
    name: "Gaming",
    icon: "🎮",
    color: "bg-gradient-to-br from-rose-100 to-rose-50",
  },
};

function makeCategory(category) {
  const design = categoryDesign[category.category] || {
    name: category.category,
    icon: "✨",
    color: "bg-gradient-to-br from-slate-100 to-slate-50",
  };

  return {
    ...design,
    query: category.category,
    productsCount: Number(category.products_count || 0),
  };
}

export default function Categories() {
  const [categories, setCategories] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  async function fetchCategories() {
    try {
      setLoading(true);
      setError("");

      const BACKEND_URL =
        import.meta.env.VITE_API_URL || "";
      const response = await axios.get(`${BACKEND_URL}/api/categories`);

      setCategories(response.data.map(makeCategory));
    } catch (requestError) {
      console.error("Categories API error:", requestError);
      setError("Unable to load categories right now.");
    } finally {
      setLoading(false);
    }
  }

  useEffect(() => {
    fetchCategories();
  }, []);

  const totalProducts = useMemo(
    () =>
      categories.reduce((total, category) => total + category.productsCount, 0),
    [categories],
  );

  return (
    <ShopLayout>
      <section className="mx-auto max-w-7xl px-6 py-14 md:py-16">
        <div className="mb-10 flex flex-col justify-between gap-6 md:flex-row md:items-end">
          <div>
            <div className="mb-4 inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.2em] text-[#0F4F46]">
              <Sparkles size={13} />
              Explore ElectroFlow
            </div>

            <h1 className="max-w-2xl text-4xl font-black leading-tight tracking-tight text-slate-800 md:text-5xl">
              Find what fits your world.
            </h1>

            <p className="mt-4 max-w-xl text-base leading-7 text-slate-500">
              Explore carefully selected technology collections designed for
              work, entertainment, and everything in between.
            </p>
          </div>

          <div className="rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
            <p className="text-2xl font-black text-[#0F4F46]">
              {categories.length.toString().padStart(2, "0")}
            </p>
            <p className="mt-1 text-xs font-bold uppercase tracking-wider text-slate-400">
              Collections
            </p>
          </div>
        </div>

        {loading && (
          <div className="flex items-center justify-center rounded-3xl border border-slate-200 bg-white py-20 text-slate-500">
            <RefreshCw className="mr-3 animate-spin" size={20} />
            Loading categories...
          </div>
        )}

        {!loading && error && (
          <div className="rounded-3xl border border-red-200 bg-red-50 p-8 text-center text-red-700">
            <p>{error}</p>
            <button
              type="button"
              onClick={fetchCategories}
              className="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#0F4F46] px-5 py-3 text-sm font-bold text-white"
            >
              <RefreshCw size={16} />
              Try again
            </button>
          </div>
        )}

        {!loading && !error && categories.length === 0 && (
          <div className="rounded-3xl border border-slate-200 bg-white p-12 text-center text-slate-500">
            No categories found.
          </div>
        )}

        {!loading && !error && categories.length > 0 && (
          <>
            <div className="grid grid-cols-1 gap-5 sm:grid-cols-2">
              {categories.map((category) => (
                <CategoryCard key={category.query} category={category} />
              ))}
            </div>

            <div className="relative mt-10 overflow-hidden rounded-3xl bg-[#0F4F46] p-7 text-white shadow-lg md:p-9">
              <div className="absolute -right-16 -top-20 h-56 w-56 rounded-full bg-emerald-300/15 blur-2xl" />
              <div className="absolute -bottom-24 left-1/3 h-52 w-52 rounded-full bg-teal-200/10 blur-3xl" />

              <div className="relative flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                <div>
                  <p className="text-[10px] font-bold uppercase tracking-[0.22em] text-emerald-200">
                    {totalProducts} products across our collections
                  </p>
                  <h2 className="mt-3 text-2xl font-black md:text-3xl">
                    Not sure where to start?
                  </h2>
                  <p className="mt-2 max-w-lg text-sm leading-6 text-emerald-50/75">
                    Browse the complete collection and discover technology
                    chosen for your everyday needs.
                  </p>
                </div>

                <Link
                  to="/products"
                  className="inline-flex shrink-0 items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-[#0F4F46] transition hover:bg-emerald-50"
                >
                  View all products
                  <ArrowRight size={17} />
                </Link>
              </div>
            </div>
          </>
        )}
      </section>
    </ShopLayout>
  );
}
