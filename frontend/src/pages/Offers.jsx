import { useEffect, useState } from "react";
import axios from "axios";
import ShopLayout from "../components/layout/ShopLayout";
import OfferCard from "../components/offers/OfferCard";

const BACKEND_URL = import.meta.env.VITE_API_URL || "";

const offerRules = {
  5: { discount: 2 },
  1: { discount: 5 },
  2: { discount: 15 },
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

function getFirstImage(product) {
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

  return images.find(
    (image) => typeof image === "string" && image.trim() !== "",
  );
}

function normalizeOffer(product) {
  const discount = offerRules[product.id].discount;
  const oldPrice = Number(product.price || 0);
  const offerPrice = oldPrice - (oldPrice * discount) / 100;

  return {
    id: product.id,
    name: product.name,
    category: product.category || "Other",
    discount,
    offerPrice: offerPrice.toFixed(2),
    oldPrice: oldPrice.toFixed(2),
    image: buildImageUrl(getFirstImage(product)),
  };
}

export default function Offers() {
  const [offers, setOffers] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    async function fetchOffers() {
      try {
        setLoading(true);
        setError("");

        const response = await axios.get(`${BACKEND_URL}/api/products`);
        const products = Array.isArray(response.data) ? response.data : [];

        const selectedOffers = products
          .filter((product) =>
            Object.prototype.hasOwnProperty.call(offerRules, product.id),
          )
          .map(normalizeOffer);

        setOffers(selectedOffers);
      } catch (requestError) {
        console.error("Offers API error:", requestError);
        setError("Unable to load offers right now.");
      } finally {
        setLoading(false);
      }
    }

    fetchOffers();
  }, []);

  return (
    <ShopLayout>
      <section className="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 md:py-14">
        <div className="mb-10">
          <span className="text-xs font-bold tracking-widest text-[#0F4F46]">
            LIMITED TIME DEALS
          </span>

          <h1 className="mt-2 text-4xl font-black text-slate-800 md:text-5xl">
            Special offers
          </h1>

          <p className="mt-3 max-w-xl text-slate-600">
            Get more value from your favorite technology with our latest offers.
          </p>
        </div>

        {loading && (
          <div className="rounded-3xl border border-slate-200 bg-white p-12 text-center text-slate-500 shadow-sm">
            Loading offers...
          </div>
        )}

        {!loading && error && (
          <div className="rounded-3xl border border-red-200 bg-red-50 p-8 text-center text-red-600">
            {error}
          </div>
        )}

        {!loading && !error && offers.length === 0 && (
          <div className="rounded-3xl border border-slate-200 bg-white p-12 text-center text-slate-500 shadow-sm">
            No offers available right now.
          </div>
        )}

        {!loading && !error && offers.length > 0 && (
          <div className="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            {offers.map((offer) => (
              <OfferCard key={offer.id} offer={offer} />
            ))}
          </div>
        )}
      </section>
    </ShopLayout>
  );
}
