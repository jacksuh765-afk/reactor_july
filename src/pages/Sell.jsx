import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { createProduct } from '../api/client';

const initialForm = {
  title: '',
  description: '',
  price: '',
  category: '',
  stock: 1,
  image_url: '',
};

export default function Sell() {
  const navigate = useNavigate();
  const [form, setForm] = useState(initialForm);
  const [imageFile, setImageFile] = useState(null);
  const [preview, setPreview] = useState('');
  const [error, setError] = useState('');
  const [submitting, setSubmitting] = useState(false);

  function handleFileChange(e) {
    const file = e.target.files[0];
    setImageFile(file || null);
    setPreview(file ? URL.createObjectURL(file) : '');
  }

  async function handleSubmit(e) {
    e.preventDefault();
    setError('');

    if (!imageFile && !form.image_url.trim()) {
      setError('Upload an image file or paste an image URL.');
      return;
    }

    setSubmitting(true);
    try {
      const formData = new FormData();
      formData.append('title', form.title);
      formData.append('description', form.description);
      formData.append('price', form.price);
      formData.append('category', form.category);
      formData.append('stock', form.stock);
      if (imageFile) {
        formData.append('image', imageFile);
      } else {
        formData.append('image_url', form.image_url.trim());
      }

      await createProduct(formData);
      navigate('/');
    } catch (err) {
      setError(err.message);
    } finally {
      setSubmitting(false);
    }
  }

  return (
    <div className="page auth-page">
      <form className="auth-form sell-form" onSubmit={handleSubmit}>
        <h2>List a product</h2>
        {error && <p className="status-text error">{error}</p>}

        <label>
          Title
          <input
            type="text"
            required
            value={form.title}
            onChange={(e) => setForm({ ...form, title: e.target.value })}
          />
        </label>

        <label>
          Description
          <textarea
            rows={3}
            value={form.description}
            onChange={(e) => setForm({ ...form, description: e.target.value })}
          />
        </label>

        <div className="form-row">
          <label>
            Price (USD)
            <input
              type="number"
              step="0.01"
              min="0"
              required
              value={form.price}
              onChange={(e) => setForm({ ...form, price: e.target.value })}
            />
          </label>
          <label>
            Stock
            <input
              type="number"
              min="0"
              value={form.stock}
              onChange={(e) => setForm({ ...form, stock: e.target.value })}
            />
          </label>
        </div>

        <label>
          Category
          <input
            type="text"
            placeholder="e.g. Electronics"
            value={form.category}
            onChange={(e) => setForm({ ...form, category: e.target.value })}
          />
        </label>

        <label>
          Upload an image
          <input type="file" accept="image/*" onChange={handleFileChange} />
        </label>

        <p className="or-divider">or</p>

        <label>
          Paste an image URL
          <input
            type="url"
            placeholder="https://..."
            disabled={!!imageFile}
            value={form.image_url}
            onChange={(e) => setForm({ ...form, image_url: e.target.value })}
          />
        </label>

        {preview && (
          <div className="image-preview">
            <img src={preview} alt="Preview" />
          </div>
        )}

        <button type="submit" disabled={submitting}>
          {submitting ? 'Publishing...' : 'Publish product'}
        </button>
      </form>
    </div>
  );
}
