import { useEffect, useState } from "react";
import { useNavigate, useParams } from "react-router-dom";
import { getAuthorById, updateAuthor, deleteAuthor } from "../../../_services/authors";

export default function AuthorEdit() {
  const { id } = useParams();
  const navigate = useNavigate();

  const [formData, setFormData] = useState({
    name: "",
    photo: null,
    bio: "",
  });
  const [preview, setPreview] = useState(null);

  // 🔹 Ambil data author berdasarkan ID saat halaman dibuka
  useEffect(() => {
    const fetchAuthor = async () => {
      try {
        const author = await getAuthorById(id);
        setFormData({
          name: author.name || "",
          photo: null,
          bio: author.bio || "",
        });
        setPreview(author.photo_url || author.photo || null);
      } catch (error) {
        console.error("Gagal mengambil data author:", error);
      }
    };
    fetchAuthor();
  }, [id]);

  // 🔹 handleChange untuk input teks & file
  const handleChange = (e) => {
    const { name, value, files } = e.target;

    if (name === "photo") {
      const file = files[0];
      setFormData({ ...formData, photo: file });
      setPreview(URL.createObjectURL(file));
    } else {
      setFormData({ ...formData, [name]: value });
    }
  };

  // 🔹 handleSubmit untuk update data
  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      await updateAuthor(id, formData);
      alert("Author berhasil diperbarui!");
      navigate("/admin/authors");
    } catch (error) {
      console.error(error);
      alert("Gagal memperbarui author");
    }
  };

  // 🔹 handleDelete untuk hapus author
  const handleDelete = async () => {
    if (window.confirm("Yakin ingin menghapus author ini?")) {
      try {
        await deleteAuthor(id);
        alert("Author berhasil dihapus!");
        navigate("/admin/authors");
      } catch (error) {
        console.error("Gagal menghapus author:", error);
        alert("Gagal menghapus author");
      }
    }
  };

  return (
    <section className="bg-white dark:bg-gray-900">
      <div className="max-w-2xl px-4 py-8 mx-auto lg:py-16">
        <h2 className="mb-4 text-xl font-bold text-gray-900 dark:text-white">
          Edit Author
        </h2>
        <form onSubmit={handleSubmit}>
          <div className="grid gap-4 mb-4 sm:grid-cols-2 sm:gap-6 sm:mb-5">
            {/* Name */}
            <div className="sm:col-span-2">
              <label
                htmlFor="name"
                className="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
              >
                Name
              </label>
              <input
                type="text"
                name="name"
                id="name"
                value={formData.name}
                onChange={handleChange}
                required
                className="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-600 focus:border-indigo-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
              />
            </div>

            {/* Photo */}
            <div className="w-full">
              <label
                htmlFor="photo"
                className="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
              >
                Photo
              </label>

              {/* Tampilkan foto lama atau preview foto baru */}
              {preview && (
                <img
                  src={preview}
                  alt="Preview"
                  className="w-24 h-24 object-cover mb-2 rounded-full"
                />
              )}

              <input
                type="file"
                name="photo"
                id="photo"
                accept="image/*"
                onChange={handleChange}
                className="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full cursor-pointer dark:bg-gray-700 dark:border-gray-600 dark:text-white"
              />
            </div>

            {/* Bio */}
            <div className="sm:col-span-2">
              <label
                htmlFor="bio"
                className="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
              >
                Biografi
              </label>
              <textarea
                id="bio"
                value={formData.bio}
                onChange={handleChange}
                name="bio"
                rows="6"
                className="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                placeholder="Tuliskan biografi penulis..."
              ></textarea>
            </div>
          </div>

          <div className="flex items-center space-x-4">
            <button
              type="submit"
              className="text-white bg-indigo-700 hover:bg-indigo-800 focus:ring-4 focus:outline-none focus:ring-indigo-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-indigo-600 dark:hover:bg-indigo-700 dark:focus:ring-indigo-800"
            >
              Update
            </button>

            <button
              type="button"
              onClick={() => navigate("/admin/authors")}
              className="text-gray-600 inline-flex items-center hover:text-white border border-gray-600 hover:bg-gray-600 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5"
            >
              Cancel
            </button>

            <button
              type="button"
              onClick={handleDelete}
              className="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5"
            >
              Delete
            </button>
          </div>
        </form>
      </div>
    </section>
  );
}
