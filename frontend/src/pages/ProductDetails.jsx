import { useEffect, useMemo, useState } from "react";
import { Link, useParams, useSearchParams } from "react-router-dom";
import axios from "axios";
import { ArrowLeft, RefreshCw, Star } from "lucide-react";
import ShopLayout from "../components/layout/ShopLayout";
import ProductInfo from "../components/productDetails/ProductInfo";
import { getSavedCustomer } from "../utils/cartStorage";

const API_URL = "/api";
const BACKEND_URL = "";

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

  const imageNames = images.filter(
    (image) => typeof image === "string" && image.trim() !== "",
  );

  const imageUrls = imageNames.length
    ? imageNames.map(buildImageUrl)
    : ["/placeholder-product.png"];

  return {
    id: product.id,
    name: product.name || "Unnamed product",
    category: product.category || "Other",
    price: String(Math.round(Number(product.price || 0))),
    stock: Number(product.stock || 0),
    company: product.company || "",
    description:
      product.description ||
      "Designed for everyday performance, comfort, and a smooth connected experience.",
    image: imageUrls[0],
    images: imageUrls,
  };
}

function normalizeReview(review) {
  return {
    id: review.id,
    name: review.name || "Customer",
    rating: Number(review.rating || 0),
    comment: review.comment || "",
    date:
      review.date || review.created_at || new Date().toISOString().slice(0, 10),
  };
}

export default function ProductDetails() {
  const { id } = useParams();
  const [searchParams] = useSearchParams();
  const offerDiscount = Number(searchParams.get("discount") || 0);
  const currentCustomer = getSavedCustomer();
  const isCustomerLoggedIn = Boolean(currentCustomer?.id);

  const [product, setProduct] = useState(null);
  const [selectedImage, setSelectedImage] = useState(0);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");
  const [reviews, setReviews] = useState({});
  const [reviewForm, setReviewForm] = useState({
    name: "",
    rating: 5,
    comment: "",
  });

  useEffect(() => {
    async function fetchProduct() {
      try {
        setLoading(true);
        setError("");
        setSelectedImage(0);

        const response = await axios.get(`${API_URL}/products/${id}`);
        const normalizedProduct = normalizeProduct(response.data);

        if (offerDiscount > 0) {
          const originalPrice = Number(normalizedProduct.price);
          const offerPrice = Math.round(
            originalPrice - (originalPrice * offerDiscount) / 100,
          );

          setProduct({
            ...normalizedProduct,
            originalPrice: String(Math.round(originalPrice)),
            price: String(offerPrice),
            discount: offerDiscount,
            isOffer: true,
          });
        } else {
          setProduct(normalizedProduct);
        }
      } catch (requestError) {
        console.error("Product details API error:", requestError);
        setError("Product not found or unable to load it.");
      } finally {
        setLoading(false);
      }
    }

    fetchProduct();
  }, [id, offerDiscount]);

  useEffect(() => {
    if (!product) return;

    async function fetchReviews() {
      try {
        const response = await axios.get(
          `${API_URL}/products/${product.id}/reviews`,
        );
        const nextReviews = Array.isArray(response.data.reviews)
          ? response.data.reviews.map(normalizeReview)
          : [];

        setReviews((currentReviews) => ({
          ...currentReviews,
          [product.id]: nextReviews,
        }));
      } catch (requestError) {
        console.error("Reviews API error:", requestError);
        setReviews((currentReviews) => ({
          ...currentReviews,
          [product.id]: [],
        }));
      }
    }

    fetchReviews();
  }, [product]);

  const currentReviews = useMemo(() => {
    if (!product) return [];
    return reviews[product.id] || [];
  }, [product, reviews]);

  const averageRating = useMemo(() => {
    if (!currentReviews.length) return 0;
    const total = currentReviews.reduce(
      (sum, review) => sum + Number(review.rating || 0),
      0,
    );
    return total / currentReviews.length;
  }, [currentReviews]);

  function handleReviewChange(event) {
    const { name, value } = event.target;

    setReviewForm((currentForm) => ({
      ...currentForm,
      [name]: name === "rating" ? Number(value) : value,
    }));
  }

  async function handleSubmitReview(event) {
    event.preventDefault();

    if (!product) return;

    if (!isCustomerLoggedIn) {
      window.alert("Please log in to submit a review.");
      return;
    }

    const trimmedComment = reviewForm.comment.trim();

    if (!trimmedComment) {
      window.alert("Please enter a comment.");
      return;
    }

    try {
      const response = await axios.post(
        `${API_URL}/products/${product.id}/reviews`,
        {
          rating: Number(reviewForm.rating || 5),
          comment: trimmedComment,
          name: currentCustomer?.name || "Customer",
        },
      );

      const newReview = normalizeReview(response.data.review);

      setReviews((currentReviews) => ({
        ...currentReviews,
        [product.id]: [newReview, ...(currentReviews[product.id] || [])],
      }));

      setReviewForm({
        name: "",
        rating: 5,
        comment: "",
      });
    } catch (requestError) {
      console.error("Submit review error:", requestError);
      window.alert(
        requestError.response?.data?.message ||
          "We could not submit your review. Please try again.",
      );
    }
  }

  if (loading) {
    return (
      <ShopLayout>
        <section className="mx-auto max-w-7xl px-6 py-20">
          <div className="flex items-center justify-center rounded-3xl border border-slate-200 bg-white p-12 text-slate-500 shadow-sm">
            <RefreshCw className="mr-3 animate-spin" size={20} />
            Loading product...
          </div>
        </section>
      </ShopLayout>
    );
  }

  if (error || !product) {
    return (
      <ShopLayout>
        <section className="mx-auto max-w-7xl px-6 py-20 text-center">
          <div className="rounded-3xl border border-slate-200 bg-white p-10 shadow-sm">
            <h1 className="text-3xl font-black text-slate-800">
              Product not found
            </h1>
            <p className="mt-3 text-slate-500">{error}</p>
            <Link
              to="/products"
              className="mt-6 inline-flex rounded-xl bg-[#0F4F46] px-5 py-3 font-bold text-white transition hover:bg-[#0B3C35]"
            >
              Back to products
            </Link>
          </div>
        </section>
      </ShopLayout>
    );
  }

  return (
    <ShopLayout>
      <section className="mx-auto max-w-7xl px-6 py-12 md:py-14">
        <Link
          to="/products"
          className="mb-8 inline-flex items-center gap-2 text-sm font-bold text-[#0F4F46] transition hover:text-emerald-700"
        >
          <ArrowLeft size={17} />
          Back to products
        </Link>

        <div className="grid grid-cols-1 items-start gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-14">
          <div className="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div className="relative flex h-[360px] items-center justify-center overflow-hidden rounded-2xl bg-slate-50 sm:h-[460px]">
              <img
                src={product.images[selectedImage] || product.image}
                alt={product.name}
                onError={(event) => {
                  event.currentTarget.onerror = null;
                  event.currentTarget.src = "/placeholder-product.png";
                }}
                className="h-full w-full object-contain p-6 transition duration-300 hover:scale-105"
              />

              {product.isOffer && (
                <span className="absolute left-4 top-4 rounded-full bg-red-500 px-3 py-1.5 text-xs font-black text-white shadow-sm">
                  -{product.discount}%
                </span>
              )}
            </div>

            <div className="mt-4 grid grid-cols-4 gap-3 sm:grid-cols-5">
              {product.images.map((image, index) => (
                <button
                  type="button"
                  key={`${image}-${index}`}
                  onClick={() => setSelectedImage(index)}
                  className={`flex h-20 items-center justify-center overflow-hidden rounded-xl border-2 bg-slate-50 transition sm:h-24 ${
                    selectedImage === index
                      ? "border-[#0F4F46] ring-4 ring-emerald-900/10"
                      : "border-transparent hover:border-emerald-200"
                  }`}
                >
                  <img
                    src={image}
                    alt={`${product.name} view ${index + 1}`}
                    onError={(event) => {
                      event.currentTarget.onerror = null;
                      event.currentTarget.src = "/placeholder-product.png";
                    }}
                    className="h-full w-full object-contain p-2"
                  />
                </button>
              ))}
            </div>
          </div>

          <ProductInfo product={product} />
        </div>

        <div className="mt-12 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
          <div className="flex flex-col gap-4 border-b border-slate-100 pb-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
              <span className="text-xs font-bold uppercase tracking-[0.18em] text-[#0F4F46]">
                Reviews
              </span>
              <h2 className="mt-2 text-3xl font-black text-slate-800">
                Customer feedback
              </h2>
            </div>

            <div className="flex items-center gap-3">
              <div className="flex items-center gap-1 text-amber-400">
                {[1, 2, 3, 4, 5].map((star) => (
                  <Star
                    key={star}
                    size={18}
                    fill={
                      star <= Math.round(averageRating)
                        ? "currentColor"
                        : "none"
                    }
                    className={
                      star <= Math.round(averageRating)
                        ? "text-amber-400"
                        : "text-slate-300"
                    }
                  />
                ))}
              </div>
              <span className="text-sm font-bold text-slate-700">
                {averageRating.toFixed(1)} / 5
              </span>
              <span className="text-sm text-slate-500">
                ({currentReviews.length} reviews)
              </span>
            </div>
          </div>

          <div className="mt-7 grid grid-cols-1 gap-6 lg:grid-cols-[0.9fr_1.1fr]">
            {isCustomerLoggedIn ? (
              <form
                onSubmit={handleSubmitReview}
                className="rounded-2xl border border-slate-200 bg-slate-50 p-4"
              >
                <h3 className="text-xl font-black text-slate-800">
                  Write a review
                </h3>

                <div className="mt-4 space-y-4">
                  <div className="rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-700">
                    Reviewing as{" "}
                    <span className="font-bold">
                      {currentCustomer?.name || "Customer"}
                    </span>
                  </div>

                  <div>
                    <span className="mb-2 block text-sm font-bold text-slate-700">
                      Your rating
                    </span>
                    <div className="flex items-center gap-2">
                      {[1, 2, 3, 4, 5].map((star) => (
                        <button
                          key={star}
                          type="button"
                          onClick={() =>
                            setReviewForm((currentForm) => ({
                              ...currentForm,
                              rating: star,
                            }))
                          }
                          className="text-2xl transition hover:scale-110"
                          aria-label={`Rate ${star} star${star > 1 ? "s" : ""}`}
                        >
                          <Star
                            size={24}
                            fill={
                              star <= reviewForm.rating ? "currentColor" : "none"
                            }
                            className={
                              star <= reviewForm.rating
                                ? "text-amber-400"
                                : "text-slate-300"
                            }
                          />
                        </button>
                      ))}
                    </div>
                  </div>

                  <label className="block">
                    <span className="mb-2 block text-sm font-bold text-slate-700">
                      Your comment
                    </span>
                    <textarea
                      name="comment"
                      value={reviewForm.comment}
                      onChange={handleReviewChange}
                      rows="4"
                      placeholder="Share your experience with this product..."
                      className="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#0F4F46] focus:ring-4 focus:ring-emerald-900/10"
                    />
                  </label>

                  <button
                    type="submit"
                    className="inline-flex rounded-xl bg-[#0F4F46] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#0B3C35]"
                  >
                    Submit review
                  </button>
                </div>
              </form>
            ) : (
              <div className="rounded-2xl border border-slate-200 bg-slate-50 p-5 text-center">
                <h3 className="text-xl font-black text-slate-800">
                  Login to review
                </h3>
                <p className="mt-2 text-sm leading-6 text-slate-600">
                  You need to be signed in before you can leave a rating or comment.
                </p>
                <Link
                  to="/login"
                  className="mt-4 inline-flex rounded-xl bg-[#0F4F46] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#0B3C35]"
                >
                  Sign in
                </Link>
              </div>
            )}

            <div className="space-y-4">
              {currentReviews.map((review) => (
                <article
                  key={review.id}
                  className="rounded-2xl border border-slate-200 bg-slate-50 p-4"
                >
                  <div className="flex items-center justify-between gap-3">
                    <div>
                      <h4 className="font-black text-slate-800">
                        {review.name}
                      </h4>
                      <p className="text-xs text-slate-400">{review.date}</p>
                    </div>

                    <div className="flex items-center gap-1 text-amber-400">
                      {[1, 2, 3, 4, 5].map((star) => (
                        <Star
                          key={star}
                          size={16}
                          fill={star <= review.rating ? "currentColor" : "none"}
                          className={
                            star <= review.rating
                              ? "text-amber-400"
                              : "text-slate-300"
                          }
                        />
                      ))}
                    </div>
                  </div>

                  <p className="mt-3 leading-7 text-slate-600">
                    {review.comment}
                  </p>
                </article>
              ))}
            </div>
          </div>
        </div>
      </section>
    </ShopLayout>
  );
}
