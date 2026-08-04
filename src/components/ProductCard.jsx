export default function ProductCard({ product }) {
  return (
    <div className="product-card">
      <div className="product-image-wrap">
        <img src={product.image_url} alt={product.title} loading="lazy" />
      </div>
      <div className="product-body">
        <span className="product-category">{product.category}</span>
        <h3 className="product-title">{product.title}</h3>
        <p className="product-desc">{product.description}</p>
        <div className="product-footer">
          <span className="product-price">${Number(product.price).toFixed(2)}</span>
          <span className="product-seller">by {product.seller_name}</span>
        </div>
      </div>
    </div>
  );
}
