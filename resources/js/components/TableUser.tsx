import React, { useEffect, useState, useCallback, useRef } from "react";
import { MoreVertical, User, Trash2, Loader2, Plus, Pencil, X } from "lucide-react";
import { router } from "@inertiajs/react";

export type UserData = {
  id: number;
  name: string;
  username: string;
  created_at: string;
};

interface TableUserProps {
  endpoint?: string;
}

async function fetchData(
  page: number,
  limit: number,
  search: string,
  endpoint: string = "/user/all"
): Promise<{ data: UserData[]; total: number }> {
  const url = `${endpoint}?page=${page}&limit=${limit}&search=${encodeURIComponent(search)}`;
  console.log('🔍 Fetching users:', url);
  
  const res = await fetch(url);
  if (!res.ok) throw new Error("Gagal fetch data");
  return await res.json();
}

// ========== MODAL TAMBAH/EDIT USER ==========
type UserModalProps = {
  isOpen: boolean;
  onClose: () => void;
  onSuccess: () => void;
  user?: UserData | null; // null = tambah, ada = edit
};

function UserModal({ isOpen, onClose, onSuccess, user }: UserModalProps) {
  const [name, setName] = useState("");
  const [username, setUsername] = useState("");
  const [password, setPassword] = useState("");
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");

  const isEdit = !!user;

  useEffect(() => {
    if (isOpen) {
      if (user) {
        setName(user.name);
        setUsername(user.username);
        setPassword("");
      } else {
        setName("");
        setUsername("");
        setPassword("");
      }
      setError("");
    }
  }, [isOpen, user]);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setError("");
    setLoading(true);

    const payload = {
      name,
      username,
      ...(password && { password }), // hanya kirim password jika diisi
    };

    const url = isEdit ? `/user/${user?.id}` : "/user";
    const method = isEdit ? "put" : "post";

    router[method](url, payload, {
      preserveScroll: true,
      preserveState: true,
      onSuccess: () => {
        setLoading(false);
        onSuccess();
        onClose();
        alert(isEdit ? "User berhasil diupdate" : "User berhasil ditambahkan");
      },
      onError: (errors) => {
        setLoading(false);
        if (typeof errors === "object") {
          const messages = Object.values(errors).flat().join(", ");
          setError(messages || "Terjadi kesalahan");
        } else {
          setError(errors || "Terjadi kesalahan");
        }
      },
    });
  };

  if (!isOpen) return null;

  return (
    <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
      <div className="bg-white rounded-2xl p-6 w-full max-w-md max-h-[90vh] overflow-y-auto">
        {/* Header */}
        <div className="flex items-center justify-between mb-4">
          <h2 className="text-xl font-bold">
            {isEdit ? "Edit User" : "Tambah User Baru"}
          </h2>
          <button
            onClick={onClose}
            className="p-1 hover:bg-gray-100 rounded-lg transition"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        {/* Error */}
        {error && (
          <div className="mb-4 p-3 bg-red-100 text-red-700 rounded-lg text-sm">
            {error}
          </div>
        )}

        {/* Form */}
        <form onSubmit={handleSubmit}>
          <div className="space-y-4">
            <div>
              <label className="block text-sm font-medium mb-1">Nama Lengkap</label>
              <input
                type="text"
                value={name}
                onChange={(e) => setName(e.target.value)}
                className="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="Masukkan nama lengkap"
                required
                disabled={loading}
              />
            </div>

            <div>
              <label className="block text-sm font-medium mb-1">Username</label>
              <input
                type="text"
                value={username}
                onChange={(e) => setUsername(e.target.value)}
                className="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="Masukkan username"
                required
                disabled={loading}
              />
            </div>

            <div>
              <label className="block text-sm font-medium mb-1">
                Password {isEdit && "(kosongkan jika tidak diubah)"}
              </label>
              <input
                type="password"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
                className="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder={isEdit ? "Password baru (opsional)" : "Masukkan password"}
                required={!isEdit}
                disabled={loading}
                minLength={6}
              />
            </div>
          </div>

          {/* Tombol */}
          <div className="flex gap-2 mt-6">
            <button
              type="button"
              onClick={onClose}
              className="flex-1 px-4 py-2 border rounded-lg hover:bg-gray-50 transition"
              disabled={loading}
            >
              Batal
            </button>
            <button
              type="submit"
              className="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition disabled:opacity-50 flex items-center justify-center gap-2"
              disabled={loading}
            >
              {loading && <Loader2 className="w-4 h-4 animate-spin" />}
              {isEdit ? "Update" : "Simpan"}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}

// ========== ROW COMPONENT ==========
type RowProps = {
  row: UserData;
  activeDropdown: number | null;
  setActiveDropdown: (id: number | null) => void;
  refreshData: () => void;
  onEdit: (user: UserData) => void;
};

const Row = React.memo(({ row, activeDropdown, setActiveDropdown, refreshData, onEdit }: RowProps) => {
  const dropdownRef = useRef<HTMLDivElement>(null);
  const isOpen = activeDropdown === row.id;

  const toggleDropdown = () => {
    setActiveDropdown(isOpen ? null : row.id);
  };

  useEffect(() => {
    const handleClickOutside = (event: MouseEvent) => {
      if (dropdownRef.current && !dropdownRef.current.contains(event.target as Node)) {
        setActiveDropdown(null);
      }
    };
    document.addEventListener("mousedown", handleClickOutside);
    return () => document.removeEventListener("mousedown", handleClickOutside);
  }, [setActiveDropdown]);

  const deleteUser = (id: number) => {
    if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
      router.delete(`/user/${id}`, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
          alert('User berhasil dihapus');
          refreshData();
        },
        onError: (errors) => {
          alert(errors.message || "Gagal menghapus user");
        },
      });
    }
  };

  return (
    <tr className="hover:bg-gray-50 relative">
      <td className="border p-3">
        <div className="flex items-center gap-2">
          <div className="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
            <User className="w-4 h-4 text-gray-600" />
          </div>
          {row.name}
        </div>
      </td>
      <td className="border p-3">@{row.username}</td>
      <td className="border p-3">{row.created_at}</td>
      <td className="border p-3 relative">
        <div
          className="rounded px-2 py-1 text-gray-400 hover:text-black hover:bg-gray-100 cursor-pointer select-none flex items-center justify-center"
          onClick={toggleDropdown}
          tabIndex={0}
          role="button"
        >
          <MoreVertical className="w-4 h-4" />
        </div>

        {isOpen && (
          <div
            ref={dropdownRef}
            className="border absolute top-full right-0 mt-1 bg-white shadow-md text-sm z-20 min-w-[150px] rounded-lg"
          >
            <div className="py-1">
              {/* EDIT */}
              <div
                className="px-4 py-2 hover:bg-gray-100 cursor-pointer select-none flex items-center gap-2 text-blue-600"
                onClick={() => {
                  setActiveDropdown(null);
                  onEdit(row);
                }}
              >
                <Pencil className="w-4 h-4" />
                Edit
              </div>

              {/* DELETE */}
              <div
                className="px-4 py-2 hover:bg-gray-100 cursor-pointer select-none flex items-center gap-2 text-red-600"
                onClick={() => deleteUser(row.id)}
              >
                <Trash2 className="w-4 h-4" />
                Hapus
              </div>
            </div>
          </div>
        )}
      </td>
    </tr>
  );
});

// ========== MAIN TABLE COMPONENT ==========
export default function TableUser({ endpoint = "/user/all" }: TableUserProps) {
  const [data, setData] = useState<UserData[]>([]);
  const [totalData, setTotalData] = useState(0);
  const [activeDropdown, setActiveDropdown] = useState<number | null>(null);

  const [page, setPage] = useState(1);
  const [searchInput, setSearchInput] = useState("");
  const [searchTerm, setSearchTerm] = useState("");
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  // State untuk modal
  const [isModalOpen, setIsModalOpen] = useState(false);
  const [selectedUser, setSelectedUser] = useState<UserData | null>(null);

  const itemsPerPage = 10;

  const loadData = useCallback(async () => {
    setLoading(true);
    setError(null);
    try {
      const { data: fetchedData, total } = await fetchData(page, itemsPerPage, searchTerm, endpoint);
      setData(fetchedData);
      setTotalData(total);
      console.log(`✅ Loaded ${fetchedData.length} users`);
    } catch (error) {
      console.error(error);
      setError("Gagal memuat data. Silakan coba lagi.");
    } finally {
      setLoading(false);
    }
  }, [page, searchTerm, endpoint]);

  useEffect(() => {
    setPage(1);
  }, [searchTerm]);

  useEffect(() => {
    loadData();
  }, [page, searchTerm, loadData]);

  const totalPages = Math.ceil(totalData / itemsPerPage) || 1;

  const onSearchClick = () => {
    setSearchTerm(searchInput.trim());
  };

  const onKeyDown = (e: React.KeyboardEvent<HTMLInputElement>) => {
    if (e.key === "Enter") {
      onSearchClick();
    }
  };

  // Handler untuk buka modal tambah
  const handleAddUser = () => {
    setSelectedUser(null);
    setIsModalOpen(true);
  };

  // Handler untuk buka modal edit
  const handleEditUser = (user: UserData) => {
    setSelectedUser(user);
    setIsModalOpen(true);
  };

  // Handler setelah modal sukses
  const handleModalSuccess = () => {
    loadData();
  };

  return (
    <div className="border rounded-2xl m-6 p-6 overflow-x-auto text-sm whitespace-nowrap relative">
      {/* Header */}
      <div className="mb-4 flex items-center justify-between flex-wrap gap-2">
        <div className="flex items-center gap-2 flex-wrap">
          <input
            type="text"
            placeholder="Cari user..."
            value={searchInput}
            onChange={(e) => setSearchInput(e.target.value)}
            onKeyDown={onKeyDown}
            className="px-3 py-2 border text-sm w-60 rounded-lg"
            autoComplete="off"
            disabled={loading}
          />

          <button
            onClick={onSearchClick}
            disabled={loading}
            className="px-4 py-2 bg-gray-200 font-semibold disabled:opacity-50 cursor-pointer rounded-lg hover:bg-gray-300"
          >
            Search
          </button>
          
          {!loading && (
            <span className="text-sm text-gray-500 ml-2">
              Total: {totalData} user
            </span>
          )}
        </div>

        {/* TOMBOL TAMBAH USER */}
        <button
          onClick={handleAddUser}
          className="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center gap-2"
        >
          <Plus className="w-4 h-4" />
          Tambah User
        </button>
      </div>

      {error && (
        <div className="mb-4 p-3 bg-red-100 text-red-700 rounded-lg">
          {error}
        </div>
      )}

      <table className="w-full">
        <thead className="bg-gray-100">
          <tr>
            <th className="border p-3 text-left">Nama</th>
            <th className="border p-3 text-left">Username</th>
            <th className="border p-3 text-left">Dibuat</th>
            <th className="border p-3 text-center">Aksi</th>
          </tr>
        </thead>

        <tbody>
          {loading ? (
            <tr>
              <td colSpan={4} className="text-center py-6">
                <Loader2 className="w-6 h-6 animate-spin mx-auto" />
                Memuat Data...
              </td>
            </tr>
          ) : data.length === 0 ? (
            <tr>
              <td colSpan={4} className="text-center py-6">
                <div className="text-gray-500">
                  <User className="w-8 h-8 mx-auto mb-2" />
                  Tidak ada user ditemukan
                </div>
              </td>
            </tr>
          ) : (
            data.map((row) => (
              <Row
                key={row.id}
                row={row}
                activeDropdown={activeDropdown}
                setActiveDropdown={setActiveDropdown}
                refreshData={loadData}
                onEdit={handleEditUser}
              />
            ))
          )}
        </tbody>
      </table>

      {totalData > 0 && (
        <div className="flex justify-end mt-4 gap-2">
          <button
            onClick={() => setPage((p) => Math.max(p - 1, 1))}
            disabled={page === 1}
            className="px-3 py-1 border rounded-lg disabled:opacity-50 cursor-pointer hover:bg-gray-50"
          >
            Sebelumnya
          </button>

          <span className="px-3 py-1 select-none">
            {page} / {totalPages}
          </span>

          <button
            onClick={() => setPage((p) => Math.min(p + 1, totalPages))}
            disabled={page === totalPages}
            className="px-3 py-1 border rounded-lg disabled:opacity-50 cursor-pointer hover:bg-gray-50"
          >
            Selanjutnya
          </button>
        </div>
      )}

      {/* MODAL TAMBAH/EDIT USER */}
      <UserModal
        isOpen={isModalOpen}
        onClose={() => {
          setIsModalOpen(false);
          setSelectedUser(null);
        }}
        onSuccess={handleModalSuccess}
        user={selectedUser}
      />
    </div>
  );
}