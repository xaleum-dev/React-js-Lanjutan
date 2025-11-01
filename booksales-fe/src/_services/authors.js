import { API } from "../_api";

// 🔹 Ambil semua author
export const getAuthors = async () => {
  const { data } = await API.get("/authors");
  return data.data;
};

// 🔹 Ambil 1 author berdasarkan ID
export const getAuthorById = async (id) => {
  try {
    const { data } = await API.get(`/authors/${id}`);
    return data.data;
  } catch (error) {
    console.error("Gagal mengambil data author:", error);
    throw error;
  }
};

// 🔹 Tambah author baru
export const createAuthor = async (formData) => {
  try {
    const response = await API.post("/authors", formData, {
      headers: {
        "Content-Type": "multipart/form-data",
      },
    });
    return response.data;
  } catch (error) {
    console.error("Gagal menambah author:", error);
    throw error;
  }
};

// 🔹 Update author
export const updateAuthor = async (id, formData) => {
  try {
    const response = await API.post(`/authors/${id}?_method=PUT`, formData, {
      headers: {
        "Content-Type": "multipart/form-data",
      },
    });
    return response.data;
  } catch (error) {
    console.error("Gagal memperbarui author:", error);
    throw error;
  }
};

// 🔹 Hapus author
export const deleteAuthor = async (id) => {
  try {
    const response = await API.post(`/authors/${id}`, { _method: "DELETE" });
    return response.data;
  } catch (error) {
    console.error("Gagal menghapus author:", error);
    throw error;
  }
};
