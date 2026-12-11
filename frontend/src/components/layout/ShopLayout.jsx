import Navbar from "./Navbar";
import Footer from "./Footer";

export default function ShopLayout({ children }) {
  return (
    <div className="shop-shell w-full">
      <Navbar />

      <main className="w-full pt-[8.5rem] md:pt-[8.75rem]">{children}</main>

      <Footer />
    </div>
  );
}
