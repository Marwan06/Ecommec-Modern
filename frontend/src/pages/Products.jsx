import { useEffect, useMemo, useState } from "react";
import { useSearchParams } from "react-router-dom";
import axios from "axios";
import ShopLayout from "../components/layout/ShopLayout";
import ProductFilters from "../components/products/ProductFilters";
import ProductCard from "../components/products/ProductCard";

const BACKEND_URL = import.meta.env.VITE_API_URL || "";
const API_URL = `${BACKEND_URL}/api`;

// Product IDs and their discounts from the Offers page.
const offerRules = {
  5: 2, // redmi note 15
  1: 5, // HP ZBook Power
  2: 15, // Samsung s25 ultra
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

  const firstImage = images.find(
    (image) => typeof image === "string" && image.trim() !== "",
  );
  const discount = Number(offerRules[product.id] || 0);
  const originalPrice = Number(product.price || 0);
  const finalPrice = discount
    ? Math.round(originalPrice - (originalPrice * discount) / 100)
    : Math.round(originalPrice);

  return {
    id: product.id,
    name: product.name || "Unnamed product",
    category: product.category || "Other",
    price: String(finalPrice),
    originalPrice: String(originalPrice),
    discount,
    isOffer: discount > 0,
    description: product.description || "",
    stock: Number(product.stock || 0),
    image: buildImageUrl(firstImage),
  };
}

export default function Products() {
  const [searchParams, setSearchParams] = useSearchParams();
  const initialCategory = searchParams.get("category") || "All";
  const initialSearch = searchParams.get("search") || "";

  const [products, setProducts] = useState([]);
  const [selectedCategory, setSelectedCategory] = useState(initialCategory);
  const [searchValue, setSearchValue] = useState(initialSearch);
  const [maxPrice, setMaxPrice] = useState(null);
  const [sortBy, setSortBy] = useState("featured");
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    setSelectedCategory(searchParams.get("category") || "All");
    setSearchValue(searchParams.get("search") || "");
  }, [searchParams]);

  useEffect(() => {
    async function fetchProducts() {
      try {
        setLoading(true);
        setError("");

        const response = await axios.get(`${API_URL}/products`);
        const productsData = Array.isArray(response.data) ? response.data : [];

        const normalizedProducts = productsData.map(normalizeProduct);
        setProducts(normalizedProducts);

        // Calculate maximum price from products
        if (normalizedProducts.length > 0) {
          const maxProductPrice = Math.max(
            ...normalizedProducts.map((p) => Number(p.price) || 0),
          );
          // Set max price to highest product price rounded up to nearest 1000
          const roundedMaxPrice = Math.ceil(maxProductPrice / 1000) * 1000;
          setMaxPrice(roundedMaxPrice);
        } else {
          setMaxPrice(100000);
        }
      } catch (requestError) {
        console.error("Products API error:", requestError);
        setError("Unable to load products right now.");
        setMaxPrice(100000);
      } finally {
        setLoading(false);
      }
    }

    fetchProducts();
  }, []);

  const categories = useMemo(() => {
    return [
      "All",
      ...new Set(products.map((product) => product.category).filter(Boolean)),
    ];
  }, [products]);

  useEffect(() => {
    if (
      !loading &&
      products.length > 0 &&
      selectedCategory !== "All" &&
      !categories.includes(selectedCategory)
    ) {
      setSelectedCategory("All");
    }
  }, [loading, products.length, categories, selectedCategory]);

  const visibleProducts = useMemo(() => {
    const search = searchValue.trim().toLowerCase();

    const filteredProducts = products.filter((product) => {
      const matchesCategory =
        selectedCategory === "All" || product.category === selectedCategory;

      const matchesSearch =
        search === "" ||
        product.name.toLowerCase().includes(search) ||
        product.category.toLowerCase().includes(search);

      const matchesPrice = Number(product.price) <= maxPrice;

      return matchesCategory && matchesSearch && matchesPrice;
    });

    if (sortBy === "price-low") {
      filteredProducts.sort(
        (firstProduct, secondProduct) =>
          Number(firstProduct.price) - Number(secondProduct.price),
      );
    }

    if (sortBy === "price-high") {
      filteredProducts.sort(
        (firstProduct, secondProduct) =>
          Number(secondProduct.price) - Number(firstProduct.price),
      );
    }

    return filteredProducts;
  }, [products, selectedCategory, searchValue, maxPrice, sortBy]);

  return (
    <ShopLayout>
      <section className="mx-auto w-full max-w-7xl px-6 py-14">
        <div className="mb-8">
          <span className="text-xs font-bold tracking-widest text-[#0F4F46]">
            SHOP COLLECTION
          </span>

          <h1 className="mt-2 text-4xl font-black text-slate-800">
            {selectedCategory === "All" ? "All products" : selectedCategory}
          </h1>

          <p className="mt-3 text-slate-600">
            Find the technology you need for work, play, and everything in
            between.
          </p>
        </div>

        <div className="grid min-w-0 grid-cols-1 gap-8 md:grid-cols-[230px_minmax(0,1fr)]">
          <ProductFilters
            selectedCategory={selectedCategory}
            onCategoryChange={setSelectedCategory}
            categories={categories}
            searchValue={searchValue}
            onSearchChange={setSearchValue}
            maxPrice={maxPrice || 100000}
            onMaxPriceChange={setMaxPrice}
            maxPriceLimit={maxPrice || 100000}
          />

          <div className="min-w-0">
            <div className="mb-5 flex items-center justify-between gap-4">
              <span className="text-sm text-slate-500">
                {loading
                  ? "Loading products..."
                  : `${visibleProducts.length} products`}
              </span>

              <select
                value={sortBy}
                onChange={(event) => setSortBy(event.target.value)}
                className="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm"
              >
                <option value="featured">Featured</option>
                <option value="price-low">Price: Low to high</option>
                <option value="price-high">Price: High to low</option>
              </select>
            </div>

            {loading && (
              <div className="rounded-2xl border border-slate-200 bg-white p-10 text-center text-slate-500">
                Loading products...
              </div>
            )}

            {!loading && error && (
              <div className="rounded-2xl border border-red-200 bg-red-50 p-6 text-center text-red-600">
                {error}
              </div>
            )}

            {!loading && !error && visibleProducts.length === 0 && (
              <div className="rounded-2xl border border-slate-200 bg-white p-10 text-center text-slate-500">
                No products found.
              </div>
            )}

            {!loading && !error && visibleProducts.length > 0 && (
              <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                {visibleProducts.map((product) => (
                  <ProductCard key={product.id} product={product} />
                ))}
              </div>
            )}
          </div>
        </div>
      </section>
    </ShopLayout>
  );
}
