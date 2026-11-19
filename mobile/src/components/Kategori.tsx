const daftarKategori = ['Semua', 'Makanan', 'Minuman'];

function Kategori({ aktif, setPilih }: any) {
  return (
    <div className="flex gap-2 px-4 mt-5 overflow-x-auto justify-center">
      {daftarKategori.map((nama) => (
        <button
          key={nama}
          onClick={() => setPilih(nama)}
          className={`px-4 py-2.5 rounded-full shadow-sm transition-all duration-200 ${nama === aktif ? "bg-second text-primary font-bold" : "bg-white text-gray-600 font-semibold border border-gray-200"}`}
          >
          {nama}
        </button>
      ))}
    </div>
  );
}

export default Kategori;