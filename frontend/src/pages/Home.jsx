import { Link } from "react-router-dom";
import ShopLayout from "../components/layout/ShopLayout";
import Hero from "../components/home/Hero";
import CategorySection from "../components/home/CategorySection";
import PopularProducts from "../components/home/PopularProducts";

const categories = [
  { name: "Laptops", icon: "💻", color: "bg-emerald-100" },
  { name: "Smartphones", icon: "📱", color: "bg-blue-100" },
  { name: "Accessories", icon: "🎧", color: "bg-amber-100" },
  { name: "Gaming", icon: "🎮", color: "bg-rose-100" },
];

const products = [
  {
    id: 1,
    name: "Premium Wireless Headphones",
    category: "Accessories",
    price: "129.99",
    image: "/uploads/products/product_6a247dbb5d0e1_66889bb0.jpg",
  },
  {
    id: 2,
    name: "UltraBook Pro Laptop",
    category: "Laptops",
    price: "899.00",
    image: "/uploads/products/product_6a247dbb79212_43db10a0.jpg",
  },
  {
    id: 3,
    name: "Smartphone X Pro",
    category: "Smartphones",
    price: "699.00",
    image: "/uploads/products/product_6a247dbb7a507_168c2488.jpg",
  },
  {
    id: 4,
    name: "Gaming Mechanical Keyboard",
    category: "Gaming",
    price: "89.00",
    image: "/uploads/products/product_6a247dbb7b79f_9cf8d07f.jpg",
  },
];

function ProductCard({ product }) {
  return (
    <article className="border border-slate-200 rounded-2xl bg-white overflow-hidden shadow-sm hover:shadow-lg transition">
      <Link
        to={`/products/${product.id}`}
        className="relative h-52 bg-slate-50 flex items-center justify-center"
      >
        <img
          src={product.image}
          alt={product.name}
          className="w-full h-full object-contain"
        />
        <span className="absolute right-3 top-3 w-8 h-8 bg-white rounded-full flex items-center justify-center text-xl">
          ♡
        </span>
      </Link>

      <div className="p-4">
        <span className="text-[11px] uppercase tracking-wider font-bold text-[#0F4F46]">
          {product.category}
        </span>
        <Link
          to={`/products/${product.id}`}
          className="block text-sm font-bold text-slate-800 mt-2 min-h-10"
        >
          {product.name}
        </Link>
        <div className="flex items-center justify-between mt-4">
          <strong className="text-[#0F4F46] text-lg">${product.price}</strong>
          <button className="w-8 h-8 rounded-lg bg-emerald-100 text-[#0F4F46] text-xl">
            +
          </button>
        </div>
      </div>
    </article>
  );
}

export default function Home() {
  return (
    <ShopLayout>
      <Hero />

      <CategorySection />

      <PopularProducts />
    </ShopLayout>
  );
}
