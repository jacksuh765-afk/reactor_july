import { useEffect, useState } from 'react';
import ProductCard from '../components/ProductCard';
import { getProducts } from '../api/client';

export default function Home() {
  const [products, setProducts] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [query, setQuery] = useState('');

  useEffect(() => {
    getProducts()
      .then((data) => setProducts(data.products))
      .catch((err) => setError(err.message))
      .finally(() => setLoading(false));
  }, []);

  const filtered = products.filter((p) =>
    `${p.title} ${p.category}`.toLowerCase().includes(query.toLowerCase())
  );

  return (
    <div className="page">
      <section className="hero-banner">
        <h1>Discover great finds from real sellers</h1>
        <p>Browse products listed by the Market community — every item comes from a seller like you.</p>
        <input
          className="search-input"
          type="text"
          placeholder="Search products or categories..."
          value={query}
          onChange={(e) => setQuery(e.target.value)}
        />
      </section>

      {loading && <p className="status-text">Loading products...</p>}
      {error && <p className="status-text error">{error}</p>}
      {!loading && !error && filtered.length === 0 && (
        <p className="status-text">No products found.</p>
      )}

      <div className="product-grid">
        {filtered.map((product) => (
          <ProductCard key={product.id} product={product} />
        ))}
      </div>
    </div>
  );
}
